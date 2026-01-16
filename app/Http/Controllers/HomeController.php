<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Registration;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today();

        // 1. Data untuk Kartu Statistik
        $total_patients = Patient::count();
        $total_doctors = Doctor::count();
        $total_medicines = Medicine::count();
        $today_registrations = Registration::whereDate('date', $today)->count();

        // 2. Data untuk Tabel Antrian Hari Ini
        $todays_list = Registration::with(['patient', 'doctor'])
                        ->whereDate('date', $today)
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();

        return view('home', compact(
            'total_patients',
            'total_doctors',
            'total_medicines',
            'today_registrations',
            'todays_list'
        ));
    }
}