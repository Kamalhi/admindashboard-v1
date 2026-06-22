<nav class="sidebar">
    <header class="logo">
        <span>LogoIcon</span>
        <div class="line-top"></div>
    </header>
    <div class="bar-menu">
        <div class="menu-top">
            <div class="main-menu">
                <span>main menu</span>
                <x-navlink href='/' icon="bx-dashboard">Dashboard</x-navlink>
                <x-navlink href='/produk' icon="bx-package">Produk</x-navlink>
                <x-navlink href='/transaksi' icon="bx-receipt">Transaksi</x-navlink>
                <x-navlink href='/pelanggan' icon="bx-group">Pelanggan</x-navlink>
                <x-navlink href='/laporan' icon="bx-chart-sine">Laporan</x-navlink>
            </div>
            <div class="settings">
                <span>settings</span>
                <x-navlink href='/pengaturan' icon="bx-cog">Pengaturan</x-navlink>
                <x-navlink href='/bantuan' icon="bx-help-circle">Bantuan</x-navlink>
            </div>
        </div>
        <div class="menu-bottom">
            <div class="line-bottom"></div>
            <div class="menu-button">
                @guest
                    <button onclick="document.getElementById('modal-login').classList.add('show')"
                        class="button button-masuk">
                        <i class="bx bx-arrow-in-left-square-half"></i>
                        Masuk
                    </button>
                    <button onclick="document.getElementById('modal-register').classList.add('show')"
                        class="button button-daftar">
                        <i class="bx bx-user-plus"></i>
                        Daftar
                    </button>
                @endguest
                @auth
                    <div class="group-user-info">
                        <div class="user-info">
                            <span>{{ Auth::user()->email }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="bx bx-arrow-out-right-square-half"></i>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
    </div>
</nav>
