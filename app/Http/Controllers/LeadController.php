<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Lead::all();

        $leadsFormatados = $leads->map(function ($lead) {
            return [
                'id' => $lead->id,
                'nome' => $lead->name != null ? $lead->name : '',
                'celular' => $lead->phone,
                'data' => $lead->date->format('Y-m-d'),
                'conversao' => $lead->bought ? 'sim' : 'pendente',
            ];
        });

        return view('leads', ['leads' => $leadsFormatados]);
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
    public function show(Lead $lead)
    {
        var_dump($lead);exit;
        return view('leads', ['lead' => $lead]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lead $lead)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        //
    }
}
