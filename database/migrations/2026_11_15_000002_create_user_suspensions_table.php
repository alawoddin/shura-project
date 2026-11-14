<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_suspensions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('suspended_at');
            $table->dateTime('reactivated_at')->nullable();
            $table->string('reason')->default('manual');
            $table->timestamps();
            $table->index(['user_id', 'suspended_at', 'reactivated_at']);
        });

        DB::table('users')->where('role', 'user')->where('status', 'suspended')->get(['id', 'updated_at', 'created_at'])
            ->each(function ($user) {
                DB::table('user_suspensions')->insert([
                    'user_id' => $user->id,
                    'suspended_at' => $user->updated_at ?? $user->created_at ?? now(),
                    'reactivated_at' => null,
                    'reason' => 'loan_overdue',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_suspensions');
    }
};
