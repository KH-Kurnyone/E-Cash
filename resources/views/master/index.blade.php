<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Icon -->
    <link href="/assets/img/logo.png" rel="icon">
    <link href="/assets/img/logo.png" rel="apple-touch-icon">
    <title>Laporan Keuangan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" />
    <link rel="stylesheet" href="/assets/bootstrap/dist/css/bootstrap.min.css">
    {{-- <link rel="stylesheet" href="/assets/bootstrap/q"> --}}
    <link rel="stylesheet" href="/assets/css/style.css" />
    {{-- Toastr CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .toast {
            background-color: #ffffff !important;
            opacity: 1 !important;
            z-index: 9999 !important;
        }

        .toast-success {
            background-color: #51a351 !important;
            width: 350px !important;
        }

        .toast-error {
            background-color: #bd362f !important;
        }

        .toast-warning {
            background-color: #f89406 !important;
        }

        .toast-info {
            background-color: #2f96b4 !important;
            width: 400px !important;
        }

        @media screen and (max-width: 930px) {
            .toast {
                background-color: #ffffff !important;
                opacity: 1 !important;
                z-index: 9999 !important;
            }

            .toast-success {
                background-color: #51a351 !important;
                font-size: 12px !important;
                width: 300px !important;
            }

            .toast-error {
                background-color: #bd362f !important;
                font-size: 12px !important;
                width: 300px !important;
            }

            .toast-warning {
                background-color: #f89406 !important;
                font-size: 12px !important;
                width: 300px !important;
            }

            .toast-info {
                background-color: #2f96b4 !important;
                width: 300px !important;
                font-size: 12px !important;
            }
        }
    </style>
</head>

<body style="background-color: #fafafa">
    <nav class="navbar bg-primary shadow-sm sticky-top">
        <div class="container-fluid mx-4">
            <a class="navbar-brand" href="/keuangan">
                <div class="d-flex text-white">
                    <i class="bi bi-wallet2 fs-2 my-auto"></i>
                    <p class="fw-bold ms-2 my-auto d-none-mobile">E-Cash</p>
                    <p class="fw-bold ms-2 my-auto d-none-desktop">E-Cash</p>
                </div>
            </a>
            <a href="/profile">
                <i class="bi bi-person-circle fs-2 text-white"></i>
            </a>
        </div>
    </nav>

    <div class="d-flex">
        @include('navigation.sidebar')

        <main class="main-content p-4">
            @yield('content')
            {{-- Modal Log Out --}}
            <div class="modal fade" id="logout" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="bi bi-info-circle"></i>
                                Informasi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/logoutwebsite" method="POST">
                                @csrf
                                <h5 class="text-center fw-bold">Keluar Dari E-Cash?</h5>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-default btn-secondary mx-3 mt-3"
                                        style="padding: 10px 50px 10px 50px">Ya,
                                        Konfirmasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    @include('navigation.bottomNav')

    {{-- Bootstrap CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    {{-- J-Query CDN --}}
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
    {{-- Toaster Notification --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @if (Session::has('loginSuccess'))
        <script>
            toastr.options = {
                "progressBar": true,
                "closeButton": true,
                "positionClass": "toast-top-right",
            }
            toastr.info("{{ Session::get('loginSuccess') }}", 'Login Berhasil!', {
                timeOut: 2000
            });
        </script>
    @endif

    @if (Session::has('kategoriAdd') || Session::has('kategoriEdit') || Session::has('kategoriDelete'))
        <script>
            toastr.options = {
                "progressBar": true,
                "closeButton": true,
                "positionClass": "toast-top-right",
            }

            let messages = '';

            @if (Session::has('kategoriAdd'))
                messages += "{{ Session::get('kategoriAdd') }} ";
            @endif

            @if (Session::has('kategoriEdit'))
                messages += "{{ Session::get('kategoriEdit') }} ";
            @endif

            @if (Session::has('kategoriDelete'))
                messages += "{{ Session::get('kategoriDelete') }} ";
            @endif

            toastr.success(messages.trim(), 'Berhasil!', {
                timeOut: 1000
            });
        </script>
    @endif

    @if (Session::has('transaksiAdd') || Session::has('transaksiEdit') || Session::has('transaksiDelete'))
        <script>
            toastr.options = {
                "progressBar": true,
                "closeButton": true,
                "positionClass": "toast-top-right",
            }

            let messages = '';

            @if (Session::has('transaksiAdd'))
                messages += "{{ Session::get('transaksiAdd') }} ";
            @endif

            @if (Session::has('transaksiEdit'))
                messages += "{{ Session::get('transaksiEdit') }} ";
            @endif

            @if (Session::has('transaksiDelete'))
                messages += "{{ Session::get('transaksiDelete') }} ";
            @endif

            toastr.success(messages.trim(), 'Berhasil!', {
                timeOut: 1000
            });
        </script>
    @endif

    @yield('js_kategori')
    @yield('js_keuanganAdd')
    @yield('js_keuanganIndex')
</body>

</html>
