@php
    // Eduka-style header: split orange/teal top strip, white main bar with
    // logo + nav + orange Apply button. Data sources unchanged (DB menus,
    // top_* / social_* settings), so Admin edits apply live.
    $menus = \App\Models\Menu::whereNull('parent_id')->orderBy('sn', 'asc')->get();
    $socials = [];
    foreach (\App\Data::iconmap as $name => $icon) {
        $url = getSetting('social_' . $name, true);
        if (!empty($url)) {
            $socials[] = ['url' => $url, 'icon' => $icon];
        }
    }
    $contactInfo = getSetting('contact');
@endphp
<header class="t2-header">
    <div class="t2-topbar">
        <div class="t2-top-socialseg">
            <span class="t2-follow">Follow Us:</span>
            <div class="t2-socials">
                @foreach ($socials as $social)
                    <a class="social-link" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"><i class="fab {{ $social['icon'] }}"></i></a>
                @endforeach
            </div>
        </div>
        <div class="t2-top-contact">
            @if (!empty($contactInfo->addr))
                <span><i class="fas fa-map-marker-alt"></i> {{ $contactInfo->addr }}</span>
            @endif
            @if ($email = getSetting('top_email', true))
                <a href="mailto:{{ $email }}"><i class="fas fa-envelope"></i> {{ $email }}</a>
            @endif
            @if ($phone = getSetting('top_phone', true))
                <a href="tel:{{ $phone }}"><i class="fas fa-phone-alt"></i> {{ $phone }}</a>
            @endif
        </div>
    </div>

    <div class="t2-mainbar">
        <div class="t2-wrap t2-mainbar-in">
            <a class="t2-logo" href="{{ url('/') }}">
                <img src="{{ asset(getSetting('top_logo', true) ?? '') }}" alt="{{ getSetting('top_name', true) ?? '' }}">
            </a>
            <nav class="t2-nav">
                @foreach ($menus as $menu)
                    @if ($menu->is_header)
                        <div class="dropdown t2-nav-item">
                            <button class="dropdown-toggle" type="button" id="t2menu-{{ $menu->id }}"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                {{ $menu->name }}
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="t2menu-{{ $menu->id }}">
                                @foreach ($menu->childs() as $child)
                                    <li><a class="dropdown-item" href="{{ $child->link }}">{{ $child->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <a class="t2-nav-link" href="{{ $menu->link }}">{{ $menu->name }}</a>
                    @endif
                @endforeach
            </nav>
            <a class="t2-apply" href="{{ route('contact') }}"><i class="fas fa-pen"></i> Apply Now</a>
        </div>
    </div>

    <div class="t2-mobile-bar">
        <a href="{{ url('/') }}"><img src="{{ asset(getSetting('top_logo', true) ?? '') }}" alt=""></a>
        <button data-bs-toggle="offcanvas" data-bs-target="#mobMenuT2" aria-controls="mobMenuT2">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="offcanvas offcanvas-start" style="width: 320px;" tabindex="-1" id="mobMenuT2" aria-labelledby="mobMenuT2Label">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobMenuT2Label">{{ getSetting('top_name', true) ?? '' }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            @foreach ($menus as $menu)
                @if ($menu->is_header)
                    <span class="nav-item main">
                        <a data-bs-toggle="collapse" href="#t2menu-{{ $menu->id }}">{{ $menu->name }}</a>
                    </span>
                    <div class="collapse ps-3" id="t2menu-{{ $menu->id }}">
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
            <a class="t2-apply t2-apply-mobile" href="{{ route('contact') }}"><i class="fas fa-pen"></i> Apply Now</a>
        </div>
    </div>
</header>
