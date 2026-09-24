@php
    $navSectionGroup = [
        [
            'heading' => 'Umum',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'fa-home'],
                [
                    'label' => 'Notifikasi',
                    'route' => 'notifications.index',
                    'icon' => 'fa-bell',
                    'badge' => auth()->user()->unreadNotifications()->count() ?: null,
                ],
                ['label' => 'Asisten AI', 'route' => 'ai-chat.index', 'icon' => 'fa-comments-o'],
            ],
        ],
        [
            'heading' => 'ESS',
            'items' => [
                ['label' => 'Pengajuan Cuti', 'route' => 'ess.leave-requests.index', 'icon' => 'fa-calendar'],
                ['label' => 'Absensi', 'route' => 'attendance.index', 'icon' => 'fa-clock-o'],
                ['label' => 'Slip Gaji', 'route' => 'payroll.index', 'icon' => 'fa-money'],
                ['label' => 'Pelatihan', 'route' => 'training.index', 'icon' => 'fa-graduation-cap'],
                ['label' => 'Meeting Room', 'route' => 'meeting-room.index', 'icon' => 'fa-building-o'],
            ],
        ],
    ];

    if (auth()->user()->hasRole(['super-admin', 'hr'])) {
        $navSectionGroup[] = [
            'heading' => 'Payroll',
            'items' => [
                ['label' => 'Rekap & Generate', 'route' => 'payroll.admin.index', 'icon' => 'fa-money'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['super-admin', 'hr', 'ga'])) {
        $navSectionGroup[] = [
            'heading' => 'Operasional Absensi',
            'items' => [
                ['label' => 'Rekap Absensi', 'route' => 'attendance.admin.index', 'icon' => 'fa-clock-o'],
                ['label' => 'Import Data', 'route' => 'attendance.admin.import', 'icon' => 'fa-upload'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['manager', 'super-admin', 'hr'])) {
        $navSectionGroup[] = [
            'heading' => 'Persetujuan',
            'items' => [
                ['label' => 'Cuti', 'route' => 'approvals.leave-requests.index', 'icon' => 'fa-check-square-o'],
                ['label' => 'Rekrutmen', 'route' => 'recruitment.approval.index', 'icon' => 'fa-user-plus'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['super-admin', 'hr', 'ga'])) {
        $navSectionGroup[] = [
            'heading' => 'Data Master',
            'items' => [
                ['label' => 'Divisi', 'route' => 'master.divisions.index', 'icon' => 'fa-sitemap'],
                ['label' => 'Departemen', 'route' => 'master.departments.index', 'icon' => 'fa-building-o'],
                ['label' => 'Sub-Departemen', 'route' => 'master.sub-departments.index', 'icon' => 'fa-sitemap'],
                ['label' => 'Jabatan', 'route' => 'master.positions.index', 'icon' => 'fa-briefcase'],
                ['label' => 'Shift', 'route' => 'master.shifts.index', 'icon' => 'fa-clock-o'],
                ['label' => 'Jadwal Libur', 'route' => 'master.holidays.index', 'icon' => 'fa-calendar-check-o'],
                ['label' => 'Tipe Cuti', 'route' => 'master.leave-types.index', 'icon' => 'fa-check-square-o'],
                ['label' => 'Karyawan', 'route' => 'master.employees.index', 'icon' => 'fa-users'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['super-admin', 'hr'])) {
        $navSectionGroup[] = [
            'heading' => 'Recruitment',
            'items' => [
                ['label' => 'Rekrutmen', 'route' => 'recruitment.index', 'icon' => 'fa-user-plus'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['super-admin', 'hr'])) {
        $navSectionGroup[] = [
            'heading' => 'Training',
            'items' => [
                ['label' => 'Kelola Pelatihan', 'route' => 'training.admin.index', 'icon' => 'fa-graduation-cap'],
            ],
        ];
    }

    if (auth()->user()->hasRole(['super-admin', 'hr', 'ga'])) {
        $navSectionGroup[] = [
            'heading' => 'Operasional GA',
            'items' => [
                ['label' => 'Meeting Room', 'route' => 'meeting-room.admin.index', 'icon' => 'fa-building-o'],
                ['label' => 'GA Log Book', 'route' => 'ga-log-book.index', 'icon' => 'fa-book'],
            ],
        ];
    }
@endphp

<!-- sidebar menu -->
<div class="col-md-3 left_col">
    <div class="left_col scroll-view">

        <div class="navbar nav_title" style="border: 0;">
            <a href="{{ route('dashboard') }}" class="site_title">
                <i class="fa fa-paw"></i> <span>{{ config('app.name', 'HRIS') }}</span>
            </a>
        </div>

        <div class="clearfix"></div>

        <!-- menu profile quick info -->
        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="{{ asset('vendor/gentelella/img/user.png') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>{{ __('Selamat datang,') }}</span>
                <h2>{{ auth()->user()->name }}</h2>
            </div>
        </div>
        <br />

        <!-- sidebar menu -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            @foreach ($navSectionGroup as $group)
                <div class="menu_section">
                    <h3>{{ $group['heading'] }}</h3>
                    <ul class="nav side-menu">
                        @foreach ($group['items'] as $item)
                            <li>
                                <a href="{{ route($item['route']) }}">
                                    <i class="fa {{ $item['icon'] }}"></i>
                                    {{ $item['label'] }}
                                    @if (! empty($item['badge']))
                                        <span class="label label-success pull-right">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <!-- /sidebar menu -->

        <!-- /menu footer buttons -->
        <div class="sidebar-footer hidden-small">
            <a href="{{ route('notifications.index') }}" data-toggle="tooltip" data-placement="top" title="{{ __('Notifikasi') }}">
                <span class="fa fa-bell" aria-hidden="true"></span>
            </a>
            <a href="{{ route('profile.edit') }}" data-toggle="tooltip" data-placement="top" title="{{ __('Profil') }}">
                <span class="fa fa-user" aria-hidden="true"></span>
            </a>
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="{{ __('Keluar') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="fa fa-sign-out" aria-hidden="true"></span>
            </a>
        </div>
        <!-- /menu footer buttons -->

    </div>
</div>
<!-- /sidebar menu -->

<!-- top navigation -->
<div class="top_nav">
    <div class="nav_menu">
        <div class="nav toggle">
            <a id="menu_toggle"><i class="fa fa-bars"></i></a>
        </div>
        <nav class="nav navbar-nav">
            <ul class=" navbar-right">
                <li class="nav-item dropdown open" style="padding-left: 15px;">
                    <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('vendor/gentelella/img/user.png') }}" alt="">
                        {{ auth()->user()->name }}
                        <span class=" fa fa-angle-down"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-usermenu pull-right">
                        <li><a href="{{ route('notifications.index') }}"><i class="fa fa-bell pull-right"></i> {{ __('Notifikasi') }}</a></li>
                        <li><a href="{{ route('profile.edit') }}"><i class="fa fa-user pull-right"></i> {{ __('Profil') }}</a></li>
                        <li>
                            <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa fa-sign-out pull-right"></i> {{ __('Keluar') }}
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>
<!-- /top navigation -->

<form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>