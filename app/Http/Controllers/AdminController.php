<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Listing;
use App\Models\TradeOffer;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Dashboard - Panel de administración: totales del sitio y lo último que se registró.
     */
    public function index(): View
    {
        return view('admin.index', [
            'usersCount' => User::count(),
            'blockedUsersCount' => User::where('is_blocked', true)->count(),
            'listingsCount' => Listing::count(),
            'activeListingsCount' => Listing::where('status', 'active')->count(),
            'openAuctionsCount' => Auction::where('status', 'open')->count(),
            'pendingOffersCount' => TradeOffer::where('status', 'pending')->count(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestListings' => Listing::with('user')->latest()->take(5)->get(),
        ]);
    }
}