<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use App\Models\MovieListe;
use Illuminate\Http\Request;
use App\Http\Requests\ListMovie\StoreListMovieRequest;
use App\Http\Requests\ListMovie\UpdateMovieListRequest;
use Illuminate\Support\Facades\Auth;

class MovieListeController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movieLists = MovieListe::latest()->get();
        return response()->json([
            'status' => 'SUCCES',
            'meassage' => 'les listes des films',
            'data' => $movieLists,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreListMovieRequest $request)
    {
        $MovieListe = MovieListe::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => Auth::user()->id,
        ]);
        return response()->json([
            'status' => 'succes',
            'message' => 'lists cree avec succes',
            'data' => $MovieListe,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(MovieListe $movieListe)
    {
        return response()->json([
            'staitus' => 'succes',
            'data' => $movieListe,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMovieListRequest $request, MovieListe $movieListe)
    {
        $list = $movieListe->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return response()->json([
            'status' => 'succes',
            'message' => 'liste movies edit avec succes',
            'data' => $list,
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MovieListe $movieListe)
    {
        $this->authorize('delete', $movieListe);
        $movieListe->delte();
        return response()->json([
            'stutus' => 'succes',
            'message' => 'lisets movies supprimer avec succes',
        ], 200);
    }
    public function addMovies(Request $request,  $id)
    {
        $movieListe = MovieListe::find($id);
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
        ]);
        if (!$movieListe->id) {
            return response()->json([
                'message' => 'liste non trouve',
            ], 404);
        }
        // $this->authorize('update', $movieListe);
        $movieListe->movies()->syncWithoutDetaching([$request->movie_id]);
        return response()->json([
            'status' => 'succes',
            'message' => 'Film ajouter a la liste avec succes',
            'data' => $movieListe->load('movies'),
        ]);
    }
}
