@extends('master.index')
<title>Tambah Transaksi</title>
@section('content')
    <section>
        <div class="d-flex justify-content-between">
            <h4 class="fw-bold">
                <a href="/keuangan"><i class="bi bi-arrow-left"></i></a>
                Tambah Transaksi
            </h4>
            {{-- <button class="btn btn-secondary btn-default" id="tambahInput">
                <i class="bi bi-plus-lg"></i> <span class="none-navbar-mobile">Tambah Inputan</span>
            </button> --}}
        </div>

        <div id="cardContainer" class="row mb-5">
            <div class="col-lg-6 card-element">
                <div class="card border-white shadow-sm">
                    <div class="card-body">
                        <form action="/keuangan" method="POST">
                            @csrf
                            <div class="mb-1">
                                <label class="fw-bold" for="tanggal">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal"
                                    class="form-control @error('tanggal') is-invalid @enderror"
                                    value="{{ old('tanggal') }}">
                            </div>
                            @error('tanggal')
                                <span class="invalid-feedback mb-2">{{ $message }}</span>
                            @enderror
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 my-1">
                                    <label class="fw-bold" for="jenis">Jenis</label>
                                    <select name="jenis" id="jenis"
                                        class="form-select @error('kategori_id') is-invalid @enderror" required>
                                        <option disabled selected hidden></option>
                                        <option value="Penerimaan" {{ old('jenis') == 'Penerimaan' ? 'selected' : '' }}>
                                            Penerimaan</option>
                                        <option value="Pengeluaran" {{ old('jenis') == 'Pengeluaran' ? 'selected' : '' }}>
                                            Pengeluaran</option>
                                    </select>
                                </div>
                                @error('kategori_id')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                                <div class="col-lg-6 col-md-6 col-sm-6 my-1">
                                    <label class="fw-bold" for="Kategori">Kategori</label>
                                    <select name="kategori_id" id="kategori"
                                        class="form-select @error('kategori_id') is-invalid @enderror">
                                        <option disabled selected hidden></option>
                                        @foreach ($dataKategori as $item)
                                            <option value="{{ $item->id }}" data-jenis="{{ $item->jenis }}"
                                                {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kategori_id')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-1">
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
                                <input type="text" name="nominal" id="nominal"
                                    class="form-control @error('nominal') is-invalid @enderror"
                                    value="{{ old('nominal') }}">
                                @error('nominal')
                                    <span class="invalid-feedback  mb-2">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end my-3 submit-button">
                                <button type="submit" class="btn btn-secondary btn-default">Simpan <i
                                        class="bi bi-arrow-right"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="my-3"></div>
            </div>
        </div>
    </section>
@endsection
@section('js_keuanganAdd')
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

    {{-- // Select jenis dan kategori --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jenisSelect = document.getElementById('jenis');
            const kategoriSelect = document.getElementById('kategori');
            const kategoriOptions = Array.from(kategoriSelect.options);

            jenisSelect.addEventListener('change', function() {
                const selectedJenis = jenisSelect.value;

                // Hapus semua opsi kategori kecuali yang pertama (placeholder)
                while (kategoriSelect.options.length > 1) {
                    kategoriSelect.remove(1);
                }

                // Tambahkan kembali opsi yang sesuai dengan jenis yang dipilih
                kategoriOptions.forEach(option => {
                    if (option.dataset.jenis === selectedJenis) {
                        kategoriSelect.appendChild(option.cloneNode(true));
                    }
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

    {{-- // Tambah Inputan --}}
    {{-- <script>
        document.getElementById('tambahInput').addEventListener('click', function() {
            var cardContainer = document.getElementById('cardContainer');
            var allCardElements = document.querySelectorAll('.card-element');

            allCardElements.forEach(function(cardElement) {
                var submitButton = cardElement.querySelector('.submit-button');
                if (submitButton) {
                    submitButton.remove();
                }
            });

            var cardElement = allCardElements[allCardElements.length - 1];
            var newCardElement = cardElement.cloneNode(true);

            newCardElement.querySelectorAll('input, select').forEach(function(input) {
                input.value = '';
            });

            cardContainer.appendChild(newCardElement);

            var submitButtonHTML =
                '<div class="d-flex justify-content-end my-3 submit-button"><button type="button" class="btn btn-secondary btn-default" id="submitAllForms">Simpan <i class="bi bi-arrow-right"></i></button></div>';
            newCardElement.querySelector('form').insertAdjacentHTML('beforeend', submitButtonHTML);

            document.getElementById('submitAllForms').addEventListener('click', function() {
                var forms = document.querySelectorAll('.card-element form');
                forms.forEach(function(form) {
                    form.submit();
                });
            });
        });
    </script> --}}
@endsection
