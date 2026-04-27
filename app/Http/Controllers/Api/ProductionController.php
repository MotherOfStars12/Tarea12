<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Production;

class ProductionController extends Controller
{
    public function store(Request $request) {
        $production = Production::create($request->all());
        return response()->json($production, 201);
    }
    
    public function index() {
        return response()->json(Production::all(), 200);
    }
}
