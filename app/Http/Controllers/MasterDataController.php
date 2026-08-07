<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterDataController extends Controller
{
    public function index() {
        $statuses = Status::all();
        return view('admin.master-data.status.index', compact('statuses'));
    }

    public function create() {
        return view('admin.master-data.status.create');
    }

    public function edit($id) {
        $status = Status::find($id);
        return view('admin.master-data.status.edit', compact('status'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:status,name',
            'description' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput()
                             ->with('error', 'Validation failed. Please correct the errors and try again.');
        }

        Status::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()->back()->with('success', 'Status created successfully!');
    }

    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:status,name',
            'description' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput()
                             ->with('error', 'Validation failed. Please correct the errors and try again.');
        }

        $status = Status::find($id);

        $status->name = $request->input('name');
        $status->description = $request->input('description');

        $status->save();

        return redirect()->back()->with('success', 'Status update successfully!');

    }

    public function destroy($id) {
        $status = Status::find($id);
        
        $status->delete();

        return redirect()->back()->with('success', 'Status delete successfully!');
    }
}