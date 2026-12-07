<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectPermission;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UserController extends Controller
{

    public function AllUsers (Request $request) {
        $users = User::all();
        return view('users.all-users', [
            'users' => $users,
        ]);
    }

    public function AddUser () {
        return view('users.add-user');
    }

    public function PostUser (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $img_name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
            $image = $manager->read($image);
            $image->save(public_path('upload/users/' . $img_name));

            $user = new User();
            $user->name = $request->name;
            $user->post = $request->post;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->password_confirmation = $request->password_confirmation;
            $user->image = $img_name;
            $user->save();
        } else {
            $user = new User();
            $user->name = $request->name;
            $user->post = $request->post;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->password_confirmation = $request->password_confirmation;
            $user->save();
        }

        return redirect()->route('AllUsers')->with('success', 'User Added Successfully');
    }

    public function EditUser ($id) {
        $user = User::findorfail($id);
        return view('users.edit-user', [
            'user' => $user,
        ]);
    }

    public function UpdateUser (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['max:11'],
        ]);

        $update = User::find($request->id);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $img_name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
            $image = $manager->read($image);
            $image->save(public_path('upload/users/' . $img_name));

            $update->name = $request->name;
            $update->post = $request->post;
            $update->phone = $request->phone;
            $update->image = $img_name;
            $update->save();

        } elseif($request->hasFile('image')) {
            $image = $request->file('image');
            $old_img = public_path('upload/users/'.$update->image);
            if (file_exists($old_img)) {
                unlink($old_img);
            }
            $manager = new ImageManager(new Driver());
            $img_name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
            $image = $manager->read($image);
            $image->save(public_path('upload/users/' . $img_name));

            $update->name = $request->name;
            $update->post = $request->post;
            $update->phone = $request->phone;
            $update->image = $img_name;
            $update->save();
        } else {
            $update->name = $request->name;
            $update->post = $request->post;
            $update->phone = $request->phone;
            $update->save();
        }

        return redirect()->route('AllUsers')->with('success', 'User Updated Successfully');
    }

    public function UpdatePassowrd (Request $request) {
        $request->validate([
            'password' => ['confirmed', Rules\Password::defaults()]
        ]);

        $update = User::find($request->id);
        $update->password = Hash::make($request->password);
        $update->password_confirmation = $request->password_confirmation;
        $update->save();

        return back()->with('success', 'Password Updated Successfully');
    }

    public function TrashUsers (Request $request) {
        $users = User::onlyTrashed()->get();
        return view('users.trash-users', [
            'users' => $users,
        ]);
    }

    public function ViewUser ($id) {}

    public function DeleteUser ($id) {
        $user = User::find($id);
        $user->delete();
        return back()->with('UserDelete', 'User Trashed Successfully');
    }

    public function RestoreUser ($id) {
        $user = User::withTrashed()->find($id);
        $user->restore();
        return back()->with('UserRestore', 'User Restored Successfully');
    }

    public function PermanentDeleteUser ($id) {
        $user = User::withTrashed()->find($id);
        $user->forceDelete();
        return back()->with('UserPermanentDelete', 'User Permanently Deleted Successfully');
    }
}
