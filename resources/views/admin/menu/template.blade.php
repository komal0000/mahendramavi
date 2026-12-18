@php
    $menus = \App\Models\Menu::whereNull('parent_id')->orderBy('sn', 'asc')->get();
@endphp
<div class="header-top">
    <div class="row">
        <div class="col-md-6">
            <div class="links-top">
                <span>
                    <a href="mailto:{{ getSetting('top_email', true) ?? '' }}"> <i class="fas fa-envelope"></i>
                        {{ getSetting('top_email', true) ?? '' }}</a>
                </span>
                <span>
                    <a href="tel:{{ getSetting('top_phone', true) ?? '' }}"> <i class="fas fa-phone"></i>
                        {{ getSetting('top_phone', true) ?? '' }}</a>
                </span>
            </div>
        </div>
        <div class="col-md-6 tagline text-end">
            {{ getSetting('top_tagline', true) ?? '' }}
        </div>
    </div>
</div>
<div class="header-bottom">
    <span class="nav-item">
        <a href="{{ url('/') }}">
            <img src="{{ asset(getSetting('top_logo', true) ?? '') }}" alt="{{ getSetting('top_name', true) ?? '' }}">
        </a>
    </span>
    @foreach ($menus as $menu)
        @if ($menu->is_header)
            <div class="dropdown nav-item">
                <button class="dropdown-toggle pt-0" type="button" id="menu-{{ $menu->id }}"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $menu->name }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="menu-{{ $menu->id }}">
                    @foreach ($menu->childs() as $child)
                        <li><a class="dropdown-item" href="{{ $child->link }}">{{ $child->name }}</a></li>
                    @endforeach

                </ul>
            </div>
        @else
            <span class="nav-item">
                <a href="{{ $menu->link }}">{{ $menu->name }}</a>
            </span>
        @endif
    @endforeach

</div>
<div class="header-mobile">
    <img onclick="window.location.href='{{ url('/') }}';" src="{{ asset(getSetting('top_logo', true) ?? '') }}"
        alt="">
    <button data-bs-toggle="offcanvas" data-bs-target="#mobMenu" aria-controls="offcanvasExample">
        <i class="fas fa-bars"></i>
    </button>
</div>
<div class="offcanvas offcanvas-start " style="width: 320px;" tabindex="-1" id="mobMenu"
    aria-labelledby="mobMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobMenuLabel"></h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        @foreach ($menus as $menu)
            @if ($menu->is_header)
                <span class="nav-item main">
                    <a data-bs-toggle="collapse" href="#menu-{{ $menu->id }}">{{ $menu->name }}</a>
                </span>
                <div class="collapse ps-3" id="menu-{{ $menu->id }}">
                    @foreach ($menu->childs() as $child)
                        <span class="nav-item child">
                            <a href="{{ $child->link }}">{{ $child->name }}</a>
                        </span>
                    @endforeach
                </div>
            @else
                <span class="nav-item main">
                    <a href="{{ $menu->link }}">{{ $menu->name }}</a>
                </span>
            @endif
        @endforeach
    </div>
</div>
