<ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.home.detail') }}" data-section="home">
            <span class="nav-icon">
                <i class="cil-home"></i>
            </span>
            
            <span>Home</span>
        </a>
    </li>
    <li class="nav-title">Pages</li>
    @foreach ($config['menus'] as $menu)
        @if(count($menu['sections']) > 1)
            @if(auth()->user()->hasPermissionIn(array_keys($menu['sections'])))
            <li class="nav-group {{ in_array($config['breadcrumb_section'], array_keys($menu['sections'])) ? 'show' : ''}}">
                <a class="nav-link nav-group-toggle" href="#">
                    <span class="nav-icon">
                        <i class="cil-puzzle"></i>
                    </span>


                    {{ $menu['name'] }}
                </a>
                <ul class="nav-group-items">
                    @foreach ($menu['sections'] as $section => $sectionName) 
                        @if(auth()->user()->hasPermission($section))
                            @if(is_array($sectionName))
                                @foreach($sectionName as $subSection => $subSectionDetail)
                                <li class="nav-item">
                                    <a class="nav-link {{ $config['breadcrumb_section'] == $section ? 'active' : '' }}" data-section="{{ $section }}" data-sub-section="{{ $subSection }}" href="{{ $subSectionDetail['url'] }}">
                                        <span class="nav-icon">
                                            <span class="nav-icon-bullet"></span>
                                        </span>
                                        {{ $subSectionDetail['title'] }}
                                    </a>
                                </li>
                                @endforeach
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ $config['breadcrumb_section'] == $section ? 'active' : '' }}" data-section="{{ $section }}" href="{{ route('admin.' . $section . '.listing') }}">
                                        <span class="nav-icon">
                                            <span class="nav-icon-bullet"></span>
                                        </span>
                                        {{ $sectionName }}
                                    </a>
                                </li>
                            @endif
                        @endif
                    @endforeach
                </ul>
            </li>
            @endif
        @else
            @foreach ($menu['sections'] as $section => $sectionName) 
                @if(auth()->user()->hasPermission($section))
                <li class="nav-item">
                    <a class="nav-link {{ $config['breadcrumb_section'] == $section ? 'active' : '' }}" data-section="{{ $section }}" href="{{ route('admin.' . $section . '.' . (!is_array($sectionName) ? 'listing' : key($sectionName))) }}">
                        <span class="nav-icon">
                            <i class="cil-puzzle"></i>
                        </span>
                        {{ !is_array($sectionName) ? $sectionName : reset($sectionName) }}
                    </a>
                </li>
                @endif
            @endforeach
        @endif
    @endforeach
    <li class="nav-title">Base</li>
    @if(auth()->user()->hasPermission('media_library'))
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'media_library' ? 'active' : '' }}" data-section="media_library" href="{{ route('admin.media_library.index') }}">
            <span class="nav-icon">
                <i class="cil-image"></i>
            </span>
            <span>Media Library</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('translation') && active_langs()->count() > 1)
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'translation' ? 'active' : '' }}" data-section="translation" href="{{ route('admin.translation.listing') }}">
            <span class="nav-icon">
                <i class="cil-language"></i>
            </span>
            <span>Translation</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('user'))
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'user' ? 'active' : '' }}" data-section="user" href="{{ route('admin.user.listing') }}">
            <span class="nav-icon">
                <i class="cil-user"></i>
            </span>
            <span>User</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('role'))
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'role' ? 'active' : '' }}" data-section="role" href="{{ route('admin.role.listing') }}">
            <span class="nav-icon">
                <i class="cil-people"></i>
            </span>
            <span>Role</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('page_redirect'))
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'page_redirect' ? 'active' : '' }}" data-section="page_redirect" href="{{ route('admin.page_redirect.listing') }}">
            <span class="nav-icon">
                <i class="cil-share"></i>
            </span>
            <span>Page Redirect</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('system_setting'))
    <li class="nav-item">
        <a class="nav-link {{ $config['breadcrumb_section'] == 'system_setting' ? 'active' : '' }}" data-section="system_setting" href="{{ route('admin.system_setting.listing') }}">
            <span class="nav-icon">
                <i class="cil-settings"></i>
            </span>
            <span>System Setting</span>
        </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('generate_sitemap'))
    <li class="nav-item">
        <a class="nav-link" target="_blank" data-section="system_setting" href="{{ route('admin.sitemap') }}">
            <span class="nav-icon">
                <i class="cil-sitemap"></i>
            </span>
            <span>Generate Sitemap</span>
            <span class="nav-icon nav-icon-external-link ms-1 me-0">
                <i class="cil-external-link"></i>
            </span>
        </a>
    </li>
    @endif
</ul>
