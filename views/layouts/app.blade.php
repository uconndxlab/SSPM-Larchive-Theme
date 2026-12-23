<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title_prefix'){{ config('app.name', 'Larchive') }}</title>
    <link rel="icon" href="{{ \App\Support\Theme::asset('assets/favicon.ico') }}">

    <!-- Bootstrap (local v5.3.8 from theme) -->
    <link rel="stylesheet" href="{{ \App\Support\Theme::asset('bootstrap/css/bootstrap.min.css') }}">

    <!-- Theme CSS (provided by theme package) -->
    <link rel="stylesheet" href="{{ \App\Support\Theme::asset('css/extended-bootstrap.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Theme::asset('css/styles.css') }}?v={{ filemtime(public_path('themes/SSPM-Larchive-Theme/css/styles.css')) }}">

    <!-- Bootstrap icons (used by theme) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    @stack('head')
</head>
<body class="@yield('body_class')" data-items-url="{{ route('items.index') }}">
    {{-- SSPM-style header/navigation (theme-provided) --}}
    <header class="site-header bg-white">
        <div class="d-flex justify-content-between flex-wrap align-items-center column-gap-3 py-3 container">
            @php
                $themeInfo = \App\Support\Theme::get(\App\Support\Theme::active());
                $themeFolder = $themeInfo['folder'] ?? \App\Support\Theme::active();
                $logoCandidates = [
                    public_path("themes/{$themeFolder}/logo.png"),
                    public_path("themes/{$themeFolder}/logo.svg"),
                    public_path("themes/{$themeFolder}/assets/logo.png"),
                    public_path("themes/{$themeFolder}/assets/logo.svg"),
                ];
                $logoPath = null;
                foreach ($logoCandidates as $c) {
                    if (file_exists($c)) {
                        $logoPath = ltrim(str_replace('\\', '/', str_replace(public_path() . DIRECTORY_SEPARATOR, '', $c)), '/');
                        break;
                    }
                }
            @endphp

            <a class="d-flex align-items-end text-decoration-none pointer" href="{{ route('home') }}">
                @if($logoPath)
                    <img class="museum-logo" src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}" />
                @else
                    <h1 class="letters-tight head-h1 fs-head text-grey">SING<span style="margin-left: 4px">SING</span></h1>
                    <span class="letters-tight head-prison fs-md text-grey ms-1">
                        PRISON
                        <br />
                        MUSEUM
                    </span>
                @endif
            </a>

            <div class="admin-info position-relative d-flex align-items-center gap-2">
                @auth
                    <span class="admin-name ms-0 ms-sm-auto">{{ Auth::user()->name }}</span>
                    <span class="admin-title author ms-0 me-auto ms-sm-auto me-sm-auto text-white rounded-1 py-1 px-2">{{ Auth::user()->isAdmin() ? 'Admin' : (Auth::user()->isContributor() ? 'Author' : 'User') }}</span>
                @endauth

                <button type="button" class="rounded-2 pointer hamburg-wrap bg-off-white d-flex justify-content-center align-items-center" aria-label="Open navigation" aria-expanded="false">
                    <i class="bi bi-list text-grey fs-4" aria-hidden="true"></i>
                </button>

                {{-- Theme navigation; header.js controls its open state. --}}
                <div class="hamburg-popup position-absolute bg-white">
                    <div class="list-unstyled hamburg-menu mb-0 w-100">
                        <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('home') }}">Home</a>
                        <a tabindex="-1" class="d-block text-grey text-decoration-none px-4 py-2" href="{{ route('about') }}">About the Project</a>
                        <a tabindex="-1" class="d-block text-grey text-decoration-none px-4 py-2" href="{{ route('items.index') }}">Full Archive</a>
                        <a tabindex="-1" class="d-block text-grey text-decoration-none px-4 py-2" href="{{ route('collections.index') }}">Collections</a>
                        <a tabindex="-1" class="d-block text-grey text-decoration-none px-4 py-2" href="{{ route('exhibits.index') }}">Exhibitions</a>
                        @guest
                            <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('login') }}">Admin Login</a>
                        @else
                            <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('profile.show') }}">My Profile</a>
                            @if(Auth::user()->isContributor() || Auth::user()->isAdmin())
                                <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('admin.items.workspace') }}">Items Workspace</a>
                            @endif
                            @if(Auth::user()->isAdmin())
                                <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('admin.users.index') }}">Users</a>
                                <a tabindex="-1" class="w-100 h-100 d-block text-grey text-decoration-none fs-md-sm text-start px-4 py-2 pointer" href="{{ route('admin.settings.theme') }}">Theme Settings</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button tabindex="-1" type="submit" class="w-100 d-block text-grey fs-md-sm text-start px-4 py-2 pointer border-0">Logout</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @include('partials.flash')
        </div>
        @yield('content')
    </main>

    {{-- Simple footer copied from theme assets (keeps look consistent) --}}
    <footer class="site-footer bg-grey-dark text-white">
        <div class="container">
            <div class="row gx-lg-5 gy-4">
                <div class="col-12 col-md-4">
                    <div class="footer-title">
                        @if($logoPath)
                            <img class="museum-logo" src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}">
                        @else
                            <span class="fs-lg">Sing Sing Prison Museum</span>
                        @endif
                    </div>
                    <div class="footer-contact">
                        <h2 class="footer-heading">Address</h2>
                        <address>Sing Sing Prison Museum Office<br>30 State Street<br>Ossing, New York 10562</address>
                    </div>

                    <div class="footer-contact">
                        <h2 class="footer-heading">Telephone</h2>
                        <a class="footer-link" href="tel:+19142365407">+1 914-236-5407</a>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <h2 class="footer-heading">Explore</h2>
                    <div>
                        <ul class="list-unstyled footer-ul mb-4">
                            <li><a href="{{ route('home') }}#collections" class="footer-link">Full Archive</a></li>
                            <li><a href="{{ route('collections.index') }}" class="footer-link">Collections</a></li>
                            <li><a href="{{ route('exhibits.index') }}" class="footer-link">Exhibitions</a></li>
                            <li><a href="{{ route('about') }}" class="footer-link">About the Project</a></li>
                            <li><a href="#" class="footer-link">Donate</a></li>
                            <li><a href="https://www.singsingprisonmuseum.org/contact.html" class="footer-link">Contact</a></li>
                            <li><a href="https://www.singsingprisonmuseum.org/" class="footer-link">Full SSPM Website</a></li>
                        </ul>

                        <div class="socials d-flex justify-content-start gap-2">
                            <a href="#" class="social"><i class="footer-icon bi bi-linkedin fs-lg text-white"></i></a>
                            <a href="#" class="social"><i class="footer-icon bi bi-facebook fs-lg text-white"></i></a>
                            <a href="#" class="social"><i class="footer-icon bi bi-twitter-x fs-lg text-white"></i></a>
                            <a href="#" class="social"><i class="footer-icon bi bi-instagram fs-lg text-white"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div>
                        <h2 class="footer-heading">Newsletter sign-up</h2>
                        <form action="#" method="post" class="d-flex flex-column">
                            <label for="email" class="w-fit grotesk-reg fs-body">Email Address</label>
                            <input type="email" id="email" name="email" class="w-100 border-0 rounded-2 px-3 py-2">
                            <button class="full-button bg-purple mt-4 text-white">Get in touch <i class="bi bi-arrow-right-short" aria-hidden="true"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Core scripts (keep HTMX/Sortable used by app) -->
    <script src="{{ \App\Support\Theme::asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    <script>
        document.body.addEventListener('htmx:configRequest', (event) => {
            event.detail.headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
        });
    </script>

    <!-- Theme scripts (loaded after core libs) -->
    <script src="{{ \App\Support\Theme::asset('js/header.js') }}"></script>
    <script src="{{ \App\Support\Theme::asset('js/main.js') }}?v={{ filemtime(public_path('themes/SSPM-Larchive-Theme/js/main.js')) }}"></script>

    @stack('scripts')
</body>
</html>
