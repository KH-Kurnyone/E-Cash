@extends('master.index')
<title>Kategori</title>
@section('content')
    <section>
        <h4 class="fw-bold"><i class="bi bi-columns-gap"></i> Kategori</h4>
        <button tabindex="1" data-bs-toggle="modal" data-bs-target="#tambahKategori"
            class="btn btn-secondary btn-default mt-3 mb-2"><small><i class="bi bi-plus-lg"></i> Tambah Data</small></button>

        @foreach ($data as $item)
            <div class="card mt-1 border-white shadow-sm p-2">
                <div class="d-flex justify-content-between">
                    <div class="my-auto">
                        <div class="fw-bold">{{ $item->kategori }}</div>
                        <div style="font-size: 11px; margin-top: -2%">{{ $item->jenis }}</div>
                    </div>
                    <div class="my-auto">
                        <button class="btn btn-warning rounded-1" data-bs-toggle="modal"
                            data-bs-target="#editKategori{{ $item->id }}"><i class="bi bi-pencil"
                                style="font-size: 12px"></i></button>
                        <button class="btn btn-danger rounded-1" data-bs-toggle="modal"
                            data-bs-target="#{{ $dataTransaksi->where('kategori_id', $item->id)->count() > 0 ? 'notdeletekategori' : 'yesdeletekategori' }}{{ $item->id }}"><i
                                class="bi bi-trash3" style="font-size: 12px"></i></button>
                    </div>
                </div>
            </div>
            <!-- Modal Edit -->
            <div class="modal fade" id="editKategori{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-pencil"></i> Edit
                                Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="/kategori/{{ $item->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div>
                                    <label for="kategori" class="fw-bold">Kategori</label>
                                    <input id="kategori" type="text" name="kategori" autocomplete="off"
                                        class="form-control @error('kategori') is-invalid @enderror"
                                        value="{{ old('kategori', $item->kategori) }}">
                                    @error('kategori')
                                        <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-2">
                                    <label for="jenis" class="fw-bold">Jenis</label>
                                    <select id="jenis" name="jenis"
                                        class="form-select shadow-sm @error('jenis') is-invalid @enderror">
                                        <option disabled selected hidden></option>
                                        <option value="Penerimaan"
                                            {{ (old('jenis') ?? $item->jenis) == 'Penerimaan' ? 'selected' : '' }}>
                                            Penerimaan</option>
                                        <option value="Pengeluaran"
                                            {{ (old('jenis') ?? $item->jenis) == 'Pengeluaran' ? 'selected' : '' }}>
                                            Pengeluaran</option>
                                    </select>
                                    @error('jenis')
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
            {{-- Modal Not Delete --}}
            @if ($dataTransaksi->where('kategori_id', $item->id)->count() > 0)
                <div class="modal fade" id="notdeletekategori{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-danger fw-bold"><i class="bi bi-info-circle"></i>
                                    Informasi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">Data kategori <span class="fw-bold">{{ $item->kategori }}</span>
                                    sedang
                                    digunakan pada data transaksi, tidak dapat dihapus!</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Modal Not Delete --}}
            @else
                {{-- Modal Yes Delete --}}
                <div class="modal fade" id="yesdeletekategori{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-danger fw-bold"><i class="bi bi-trash3"></i>
                                    Hapus Data kategori</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="/kategori/{{ $item->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <p class="text-center">Apakah yakin akan menghapus data
                                        kategori <br> <span class="fw-bold">{{ $item->kategori }}</span>?</p>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-danger mx-3 mt-3" style="padding: 10px 50px 10px 50px">Ya,
                                            Hapus</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Modal Yes Delete --}}
            @endif
        @endforeach

        <!-- Modal Tambah -->
        <div class="modal fade" id="tambahKategori" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel"><i class="bi bi-plus-lg"></i> Tambah
                            Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/kategori" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div>
                                <label for="kategori" class="fw-bold">Kategori</label>
                                <input id="kategori" type="text" name="kategori" autocomplete="off"
                                    class="form-control @error('kategori') is-invalid @enderror"
                                    value="{{ old('kategori') }}">
                                @error('kategori')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-2">
                                <label for="jenis" class="fw-bold">Jenis</label>
                                <select id="jenis" name="jenis"
                                    class="form-select shadow-sm @error('jenis') is-invalid @enderror">
                                    <option disabled selected hidden></option>
                                    <option value="Penerimaan" {{ old('jenis') == 'Penerimaan' ? 'selected' : '' }}>
                                        Penerimaan</option>
                                    <option value="Pengeluaran" {{ old('jenis') == 'Pengeluaran' ? 'selected' : '' }}>
                                        Pengeluaran</option>
                                </select>
                                @error('jenis')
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
    </section>
@endsection
@section('js_kategori')
    @if ($errors->has('kategori') || $errors->has('jenis'))
        <script>
            $(document).ready(function() {
                $('#tambahKategori').modal('show');
            });
        </script>
    @endif
@endsection
