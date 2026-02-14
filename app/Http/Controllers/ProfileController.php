<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'nama'  => 'Aditya Mukti Firmansyah',
            'profile' => 'img/poto.png',
            'alamat' => 'Dk Jerukrejo, Rt2 Rw7, Banyumanis, Donorojo, Jepara, Jawa Tengah',
            'asal_sekolah' => 'SMK Wikrama 1 Jepara',
            'bio' => 'saya adit saya siswa SMK Wikrama 1 Jepara, kelas XI PPLG 2, hobi saya ngoding dan ngegame'
        ];

        return view('profile', compact('data'));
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
