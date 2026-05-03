<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function index(Request $req)
    {
        $query = Property::query();

        if($req->type){
            $query->where('type', $req->type);
        }

        $properties = $query->get();

        return view('home', compact('properties'));
    }
}