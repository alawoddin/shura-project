<?php

use App\Http\Controllers\ActivityLogController as ControllersActivityLogController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\BackupController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CreditController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ExpenseController;
use App\Http\Controllers\Backend\FamilyController;
use App\Http\Controllers\Backend\IncomeController;
use App\Http\Controllers\Backend\ReceivePaymentController;
use App\Http\Controllers\Backend\MemberFinancialReportController;
use App\Http\Controllers\Backend\UnpaidPaymentController;
use App\Http\Controllers\Backend\UsersController;
use App\Http\Controllers\Backend\AidController;
use App\Http\Controllers\Backend\AccountTransactionController;
use App\Http\Controllers\Backend\EthnicBranchController;
use App\Http\Controllers\Backend\RepresentativeController;
use App\Http\Controllers\Backend\KeyPersonController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;
use App\Http\Controllers\Backend\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

///User Route
Route::middleware(['auth' ,IsUser::class ])->group(function () {

Route::get('/user/dashboard', [ClientController::class, 'UserDashboard'])->name('dashboard');

Route::get('/client/logout', [ClientController::class, 'ClientLogout'])->name('client.logout');
Route::get('/user/profile', [ClientController::class, 'UserProfile'])->name('user.profile');
Route::post('/user/profile/store', [ClientController::class, 'UserProfileStore'])->name('user.profile.store');
Route::get('/user/change/password', [ClientController::class, 'UserChangePassword'])->name('user.change.password');
Route::post('/user/password/update', [ClientController::class, 'UserPasswordUpdate'])->name('user.password.update');

});

//End User Route

///Admin Route
Route::prefix('admin')->middleware(['auth' ,IsAdmin::class ])->group(function () {

    Route::get('/activity-logs', [ControllersActivityLogController::class, 'index'])->name('admin.activity.logs')
        ->middleware('permission:all.activity.logs');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/change/password', [AdminController::class, 'AdminChangePassword'])->name('admin.change.password');
    Route::post('/password/update', [AdminController::class, 'AdminPasswordUpdate'])->name('admin.password.update');

    // User Management Routes
    Route::controller(UsersController::class)->middleware('permission:all.users')->group(function () {
        Route::get('/all/users', 'AllUsers')->name('all.users');
        Route::get('/add/user', 'AddUser')->name('add.user')->middleware('permission:create.users');
        Route::post('/store/user', 'StoreUser')->name('store.user')->middleware('permission:create.users');
        Route::get('/edit/users/{id}', 'EditUsers')->name('edit.users')->middleware('permission:update.users');
        Route::post('/update/users',  'UpdateUsers')->name('update.users')->middleware('permission:update.users');
        Route::get('/delete/user/{id}', 'DeleteUser')->name('delete.user')->middleware('permission:delete.users');
        Route::get('/users/details/{id}', 'UsersDetails')->name('users.details');
        Route::get('/users/{id}/fee-report', 'FeeReport')->name('users.fee.report');
    });

    // All Ethnic Branches
    Route::controller(EthnicBranchController::class)->middleware('permission:all.category')->group(function () {
        Route::get('/all/ethnic', 'AllEthnic')->name('all.ethnic');
        Route::get('/add/ethnic', 'AddEthnic')->name('add.ethnic')->middleware('permission:create.ethnic.branches');
        Route::post('/store/ethnic', 'StoreEthnic')->name('store.ethnic')->middleware('permission:create.ethnic.branches');
        Route::get('/edit/ethnic/{id}', 'EditEthnic')->name('edit.ethnic')->middleware('permission:update.ethnic.branches');
        Route::post('/update/ethnic',  'UpdateEthnic')->name('update.ethnic')->middleware('permission:update.ethnic.branches');
        Route::get('/delete/ethnic/{id}', 'DeleteEthnic')->name('delete.ethnic')->middleware('permission:delete.ethnic.branches');
    });

    // Representatives
    Route::controller(RepresentativeController::class)->middleware('permission:all.category')->group(function () {
        Route::get('/all/representatives', 'AllRepresentatives')->name('all.representatives');
        Route::get('/add/representative', 'AddRepresentative')->name('add.representative')->middleware('permission:create.representatives');
        Route::post('/store/representative', 'StoreRepresentative')->name('store.representative')->middleware('permission:create.representatives');
        Route::get('/edit/representative/{id}', 'EditRepresentative')->name('edit.representative')->middleware('permission:update.representatives');
        Route::post('/update/representative', 'UpdateRepresentative')->name('update.representative')->middleware('permission:update.representatives');
        Route::get('/delete/representative/{id}', 'DeleteRepresentative')->name('delete.representative')->middleware('permission:delete.representatives');
        Route::get('/representatives/by-ethnic/{ethnicBranchId}', 'ByEthnicBranch')->name('representatives.by.ethnic')
            ->withoutMiddleware('permission:all.category')->middleware('permission:all.category|all.users');
    });

    Route::controller(FamilyController::class)->middleware('permission:all.users')->group(function () {
        Route::get('/all/users/family/{id}', 'AllUsersFamily')->name('all.users.family');
        Route::get('/add/users/family/{id}', 'AddUsersFamily')->name('add.users.family')->middleware('permission:create.families');
        Route::post('/store/users/family', 'StoreUsersFamily')->name('store.users.family')->middleware('permission:create.families');
        Route::get('/edit/users/family/{id}', 'EditUsersFamily')->name('edit.users.family')->middleware('permission:update.families');
        Route::post('/update/users/family', 'UpdateUsersFamily')->name('update.users.family')->middleware('permission:update.families');
        Route::get('/delete/users/family/{id}', 'DeleteUsersFamily')->name('delete.users.family')->middleware('permission:delete.families');
        Route::get('/create-account/family/{id}', 'CreateFamilyMemberAccount')->name('create.account.family')->middleware('permission:create.users');
    });

    Route::controller(KeyPersonController::class)->middleware('permission:all.key.people')->group(function () {
        Route::get('/all/key-people', 'index')->name('all.key.people');
        Route::get('/add/key-person', 'create')->name('add.key.person')->middleware('permission:create.key.people');
        Route::post('/store/key-person', 'store')->name('store.key.person')->middleware('permission:create.key.people');
        Route::get('/edit/key-person/{id}', 'edit')->name('edit.key.person')->middleware('permission:update.key.people');
        Route::post('/update/key-person', 'update')->name('update.key.person')->middleware('permission:update.key.people');
        Route::get('/delete/key-person/{id}', 'destroy')->name('delete.key.person')->middleware('permission:delete.key.people');
    });


    Route::controller(CategoryController::class)->middleware('permission:all.category')->group(function () {
        Route::get('/all/category', 'AllCategory')->name('all.category');
        Route::get('/add/category', 'AddCategory')->name('add.category')->middleware('permission:create.categories');
        Route::post('/store/category', 'StoreCategory')->name('store.category')->middleware('permission:create.categories');
        Route::get('/edit/category/{id}', 'EditCategory')->name('edit.category')->middleware('permission:update.categories');
        Route::post('/update/category',  'UpdateCategory')->name('update.category')->middleware('permission:update.categories');
        Route::get('/delete/category/{id}', 'DeleteCategory')->name('delete.category')->middleware('permission:delete.categories');
        Route::get('/reports/category/{id}', 'ReportsCategory')->name('reports.category');
    });


        Route::controller(IncomeController::class)->middleware('permission:all.income')->group(function () {
        Route::get('/all/income', 'AllIncome')->name('all.income');
        Route::get('/add/income', 'AddIncome')->name('add.income')->middleware('permission:create.incomes');
        Route::post('/store/income', 'StoreIncome')->name('store.income')->middleware('permission:create.incomes');
        Route::get('/edit/income/{id}', 'EditIncome')->name('edit.income')->middleware('permission:update.incomes');
        Route::post('/update/income',  'UpdateIncome')->name('update.income')->middleware('permission:update.incomes');
        Route::get('/delete/income/{id}', 'DeleteIncome')->name('delete.income')->middleware('permission:delete.incomes');
        Route::get('/undeposited', 'UndepositedIncome')->name('undeposited.income')
            ->withoutMiddleware('permission:all.income')->middleware('permission:all.undeposited');
        Route::post('/income/transfer/{id}', 'TransferIncome')->name('income.transfer')
            ->withoutMiddleware('permission:all.income')->middleware(['permission:all.undeposited', 'permission:update.undeposited']);
    });


        Route::controller(ExpenseController::class)->group(function () {
        Route::get('/all/expense', 'AllExpense')->name('all.expense')->middleware('permission:all.expense');
        Route::get('/add/expense', 'AddExpense')->name('add.expense')->middleware(['permission:all.expense', 'permission:create.expenses']);
        Route::post('/store/expense', 'StoreExpense')->name('store.expense')->middleware(['permission:all.expense', 'permission:create.expenses']);
        Route::get('/edit/expense/{id}', 'EditExpense')->name('edit.expense')->middleware(['permission:all.expense', 'permission:update.expenses']);
        Route::post('/update/expense',  'UpdateExpense')->name('update.expense')->middleware(['permission:all.expense', 'permission:update.expenses']);
        Route::get('/delete/expense/{id}', 'DeleteExpense')->name('delete.expense')->middleware(['permission:all.expense', 'permission:delete.expenses']);
    });

    Route::controller(MemberFinancialReportController::class)->middleware('permission:all.financial.report')->group(function () {
        Route::get('/all/member/financial/report', 'AllMemberFinancialReport')->name('all.member.financial.report');
        Route::get('/add/financial/report', 'AddFinancialReport')->name('add.financial.report')->middleware('permission:create.financial.reports');
        Route::post('/store/financial/report', 'StoreFinancialReport')->name('store.financial.report')->middleware('permission:create.financial.reports');
        Route::get('/edit/financial/report/{id}', 'EditFinancialReport')->name('edit.financial.report')->middleware('permission:update.financial.reports');
        Route::post('/update/financial/report',  'UpdateFinancialReport')->name('update.financial.report')->middleware('permission:update.financial.reports');
        Route::get('/delete/financial/report/{id}', 'DeleteFinancialReport')->name('delete.financial.report')->middleware('permission:delete.financial.reports');
    });

        Route::controller(ReceivePaymentController::class)->middleware('permission:all.recieve.payment')->group(function () {
        Route::get('/all/receive/payment', 'AllReceivePayment')->name('all.receive.payment');
        Route::get('/add/receive/payment', 'AddReceivePayment')->name('add.receive.payment')->middleware('permission:create.receive.payments');
        Route::post('/store/receive/payment', 'StoreReceivePayment')->name('store.receive.payment')->middleware('permission:create.receive.payments');
        Route::get('/edit/receive/payment/{id}', 'EditReceivePayment')->name('edit.receive.payment')->middleware('permission:update.receive.payments');
        Route::post('/update/receive/payment',  'UpdateReceivePayment')->name('update.receive.payment')->middleware('permission:update.receive.payments');
        Route::get('/delete/receive/payment/{id}', 'DeleteReceivePayment')->name('delete.receive.payment')->middleware('permission:delete.receive.payments');
        Route::get('/receive/payment/member-fee-status/{user}', 'MemberFeeStatus')->name('receive.payment.member.fee.status');
        Route::get('/receive/payment/member-loans/{user}', 'MemberLoans')->name('receive.payment.member.loans');
    });


    Route::controller(UnpaidPaymentController::class)->group(function () {
        Route::post('/unpaid/payments/mark-reviewed', 'markReviewed')->name('unpaid.payments.mark.reviewed')->middleware('permission:review.unpaid.payments');

        Route::post('/unpaid/payments/mark-all-reviewed', 'markAllReviewed')->name('unpaid.payments.mark.all')->middleware('permission:review.unpaid.payments');
    });


        Route::controller(CreditController::class)->middleware('permission:all.credits')->group(function () {
        Route::get('/all/credits', 'AllCredits')->name('all.credits');
        Route::get('/add/credit', 'AddCredit')->name('add.credit')->middleware('permission:create.credits');
        Route::post('/store/credit', 'StoreCredit')->name('store.credit')->middleware('permission:create.credits');
        Route::get('/edit/credit/{id}', 'EditCredit')->name('edit.credit')->middleware('permission:update.credits');
        Route::post('/update/credit',  'UpdateCredit')->name('update.credit')->middleware('permission:update.credits');
        Route::get('/delete/credit/{id}', 'DeleteCredit')->name('delete.credit')->middleware('permission:delete.credits');
        Route::post('/paid/credit','PaidCredit')->name('paid.credit')->middleware('permission:update.credits');
    });

        Route::controller(AidController::class)->middleware('permission:all.aid')->group(function () {
        Route::get('/all/aid', 'AllAids')->name('all.aid');
        Route::get('/add/aid', 'AddAid')->name('add.aid')->middleware('permission:create.aids');
        Route::post('/store/aid', 'StoreAid')->name('store.aid')->middleware('permission:create.aids');
        Route::get('/edit/aid/{id}', 'EditAid')->name('edit.aid')->middleware('permission:update.aids');
        Route::post('/update/aid',  'UpdateAid')->name('update.aid')->middleware('permission:update.aids');
        Route::get('/delete/aid/{id}', 'DeleteAid')->name('delete.aid')->middleware('permission:delete.aids');
    });

    // انتقال بین حساب‌ها و دریافت پول
    Route::controller(AccountTransactionController::class)->middleware('permission:all.account.transactions')->group(function () {
        Route::get('/account/transactions', 'index')->name('all.account.transactions');
        Route::get('/account/deposits', 'deposits')->name('all.account.deposits');
        Route::post('/account/transactions', 'store')->name('store.account.transaction')->middleware('permission:create.account.transactions');
        Route::get('/account/transactions/delete/{id}', 'destroy')->name('delete.account.transaction')->middleware('permission:delete.account.transactions');
    });

     // Main Reports
    Route::controller(ReportController::class)->middleware('permission:all.report')->group(function() {
        Route::get('all/reports' , 'AllReport')->name('all.report');
        Route::post('search/reports/bydate', 'SearchReportsByDate')->name('search.reports.by.date');
        Route::post('/search/reports/bymonth', 'AllReportsByMonth')->name('search.reports.by.month');
        Route::get('/annual/reports', 'AnnualReport')->name('annual.report');
        Route::get('/users/reports', 'UsersReport')->name('users.report')
            ->withoutMiddleware('permission:all.report')->middleware('permission:all.users.report');
    });

    Route::controller(RoleController::class)->middleware('can.manage.access')->group(function() {
        Route::get('all/permission' , 'AllPermission')->name('all.permission');
        Route::get('add/permission' , 'AddPermission')->name('add.permission');
        Route::post('store/permission' , 'StorePermission')->name('store.permission');
        Route::get('/edit/permission/{id}', 'EditPermission')->name('edit.permission');
        Route::post('/update/permission',  'UpdatePermission')->name('update.permission');
        Route::get('/delete/permission/{id}', 'DeletePermission')->name('delete.permission');

        Route::get('/all/roles', 'AllRoles')->name('all.roles');
        Route::get('/add/roles', 'AddRoles')->name('add.roles');
        Route::post('/store/roles', 'StoreRoles')->name('store.roles');
        Route::get('/edit/roles/{id}', 'EditRoles')->name('edit.roles');
        Route::post('/update/roles', 'UpdateRoles')->name('update.roles');
        Route::get('/delete/roles/{id}', 'DeleteRoles')->name('delete.roles');

        Route::get('/add/roles/permission', 'AddRolesPermission')->name('add.roles.permission');
        Route::post('/role/permission/store', 'RolePermissionStore')->name('role.permission.store');
        Route::get('/all/roles/permission', 'AllRolesPermission')->name('all.roles.permission');

        Route::get('/admin/edit/roles/{id}', 'AdminEditRoles')->name('admin.edit.roles');
        Route::post('/admin/roles/update/{id}', 'AdminRolesUpdate')->name('admin.roles.update');
        Route::get('/admin/delete/roles/{id}', 'AdminDeleteRoles')->name('admin.delete.roles');

        Route::get('/all/admin', 'AllAdmin')->name('all.admin');
        Route::get('/add/admin', 'AddAdmin')->name('add.admin');
        Route::post('/store/admin', 'StoreAdmin')->name('store.admin');
        Route::get('/edit/admin/{id}', 'EditAdmin')->name('edit.admin');
        Route::post('/update/admin/{id}', 'UpdateAdmin')->name('update.admin');
        Route::get('/delete/admin/{id}', 'DeleteAdmin')->name('delete.admin');
    });

    Route::controller(BackupController::class)->middleware('can.manage.access')->group(function () {
        Route::get('/backup', 'index')->name('admin.backup');
        Route::post('/backup', 'store')->name('admin.backup.create');
        Route::get('/backup/download/{filename}', 'download')->name('admin.backup.download');
        Route::get('/backup/delete/{filename}', 'destroy')->name('admin.backup.delete');
    });






});

//End Admin  Route









Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
