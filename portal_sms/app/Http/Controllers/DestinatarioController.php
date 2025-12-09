<?php

namespace App\Http\Controllers;

use App\Imports\DestinatariosImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class DestinatarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
         $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ]);
        // dd($request->file('file'));
        Excel::import(new DestinatariosImport, $request->file('file'));
        return back()->with('success', 'Importação concluída!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
