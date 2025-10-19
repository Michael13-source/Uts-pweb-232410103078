<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">UTS PWEB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard', ['username' => request()->query('username')]) }}">
                       Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('pengelolaan') ? 'active' : '' }}" 
                       href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}">
                       Pengelolaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('profile') ? 'active' : '' }}" 
                       href="{{ route('profile', ['username' => request()->query('username')]) }}">
                       Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login.form') }}">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>