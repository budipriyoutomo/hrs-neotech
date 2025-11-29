<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePelamarRequest;
use App\Models\Pelamar; 

class PublicPelamarController extends Controller
{
    
    public function create()
    {
        //
        return view('pelamar.public.create');
    }
 
    public function store(StorePelamarRequest $request)
    {
         $validated = $request->validated(); 
        $folder = 'pelamar'; // folder virtual di Google Drive
 

        //upload ke idcloudhost

        // Simpan data
        $pelamar = Pelamar::create($validated);

        return response()->json([
            'message' => 'Data Pelamar berhasil disimpan.',
            'data' => $pelamar
        ], 201);
    }
 
}
