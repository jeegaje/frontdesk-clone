<?php

namespace App\Http\Controllers;

use App\Events\ServiceStatusChanged;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Problem;
use App\Models\QueueLog;
use App\Models\Service;
use App\Models\Type;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class FormController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        $categories = Category::with('problems')->orderBy('name', 'desc')->get();

        $types = Type::get();

        $service_session_done = Service::where('session_id', Session::get('token_session'))
            ->whereIn('status_id', [5, 4])
            ->first();

        if ($service_session_done) {
            Session::forget('token_session');
        }

        $service = Service::whereDate('date', $today)
            ->where('session_id', Session::get('token_session'))
            ->active()
            ->first();

        if ($service && ($service->status_id == 1)) {
            $inProgress = Service::whereDate('date', $today)
                ->processed(true)->max('token') ?? '-';
            $remaining = Service::whereDate('date', $today)->where('TOKEN', '<', $service->token)
                ->active(true)->count();
        } else {
            $inProgress = null;
            $remaining = null;
        }

        return view('guest.form', compact('categories', 'service', 'inProgress', 'remaining', 'types'));
    }

    public function store(Request $request)
    {

        $activeService = Service::where('session_id', Session::get('token_session'))
            ->active()
            ->first();

        if ($activeService) {
            return redirect()->back()->with('info', 'Oops! You still have an active ticket (queue)');
        }

        $rules = [
            'full_name' => 'required|string|min:3',
            // 'email' => 'required|string|email:rfc',
            // 'is_employee' => 'required|integer',
            'employee_number' => 'nullable|required_if:type_id,1|required_with:unit|numeric|digits:6',
            'unit' => 'nullable|required_if:type_id,1|required_with:employee_number|string',
            'type_id' => 'required|integer|exists:types,id',
            'problem_id' => 'required|integer|exists:problems,id',
            'ticket_number' => 'nullable',
            'description' => 'nullable|string|min:10|' . Rule::requiredIf(in_array($request->problem_id, [5, 9]))
        ];

        $messages = [
            'full_name.required' => 'Full Name must be filled',
            'full_name.string' => 'Full Name must be alphabetical characters',
            'full_name.min' => 'Full Name must be at least 5 characters',
            // 'email.required' => 'Email must be filled',
            // 'email.string' => 'Email must be alphabetical characters',
            // 'email.email' => 'Email must be a valid email',
            // 'is_employee.required' => 'Employee Status must be selected',
            'employee_number.required_if' => 'Employee Number must be filled due the selected Status is GMF Employee',
            'employee_number.required_with' => 'Employee Number must be filled in together with the Unit',
            'employee_number.numeric' => 'Employee Number must be numerical characters',
            'employee_number.digits' => 'Employee Number must consist of 6 digit numbers',
            'unit.required_if' => 'Unit must be filled due the selected Status is GMF Employee',
            'unit.required_with' => 'Unit must be filled in together with the Employee Number',
            'unit.string' => 'Unit must be alphabetical characters',
            'unit.min' => 'Unit must be at least 3 characters',
            'type_id.required' => 'Employee Status must be selected',
            'type_id.integer' => 'The selected Employee Status is invalid',
            'type_id.exists' => 'The selected Employee Status is not in the list',
            'problem_id.required' => 'Problem must be selected',
            'problem_id.integer' => 'The selected Problem is invalid',
            'problem_id.exists' => 'The selected Problem is not in the list',
            'description.required' => 'Description must be filled if the selected Problem is \'Other\'',
            'description.string' => 'Description must be alphabetical characters',
            'description.min' => 'Description must be at least 10 characters'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('warning', 'Validation failed, check out the error message on each field');
        }

        try {
            DB::beginTransaction();

            $today = Carbon::today()->format('Y-m-d');
            $lastToken = Service::whereDate('date', $today)
                ->lockForUpdate()
                ->max('token');

            $service = new Service;
            $service->session_id = Str::uuid();
            $service->token = ($lastToken ?? 0) + 1;
            $service->full_name = $request->full_name;
            // $service->email = $request->email;
            $service->type_id = $request->type_id;
            $service->employee_number = $request->employee_number ?? null;
            $service->unit = $request->unit ?? null;
            $service->problem_id = $request->problem_id;
            $service->ticket_number = $request->ticket_number ?? null;
            $service->description = $request->description ?? null;
            $service->status_id = 1;
            $service->date = $today;
            $service->save();

            QueueLog::createLog($service, auth()->user());

            DB::commit();
            Session::put('token_session', $service->session_id);

            // return $service_with_status_problem;

            ServiceStatusChanged::dispatch($service);
            
            if ($request->wantsJson()) {
                session()->flash('success', 'Your request has been sent, check out your ticket');
                return response()->json([
                    'success' => true,
                    'redirect_url' => route('form')
                ]);
            }

            return redirect()->route('form')->with('success', 'Your request has been sent, check out your ticket');
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error occured while processing request'
                ], 500);
            }

            return redirect()->back()->with('error', 'Error occured while processing request');
        }
    }

    public function userCancelToken($id)
    {
        try {
            DB::beginTransaction();
            $service = Service::find($id);

            if (!$service) {
                return redirect()->back()->with('warning', 'Something\'s wrong, unable to process your request');
            }

            $service->status_id = 4;
            $service->save();

            QueueLog::createLog($service);

            ServiceStatusChanged::dispatch($service);

            Session::forget('token_session');

            DB::commit();

            return redirect()->route('form')->with('success', 'Your queue has been cancelled, have a nice day!');
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->with('warning', 'Something\'s wrong, unable to process your request');
        }
    }

    public function userWaitingToken(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $today = Carbon::today()->format('Y-m-d');

            $service = Service::find($id);
            $service_max_token = Service::whereDate('date', $today)->max('token');

            if (!$service) {
                abort(404, 'Service not found.');
            }

            // Update status
            $service->status_id = 1;
            $service->token = $service_max_token + 1;
            $service->operator_id = null;
            $service->save();

            QueueLog::createLog($service);

            ServiceStatusChanged::dispatch($service->only(['id', 'status_id']));

            DB::commit();

            return redirect()->route('form')->with('success', 'Your queue has been re-take');
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->with('warning', 'Something\'s wrong, unable to process your request');
        }
    }

    public function getJiraTicketsWithEmail(Request $request)
    {
        $email = env('JIRA_EMAIL');
        $token = env('JIRA_TOKEN');
        $baseUrl = env('JIRA_URL');
        $userEmail = $request->input('email');

        $jql = "project=GIT AND reporter=\"{$userEmail}\"";

        $url = $baseUrl . "/rest/api/3/search";

        $response = Http::withBasicAuth($email, $token)
            ->get($url, [
                'jql' => $jql,
                'fields' => "key",
                // 'maxResults' => 1
            ]);

        return response()->json($response->json());
    }
}
