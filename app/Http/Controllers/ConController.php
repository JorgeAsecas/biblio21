<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $total = 5;
        return view('con.index', compact('total'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $total2 = 52;
        return view('con.crear', compact('total2'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
