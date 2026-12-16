<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class AdminListingController extends Controller
{
    /**
     * Lista todas las publicaciones del sitio para el panel de administración.
     */
    public function index()
    {
        $listings = Listing::with(['category', 'user'])->latest()->get();

        return view('admin.listings.index', compact('listings'));
    }
}