<?php

namespace App\Http\Controllers;

use App\Events\ServiceStatusChanged;
use App\Models\Service;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index()
    {
        return view('user.queue');
    }
}
