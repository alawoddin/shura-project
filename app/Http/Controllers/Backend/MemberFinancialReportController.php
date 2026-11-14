<?php

namespace App\Http\Controllers\Backend;

use App\Exceptions\InsufficientBalanceException;
use App\Http\Controllers\Controller;
use App\Models\MemberFinancialReport;
use App\Models\User;
use App\Services\FinancialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberFinancialReportController extends Controller
{
    public function __construct(
        protected FinancialService $financialService
    ) {}

    public function AllMemberFinancialReport()
    {
        $alldata = MemberFinancialReport::with('member', 'linkedCredit')->latest()->get();

        return view(
            'admin.pages.member_financial_report.all_report',
            compact('alldata')
        );
    }

    public function AddFinancialReport()
    {
        $users = User::selectableForTransactions()->orderBy('name')->get();

        return view(
            'admin.pages.member_financial_report.add_report',
            compact('users')
        );
    }

    public function StoreFinancialReport(Request $request)
    {
        $request->validate([
            'member_id' => ['required', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'user')->where('status', 'active'))],
            'date' => 'required|date',
            'debit' => 'nullable|numeric|min:0',
            'credit' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $report = MemberFinancialReport::create([
                    'member_id' => $request->member_id,
                    'date' => $request->date,
                    'description' => $request->description,
                    'debit' => $request->debit ?? 0,
                    'credit' => $request->credit ?? 0,
                    'balance' => 0,
                ]);

                if ((float) ($request->credit ?? 0) > 0) {
                    $this->financialService->syncCreditFromFinancialReport($report);
                }

                $this->financialService->recalculateMemberBalances((int) $request->member_id);
            });
        } catch (InsufficientBalanceException $e) {
            return back()->withInput()->with([
                'message' => $e->getMessage(),
                'alert-type' => 'error',
            ]);
        }

        $notification = [
            'message' => 'گزارش مالی با موفقیت ثبت شد',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.member.financial.report')->with($notification);
    }

    public function EditFinancialReport($id)
    {
        $editdata = MemberFinancialReport::findOrFail($id);
        $users = User::selectableForTransactions()->orderBy('name')->get();
        $currentUser = User::find($editdata->member_id);

        return view(
            'admin.pages.member_financial_report.edit_report',
            compact('editdata', 'users', 'currentUser')
        );
    }

    public function UpdateFinancialReport(Request $request)
    {
        $report_id = $request->id;

        $request->validate([
            'member_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'debit' => 'nullable|numeric|min:0',
            'credit' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $report_id) {
                $report = MemberFinancialReport::findOrFail($report_id);
                $targetUser = User::findOrFail($request->member_id);
                if ($targetUser->status !== 'active' && (int) $targetUser->id !== (int) $report->member_id) {
                    abort(422, 'Only active users can be selected for a new transaction.');
                }
                $previousCredit = (float) $report->credit;
                $oldMemberId = (int) $report->member_id;

                $report->update([
                    'member_id' => $request->member_id,
                    'date' => $request->date,
                    'description' => $request->description,
                    'debit' => $request->debit ?? 0,
                    'credit' => $request->credit ?? 0,
                ]);

                $this->financialService->syncCreditFromFinancialReport($report->fresh(), $previousCredit);
                $this->financialService->recalculateMemberBalances((int) $request->member_id);

                if ($oldMemberId !== (int) $request->member_id) {
                    $this->financialService->recalculateMemberBalances($oldMemberId);
                }
            });
        } catch (InsufficientBalanceException $e) {
            return back()->withInput()->with([
                'message' => $e->getMessage(),
                'alert-type' => 'error',
            ]);
        }

        $notification = [
            'message' => 'گزارش مالی با موفقیت به روز شد',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.member.financial.report')->with($notification);
    }

    public function DeleteFinancialReport($id)
    {
        DB::transaction(function () use ($id) {
            $report = MemberFinancialReport::findOrFail($id);
            $memberId = (int) $report->member_id;
            $this->financialService->deleteLinkedCredit($report);
            $report->delete();
            $this->financialService->recalculateMemberBalances($memberId);
        });

        $notification = [
            'message' => 'گزارش مالی با موفقیت حذف شد',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
