<?php

use App\Http\Controllers\BillCollectionController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('auth.login'));

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'users' => User::count(),
            'total_projects' => Project::count(),
            'ongoing_projects' => Project::where('status', 1)->count(),
            'running_projects' => Project::where('status', 2)->count(),
            'complete_projects' => Project::where('status', 3)->count(),
            'progress_projects' => Project::where('status', 2)->get(),
            'total_bujet' => Project::sum('project_cost'),
        ]);
    })->middleware('permission:dashboard.view')->name('dashboard');

    // Projects
    Route::middleware('permission:projects.view|projects.view-all|projects.view-assigned')->group(function () {
        Route::get('/all-projects', [ProjectController::class, 'AllProjects'])->middleware('permission:projects.view|projects.view-all')->name('AllProjects');
        Route::get('/ongoing-projects', [ProjectController::class, 'OngoingProjects'])->middleware('permission:projects.view|projects.view-all')->name('OngoingProjects');
        Route::get('/running-projects', [ProjectController::class, 'RunningProjects'])->middleware('permission:projects.view|projects.view-all')->name('RunningProjects');
        Route::get('/progress-projects', [ProjectController::class, 'ProgressProjects'])->middleware('permission:projects.view|projects.view-all')->name('ProgressProjects');
        Route::get('/complete-projects', [ProjectController::class, 'CompleteProjects'])->middleware('permission:projects.view|projects.view-all')->name('CompleteProjects');
        Route::get('/projects', [ProjectController::class, 'Projects'])->middleware('permission:projects.view-assigned|projects.view|projects.view-all')->name('Projects');
        Route::get('/manage-project/{id}', [ProjectController::class, 'ManageProject'])->middleware('permission:projects.view|projects.view-all|projects.view-assigned')->name('ManageProject');
    });
    Route::get('/add-project', [ProjectController::class, 'AddProject'])->middleware('permission:projects.create')->name('AddProject');
    Route::post('/post-project', [ProjectController::class, 'PostProject'])->middleware('permission:projects.create')->name('PostProject');
    Route::get('/edit-project/{id}', [ProjectController::class, 'EditProject'])->middleware('permission:projects.edit')->name('EditProject');
    Route::post('/update-project', [ProjectController::class, 'UpdateProject'])->middleware('permission:projects.edit')->name('UpdateProject');
    Route::get('/pending-project/{id}', [ProjectController::class, 'ProjectPending'])->middleware('permission:projects.change-status')->name('ProjectPending');
    Route::get('/accept-project/{id}', [ProjectController::class, 'AcceptProject'])->middleware('permission:projects.change-status')->name('AcceptProject');
    Route::get('/progress-edit/{id}', [ProjectController::class, 'ProgressEdit'])->middleware('permission:projects.update-progress')->name('ProgressEdit');
    Route::post('/update-progress', [ProjectController::class, 'UpdateProgress'])->middleware('permission:projects.update-progress')->name('UpdateProgress');
    Route::get('/project-complete/{id}', [ProjectController::class, 'ProjectComplete'])->middleware('permission:projects.complete')->name('ProjectComplete');
    Route::get('/trash-projects', [ProjectController::class, 'TrashProjects'])->middleware('permission:projects.trash')->name('TrashProjects');
    Route::get('/trash-project/{id}', [ProjectController::class, 'DeleteProject'])->middleware('permission:projects.trash')->name('DeleteProject');
    Route::get('/restore-project/{id}', [ProjectController::class, 'RestoreProject'])->middleware('permission:projects.restore')->name('RestoreProject');
    Route::get('/delete-project/{id}', [ProjectController::class, 'PermanentDeleteProject'])->middleware('permission:projects.force-delete')->name('PermanentDeleteProject');
    Route::post('/view-project', [ProjectController::class, 'PostProjectExpense'])->middleware('permission:projects.edit')->name('PostProjectExpense');
    Route::get('/project-wise-user-permission', [ProjectController::class, 'ProjectPermission'])->middleware('permission:projects.manage-user-access')->name('ProjectPermission');
    Route::post('/post-project-wise-user-permission', [ProjectController::class, 'PostProjectPermission'])->middleware('permission:projects.manage-user-access')->name('PostProjectPermission');
    Route::get('/delete-project-permission/{id}', [ProjectController::class, 'DeleteProjectPermission'])->middleware('permission:projects.manage-user-access')->name('DeleteProjectPermission');

    // Expense categories
    Route::get('/expenses-category', [ExpensesController::class, 'ExpensesCategory'])->middleware('permission:expense-categories.view')->name('ExpensesCategory');
    Route::post('/post-expense-category', [ExpensesController::class, 'PostExpenseCategory'])->middleware('permission:expense-categories.create')->name('PostExpenseCategory');
    Route::get('/edit-expense-category/{id}', [ExpensesController::class, 'EditExpenseCategory'])->middleware('permission:expense-categories.edit')->name('EditExpenseCategory');
    Route::post('/update-expense-category', [ExpensesController::class, 'UpdateExpenseCategory'])->middleware('permission:expense-categories.edit')->name('UpdateExpenseCategory');
    Route::get('/trash-expenses-category', [ExpensesController::class, 'TrashExpensesCategory'])->middleware('permission:expense-categories.trash')->name('TrashExpensesCategory');
    Route::get('/trash-expense-category/{id}', [ExpensesController::class, 'DeleteExpenseCategory'])->middleware('permission:expense-categories.trash')->name('DeleteExpenseCategory');
    Route::get('/restore-expense-category/{id}', [ExpensesController::class, 'RestoreExpenseCategory'])->middleware('permission:expense-categories.restore')->name('RestoreExpenseCategory');
    Route::get('/delete-expense-category/{id}', [ExpensesController::class, 'PermanentDeleteExpenseyCategory'])->middleware('permission:expense-categories.force-delete')->name('PermanentDeleteExpenseyCategory');

    // Expenses
    Route::get('/all-expenses', [ExpensesController::class, 'AllExpenses'])->middleware('permission:expenses.view')->name('AllExpenses');
    Route::get('/add-expense', [ExpensesController::class, 'AddExpense'])->middleware('permission:expenses.create')->name('AddExpense');
    Route::post('/post-expense', [ExpensesController::class, 'PostExpense'])->middleware('permission:expenses.create')->name('PostExpense');
    Route::get('/edit-expense/{id}', [ExpensesController::class, 'EditExpense'])->middleware('permission:expenses.edit')->name('EditExpense');
    Route::post('/update-expense', [ExpensesController::class, 'UpdateExpense'])->middleware('permission:expenses.edit')->name('UpdateExpense');
    Route::get('/trash-expenses', [ExpensesController::class, 'TrashExpenses'])->middleware('permission:expenses.trash')->name('TrashExpenses');
    Route::get('/view-expense/{id}', [ExpensesController::class, 'ViewExpense'])->middleware('permission:expenses.view')->name('ViewExpense');
    Route::get('/trash-expense/{id}', [ExpensesController::class, 'DeleteExpense'])->middleware('permission:expenses.trash')->name('DeleteExpense');
    Route::get('/restore-expense/{id}', [ExpensesController::class, 'RestoreExpense'])->middleware('permission:expenses.restore')->name('RestoreExpense');
    Route::get('/delete-expense/{id}', [ExpensesController::class, 'PermanentDeleteExpensey'])->middleware('permission:expenses.force-delete')->name('PermanentDeleteExpensey');

    // Bill collections
    Route::get('/all-bill-collections', [BillCollectionController::class, 'AllBillCollections'])->middleware('permission:bill-collections.view')->name('AllBillCollections');
    Route::get('/add-bill-collection', [BillCollectionController::class, 'AddBillCollection'])->middleware('permission:bill-collections.create')->name('AddBillCollection');
    Route::post('/post-bill-collection', [BillCollectionController::class, 'PostBillCollection'])->middleware('permission:bill-collections.create')->name('PostBillCollection');
    Route::get('/edit-bill-collection/{id}', [BillCollectionController::class, 'EditBillCollection'])->middleware('permission:bill-collections.edit')->name('EditBillCollection');
    Route::post('/update-bill-collection', [BillCollectionController::class, 'UpdateBillCollection'])->middleware('permission:bill-collections.edit')->name('UpdateBillCollection');
    Route::post('/update-bill-collection-document', [BillCollectionController::class, 'UpdateBillCollectionDoc'])->middleware('permission:bill-collections.upload-document')->name('UpdateBillCollectionDoc');
    Route::get('/view-bill-collection/{id}', [BillCollectionController::class, 'ViewBillCollection'])->middleware('permission:bill-collections.view')->name('ViewBillCollection');
    Route::get('/trash-bill-collections', [BillCollectionController::class, 'TrashBillCollections'])->middleware('permission:bill-collections.trash')->name('TrashBillCollections');
    Route::get('/trash-bill-collection/{id}', [BillCollectionController::class, 'DeleteBillCollection'])->middleware('permission:bill-collections.trash')->name('DeleteBillCollection');
    Route::get('/delete-bill-collection-document/{id}', [BillCollectionController::class, 'DeleteBillCollectionDoc'])->middleware('permission:bill-collections.delete-document')->name('DeleteBillCollectionDoc');
    Route::get('/restore-bill-collection/{id}', [BillCollectionController::class, 'RestoreBillCollection'])->middleware('permission:bill-collections.restore')->name('RestoreBillCollection');
    Route::get('/delete-bill-collection/{id}', [BillCollectionController::class, 'PermanentDeleteBillCollection'])->middleware('permission:bill-collections.force-delete')->name('PermanentDeleteBillCollection');
    Route::get('/print-bill-collection/{id}', [BillCollectionController::class, 'PrintBillCollection'])->middleware('permission:bill-collections.print')->name('PrintBillCollection');

    // Users
    Route::get('/all-users', [UserController::class, 'AllUsers'])->middleware('permission:users.view')->name('AllUsers');
    Route::get('/add-user', [UserController::class, 'AddUser'])->middleware('permission:users.create')->name('AddUser');
    Route::post('/post-user', [UserController::class, 'PostUser'])->middleware('permission:users.create')->name('PostUser');
    Route::get('/edit-user/{id}', [UserController::class, 'EditUser'])->middleware('permission:users.edit')->name('EditUser');
    Route::post('/update-user', [UserController::class, 'UpdateUser'])->middleware('permission:users.edit')->name('UpdateUser');
    Route::post('/update-password', [UserController::class, 'UpdatePassowrd'])->middleware('permission:users.update-password')->name('UpdatePassowrd');
    Route::get('/trash-users', [UserController::class, 'TrashUsers'])->middleware('permission:users.trash')->name('TrashUsers');
    Route::get('/view-user/{id}', [UserController::class, 'ViewUser'])->middleware('permission:users.view')->name('ViewUser');
    Route::get('/trash-user/{id}', [UserController::class, 'DeleteUser'])->middleware('permission:users.trash')->name('DeleteUser');
    Route::get('/restore-user/{id}', [UserController::class, 'RestoreUser'])->middleware('permission:users.restore')->name('RestoreUser');
    Route::get('/delete-user/{id}', [UserController::class, 'PermanentDeleteUser'])->middleware('permission:users.force-delete')->name('PermanentDeleteUser');

    // Role management: restricted to Administrator role
    Route::middleware('role:Administrator')->group(function () {
        Route::get('/role-manager', [RoleController::class, 'RoleManager'])->name('RoleManager');
        Route::post('/add-role', [RoleController::class, 'AddRole'])->name('AddRole');
        Route::post('/user-role', [RoleController::class, 'UserRole'])->name('UserRole');
        Route::post('/role-permission', [RoleController::class, 'RolePermission'])->name('RolePermission');
        Route::get('/role-permission-edit/{id}', [RoleController::class, 'RolePermissionEdit'])->name('RolePermissionEdit');
        Route::post('/role-permission-update', [RoleController::class, 'RolePermissionUpdate'])->name('RolePermissionUpdate');
        Route::post('/add-permission', [RoleController::class, 'AddPermission'])->name('AddPermission');
        Route::get('/delete-role/{id}', [RoleController::class, 'DeleteRole'])->name('DeleteRole');
        Route::get('/delete-permission/{id}', [RoleController::class, 'DeletePermission'])->name('DeletePermission');
        Route::get('/user-extra-permission/{id}', [RoleController::class, 'UserExtraPermission'])->name('UserExtraPermission');
        Route::post('/user-extra-permission-post', [RoleController::class, 'UserExtraPermissionUpdate'])->name('UserExtraPermissionUpdate');
        Route::get('/user-role-edit/{id}', [RoleController::class, 'UserRoleEdit'])->name('UserRoleEdit');
        Route::post('/user-role-update', [RoleController::class, 'UserRoleUpdate'])->name('UserRoleUpdate');
    });
});

require __DIR__.'/settings.php';
