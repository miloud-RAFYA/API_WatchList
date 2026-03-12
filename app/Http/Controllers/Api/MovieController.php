<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use App\Http\Requests\Movie\StoreMoviesRequest;
use App\Http\Requests\Movie\UpdateMoviesRequest;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::latest()->get();
        return response()->json([
            'status' => 'succes',
            'message' => ' Lister tous les films',
            'data' => $movies,
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMoviesRequest $request)
    {
        $userId = Auth::user()->id;
        $movie = Movie::create([
            'user_id' => $userId,
            'title' => $request->title,
            'description' => $request->description,
            'release_year' => $request->release_year,
            'runtime' => $request->runtime,
            'is_watched' => $request->is_watched,
        ]);
        return response()->json([
            'status' => 'succes',
            'message' => 'create avec succes',
            'data' => $movie,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        $movie = Movie::find($movie->id);
        return response()->json([
            'status' => 'succes',
            'data' => $movie,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMoviesRequest $request, Movie $movie)
    {
        $editMovie = $movie->update([
            'title' => $request->title,
            'description' => $request->description,
            'release_year' => $request->release_year,
            'runtime' => $request->runtime,
            'is_watched' => $request->is_watched,
        ]);
        return response()->json([
            'status' => 'succes',
            'message' => 'update avec succes',
            'data' => $editMovie,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        $this->authorize('delete', $movie);
        $movie->delete();
        return response()->json([
            'message' => 'supprimer avec succes',
        ]);
    }
}
