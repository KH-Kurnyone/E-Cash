<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        // Ambil Data Transaksi dan Kategori
        $dataTransaksi = Transaksi::orderBy('tanggal', 'desc')->latest();
        $dataKategori = Kategori::orderBy('jenis', 'asc')->orderBy('kategori', 'asc')->get();

        // Request Inputan Blade
        $filterJenis = $request->input('filterJenis');
        $filterTanggal = $request->input('filterTanggal');
        $judulRiwayatTransaksi = 'Riwayat Transaksi';
        $judulSaldo = 'Saldo Saat Ini';

        // Pencarian
        if (request('cari')) {
            $dataTransaksi->where('keterangan', 'like', '%' . request('cari') . '%');
        }

        // Filter Jenis
        if ($filterJenis == 'Penerimaan') {
            $dataTransaksi = $dataTransaksi->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Penerimaan');
            });
            $judulRiwayatTransaksi = 'Riwayat Transaksi Penerimaan';
            $judulSaldo = 'Saldo Saat Penerimaan';
        } elseif ($filterJenis == 'Pengeluaran') {
            $dataTransaksi = $dataTransaksi->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Pengeluaran');
            });
            $judulRiwayatTransaksi = 'Riwayat Transaksi Pengeluaran';
            $judulSaldo = 'Saldo Saat Pengeluaran';
        }

        // Filter Tanggal
        if ($filterTanggal) {
            switch ($filterTanggal) {
                case 'today':
                    $dataTransaksi = $dataTransaksi->where('tanggal', \Carbon\Carbon::today()->toDateString());
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Hari Ini';
                    $judulSaldo = 'Saldo Hari Ini';
                    break;
                case 'week':
                    $dataTransaksi = $dataTransaksi->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->endOfWeek()->toDateString()
                    ]);
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Minggu Ini';
                    $judulSaldo = 'Saldo Minggu Ini';
                    break;
                case 'month':
                    $dataTransaksi = $dataTransaksi->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->endOfMonth()->toDateString()
                    ]);
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Bulan Ini';
                    $judulSaldo = 'Saldo Bulan Ini';
                    break;
                case 'yesterday':
                    $dataTransaksi = $dataTransaksi->where('tanggal', \Carbon\Carbon::yesterday()->toDateString());
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Kemarin';
                    $judulSaldo = 'Saldo Kemarin';
                    break;
                case 'last_week':
                    $dataTransaksi = $dataTransaksi->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subWeek()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->subWeek()->endOfWeek()->toDateString()
                    ]);
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Minggu Lalu';
                    $judulSaldo = 'Saldo Minggu Lalu';
                    break;
                case 'last_month':
                    $dataTransaksi = $dataTransaksi->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subMonth()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->subMonth()->endOfMonth()->toDateString()
                    ]);
                    $judulRiwayatTransaksi = 'Riwayat Transaksi Bulan Lalu';
                    $judulSaldo = 'Saldo Bulan Lalu';
                    break;
            }
        }
        $dataTransaksi = $dataTransaksi->paginate(20);

        // Hitung Total Penerimaan dan Pengeluaran
        $totalPenerimaanQuery = Transaksi::whereHas('kategori', function ($query) {
            $query->where('jenis', 'Penerimaan');
        });
        $totalPengeluaranQuery = Transaksi::whereHas('kategori', function ($query) {
            $query->where('jenis', 'Pengeluaran');
        });
        // $totalSaatIni = $totalPenerimaanQuery->sum('nominal') - $totalPengeluaranQuery->sum('nominal');

        // Penyesuaian Hitung Total Penerimaan dan Pengeluaran Setelah di Filter Pencarian
        if (request('cari')) {
            $cari = request('cari');

            // Query untuk penerimaan
            $totalPenerimaanQuery = $totalPenerimaanQuery
                ->where('keterangan', 'like', '%' . $cari . '%')
                ->orWhereHas('kategori', function ($query) use ($cari) {
                    $query->where('kategori', 'like', '%' . $cari . '%');
                });

            // Query untuk pengeluaran
            $totalPengeluaranQuery = $totalPengeluaranQuery
                ->where('keterangan', 'like', '%' . $cari . '%')
                ->orWhereHas('kategori', function ($query) use ($cari) {
                    $query->where('kategori', 'like', '%' . $cari . '%');
                });
        }

        // Penyesuaian Hitung Total Penerimaan dan Pengeluaran Setelah di Filter Jenis
        if ($filterJenis == 'Penerimaan') {
            $totalPenerimaanQuery = $totalPenerimaanQuery->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Penerimaan');
            });
            $totalPengeluaranQuery = $totalPengeluaranQuery->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Penerimaan');
            });
        } elseif ($filterJenis == 'Pengeluaran') {
            $totalPenerimaanQuery = $totalPenerimaanQuery->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Pengeluaran');
            });
            $totalPengeluaranQuery = $totalPengeluaranQuery->whereHas('kategori', function ($query) {
                $query->where('jenis', 'Pengeluaran');
            });
        }

        // Penyesuaian Hitung Total Penerimaan dan Pengeluaran Setelah di Filter Tanggal
        if ($filterTanggal) {
            switch ($filterTanggal) {
                case 'today':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->where('tanggal', \Carbon\Carbon::today()->toDateString());
                    $totalPengeluaranQuery = $totalPengeluaranQuery->where('tanggal', \Carbon\Carbon::today()->toDateString());
                    // $totalHariIni = $totalSaatIni - $totalPenerimaanQuery->sum('nominal') + $totalPengeluaranQuery->sum('nominal');
                    // $totalSaatIni = $totalHariIni;
                    break;
                case 'week':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->endOfWeek()->toDateString()
                    ]);
                    $totalPengeluaranQuery = $totalPengeluaranQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'month':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->endOfMonth()->toDateString()
                    ]);
                    $totalPengeluaranQuery = $totalPengeluaranQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->endOfMonth()->toDateString()
                    ]);
                    break;
                case 'yesterday':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->where('tanggal', \Carbon\Carbon::yesterday()->toDateString());
                    $totalPengeluaranQuery = $totalPengeluaranQuery->where('tanggal', \Carbon\Carbon::yesterday()->toDateString());
                    // $yesterday = self::saldoToday(now()) + self::saldoToday(date('Y-m-d', strtotime('-1 day')));
                    break;
                case 'last_week':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subWeek()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->subWeek()->endOfWeek()->toDateString()
                    ]);
                    $totalPengeluaranQuery = $totalPengeluaranQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subWeek()->startOfWeek()->toDateString(),
                        \Carbon\Carbon::now()->subWeek()->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'last_month':
                    $totalPenerimaanQuery = $totalPenerimaanQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subMonth()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->subMonth()->endOfMonth()->toDateString()
                    ]);
                    $totalPengeluaranQuery = $totalPengeluaranQuery->whereBetween('tanggal', [
                        \Carbon\Carbon::now()->subMonth()->startOfMonth()->toDateString(),
                        \Carbon\Carbon::now()->subMonth()->endOfMonth()->toDateString()
                    ]);
                    break;
            }
        }
        $totalPenerimaan = $totalPenerimaanQuery->sum('nominal');
        $totalPengeluaran = $totalPengeluaranQuery->sum('nominal');
        $totalSaatIni = $totalPenerimaan - $totalPengeluaran;


        return view('page.keuangan', compact(
            'dataTransaksi',
            'totalPenerimaan',
            'totalPengeluaran',
            'dataKategori',
            'totalSaatIni',
            'judulRiwayatTransaksi',
            'judulSaldo',
        ), [
            'title' => 'keuangan'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dataKategori = Kategori::orderBy('jenis', 'asc')->orderBy('kategori', 'asc')->get();
        return view('page.keuanganAdd', compact('dataKategori'), [
            'title' => 'keuangan'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'       => 'required',
            'kategori_id'   => 'required',
            'keterangan'    => 'required',
            'nominal'       => 'required|numeric',
        ]);
        Transaksi::create($data);
        return redirect('/keuangan')->with('transaksiAdd', 'Data transaksi berhasil di buat!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'tanggal'       => 'required',
            'kategori_id'   => 'required',
            'keterangan'    => 'required',
            'nominal'       => 'required|numeric',
        ]);
        Transaksi::where('id', $id)->update($data);
        return redirect('/keuangan')->with('transaksiEdit', 'Data transaksi berhasil di ubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Transaksi::where('id', $id)->delete();
        return redirect('/keuangan')->with('transaksiDelete', 'Data transaksi berhasil di hapus!');
    }

    // protected function saldoToday($date)
    // {
    //     $totalPenerimaanQuery = Transaksi::whereHas('kategori', function ($query) {
    //         $query->where('jenis', 'Penerimaan');
    //     });
    //     $totalPengeluaranQuery = Transaksi::whereHas('kategori', function ($query) {
    //         $query->where('jenis', 'Pengeluaran');
    //     });
    //     $totalSaatIni = $totalPenerimaanQuery->sum('nominal') - $totalPengeluaranQuery->sum('nominal');
    //     $totalPenerimaanQuery = $totalPenerimaanQuery->where('tanggal', $date);
    //     $totalPengeluaranQuery = $totalPengeluaranQuery->where('tanggal', $date);
    //     $totalHariIni = $totalSaatIni - $totalPenerimaanQuery->sum('nominal') + $totalPengeluaranQuery->sum('nominal');
    //     $totalSaatIni = $totalHariIni;
    //     return $totalSaatIni;
    // }
}
