<?php

namespace App\Http\Controllers;

use App\Models\BusinessHour;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'services' => Service::active()->ordered()->get(),
            'hours' => BusinessHour::orderByRaw('CASE WHEN day_of_week = 0 THEN 7 ELSE day_of_week END')->get(),
        ]);
    }
}
