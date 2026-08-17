<?php

namespace App\Http\Controllers;

use App\Models\Shorter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;

class ShorterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("app");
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
        // dd($request->all());
        $request->validate([
            "originalLink" => "required|url"
        ],[
            "originalLink.required" => "input wajib diisi terlebih dahulu",
            "originalLink.url" => "url tidak valid"
        ]
        );
        $shortlinkGenerator = "ringkesin.test/" . Str::random(5);
        Shorter::create([
            "original-link" => $request->originalLink,
            "short-link" => $shortlinkGenerator
        ]);
        return redirect()->route("app")->with("shortLink", $data["short-link"]);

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
