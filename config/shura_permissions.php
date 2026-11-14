<?php

/*
|--------------------------------------------------------------------------
| Permissions of the system (with Persian names)
|--------------------------------------------------------------------------
|
| This is the ONE place where permissions are listed. It is used by:
|   - database/seeders/PermissionsSeeder.php (creates the permissions and gives them to the admin roles)
|   - the permission pages (all / add / edit permission)
|   - the role-permission pages (add / all / edit roles permission)
|
| To add a new page permission: add it here, run
|   php artisan db:seed --class=PermissionsSeeder
| and protect the page's routes with ->middleware('permission:<name>').
|
*/

return [

    // group key => Persian name of the group
    'groups' => [
        'Users' => 'کاربران',
        'KeyPeople' => 'افراد کلیدی',
        'Category' => 'بخش‌ها و حساب‌ها',
        'Income' => 'درآمدها',
        'Undeposited' => 'واریز نشده',
        'Recieve' => 'دریافت فیس و قرض',
        'AccountTransactions' => 'انتقال بین حساب‌ها',
        'Financial' => 'گزارش مالی اعضا',
        'Credits' => 'کریدت‌ها (قرض‌ها)',
        'Aid' => 'کمک‌ها',
        'Expense' => 'مصارف',
        'Reports' => 'گزارشات عمومی',
        'UsersReport' => 'گزارش کاربران',
        'ActivityLog' => 'گزارش فعالیت‌ها',
        'Access' => 'مدیریت دسترسی',
    ],

    // permission name => [group key, Persian name]
    'permissions' => [
        'create.users' => ['Users', 'Create users'],
        'update.users' => ['Users', 'Edit users'],
        'delete.users' => ['Users', 'Delete users'],
        'create.families' => ['Users', 'Add family members'],
        'update.families' => ['Users', 'Edit family members'],
        'delete.families' => ['Users', 'Delete family members'],
        'create.key.people' => ['KeyPeople', 'Add key people'],
        'update.key.people' => ['KeyPeople', 'Edit key people'],
        'delete.key.people' => ['KeyPeople', 'Delete key people'],
        'create.ethnic.branches' => ['Category', 'Add ethnic branches'],
        'update.ethnic.branches' => ['Category', 'Edit ethnic branches'],
        'delete.ethnic.branches' => ['Category', 'Delete ethnic branches'],
        'create.representatives' => ['Category', 'Add representatives'],
        'update.representatives' => ['Category', 'Edit representatives'],
        'delete.representatives' => ['Category', 'Delete representatives'],
        'create.categories' => ['Category', 'Add categories'],
        'update.categories' => ['Category', 'Edit categories'],
        'delete.categories' => ['Category', 'Delete categories'],
        'create.incomes' => ['Income', 'Add incomes'],
        'update.incomes' => ['Income', 'Edit incomes'],
        'delete.incomes' => ['Income', 'Delete incomes'],
        'update.undeposited' => ['Undeposited', 'Manage undeposited income'],
        'create.expenses' => ['Expense', 'Add expenses'],
        'update.expenses' => ['Expense', 'Edit expenses'],
        'delete.expenses' => ['Expense', 'Delete expenses'],
        'create.financial.reports' => ['Financial', 'Add member financial reports'],
        'update.financial.reports' => ['Financial', 'Edit member financial reports'],
        'delete.financial.reports' => ['Financial', 'Delete member financial reports'],
        'create.receive.payments' => ['Recieve', 'Add fee and loan payments'],
        'update.receive.payments' => ['Recieve', 'Edit fee and loan payments'],
        'delete.receive.payments' => ['Recieve', 'Delete fee and loan payments'],
        'review.unpaid.payments' => ['Recieve', 'Review unpaid payments'],
        'create.credits' => ['Credits', 'Add credits'],
        'update.credits' => ['Credits', 'Edit credits'],
        'delete.credits' => ['Credits', 'Delete credits'],
        'create.aids' => ['Aid', 'Add donations'],
        'update.aids' => ['Aid', 'Edit donations'],
        'delete.aids' => ['Aid', 'Delete donations'],
        'create.account.transactions' => ['AccountTransactions', 'Add account transactions'],
        'delete.account.transactions' => ['AccountTransactions', 'Delete account transactions'],
        'all.users' => ['Users', 'صفحه کاربران'],
        'all.key.people' => ['KeyPeople', 'صفحه افراد کلیدی'],
        'all.category' => ['Category', 'صفحه بخش‌ها و حساب‌ها'],
        'all.income' => ['Income', 'صفحه درآمدها'],
        'all.undeposited' => ['Undeposited', 'صفحه واریز نشده‌ها'],
        'all.recieve.payment' => ['Recieve', 'صفحه دریافت فیس و قرض'],
        'all.account.transactions' => ['AccountTransactions', 'صفحه انتقال بین حساب‌ها و دریافت پول'],
        'all.financial.report' => ['Financial', 'صفحه گزارش مالی اعضا'],
        'all.credits' => ['Credits', 'صفحه کریدت‌ها (قرض‌ها)'],
        'all.aid' => ['Aid', 'صفحه کمک‌ها'],
        'all.expense' => ['Expense', 'صفحه مصارف'],
        'all.report' => ['Reports', 'صفحه گزارشات عمومی (روزانه، ماهانه، سالانه)'],
        'all.users.report' => ['UsersReport', 'صفحه گزارش کاربران'],
        'all.activity.logs' => ['ActivityLog', 'صفحه گزارش فعالیت‌ها'],
        'manage.roles' => ['Access', 'مدیریت نقش‌ها و مجوزها'],
    ],

];
