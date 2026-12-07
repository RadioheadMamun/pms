<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectPermission;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class ProjectController extends Controller
{
    public function AllProjects(Request $request) {
        $projects = Project::orderBy('id', 'desc')->get();
        return view('project.all-project', [
            'projects' => $projects,
        ]);
    }

    public function AddProject() {
        return view('project.add-project');
    }

    public function PostProject(Request $request) {
        $request->validate([
            'project_name' =>'required',
        ]);

        $save = new Project();
        $save->tender_id = $request->tender_id;
        $save->reference_no = $request->reference_no;
        $save->project_name = $request->project_name;
        $save->mister = $request->mister;
        $save->start_date = $request->start_date;
        $save->end_date = $request->end_date;
        $save->project_cost = $request->project_cost;
        $save->user = Auth::user()->id;
        $save->save();

        return redirect()->route('AllProjects')->with('AddProject', 'Project Add Successfully');
    }

    public function EditProject($id) {
        $projects = Project::findorfail($id);
        return view('project.edit-project', [
            'projects' => $projects,
        ]);
    }

    public function UpdateProject(Request $request) {
        $update = Project::findorfail($request->id);
        $update->tender_id = $request->tender_id;
        $update->reference_no = $request->reference_no;
        $update->project_name = $request->project_name;
        $update->mister = $request->mister;
        $update->start_date = $request->start_date;
        $update->end_date = $request->end_date;
        $update->project_cost = $request->project_cost;
        $update->update_user = Auth::user()->id;
        $update->save();

        return redirect()->route('AllProjects')->with('UpdateProject', 'Project Update Successfully');
    }

    public function ProjectPending($id) {
        $update = Project::findorfail($id);
        $update->status = 1;
        $update->save();

        return back()->with('PendingProject', 'Project Pending Successfully');
    }

    public function OngoingProjects(Request $request) {
        $projects = Project::where('status', 1)->orderBy('id', 'desc')->get();
        return view('project.ongoing-project', [
            'projects' => $projects,
        ]);
    }

    public function AcceptProject($id) {
        $update = Project::findorfail($id);
        $update->status = 2;
        $update->save();

        return back()->with('AcceptProject', 'Project Accept Successfully');
    }

    public function RunningProjects(Request $request) {
        $projects = Project::where('status', 2)->orderBy('id', 'desc')->get();
        return view('project.running-project', [
            'projects' => $projects,
        ]);
    }

    public function ProgressProjects(Request $request) {
        $projects = Project::where('status', 2)->orderBy('id', 'desc')->get();
        return view('project.progress-project', [
            'projects' => $projects,
        ]);
    }

    public function ProgressEdit($id) {
        $projects = Project::findorfail($id);
        return view('project.progress-edit', [
            'projects' => $projects,
        ]);
    }

    public function UpdateProgress(Request $request) {
        $update = Project::findorfail($request->id);
        $update->project_progress = $request->project_progress;
        $update->save();

        return redirect()->route('ProgressProjects')->with('UpdateProgress', 'Project Update Successfully');
    }

    public function ProjectComplete($id) {
        $update = Project::findorfail($id);
        $update->status = 3;
        $update->save();

        return back()->with('ProjectComplete', 'Project Complete Successfully');
    }

    public function CompleteProjects(Request $request) {
        $projects = Project::where('status', 3)->orderBy('id', 'desc')->get();
        return view('project.complete-project', [
            'projects' => $projects,
        ]);
    }

    public function TrashProjects(Request $request) {
        $projects = Project::onlyTrashed()->orderBy('id', 'desc')->get();
        return view('project.trash-project', [
            'projects' => $projects,
        ]);
    }

    public function ManageProject($id) {
        $project = Project::findorfail($id);
        return view('project.view-project', [
            'project' => $project,
        ]);
    }

    public function DeleteProject($id) {
        $delete = Project::findorfail($id);
        $delete->delete();

        return back()->with('DeleteProject', 'Project Delete Successfully');
    }

    public function RestoreProject($id) {
        $restore = Project::withTrashed()->findorfail($id);
        $restore->restore();

        return back()->with('RestoreProject', 'Project Restore Successfully');
    }

    public function PermanentDeleteProject($id) {
        $delete = Project::withTrashed()->findorfail($id);
        $delete->forceDelete();

        return back()->with('PermanentDeleteProject', 'Project Permanent Delete Successfully');
    }

    public function Projects(Request $request) {
        $projects = ProjectPermission::where('user_id', '=', Auth::user()->id)->orderBy('id', 'desc')->get();
        return view('project.projects', [
            'projects' => $projects,
        ]);
    }

    public function ProjectPermission (Request $request) {
        $projects = Project::all();
        $users = User::all();
        $project_permissions = ProjectPermission::all();
        return view('project.project-permission', [
            'projects' => $projects,
            'users' => $users,
            'project_permissions' => $project_permissions,
        ]);
    }

    public function PostProjectPermission (Request $request) {
        $request->validate([
            'project_id' => ['required'],
            'user_id' => ['required'],
        ]);

        $data = new ProjectPermission();
        $data->project_id = $request->project_id;
        $data->user_id = $request->user_id;
        $data->save();

        return back()->with('success', 'Project Permission Added Successfully');
    }

    public function DeleteProjectPermission ($id) {
        $data = ProjectPermission::find($id);
        $data->forceDelete();
        return back()->with('success', 'Project Permission Deleted Successfully');
    }
}
