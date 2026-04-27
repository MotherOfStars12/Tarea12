<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Http\Resources\CharacterResource;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
    
        return CharacterResource::collection(Character::with('productions')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image_url' => 'required',
            'description' => 'required',
            'production_ids' => 'array' 
        ]);

        $character = Character::create($request->all());

        if ($request->has('production_ids')) {
            $character->productions()->attach($request->production_ids);
        }

        return new CharacterResource($character);
    }
}