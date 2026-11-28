<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function index(): View
    {
        return view('seller.dashboard');
    }

    public function requestsIndex(): View
    {
        return view('seller.requests.index');
    }

    public function requestsShow(): View
    {
        return view('seller.requests.show');
    }

    public function schedule(): View
    {
        return view('seller.schedule');
    }

    public function history(): View
    {
        return view('seller.history');
    }

    public function documents(): View
    {
        return view('seller.documents');
    }

    public function notifications(): View
    {
        return view('seller.notifications');
    }

    public function profile(): View
    {
        return view('seller.profile');
    }
}
