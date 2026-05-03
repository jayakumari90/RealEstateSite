<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;

class DashboardController extends Controller
{
    public function index()
    {
        $user       = Auth::user();
        $properties = Property::latest()->take(6)->get();

        return view('dashboard.index', compact('user', 'properties'));
    }
}
