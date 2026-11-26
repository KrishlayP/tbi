@php
    $user = $authUser ?? Auth::user();
    $userRoles = $userRoles ?? Session::get('cached_user_roles') ?? $user->roles()->pluck('name')->toArray();
    $isIncubatee = in_array('Incubatees', $userRoles);
    $associatedProgram = Session::get('associated_program');
    $isAdmin = in_array($user->role_name, ['HR', 'Admin']) || !empty(array_intersect($userRoles, ['HR', 'Admin']));
@endphp

<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <div class="sidebar-inner slimscroll">
        <div class="sidebar-mobile-brand">
            <a href="{{ route('home') }}" aria-label="SIIC IIT Kanpur dashboard">
                <img src="{{ URL::to('assets/img/siic-logo-header.png') }}" alt="SIIC IIT Kanpur">
            </a>
            <button class="sidebar-mobile-close" type="button" aria-label="Close navigation"><i class="la la-times"></i></button>
        </div>
        <nav id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="{{ set_active(['home', 'em/dashboard']) }}">
                    <a href="{{ route('home') }}"><i class="la la-home"></i><span>Dashboard</span></a>
                </li>

                @if($isIncubatee)
                    <li class="{{ set_active(['program/programapplication', 'incubation/applicationform']) }}">
                        <a href="{{ !is_null($associatedProgram) ? route('program/programapplication') : route('incubation/applicationform') }}"><i class="la la-file-text"></i><span>Applications</span></a>
                    </li>
                @else
                    <li class="{{ set_active(['program/programdetails', 'program/programapplication']) }} submenu">
                        <a href="#"><i class="la la-file-text"></i><span>Program Application</span><span class="menu-arrow"></span></a>
                        <ul style="{{ request()->is('program/programdetails') || request()->is('program/programapplication') ? 'display:block' : 'display:none' }}">
                            <li><a class="{{ set_active(['program/programdetails']) }}" href="{{ route('program/programdetails') }}">Programs List</a></li>
                            <li><a class="{{ set_active(['program/programapplication']) }}" href="{{ route('program/programapplication') }}">New Applications</a></li>
                        </ul>
                    </li>
                    <li class="{{ set_active(['incubation/applicationform', 'rejected/startups', 'centralised/startups', 'graduated/startups', 'expired/startups']) }} submenu">
                        <a href="#"><i class="la la-layer-group"></i><span>Direct Application</span><span class="menu-arrow"></span></a>
                        <ul style="{{ request()->is('incubation/applicationform') || request()->is('rejected/startups') || request()->is('centralised/startups') || request()->is('graduated/startups') || request()->is('expired/startups') ? 'display:block' : 'display:none' }}">
                            <li><a class="{{ set_active(['incubation/applicationform']) }}" href="{{ route('incubation/applicationform') }}">New Applications</a></li>
                            <li><a class="{{ set_active(['rejected/startups']) }}" href="{{ route('rejected/startups') }}">Rejected Applications</a></li>
                            <li><a class="{{ set_active(['centralised/startups']) }}" href="{{ route('centralised/startups') }}">Incubated Startups</a></li>
                            <li><a class="{{ set_active(['graduated/startups']) }}" href="{{ route('graduated/startups') }}">Graduated Startups</a></li>
                            <li><a class="{{ set_active(['expired/startups']) }}" href="{{ route('expired/startups') }}">Expired Startups</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('home') }}#reports"><i class="la la-bar-chart"></i><span>Reports</span></a></li>
                @endif

                @if($isAdmin)
                    <li class="menu-title"><span>Administration</span></li>
                    <li class="{{ set_active(['search/user/list', 'activity/log', 'activity/login/logout']) }} submenu">
                        <a href="#"><i class="la la-users"></i><span>Users &amp; Roles</span><span class="menu-arrow"></span></a>
                        <ul style="{{ request()->is('search/user/list') || request()->is('activity/log') || request()->is('activity/login/logout') ? 'display:block' : 'display:none' }}">
                            <li><a class="{{ set_active(['search/user/list', 'userManagement']) }}" href="{{ route('userManagement') }}">All Users</a></li>
                            <li><a class="{{ set_active(['activity/log']) }}" href="{{ route('activity/log') }}">Activity Log</a></li>
                            <li><a class="{{ set_active(['activity/login/logout']) }}" href="{{ route('activity/login/logout') }}">Login Activity</a></li>
                        </ul>
                    </li>
                @endif

                @unless($user->role_name == 'Admin')
                    <li class="{{ set_active(['change/password']) }}">
                        <a href="{{ route('change/password') }}"><i class="la la-lock"></i><span>Change Password</span></a>
                    </li>
                @endunless
            </ul>
        </nav>
        <div class="sidebar-profile">
            <span class="sidebar-profile-avatar"><img onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'" src="{{ route('images.show', ['filename' => $authUser->avatar]) }}" alt="{{ $authUser->name }}"></span>
            <span class="sidebar-profile-copy"><strong>{{ Session::get('name') }}</strong><small>{{ $authUser->role_name ?? 'User' }}</small></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-logout" type="submit" title="Logout" aria-label="Logout"><i class="la la-sign-out"></i></button>
            </form>
        </div>
    </div>
</aside>
