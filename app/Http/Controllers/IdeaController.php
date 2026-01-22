<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ideas = Idea::get();
        return view('ideas.index')->with('ideas1', $ideas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $validated = $request->validate([
            'titulo' => 'required|string|max:100',
            'descripcion' => 'required|string|max:100',

        ]);
        Idea::create([
            'titulo' => $validated['titulo'],
            'user_id' => $request->user()->id,
            'descripcion' => $validated['descripcion'],

        ]);
        session()->flash('message', 'idea creada correctamente');
        return redirect()->route('ideas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        return view('ideas.show')->with('idea', $idea);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        //$idea = Idea::findOrFail($id);
        return view('ideas.create')->with('idea', $idea);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea )

    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:100',
            'descripcion' => 'required|string|max:100',

        ]);

        $idea->update($validated);

        session()->flash('message', 'idea actualizada correctamente');
        return redirect(route('ideas.index'));


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();
        session()->flash('message', 'idea borrada correctamente');
        return redirect()->route('ideas.index');
    }

    public function synLikes(Request $request, Idea $idea)
    {
        $request->user()->ideasLikes()->toggle([$idea->id]);


        $idea->update(['likes' => $idea->userLikes()->count()]);

        return redirect()->route('ideas.show', $idea);
    }
}
