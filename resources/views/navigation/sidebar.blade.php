@can('Anak')
    <aside class="sidebar bg-secondary p-3 shadow none-navbar-mobile">
        <ul class="nav flex-column">
            <li class="nav-item mt-2">
                <a class="nav-link a-hover text-secondary rounded-pill {{ $title === 'keuangan' ? 'bg-primary text-white' : '' }}"
                    href="/keuangan"><i class="bi bi-cash"></i>
                    Keuangan</a>
            </li>
            <li class="border border-bottom border-secondary my-2"></li>
            <li class="nav-item">
                <a class="nav-link a-hover text-secondary rounded-pill {{ $title === 'kategori' ? 'bg-primary text-white' : '' }}"
                    href="/kategori"><i class="bi bi-columns-gap"></i>
                    kategori</a>
            </li>
            <li class="border border-bottom border-secondary my-2"></li>
            <li class="nav-item">
                <a class="nav-link a-hover text-secondary rounded-pill {{ $title === 'profile' ? 'bg-primary text-white' : '' }}"
                    href="/profile"><i class="bi bi-person-circle"></i>
                    Profile</a>
            </li>
            <li class="border border-bottom border-secondary my-2"></li>
            <li class="nav-item">
                <a class="nav-link a-hover text-secondary rounded-pill" href="#" data-bs-toggle="modal"
                    data-bs-target="#logout"><i class="bi bi-box-arrow-right"></i>
                    Log Out</a>
            </li>
        </ul>
    </aside>
@endcan
@can('Ortu')
    <aside class="sidebar bg-secondary p-3 shadow none-navbar-mobile">
        <ul class="nav flex-column">
            <li class="nav-item mt-2">
                <a class="nav-link a-hover text-secondary rounded-pill {{ $title === 'keuangan' ? 'bg-primary text-white' : '' }}"
                    href="/keuangan"><i class="bi bi-cash"></i>
                    Keuangan</a>
            </li>
            <li class="border border-bottom border-secondary my-2"></li>
            <li class="nav-item">
                <a class="nav-link a-hover text-secondary rounded-pill {{ $title === 'profile' ? 'bg-primary text-white' : '' }}"
                    href="/profile"><i class="bi bi-person-circle"></i>
                    Profile</a>
            </li>
            <li class="border border-bottom border-secondary my-2"></li>
            <li class="nav-item">
                <a class="nav-link a-hover text-secondary rounded-pill" href="#" data-bs-toggle="modal"
                    data-bs-target="#logout"><i class="bi bi-box-arrow-right"></i>
                    Log Out</a>
            </li>
        </ul>
    </aside>
@endcan
