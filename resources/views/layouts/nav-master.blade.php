<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">
            <li class="nav-header">
                <div class="dropdown profile-element">
                    <img alt="image" class="rounded-circle" src="{{ asset('image/user.png') }}" width="48" height="48"/>
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="block m-t-xs font-bold">{{ auth()->user()->nickname ?? auth()->user()->full_name }}</span>
                        <span class="text-muted text-xs block">
                            NPK: {{ auth()->user()->npk }} ({{ strtoupper(auth()->user()->role) }})
                            <b class="caret"></b>
                        </span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                <div class="logo-element">
                    AJI
                </div>
            </li>

            <!-- Dashboard -->
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="fa fa-th-large"></i> <span class="nav-label">Dashboard</span>
                </a>
            </li>

            <!-- Production (Operator / Admin / Leader / Viewer) -->
            @if(auth()->user()->hasAnyRole(['operator', 'admin', 'leader', 'viewer']))
            <li class="{{ request()->routeIs('production.*') ? 'active' : '' }}">
                <a href="{{ route('production.index') }}">
                    <i class="fa fa-cogs"></i> <span class="nav-label">Production E-Ticket</span>
                </a>
            </li>
            @endif

            <!-- Pulling (Pulling / Admin / Leader / Viewer) -->
            @if(auth()->user()->hasAnyRole(['pulling', 'admin', 'leader', 'viewer']))
            <li class="{{ request()->routeIs('pulling.*') ? 'active' : '' }}">
                <a href="{{ route('pulling.index') }}">
                    <i class="fa fa-truck"></i> <span class="nav-label">Pulling Validation</span>
                </a>
            </li>
            @endif

            <!-- Leader Approval (Leader / Admin / Viewer) -->
            @if(auth()->user()->hasAnyRole(['leader', 'admin', 'viewer']))
            <li class="{{ request()->routeIs('leader.*') ? 'active' : '' }}">
                <a href="{{ route('leader.index') }}">
                    <i class="fa fa-check-circle"></i> <span class="nav-label">Leader Review</span>
                </a>
            </li>
            @endif

            <!-- MARIS (MARIS / Admin / Viewer) -->
            @if(auth()->user()->hasAnyRole(['maris', 'admin', 'viewer']))
            <li class="{{ request()->routeIs('maris.*') ? 'active' : '' }}">
                <a href="{{ route('maris.index') }}">
                    <i class="fa fa-file-text"></i> <span class="nav-label">MARIS & Closing</span>
                </a>
            </li>
            @endif

            <!-- Monitoring (Semua Role) -->
            <li class="{{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                <a href="{{ route('monitoring.index') }}">
                    <i class="fa fa-desktop"></i> <span class="nav-label">Monitoring Tiket</span>
                </a>
            </li>

            <!-- Master Data Dropdown (Admin / MARIS) -->
            @if(auth()->user()->hasAnyRole(['admin', 'maris']))
            <li class="{{ request()->routeIs(['master_parts.*', 'members.*']) ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-database"></i> <span class="nav-label">Master Data</span>
                    <span class="fa arrow"></span>
                </a>
                <ul class="nav nav-second-level collapse {{ request()->routeIs(['master_parts.*', 'members.*']) ? 'in' : '' }}">
                    <li class="{{ request()->routeIs('master_parts.*') ? 'active' : '' }}">
                        <a href="{{ route('master_parts.index') }}"><i class="fa fa-cube"></i> Master Part (BOM)</a>
                    </li>
                    @if(auth()->user()->isRole('admin'))
                    <li class="{{ request()->routeIs('members.*') ? 'active' : '' }}">
                        <a href="{{ route('members.index') }}"><i class="fa fa-users"></i> User & Karyawan</a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            <!-- Report (Semua Role) -->
            <li class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <a href="{{ route('reports.index') }}">
                    <i class="fa fa-bar-chart"></i> <span class="nav-label">Laporan SFG</span>
                </a>
            </li>
        </ul>
    </div>
</nav>