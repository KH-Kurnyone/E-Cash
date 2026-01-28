<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Icon -->
    <link href="assets/img/logo.png" rel="icon">
    <link href="assets/img/logo.png" rel="apple-touch-icon">
    <title>Login</title>
    {{-- Cdn Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Toastr CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .bg-default {
            background-color: #00426d
        }

        .btn-default {
            background-color: #00426d !important;
            color: #fff;
            transition: 0.3s;
        }

        .btn-default:hover {
            background-color: #00426d;
            color: #f1f2f6;
            filter: brightness(1.8);
        }

        .input-password {
            position: relative;
        }

        .active-view {
            color: #00426d;
            filter: brightness(1.5);
        }

        .toast {
            background-color: #ffffff !important;
            opacity: 1 !important;
            z-index: 9999 !important;
        }

        .toast-error {
            background-color: #bd362f !important;
        }

        @media screen and (max-width: 930px) {
            .toast {
                background-color: #ffffff !important;
                opacity: 1 !important;
                z-index: 9999 !important;
            }

            .toast-error {
                background-color: #bd362f !important;
                font-size: 12px !important;
                width: 300px !important;
            }
        }

        /* Gaya untuk laptop */
        @media (min-width: 1024px) {
            .btn-view {
                position: absolute;
                left: 85%;
                top: 35%;
            }
        }

        /* Gaya untuk tablet */
        @media (min-width: 406px) and (max-width: 1023px) {
            .btn-view {
                position: absolute;
                left: 85%;
                top: 35%;
            }
        }

        /* Gaya untuk ponsel */
        @media (max-width: 406px) {
            .btn-view {
                position: absolute;
                left: 80%;
                top: 35%;
            }
        }
    </style>
</head>

<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="col-lg-4 col-md-6 col-10">
            <div class="card py-3 border-white shadow">
                <div class="d-flex justify-content-center">
                    <div class="border rounded-circle px-3 py-lg-1 py-2 bg-default">
                        <i class="bi bi-wallet2 fs-1 my-auto text-white"></i>
                    </div>
                </div>
                <h4 class="text-center fw-bold mt-3">Login E-Cash</h4>
                <div class="mx-4">
                    <form action="/loginwebsite" method="POST">
                        @csrf
                        <label><i class="bi bi-person-fill"></i> Username</label>
                        <input type="text" name="username"
                            class="form-control @error('username') is-invalid @enderror" tabindex="1">
                        {{-- @error('username')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror --}}
                        <div class="input-password mt-1">
                            <label><i class="bi bi-lock-fill"></i> Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" autocomplete="off" id="password" tabindex="2" />
                            {{-- @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror --}}
                            <button class="btn btn-view" type="button" id="togglePassword">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                                    <path
                                        d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                                </svg>
                            </button>
                        </div>
                        <button type="submit" class="form-control btn btn-secondary btn-default text-white my-3"
                            tabindex="3">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @if (Session::has('loginError'))
        <script>
            toastr.options = {
                "progressBar": true,
                "closeButton": true,
                "positionClass": "toast-top-right",
            }
            toastr.error("{{ Session::get('loginError') }}", 'Login Gagal!', {
                timeOut: 2000
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const togglePasswordButton = document.getElementById('togglePassword');

            togglePasswordButton.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
            });
        });
        let active_view = document.getElementById('togglePassword');
        active_view.addEventListener('click', function() {
            active_view.classList.toggle('active-view');
        });
    </script>
</body>

</html>
