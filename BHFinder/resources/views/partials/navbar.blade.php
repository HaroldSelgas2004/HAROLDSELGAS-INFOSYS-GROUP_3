<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user"></i> {{ Auth::user()->name }}
            </a>
            <div class="dropdown-menu dropdown-menu-end">
    @if(Auth::user()->role === 'student')
        <a class="dropdown-item" href="{{ route('student.settings') }}">
            <i class="bi bi-gear"></i> Settings
        </a>
    @elseif(Auth::user()->role === 'landlord')
        <a class="dropdown-item" href="{{ route('landlord.settings') }}">
            <i class="bi bi-gear"></i> Settings
        </a>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="dropdown-item">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>
        </li>
    </ul>
</nav>
