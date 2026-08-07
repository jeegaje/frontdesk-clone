<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Problem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProblemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $problems = Problem::with(['category:id,name'])
            ->orderBy('id')
            ->get();

        // return ($problems);

        return view('admin.master-data.problem.index', compact(['problems']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::select('id', 'name')
            ->orderBy('id')
            ->get();

        return view('admin.master-data.problem.create', compact(['categories']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = [
            'name' => 'required|max:255',
            'description' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
        ];

        $validators = Validator::make($request->all(), $data);

        if ($validators->fails()) {
            return redirect()->back()
                ->withErrors($validators)
                ->withInput()
                ->with('error', 'Validation failed. Please correct the errors and try again.');
        }

        Problem::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
        ]);

        return redirect()->route('problems.index')
            ->with('success', 'Service Problem created successfully.');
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
        $problem = Problem::with(['category'])->findOrFail($id);
        $positions = Problem::select('id', 'name', 'position')
            ->whereHas('category', function ($query) use ($problem) {
                $query->where('id', $problem->category_id);
            })
            ->get();
        $categories = Category::select('id', 'name')
            ->orderBy('id')
            ->get();

        // return $positions;


        return view('admin.master-data.problem.edit', compact(['problem', 'positions', 'categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validators = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'position' => 'nullable'
        ]);

        $problem = Problem::findOrFail($id);

        if ($problem->category_id != $validators['category_id']) {
            unset($validators['position']);
        }

        $problem->update($validators);

        return redirect()->route('problems.index')->with('success', 'Problem updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $problem = Problem::findOrFail($id);

            $problem->delete();

            return redirect()->route('problems.index')->with('success', 'Problem deleted successfully');
        } catch (\Throwable $th) {
            return redirect()->route('problems.index')->with('error', 'Problem not found');
        }
    }
}
