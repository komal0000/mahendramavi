<nav class="navbar navbar-expand">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <ul class="navbar-nav">
        <li class="nav-item small-screens-sidebar-link">
            <a href="#" class="nav-link"><i class="material-icons-outlined">menu</i></a>
        </li>
        <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="{{asset('admin/img/user.svg')}}" alt="profile image">
                <span>{{Auth::user()->name}}</span><i class="material-icons dropdown-icon">keyboard_arrow_down</i>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="{{ route('admin.profile.index') }}">Profile</a>
                <a class="dropdown-item" href="{{ route('admin.profile.activity') }}">Activity Log</a>
                <a class="dropdown-item" href="{{ route('admin.manual.index') }}">User Manual</a>
                <div class="dropdown-divider"></div>
                <form method="post" action="{{ route('admin.logout') }}" class="px-3 py-0">
                    @csrf
                    <button type="submit" class="btn btn-link dropdown-item px-0">Log out</button>
                </form>
            </div>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link"><i class="material-icons-outlined">mail</i></a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link"><i class="material-icons-outlined">notifications</i></a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" id="dark-theme-toggle"><i class="material-icons-outlined">brightness_2</i><i class="material-icons">brightness_2</i></a>
        </li>
    </ul>

    <div class="navbar-search">
        <form action="{{ route('admin.manual.index') }}" method="get">
            <div class="form-group">
                <input type="text" name="search" id="nav-search" placeholder="Search manual (e.g. popup, menu, gallery)..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
</nav>
