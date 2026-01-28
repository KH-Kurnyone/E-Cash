@can('Anak')
    <nav class="navbar-expand bg-light nav-shadow fixed-bottom nav-desktop none-navbar-desktop">
        <div class="navbar-collapse d-flex justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="/keuangan">
                        <i class="bi bi-cash fs-3 {{ $title === 'keuangan' ? 'text-nav' : '' }}"></i> <br />
                        <div class="{{ $title === 'keuangan' ? 'text-nav' : '' }} fw-bold" style="font-size: 10px">Keuangan
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="/kategori">
                        <i class="bi bi-columns-gap fs-3 {{ $title === 'kategori' ? 'text-nav' : '' }}"></i> <br />
                        <div class="{{ $title === 'kategori' ? 'text-nav' : '' }} fw-bold" style="font-size: 10px">Kategori
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="/profile">
                        <i class="bi bi-person-circle fs-3 {{ $title === 'profile' ? 'text-nav' : '' }}"></i> <br />
                        <div class="{{ $title === 'profile' ? 'text-nav' : '' }} fw-bold" style="font-size: 10px">Profile
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="#" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="bi bi-box-arrow-right fs-3"></i> <br />
                        <div class="fw-bold" style="font-size: 10px">Log Out</div>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
@endcan
@can('Ortu')
    <nav class="navbar-expand bg-light nav-shadow fixed-bottom nav-desktop none-navbar-desktop">
        <div class="navbar-collapse d-flex justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="/keuangan">
                        <i class="bi bi-cash fs-3 {{ $title === 'keuangan' ? 'text-nav' : '' }}"></i> <br />
                        <div class="{{ $title === 'keuangan' ? 'text-nav' : '' }} fw-bold" style="font-size: 10px">Keuangan
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="/profile">
                        <i class="bi bi-person-circle fs-3 {{ $title === 'profile' ? 'text-nav' : '' }}"></i> <br />
                        <div class="{{ $title === 'profile' ? 'text-nav' : '' }} fw-bold" style="font-size: 10px">Profile
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link text-center" href="#" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="bi bi-box-arrow-right fs-3"></i> <br />
                        <div class="fw-bold" style="font-size: 10px">Log Out</div>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
@endcan
