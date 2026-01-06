<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gifts = DB::table('gifts')
        ->join('users', 'gifts.user_id', '=', 'users.id')
        ->select('gifts.*', 'users.name as user_name')
        ->get(); 
        return view('gifts.index', compact('gifts')); //envia para a view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show($id)
    {
        $gift = DB::table('gifts')
        ->where('gifts.id', $id)
        ->join('users', 'gifts.user_id', '=', 'users.id')
        ->select('gifts.*', 'users.name as user_name')
        ->first();

        return view('gifts.show', compact('gift'));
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
    public function destroy($id)
    {
        DB::table('gifts')
        ->where('id', $id)
        ->delete();
        
        return redirect()->route('gifts.index'); // Volta para a lista
    }
}
