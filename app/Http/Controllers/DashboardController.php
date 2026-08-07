<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Problem;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Faker;

class DashboardController extends Controller
{
    public function index()
    {
        $faker = Faker\Factory::create();
        $filter = request('f');

        try {
            if ($filter) {
                $startDate = new Carbon(Str::replace('_', ' ', $filter));
                $endDate = new Carbon('today');
            } else {
                $startDate = new Carbon('7 days ago');
                $endDate = new Carbon('today');
            }
        } catch (\Exception $e) {
            $startDate = new Carbon('7 days ago');
            $endDate = new Carbon('today');
        }

        if ($startDate->lt(new Carbon('100 days ago'))) {
            $startDate = new Carbon('3 months ago');
            $endDate = new Carbon('today');
        }

        $totalSoftware = Service::filterCategory(Service::CATEGORY_SOFTWARE)
            ->filterStatus(Service::STATUS_PROCESSED)
            ->filterDate([$startDate, $endDate])
            ->count();
        $totalHardware = Service::filterCategory(Service::CATEGORY_HARDWARE)
            ->filterStatus(Service::STATUS_PROCESSED)
            ->filterDate([$startDate, $endDate])
            ->count();
        $totalProcessed = Service::filterStatus(Service::STATUS_PROCESSED)
            ->filterDate([$startDate, $endDate])
            ->count();
        $totalPending = Service::filterStatus(Service::STATUS_PENDING)
            ->filterDate([$startDate, $endDate])
            ->count();
        $totalDone = Service::filterStatus(Service::STATUS_DONE)
            ->filterDate([$startDate, $endDate])
            ->count();
        $totalCancelled = Service::filterStatus(Service::STATUS_CANCELLED)
            ->filterDate([$startDate, $endDate])
            ->count();

        $dateVisit = [];
        $totalVisit = [];
        $dateRange = CarbonPeriod::create($startDate, $endDate->endOfDay());

        if ($dateRange->count() < 15) {
            $dateFormat = 'd F Y';
        } else if ($dateRange->count() >= 15 && $dateRange->count() <= 30) {
            $dateFormat = 'd M y';
        } else {
            $dateFormat = 'd/m/y';
        }

        foreach ($dateRange as $period) {
            $visitor = Service::select('date', DB::raw('COUNT(*) AS total'))
                ->filterStatus([Service::STATUS_PROCESSED, Service::STATUS_PENDING, Service::STATUS_DONE, Service::STATUS_CANCELLED])
                ->filterDate($period)
                ->groupBy('date')
                ->first();

            array_push($dateVisit, $period->format($dateFormat));
            array_push($totalVisit, $visitor?->total ?? 0);
        }

        $chartVisitors = [
            'label' => $dateVisit,
            'series' => $totalVisit
        ];

        $typeService = [];
        $totalService = [];
        $colorService = [];
        $services = Service::with(['problem'])
            ->select('problem_id', DB::raw('COUNT(*) AS total'))
            ->filterStatus([Service::STATUS_PROCESSED, Service::STATUS_DONE])
            ->filterDate([$startDate, $endDate])
            ->groupBy('problem_id')
            ->get();

        foreach ($services as $service) {
            array_push($typeService, $service->problem->name);
            array_push($totalService, $service->total);
            array_push($colorService, $faker->hexColor());
        }

        $chartServices = [
            'label' => $typeService,
            'series' => $totalService,
            'color' => $colorService
        ];

        $personelPerformance = [];
        $totalPerformance = [];
        $colorPerformance = [];
        $performances = Service::with('operator')
            ->select('operator_id', DB::raw('COUNT(*) AS total'))
            ->filterStatus([Service::STATUS_PROCESSED, Service::STATUS_DONE])
            ->filterDate([$startDate, $endDate])
            ->groupBy('operator_id')
            ->get();

        foreach ($performances as $performance) {
            if (!$performance->operator) {
                continue;
            } else {
                $isMe = ($performance->operator->id === auth()->user()->id);

                array_push($personelPerformance, $performance->operator->name . ($isMe ? ' (Me)' : ''));
                array_push($totalPerformance, $performance->total);
                array_push($colorPerformance, $faker->hexColor());
            }
        }

        $chartPerformance = [
            'label' => $personelPerformance,
            'series' => $totalPerformance,
            'color' => $colorPerformance
        ];

        $ratings = [5, 4, 3, 2, 1];

        $feedbacks = Feedback::select('rating', DB::raw('count(*) as total'))
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get()
            ->keyBy('rating');

        $chartFeedbacks = [];

        foreach ($ratings as $rating) {
            $total = isset($feedbacks[$rating]) ? $feedbacks[$rating]->total : 0;
            array_push($chartFeedbacks, [
                'x' => 'Rating ' . $rating,
                'y' => $total
            ]);
        }

        return view('user.dashboard', compact([
            'totalSoftware',
            'totalHardware',
            'totalProcessed',
            'totalPending',
            'totalDone',
            'totalCancelled',
            'chartVisitors',
            'chartServices',
            'chartPerformance',
            'chartFeedbacks'
        ]));
    }
}
