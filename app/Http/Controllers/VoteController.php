<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Events\VoteUpdated;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function index()
    {
        $votes = Vote::all();

        return view('welcome', compact('votes'));
    }

    public function vote($id)
{
    $vote = Vote::findOrFail($id);

    $vote->increment('total');

    $votes = Vote::all();

    event(new VoteUpdated($votes));

    return response()->json([
        'success' => true
    ]);
}
}