<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\User;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $users = User::count();
        $total_projects = Project::count();
        $ongoing_projects = Project::where('status', 1)->count();
        $running_projects = Project::where('status', 2)->count();
        $complete_projects = Project::where('status', 3)->count();
        $progress_projects = Project::where('status', 2)->get();
        $total_bujet = Project::sum('project_cost');
        // $total_expenses = Expenses::sum('amount');
        // $total_bill_collection = BillCollection::sum('amount');
        return view('dashboard',[
            'users' => $users,
            'total_projects' => $total_projects,
            'ongoing_projects' => $ongoing_projects,
            'running_projects' => $running_projects,
            'complete_projects' => $complete_projects,
            'progress_projects' => $progress_projects,
            'total_bujet' => $total_bujet,
            // 'total_expenses' => $total_expenses,
            // 'total_bill_collection' => $total_bill_collection,
            // 'total_office_expense' => $total_office_expense,
        ]);
    })->middleware(['auth', 'verified'])->name('dashboard');
});
    Route::get('/all-projects',[ProjectController::class, 'AllProjects'])->name('AllProjects');
    Route::get('/add-project',[ProjectController::class, 'AddProject'])->name('AddProject');
    Route::post('/post-project',[ProjectController::class, 'PostProject'])->name('PostProject');
    Route::get('/edit-project/{id}',[ProjectController::class, 'EditProject'])->name('EditProject');
    Route::post('/update-project',[ProjectController::class, 'UpdateProject'])->name('UpdateProject');
    Route::get('/pending-project/{id}',[ProjectController::class, 'ProjectPending'])->name('ProjectPending');
    Route::get('/ongoing-projects',[ProjectController::class, 'OngoingProjects'])->name('OngoingProjects');
    Route::get('/accept-project/{id}',[ProjectController::class, 'AcceptProject'])->name('AcceptProject');
    Route::get('/running-projects',[ProjectController::class, 'RunningProjects'])->name('RunningProjects');
    Route::get('/progress-projects',[ProjectController::class, 'ProgressProjects'])->name('ProgressProjects');
    Route::get('/progress-edit/{id}',[ProjectController::class, 'ProgressEdit'])->name('ProgressEdit');
    Route::post('/update-progress',[ProjectController::class, 'UpdateProgress'])->name('UpdateProgress');
    Route::get('/project-complete/{id}',[ProjectController::class, 'ProjectComplete'])->name('ProjectComplete');
    Route::get('/complete-projects',[ProjectController::class, 'CompleteProjects'])->name('CompleteProjects');
    Route::get('/trash-projects',[ProjectController::class, 'TrashProjects'])->name('TrashProjects');
    Route::get('/manage-project/{id}',[ProjectController::class, 'ManageProject'])->name('ManageProject');
    Route::post('/view-project',[ProjectController::class, 'PostProjectExpense'])->name('PostProjectExpense');
    Route::get('/trash-project/{id}',[ProjectController::class, 'DeleteProject'])->name('DeleteProject');
    Route::get('/restore-project/{id}',[ProjectController::class, 'RestoreProject'])->name('RestoreProject');
    Route::get('/delete-project/{id}',[ProjectController::class, 'PermanentDeleteProject'])->name('PermanentDeleteProject');
    Route::get('/projects',[ProjectController::class, 'Projects'])->name('Projects');
    Route::get('/project-wise-user-permission', [ProjectController::class, 'ProjectPermission'])->name('ProjectPermission');
    Route::post('/post-project-wise-user-permission', [ProjectController::class, 'PostProjectPermission'])->name('PostProjectPermission');
    Route::get('/delete-project-permission/{id}',[ProjectController::class, 'DeleteProjectPermission'])->name('DeleteProjectPermission');

// Route UserController

    Route::get('/all-users',[UserController::class, 'AllUsers'])->name('AllUsers');
    Route::get('/add-user',[UserController::class, 'AddUser'])->name('AddUser');
    Route::post('/post-user',[UserController::class, 'PostUser'])->name('PostUser');
    Route::get('/edit-user/{id}',[UserController::class, 'EditUser'])->name('EditUser');
    Route::post('/update-user',[UserController::class, 'UpdateUser'])->name('UpdateUser');
    Route::post('/update-password',[UserController::class, 'UpdatePassowrd'])->name('UpdatePassowrd');
    Route::get('/trash-users',[UserController::class, 'TrashUsers'])->middleware(['auth', 'verified'])->name('TrashUsers');
    Route::get('/view-user/{id}',[UserController::class, 'ViewUser'])->name('ViewUser');
    Route::get('/trash-user/{id}',[UserController::class, 'DeleteUser'])->name('DeleteUser');
    Route::get('/restore-user/{id}',[UserController::class, 'RestoreUser'])->name('RestoreUser');
    Route::get('/delete-user/{id}',[UserController::class, 'PermanentDeleteUser'])->name('PermanentDeleteUser');

require __DIR__.'/settings.php';
