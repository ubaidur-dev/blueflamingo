<nav class="navbar navbar-light navbar-vertical navbar-expand-xl navbar-vibrant">
    <script>
        var navbarStyle = localStorage.getItem("navbarStyle");
        if (navbarStyle && navbarStyle !== 'transparent') {
            document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
        }
    </script>
    <div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">

            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip"
                    data-bs-placement="left" title="Toggle Navigation"><span class="navbar-toggle-icon"><span
                        class="toggle-line"></span></span></button>

        </div>
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <div class="d-flex align-items-center py-3">@php
                    $dashboardFaviconUrl = optional(\App\Models\Setting::where('key', 'favicon')->first())->getFirstMediaUrl('logos');
@endphp
                @if ($dashboardFaviconUrl)
                    <img class="me-2" src="{{ $dashboardFaviconUrl }}" alt="Logo"
                         width="40" style="object-fit:contain;">
                @else
                    <img class="me-2" src="{{ asset('admin/assets/img/icons/spot-illustrations/falcon.png') }}"
                         alt="" width="40">
                @endif
                <span
                    class="font-sans-serif ">{{ \App\Models\Setting::getValue('dashboard_title', 'Dashboard') }}</span>
            </div>
        </a>
    </div>
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar"
             style="background-color: {{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }} !important;">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                
                @can('view_dashboard')
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span
                                    class="fas fa-chart-pie"></span></span><span
                                class="nav-link-text ps-1">Dashboard</span>
                        </div>
                    </a>
                </li>
                @endcan

                
                @if (Auth::user()?->hasRole('developer'))
                    <li class="nav-item">
                        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                            <div class="col-auto navbar-vertical-label">Page Builder</div>
                            <div class="col ps-0">
                                <hr class="mb-0 navbar-vertical-divider">
                            </div>
                        </div>
                        <a class="nav-link {{ request()->is('admin/cms-builder/pages*') ? 'active' : '' }}"
                           href="{{ route('admin.cms-builder.pages.index') }}">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon"><span class="fas fa-envelope-open"></span></span>
                                <span class="nav-link-text ps-1">Pages</span>
                            </div>
                        </a>
                    </li>
                @endif

                
                @canany(['view_cmspage', 'view_page'])
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Website CMS
                        </div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator
                    {{ request()->is('admin/cms-builder/cms-pages/*/view') ? 'active' : '' }}"
                       href="#cms-builder" role="button" data-bs-toggle="collapse" aria-expanded="false"
                       aria-controls="cms-builder">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-file-alt"></span></span>
                            <span class="nav-link-text ps-1">Website Pages</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{ request()->is('admin/cms-builder/cms-pages/*/view') ? 'show' : '' }}"
                        id="cms-builder">
                        @forelse ($pages as $cmsPage)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/cms-builder/cms-pages/' . $cmsPage->id . '/view') ? 'active' : '' }}"
                                   href="{{ route('admin.cms-builder.pages.listable-sections.index', $cmsPage->id) }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">{{ $cmsPage->name }}</span>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="nav-item">
                                <span class="nav-link disabled" style="cursor: default; opacity: .6;">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">No pages</span>
                                    </div>
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>
                @endcanany

                
                @includeIf('ecommerce::partials.sidebar-section')

                
                @includeIf('email-marketing::partials.sidebar-section')

                
                @includeIf('multivendor::partials.sidebar-section')

                @includeIf('forum::partials.sidebar-section')

                
                @includeIf('chatbot::partials.sidebar-section')

                
                @includeIf('services::partials.sidebar-section')

                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/contact-submissions*') ? 'active' : '' }}"
                       href="{{ route('admin.contact-submissions.index') }}">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-inbox"></span></span>
                            <span class="nav-link-text ps-1">Contact Submissions</span>
                        </div>
                    </a>
                </li>

                
                <li class="nav-item">
                    <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNavBlogs">
                        <li class="nav-item">
                            <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                <div class="col-auto navbar-vertical-label">Blogs</div>
                                <div class="col ps-0">
                                    <hr class="mb-0 navbar-vertical-divider">
                                </div>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link dropdown-indicator {{ request()->is('admin/blog-categories*') ? 'active' : '' }}"
                               href="#blog_categories" role="button" data-bs-toggle="collapse"
                               aria-expanded="{{ request()->is('admin/blog-categories*') ? 'true' : 'false' }}"
                               aria-controls="blog_categories">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-list"></span></span>
                                    <span class="nav-link-text ps-1">Blog Categories</span>
                                </div>
                            </a>
                            <ul class="nav collapse {{ request()->is('admin/blog-categories*') ? 'show' : '' }}"
                                id="blog_categories">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blog-categories') ? 'active' : '' }}"
                                       href="{{ route('admin.blog-categories.index') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">All Blog Categories</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blog-categories/create*') ? 'active' : '' }}"
                                       href="{{ route('admin.blog-categories.create') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">Create New Blog Category</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link dropdown-indicator {{ request()->is('admin/blog-tags*') ? 'active' : '' }}"
                               href="#blog_tags" role="button" data-bs-toggle="collapse"
                               aria-expanded="{{ request()->is('admin/blog-tags*') ? 'true' : 'false' }}"
                               aria-controls="blog_tags">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-tags"></span></span>
                                    <span class="nav-link-text ps-1">Blog Tags</span>
                                </div>
                            </a>
                            <ul class="nav collapse {{ request()->is('admin/blog-tags*') ? 'show' : '' }}"
                                id="blog_tags">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blog-tags') ? 'active' : '' }}"
                                       href="{{ route('admin.blog-tags.index') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">All Blog Tags</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blog-tags/create*') ? 'active' : '' }}"
                                       href="{{ route('admin.blog-tags.create') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">Create New Blog Tag</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link dropdown-indicator {{ request()->is('admin/blogs*') ? 'active' : '' }}"
                               href="#blogs" role="button" data-bs-toggle="collapse"
                               aria-expanded="{{ request()->is('admin/blogs*') ? 'true' : 'false' }}"
                               aria-controls="blogs">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-newspaper"></span></span>
                                    <span class="nav-link-text ps-1">Blogs</span>
                                </div>
                            </a>
                            <ul class="nav collapse {{ request()->is('admin/blogs*') ? 'show' : '' }}"
                                id="blogs">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blogs') ? 'active' : '' }}"
                                       href="{{ route('admin.blogs.index') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">All Blogs</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/blogs/create*') ? 'active' : '' }}"
                                       href="{{ route('admin.blogs.create') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">Create New Blog</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                @if ($modules->count() > 0)
                    @can('view_listablesection')
                    <li class="nav-item">
                        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                            <div class="col-auto navbar-vertical-label">Modules</div>
                            <div class="col ps-0">
                                <hr class="mb-0 navbar-vertical-divider">
                            </div>
                        </div>
                    </li>

                    @foreach ($modules as $module)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/pages/' . $module->id . '*') ? 'active' : '' }}"
                               href="{{ route('admin.cms-builder.pages.listable-sections.index', $module->id) }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon">
                                        <span class="{{ $module->icon ?? 'far fa-file' }}"></span>
                                    </span>
                                    <span class="nav-link-text ps-1">{{ $module->name }}</span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                    @endcan
                @endif

                
                @canany(['view_setting', 'view_profilesetting', 'view_permission', 'view_role', 'view_user'])
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Settings</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    
                    @canany(['view_setting', 'view_profilesetting'])
                    <a class="nav-link dropdown-indicator" href="#settings-menu" role="button"
                       data-bs-toggle="collapse"
                       aria-expanded="{{ request()->is('admin/settings*') || request()->is('admin/profile-settings*') ? 'true' : 'false' }}"
                       aria-controls="settings-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-cog"></span></span>
                            <span class="nav-link-text ps-1">System Settings</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{ request()->is('admin/settings*') || request()->is('admin/profile-settings*') ? 'show' : '' }}"
                        id="settings-menu">
                        @can('view_setting')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}"
                                   href="{{ route('admin.settings.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Website Settings</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                    @endcanany

                    
                    @canany(['view_permission', 'view_role', 'view_user'])
                    <a class="nav-link dropdown-indicator" href="#user-management" role="button"
                       data-bs-toggle="collapse"
                       aria-expanded="{{ request()->is('admin/permissions*') || request()->is('admin/roles*') || request()->is('admin/users*') || request()->is('admin/assign-permissions*') ? 'true' : 'false' }}"
                       aria-controls="user-management">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-users-cog"></span></span>
                            <span class="nav-link-text ps-1">User Management</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{ request()->is('admin/permissions*') || request()->is('admin/roles*') || request()->is('admin/users*') || request()->is('admin/assign-permissions*') ? 'show' : '' }}"
                        id="user-management">
                        @can('view_permission')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/permissions*') ? 'active' : '' }}"
                                   href="{{ route('admin.permissions.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Permissions</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                        @can('view_role')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/roles*') ? 'active' : '' }}"
                                   href="{{ route('admin.roles.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Roles</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                        @can('view_user')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}"
                                   href="{{ route('admin.users.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Users</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                        @if(Auth::user()?->hasRole('developer'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/assign-permissions*') ? 'active' : '' }}"
                                   href="{{ route('admin.assign-permissions.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Assign Permissions</span>
                                    </div>
                                </a>
                            </li>
                        @endif
                    </ul>
                    @endcanany

                </li>
                @endcanany

                
                @can('view_activitylog')
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Activity Logs</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>
                    <a class="nav-link {{ request()->is('admin/activity-logs*') ? 'active' : '' }}"
                       href="{{ route('admin.activity-logs.index') }}">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-history"></span></span>
                            <span class="nav-link-text ps-1">Activity Logs</span>
                        </div>
                    </a>
                </li>
                @endcan

                @canany(['view_exportlog', 'view_importlog'])
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Import & Export</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#export-menu" role="button"
                       data-bs-toggle="collapse"
                       aria-expanded="{{ request()->is('admin/export/logs*') || request()->is('admin/export/logs*') ? 'true' : 'false' }}"
                       aria-controls="export-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-file-export"></span></span>
                            <span class="nav-link-text ps-1">Import & Export</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/export/logs*') || request()->is('admin/export/logs*') ? 'show' : '' }}"
                        id="export-menu">
                        @can('view_exportlog')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/export/logs*') ? 'active' : '' }}"
                                   href="{{ route('admin.export.logs.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Export Logs</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                        @can('view_importlog')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/export/logs/import-logs') ? 'active' : '' }}"
                                   href="{{ route('admin.export.logs.import.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Import Logs</span>
                                    </div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
                @endcanany
            </ul>
        </div>
    </div>
</nav>

@push('custom-script')
    <script>
        $(document).ready(function () {
            var currentRoute = window.location.href;
            $('.nav-item a').each(function () {
                var linkHref = $(this).attr('href');
                if (currentRoute.indexOf(linkHref) !== -1) {
                    $(this).addClass('active');
                    $(this).closest('ul').addClass('show');
                }
            });
        })
    </script>
@endpush
