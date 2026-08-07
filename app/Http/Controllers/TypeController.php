<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::get();

        return view('admin.master-data.type.index', compact('types'));
    }

    public function create()
    {
        return view('admin.master-data.type.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:types,name',
            'description' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validation failed. Please correct the errors and try again.');
        }

        Type::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('masterData.type.index')->with('success', 'Type created successfully!');
    }

    public function edit($id)
    {
        $type = Type::find($id);
        return view('admin.master-data.type.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:types,name',
            'description' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validation failed. Please correct the errors and try again.');
        }

        $type = Type::findOrFail($id);

        $type->update([
            'name' => $request->input('name'),
            'description' => $request->input('description')
        ]);

        return redirect()->route('masterData.type.index')->with('success', 'Type updated successfully!');
    }

    public function destroy($id)
    {
        $type = Type::findOrFail($id);

        $type->delete();

        return redirect()->back()->with('success', 'Type delete successfully!');
    }
}
