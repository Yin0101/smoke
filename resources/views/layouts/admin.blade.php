<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->

        <link href="{{ asset_admin('css/coreui-bootstrap.css') }}" rel="stylesheet">

        @vite(['resources/sass/admin.scss'])

        <link href="{{ asset_admin('css/media-library.css') }}" rel="stylesheet">
        <link href="{{ asset_admin('css/styles.css') }}" rel="stylesheet">
        @yield('css')
        <script>
            var config = {!! isset($config) ? json_encode($config) : "null" !!};
            var record = {!! (isset($record) && $config['route_section'] == 'detail') ? $record->toJson() : "null" !!};
            var records = {!! isset($records) ? json_encode(method_exists($records, 'items') ? $records->items() : $records->toArray()) : '[]' !!};
            var languages = @json($languages ?? null);
            var medias = @json($medias ?? null);
        </script>
    </head>
    <body class="{{ auth()->check() ? 'logged' : 'not-logged' }}">
        @auth
        <div class="sidebar sidebar-light sidebar-fixed" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <a class="header-brand" href="{{ route('admin.home.detail') }}">
                        <img src="{{ $config['cms_logo_path'] }}" alt="">
                    </a>
                </div>
            </div>
            @if(isset($config['menus']))
                @include('admin.base.menu')
            @endif

            <div class="sidebar-footer d-none d-md-flex">
            <div class="app-version">CMS Version: v{{ config('app.version') }}</div>
          </div>
        </div>
        @endauth
        <div id="app"  class="wrapper d-flex flex-column min-vh-100">
            <header class="header header-sticky p-0 {{ auth()->check() ? 'mb-3' : '' }}">
                <div class="container-fluid {{ auth()->check() ? 'px-4' : 'ps-3 pe-4' }}">
                    @guest
                    <div class="sidebar-brand">
                        <a class="header-brand" href="{{ route('admin.home.detail') }}">
                            <img src="{{ \App\SystemSetting::getCmsLogoPath() }}" alt="">
                        </a>
                    </div>
                    @endguest

                    @auth
                        <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
                            <span class="icon icon-lg">
                                <i class="cil-menu"></i>
                            </span>
                        </button>
                    @endauth
                    
                    @auth
                        <ul class="header-nav ms-auto">
                            <li class="nav-item">
                                <span class="nav-link">Hi, {{ Auth::user()->name }}</span>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-inline-block" href="{{ route('admin.user.detail', auth()->ID()) }}">
                                    <i class="fa fa-user-circle fa-lg"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" target="_blank" href="{{ route('index') }}">
                                    {{ __('Site Home') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                            </li>
                        </ul>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <ul class="header-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" target="_blank" href="{{ route('index') }}">
                                    {{ __('Site Home') }}
                                </a>
                            </li>
                        </ul>
                    @endauth
                </div>
                @if(isset($config['breadcrumb']) || isset($config['breadcrumb_section']))
                <div class="container-fluid px-4">
                    <div class="breadcrumb-row d-flex justify-content-between align-items-center w-100">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb my-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.home.detail') }}">Admin</a>
                                </li>

                                @if(isset($config['breadcrumb_section']) && $config['show_main_breadcrumb'])
                                <li class="breadcrumb-item">
                                    <a href="{{ Route::has('admin.' . $config['breadcrumb_section'] . '.listing') ? route('admin.' . $config['breadcrumb_section'] . '.listing', request()->query()) : '' }}">{{ $config['breadcrumb_page_name'] }}</a>
                                </li>
                                @endif

                                @if(isset($config['breadcrumb']))
                                    @foreach($config['breadcrumb'] as $breadcrumb)
                                    <li class="breadcrumb-item">
                                        <a href="{{ $breadcrumb['link'] }}">{{ $breadcrumb['title'] }}</a>
                                    </li>
                                    @endforeach
                                @endif

                                @if(!isset($records) && isset($record))
                                <li class="breadcrumb-item active">{{ $record->id ? ($record->title ?? 'Detail') : 'Add New' }}</li>
                                @endif
                            </ol>
                        </nav>
                        <div class="button-row">
                            @yield('buttons')
                        </div>
                    </div>
                </div>
                @endif

               
            </header>
            <div class="body flex-grow-1 px-4">
                <main class="main">
                    <div class="container-fluid px-0">
                        @if (session('status'))
                            @if (session('status') == 'success')
                            <div class="alert alert-success">
                                <div>{{ session('message') ?? 'Save Successfully!' }}</div>
                                @if($actions_html = session('actions_html'))
                                <div>{!! $actions_html !!}</div>
                                @endif
                            </div>
                            @endif

                            @if (session('status') == 'failure')
                            <div class="alert alert-danger">{{ session('message') ?? 'Save Failure.' }}</div>
                            @endif
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif

                        <div id="app-content">
                            @yield('content')
                        </div>
                        
                    </div>
                </main>
                @auth
                    @if(isset($config['route_action']) && $config['route_action'] == 'detail')
                    <div v-cloak class="media-manager-popup" :data-active="mediaManagerShown">
                        <div class="modal-wrapper">
                            <div class="modal-container">
                                <div class="container">
                                    <media-manager id="media-manager" ref="manager" :isSingle="mediaManagerIsSingle" watermark="{{ (config('appcustom.watermark')) }}" :root-id="0" last-browse-folder-id="{{ session('lastBrowseFolderId') }}"></media-manager> 
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endauth
            </div>

            <footer class="footer px-4 mt-3">
                <div>
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}.</span>
                </div>
                <div class="ms-auto">
                    <span>Powered by</span> <a href="https://ysd.hk">YSD</a>
                </div>
            </footer>
        </div>
        <script>window.mixins = [];</script>
        @yield('js-before')
        <script src="{{ asset_admin('js/tinymce/tinymce.min.js') }}"></script>
        @vite(['resources/js/admin.js'])
        <script src="{{ asset_frontend('js/jquery.bpopup.min.js') }}" defer></script>
        <script src="{{ asset_admin('js/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset_admin('js/jquery.validate.additional-methods.min.js') }}" defer></script>
        <script src="{{ asset_admin('js/bulk-actions.js') }}" defer></script>
        <script src="{{ asset_admin('js/main.js') }}" defer></script>
        @yield('js')
    </body>
</html>
