<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Yajra\DataTables\Facades\DataTables;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('user.feedback');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try{
            DB::beginTransaction();

            // Validasi input
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'description' => 'nullable|string|max:1000',
            ]);
    
            // Buat feedback baru
            $feedback = Feedback::create([
                'rating' => $request->rating,
                'description' => $request->description,
            ]);

            DB::commit();
    
            // Kembalikan response sukses
            return response()->json([
                'message' => 'Feedback created successfully!',
                'data' => $feedback
            ], Response::HTTP_CREATED);

        } catch (HttpException $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());

        } catch (HttpException $e) {
            DB::rollback();

            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => 500,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);

        }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Feedback $feedback)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feedback $feedback)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Feedback $feedback)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Feedback $feedback)
    {
        //
    }

    public function getAll(Request $request)
    {
        $filter_date = $request->input('date');
        $filter_rate = $request->input('rate');


        $feedbacks = new Feedback;

        if ($filter_date) {
            $date_arr = explode(' to ', $filter_date);
            if(count($date_arr) > 1) {
                $feedbacks = $feedbacks->filterDate($date_arr);
            } else {
                $feedbacks = $feedbacks->whereDate('created_at', $date_arr[0]);
            }
        }

        if ($filter_rate) {
            $feedbacks = $feedbacks->where('rating', $filter_rate);
        }

        $feedbacks = $feedbacks->get();

        return DataTables::of($feedbacks)->make(true);
    }
}
