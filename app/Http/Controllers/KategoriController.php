<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Gate::allows('Anak')) {
            $dataTransaksi = Transaksi::all();
            $data = Kategori::orderBy('jenis', 'asc')->orderBy('kategori', 'asc')->get();
            return view('page.kategori', compact('data', 'dataTransaksi'), [
                'title' => 'kategori',
            ]);
        } return back();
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
        $data = $request->validate([
            'kategori'  => 'required|unique:kategoris',
            'jenis'     => 'required',
        ]);
        Kategori::create($data);
        return redirect('/kategori')->with('kategoriAdd', 'Data Kategori berhasil di buat!');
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
        $data = $request->validate([
            'kategori'   =>  [
                'required',
                Rule::unique('kategoris')->ignore($id, 'id'),
            ],
            'jenis'     => 'required',
        ]);
        Kategori::where('id', $id)->update($data);
        return redirect('/kategori')->with('kategoriEdit', 'Data kategori berhasil di ubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Kategori::where('id', $id)->delete();
        return redirect('/kategori')->with('kategoriDelete', 'Data kategori berhasil di hapus!');
    }
}
