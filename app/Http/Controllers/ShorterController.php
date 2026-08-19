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
        // 1. Cek dan Modifikasi URL jika tidak ada scheme (http:// atau https://)
        $url = $request->originalLink;
        if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
            $url = "https://" . $url;
            // Timpa nilai request lama dengan yang baru
            $request->merge(['originalLink' => $url]);
        }

        // 2. Validasi (sekarang tidak akan error jika user awalnya lupa mengetik https://)
        $request->validate([
            "originalLink" => "required|url"
        ],[
            "originalLink.required" => "input wajib diisi terlebih dahulu",
            "originalLink.url" => "url tidak valid"
        ]);

        // 3. Simpan ke database
        $shortlinkGenerator = Str::random(5);
        Shorter::create([
            "original_link" => $request->originalLink,
            "short_link" => $shortlinkGenerator,
            "expire_time" => now()->addMonth()
        ]);
        
        // 4. Return JSON
        return response()->json([
            "short_link" => $shortlinkGenerator,
            "original_link" => $request->originalLink, 
        ]);
    }

    public function redirect(Shorter $short)
    {
        return redirect($short->original_link);
    }
}
