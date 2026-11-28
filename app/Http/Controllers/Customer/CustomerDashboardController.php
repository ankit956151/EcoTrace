<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        return view('customer.dashboard');
    }

    public function requestsIndex(): View
    {
        return view('customer.requests.index');
    }

    public function requestsCreate(): View
    {
        return view('customer.requests.create');
    }

    public function requestsShow(): View
    {
        return view('customer.requests.show');
    }

    public function requestsTrack(): View
    {
        return view('customer.requests.track');
    }

    public function certificate(): View
    {
        return view('customer.certificate');
    }

    public function history(): View
    {
        return view('customer.history');
    }

    public function notifications(): View
    {
        return view('customer.notifications');
    }

    public function profile(): View
    {
        return view('customer.profile');
    }
}
