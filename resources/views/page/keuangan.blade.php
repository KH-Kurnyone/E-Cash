@extends('master.index')
<title>Keuangan</title>
@section('content')
    <section>
        <div class="d-flex justify-content-between">
            <h4 class="fw-bold"><i class="bi bi-cash"></i> Keuangan</h4>
            <div>
                @can('Anak')
                    <button data-bs-toggle="modal" data-bs-target="#tambahTransaksi"
                        class="btn btn-default btn-secondary shadow-sm none-navbar-mobile" tabindex="1"><i
                            class="bi bi-plus-lg"></i></button>
                @endcan
                <button data-bs-toggle="modal" data-bs-target="#filter" class="btn btn-default btn-secondary shadow-sm"
                    tabindex="2"><i class="bi bi-calendar-week"></i></button>
                <button data-bs-toggle="modal" data-bs-target="#pencarian" class="btn btn-default btn-secondary shadow-sm"
                    tabindex="3"><i class="bi bi-filter"></i></button>
                {{-- <button data-bs-toggle="modal" data-bs-target="#search" class="btn btn-default btn-secondary shadow-sm"
                    tabindex="3"><i class="bi bi-search"></i></button> --}}
            </div>
        </div>

        <!-- Modal Add -->
        <div class="modal fade" id="tambahTransaksi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-plus-lg"></i> Tambah
                            Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/keuangan" method="POST">
                        @csrf
                        <div class="modal-body">
                            <label class="fw-bold" for="tanggal">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}">
                            @error('tanggal')
                                <span class="invalid-feedback  mb-2">{{ $message }}</span>
                            @enderror
                            <div class="mt-2">
                                <label class="fw-bold" for="Kategori">Kategori</label>
                                <select name="kategori_id" id="kategori"
                                    class="form-select @error('kategori_id') is-invalid @enderror">
                                    <option disabled selected hidden></option>
                                    @php
                                        $kategoriJenis = $dataKategori->groupBy('jenis');
                                    @endphp
                                    @foreach ($kategoriJenis as $jenis => $kategoris)
                                        <optgroup label="{{ $jenis }}">
                                            @foreach ($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}"
                                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->kategori }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-2">
                                <label class="fw-bold" for="keterangan">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan"
                                    class="form-control @error('keterangan') is-invalid @enderror"
                                    value="{{ old('keterangan') }}">
                                @error('keterangan')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-2">
                                <label class="fw-bold" for="nominal">Nominal (Rp)</label>
                                <input type="text" inputmode="numeric" name="nominal" id="nominal"
                                    class="form-control format-rupiah @error('nominal') is-invalid @enderror"
                                    value="{{ old('nominal') }}">
                                @error('nominal')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer text-center">
                            <button type="submit" class="btn btn-default btn-secondary">Simpan <i
                                    class="bi bi-arrow-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Filter -->
        <div class="modal fade" id="filter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-filter"></i> Filter Data
                        </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('keuangan.index') }}" method="GET">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <label for="tanggal" class="fw-bold"><i class="bi bi-calendar-week"></i> Filter
                                        Tanggal</label>
                                    <select id="filterTanggal" name="filterTanggal"
                                        class="form-select border-white shadow-sm">
                                        <optgroup label="Tampilkan Semua">
                                            <option value="">Semua Tanggal</option>
                                        </optgroup>
                                        <optgroup label="Saat Ini">
                                            <option value="today">Hari Ini</option>
                                            <option value="week">Minggu Ini</option>
                                            <option value="month">Bulan Ini</option>
                                        </optgroup>
                                        <optgroup label="Berlalu">
                                            <option value="yesterday">Kemarin</option>
                                            <option value="last_week">Minggu Lalu</option>
                                            <option value="last_month">Bulan Lalu</option>
                                        </optgroup>
                                        {{-- <optgroup label="Costum">
                                            <option value="costum">Sesuaikan Tanggal</option>
                                        </optgroup> --}}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-center">
                            <button type="submit" class="btn btn-default">Konfirmasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Filter Jenis -->
        <div class="modal fade" id="pencarian" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-filter"></i> Filter
                            Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('keuangan.index') }}" method="GET">
                        @csrf
                        <div class="modal-body">
                            <label for="filterJenis" class="fw-bold">Pilih Jenis</label>
                            <select name="filterJenis" id="filterJenis" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="Penerimaan">Penerimaan</option>
                                <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                        </div>
                        <div class="modal-footer text-center">
                            <button type="submit" class="btn btn-default">Konfirmasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Pencarian -->
        <div class="modal fade" id="search" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-search"></i>
                            Pencarian</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('keuangan.index') }}" method="GET">
                        @csrf
                        <div class="modal-body">
                            <label for="cari" class="fw-bold">Cari Data</label>
                            <input type="text" name="cari" id="cari" class="form-control">
                        </div>
                        <div class="modal-footer text-center">
                            <button type="submit" class="btn btn-default">Konfirmasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-white shadow-sm mt-2">
            <div class="card-body text-center">
                <h6 class="fw-bold">{{ $judulSaldo }}:</h6>
                <h1 class="fw-bold" style="margin-top: -1%">Rp{{ number_format($totalSaatIni, 0, ',', ',') }}</h1>
                <div class="border border-bottom my-3"></div>
                <div class="row">
                    <div class="col-6" style="border-right: 1px solid #eaeaea">
                        <div class="fw-bold text-responsive">
                            Penerimaan
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-down" viewBox="0 0 16 16" stroke="green" stroke-width="1">
                                <path fill-rule="evenodd"
                                    d="M8 1a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L7.5 13.293V1.5A.5.5 0 0 1 8 1" />
                            </svg>
                        </div>
                        <div class="text-responsive">Rp{{ number_format($totalPenerimaan, 0, ',', ',') }}</div>
                    </div>
                    <div class="col-6" style="border-left: 1px solid #eaeaea">
                        <div class="fw-bold text-responsive">
                            Pengeluaran
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-up" viewBox="0 0 16 16" stroke="red" stroke-width="1">
                                <path fill-rule="evenodd"
                                    d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5" />
                            </svg>
                        </div>
                        <div class="text-responsive">Rp{{ number_format($totalPengeluaran, 0, ',', ',') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fw-bold mt-3 font-dekstop"><i class="bi bi-clock-history"></i> {{ $judulRiwayatTransaksi }}</div>
        @foreach ($dataTransaksi as $item)
            <div id="cardTransaksi{{ $item->id }}" class="card cardTransaksi border-white shadow-sm mt-1 p-2"
                style="position: relative;">
                <div class="d-flex justify-content-between">
                    <div class="d-flex">
                        <div class="my-auto">
                            @if ($item->kategori->jenis == 'Penerimaan')
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-arrow-down" viewBox="0 0 16 16" stroke="green"
                                    stroke-width="1">
                                    <path fill-rule="evenodd"
                                        d="M8 1a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L7.5 13.293V1.5A.5.5 0 0 1 8 1" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" stroke="red"
                                    stroke-width="1">
                                    <path fill-rule="evenodd"
                                        d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5" />
                                </svg>
                            @endif
                        </div>
                        <div class="mx-2">
                            <div class="fw-bold" style="font-size: small">{{ $item->keterangan }}</div>
                            <div style="font-size: smaller">{{ $item->kategori->kategori }}</div>
                            <div style="font-size: smaller">
                                {{-- {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }} --}}
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="mx-2 my-auto" id="ketNominal{{ $item->id }}">
                            Rp{{ number_format($item->nominal, 0, ',', ',') }}</div>
                        <div class="my-auto none-navbar-mobile">
                            <button class="btn btn-warning rounded-1" data-bs-toggle="modal"
                                data-bs-target="#editTransaksi{{ $item->id }}"> <i class="bi bi-pencil"></i></button>
                            <button class="btn btn-danger rounded-1" data-bs-toggle="modal"
                                data-bs-target="#hapusTransaksi{{ $item->id }}"> <i
                                    class="bi bi-trash3"></i></button>
                        </div>
                    </div>
                    @can('Anak')
                        <div class="my-auto none-navbar-desktop d-none"
                            style="position: absolute; top: 50%; transform: translateY(-50%); right: 10px;">
                            <button class="btn btn-warning rounded-1" data-bs-toggle="modal"
                                data-bs-target="#editTransaksi{{ $item->id }}"> <i class="bi bi-pencil"></i></button>
                            <button class="btn btn-danger rounded-1" data-bs-toggle="modal"
                                data-bs-target="#hapusTransaksi{{ $item->id }}"><i class="bi bi-trash3"></i></button>
                        </div>
                    @endcan
                </div>
            </div>
            <!-- Modal Edit -->
            <div class="modal fade" id="editTransaksi{{ $item->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-pencil"></i> Edit
                                Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="/keuangan/{{ $item->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <label class="fw-bold" for="tanggal">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal"
                                    class="form-control @error('tanggal') is-invalid @enderror"
                                    value="{{ old('tanggal', $item->tanggal) }}">
                                @error('tanggal')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                                <div class="mt-2">
                                    <label class="fw-bold" for="Kategori">Kategori</label>
                                    <select name="kategori_id" id="kategori"
                                        class="form-select @error('kategori_id') is-invalid @enderror">
                                        <option value="{{ $item->kategori->id }}" hidden>
                                            {{ $item->kategori->kategori }}
                                        </option>
                                        @php
                                            $kategoriJenis = $dataKategori->groupBy('jenis');
                                        @endphp
                                        @foreach ($kategoriJenis as $jenis => $kategoris)
                                            <optgroup label="{{ $jenis }}">
                                                @foreach ($kategoris as $kategori)
                                                    <option value="{{ $kategori->id }}"
                                                        {{ old('kategori_id', $item->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                        {{ $kategori->kategori }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>

                                    @error('kategori_id')
                                        <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-2">
                                    <label class="fw-bold" for="keterangan">Keterangan</label>
                                    <input type="text" name="keterangan" id="keterangan"
                                        class="form-control @error('keterangan') is-invalid @enderror"
                                        value="{{ old('keterangan', $item->keterangan) }}">
                                    @error('keterangan')
                                        <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-2">
                                    <label class="fw-bold" for="nominal">Nominal (Rp)</label>
                                    <input type="text" name="nominal" id="nominal{{ $item->id }}"
                                        class="form-control format-rupiah @error('nominal') is-invalid @enderror"
                                        value="{{ old('nominal', number_format($item->nominal, 0, ',', '.')) }}">
                                    @error('nominal')
                                        <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="modal-footer text-center">
                                <button type="submit" class="btn btn-default btn-secondary">Simpan <i
                                        class="bi bi-arrow-right"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- Modal Delete --}}
            <div class="modal fade" id="hapusTransaksi{{ $item->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger fw-bold"><i class="bi bi-trash3"></i>
                                Hapus Data Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/keuangan/{{ $item->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <p class="text-center">Apakah yakin akan menghapus data
                                    transaksi <br> <span class="fw-bold">{{ $item->keterangan }}</span>?</p>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-danger mx-3 mt-3" style="padding: 10px 50px 10px 50px">Ya,
                                        Hapus</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="d-flex justify-content-end mt-2">
            {{ $dataTransaksi->links() }}
        </div>
        <div style="margin-top: 100px"></div>

        @can('Anak')
            <div class="floating-button none-navbar-desktop">
                <a href="#" data-bs-toggle="modal" data-bs-target="#tambahTransaksi"
                    class="btn bg-primary text-white px-2 rounded-3"><i class="bi bi-plus-lg"></i>
                    <small class="text-responsive">Tambah Transaksi</small>
                </a>
            </div>
        @endcan
    </section>
@endsection
@section('js_keuanganIndex')
    @if ($errors->has('kategori_id') || $errors->has('keterangan') || $errors->has('nominal'))
        <script>
            $(document).ready(function() {
                $('#tambahTransaksi').modal('show');
            });
        </script>
    @endif

    {{-- //tanggal default tanggal --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalInput = document.getElementById('tanggal');

            if (!tanggalInput.value) { // Hanya set tanggal default jika belum ada nilai
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0
                const dd = String(today.getDate()).padStart(2, '0');

                const todayFormatted = `${yyyy}-${mm}-${dd}`;
                tanggalInput.value = todayFormatted;
            }
        });
    </script>

    {{-- Edit format rupiah --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Format number as Rupiah
            function formatRupiah(angka, prefix) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                // Tambahkan titik jika yang diinput sudah menjadi angka ribuan
                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix == undefined ? rupiah : (rupiah ? 'Rp' + rupiah : '');
            }

            const inputs = document.querySelectorAll('.format-rupiah');

            inputs.forEach(input => {
                input.addEventListener('keyup', function(e) {
                    let value = this.value.replace(/[^,\d]/g, '');

                    // Convert to integer to check the value
                    let intValue = parseInt(value);
                    if (intValue > 1000000) {
                        intValue = 1000000;
                    }

                    // Set the value back to the formatted Rupiah
                    input.value = formatRupiah(intValue.toString());
                });
            });

            // Add submit event listener to the form
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    inputs.forEach(input => {
                        input.value = input.value.replace(/[^,\d]/g, '');
                    });
                });
            });
        });
    </script>

    {{-- // Nominal --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nominalInput = document.getElementById('nominal');

            nominalInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // Hanya ambil digit angka

                // Batasi nilai maksimal hingga 1.000.000
                if (parseInt(value, 10) > 1000000) {
                    value = '1000000';
                }

                // Format angka dengan tanda titik sebagai pemisah ribuan
                e.target.value = formatRupiah(value);
            });

            // Fungsi untuk memformat angka menjadi format rupiah dengan titik pemisah ribuan
            function formatRupiah(angka) {
                return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            // Bersihkan pemisah ribuan sebelum submit form
            const form = nominalInput.closest('form');
            form.addEventListener('submit', function(e) {
                nominalInput.value = nominalInput.value.replace(/\./g, ''); // Hapus semua titik
            });
        });
    </script>

    {{-- double klik card muncul edit dan delete --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.cardTransaksi');

            cards.forEach(card => {
                card.addEventListener('dblclick', function() {
                    // Toggle d-none for the .none-navbar-desktop class
                    const buttons = card.querySelector('.none-navbar-desktop');
                    if (buttons.classList.contains('d-none')) {
                        buttons.classList.remove('d-none');
                    } else {
                        buttons.classList.add('d-none');
                    }

                    // Toggle d-none for the #ketNominal element
                    const id = card.id.replace('cardTransaksi', 'ketNominal');
                    const ketNominal = document.getElementById(id);
                    if (ketNominal) {
                        if (ketNominal.classList.contains('d-none')) {
                            ketNominal.classList.remove('d-none');
                        } else {
                            ketNominal.classList.add('d-none');
                        }
                    }
                });
            });
        });
    </script>
@endsection
