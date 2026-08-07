<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Exceptions\Exception;
use App\Models\TempImage;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('role')->get();

        return view('admin.manage-user.index', compact([
            'users'
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.manage-user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $tmp_image = TempImage::where('folder', $request->imageUpload)->first();
        $imagePath = $tmp_image ? $tmp_image->folder . '/' . $tmp_image->image : null;

        if ($validate->fails() && $tmp_image) {
            Storage::deleteDirectory('tmp/' . $tmp_image->folder);
            $tmp_image->delete();
            return redirect()->route('manageUser.create')->withErrors($validate)->withInput();
        }

        if ($tmp_image) {

            Storage::copy('tmp/' . $tmp_image->folder . '/' . $tmp_image->image, 'public/images/' . $tmp_image->folder . '/' . $tmp_image->image);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'photo' => $imagePath ? 'storage/images/' . $imagePath : 'storage/images/default.jpg',
            'role_id' => 2
        ]);

        if ($tmp_image) {
            Storage::deleteDirectory('tmp/' . $tmp_image->folder);
            $tmp_image->delete();
        }

        return redirect()->route('manageUser')->with('success', 'User created successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();

        return view('admin.manage-user.edit', compact(['user', 'roles']));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $validate = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'password' => 'nullable|string|min:8',
    //     ]);

    //     $tmp_image = TempImage::where('folder', $request->imageUpload)->first();
    //     $imagePath = $tmp_image ?  $tmp_image->folder . '/' . $tmp_image->image : null;

    //     if ($validate->fails() && $tmp_image) {
    //         Storage::deleteDirectory('tmp/images' . $tmp_image->folder);
    //         $tmp_image->delete();
    //         return redirect()->route('manageUser.create')->withErrors($validate)->withInput();
    //     }

    //     if ($tmp_image) {
    //         Storage::copy('tmp/images' . $tmp_image->folder . '/' . $tmp_image->image, 'public/images/' . $tmp_image->folder . '/' . $tmp_image->image);
    //     }

    //     User::update([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //         'photo' => $imagePath ? 'storage/images/' . $imagePath : 'storage/images/default.jpg',
    //         'role_id' => 2
    //     ]);

    //     if ($tmp_image) {
    //         Storage::deleteDirectory('tmp/images' . $tmp_image->folder);
    //         $tmp_image->delete();
    //     }

    //     return redirect()->route('manageUser')->with('success', 'User created successfully.');
    // }

    public function update(Request $request, string $id)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8',
        ]);

        $user = User::findOrFail($id);


        $tmp_image = $request->imageUpload ? TempImage::where('folder', $request->imageUpload)->first() : null;



        $imagePath = $tmp_image ? 'storage/images/' . $tmp_image->folder . '/' . $tmp_image->image : $user->photo;

        if ($validate->fails() && $tmp_image) {
            Storage::deleteDirectory('tmp/' . $tmp_image->folder);
            $tmp_image->delete();

            return redirect()->route('manageUser.edit', ['id' => $id])->withErrors($validate)->withInput();
        }

        if ($tmp_image) {
            $sourcePath = 'tmp/' . $tmp_image->folder . '/' . $tmp_image->image;
            $destPath = 'public/images/' . $tmp_image->folder . '/' . $tmp_image->image;

            if (Storage::exists($sourcePath)) {
                Storage::makeDirectory('public/images/' . $tmp_image->folder);

                // Use native rename to ensure move reliability
                rename(Storage::path($sourcePath), Storage::path($destPath));
            }
        }



        $roleId = $user->role_id;
        if (auth()->user()->role_id == 1 && $request->has('role_id')) {
            $roleId = $request->role_id;
        }

        $user->update([
            'name' => $request->name,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'photo' => $imagePath ? $imagePath : 'storage/images/default.jpg',
            'role_id' => $roleId
        ]);

        if ($tmp_image) {
            Storage::deleteDirectory('tmp/' . $tmp_image->folder);
            // Image is already moved, so just cleaning up the folder
        }

        return redirect()->route('manageUser')->with('success', 'User updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user) {
            $image = str_replace('storage/images/', '', $user->photo);

            if ($image != 'default.jpg') {
                Storage::delete($image);
            }
            ;

            $user->delete();
        }

        return redirect()->route('manageUser')->with('success', 'User deleted successfully.');
    }

    public function changePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $folder = uniqid('image', true);
            $filename = $image->getClientOriginalName();

            // Store directly to public/images using absolute path logic if needed, 
            // but since this is direct upload we can use Storage facade clean
            // storage/app/public/images/{folder}/{filename}

            $path = $image->storeAs('public/images/' . $folder, $filename);

            if ($path) {
                // Remove old photo if exists
                $oldRelativePath = str_replace('storage/', '', $user->photo);
                if ($oldRelativePath !== 'images/default.jpg' && Storage::disk('public')->exists($oldRelativePath)) {
                    Storage::disk('public')->delete($oldRelativePath);
                    $directory = dirname($oldRelativePath);
                    if ($directory !== 'images') {
                        Storage::disk('public')->deleteDirectory($directory);
                    }
                }

                // Update user
                $user->photo = 'storage/images/' . $folder . '/' . $filename;
                $user->save();

                return redirect()->back()->with('success', 'Profile photo updated successfully');
            }
        }

        return redirect()->back()->with('error', 'Failed to upload photo');
    }

    public function deletePhoto()
    {
        $user = auth()->user();

        // Extract path relative to storage/app/public
        // User photo is stored as 'storage/images/...'
        // We need 'images/...' for the public disk
        $relativePath = str_replace('storage/', '', $user->photo);

        if ($relativePath !== 'images/default.jpg' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);

            // Also try to delete the directory if it's a unique folder
            $directory = dirname($relativePath);
            if ($directory !== 'images') {
                Storage::disk('public')->deleteDirectory($directory);
            }
        }

        $user->photo = 'storage/images/default.jpg';
        $user->save();

        return redirect()->back()->with('success', 'Your photo has been deleted successfully');
    }

    public function changePassword(Request $request)
    {
        $rules = [
            'current_password' => 'required|string|current_password',
            'password' => 'required|string|min:8|confirmed',
        ];

        $messages = [
            'current_password.required' => 'Current password must be filled',
            'current_password.string' => 'Current password must be alphabetical characters',
            'current_password.current_password' => 'Provided current password not match with your current password',
            'password.required' => 'New password must be filled',
            'password.string' => 'New password must be alphabetical characters',
            'password.min' => 'New password must be at least 8 characters',
            'password.confirmed' => 'Confirmation password not match with new password'
        ];

        if (Hash::check($request->password, auth()->user()->password)) {
            return redirect()->back()->withErrors(['password' => 'New password must be different from the old password'])->with('warning', 'New password must be different from the old password');
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->with('warning', $validator->errors()->first());
        }

        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('password-changed', 'Your password has been changed successfully');
    }

    // filepond

    public function tempImageStore(Request $request)
    {
        if ($request->hasFile('imageUpload')) {
            $image = $request->file('imageUpload');
            $file_name = $image->getClientOriginalName();
            $folder = uniqid('image', true);
            $image->storeAs('tmp/' . $folder, $file_name);

            TempImage::create([
                'folder' => $folder,
                'image' => $file_name
            ]);

            return $folder;
        }
        return '';
    }

    public function tempDestroy()
    {
        $tmp_image = TempImage::where('folder', request()->getContent())->first();

        if ($tmp_image) {
            Storage::deleteDirectory('tmp/images' . $tmp_image->folder);
            $tmp_image->delete();
            return response('');
        }
    }
}
