<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item {{ Request::is('/') || Request::is('home') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('') }}/">
                <i class="ti-home menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('registration') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('registration') }}">
                <i class="ti-write menu-icon"></i>
                <span class="menu-title">Registration Form</span>
            </a>
        </li>

        {{-- @if (Auth::user()->role <= 1) --}}
        <li class="nav-item {{ Request::is('call-attendance') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('call-attendance') }}">
                <i class="ti-write menu-icon"></i>
                <span class="menu-title">Call Attendance Form</span>
            </a>
        </li>
        {{-- @endif --}}

        <li class="nav-item" {{ Request::is('/new-customer') ? 'active' : '' }}>
            <a class="nav-link" href="{{ url('new-customer') }}">
                <i class="ti-write menu-icon"></i>
                <span class="menu-title">New Lead</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('sap-webid-customers') }}">
                <i class="ti-settings menu-icon"></i>
                <span class="menu-title">Customers</span>
            </a>
        </li>
        @if (Auth::user()->role != 6)
            <li class="nav-item" {{ Request::is('opportunities') ? 'active' : '' }}>
                <a class="nav-link" href="{{ url('opportunities') }}">
                    <i class="ti-write menu-icon"></i>
                    <span class="menu-title">Opportunities</span>
                </a>
            </li>
        @endif

        @if (Auth::user()->role != 6)
            <li
                class="nav-item {{ Request::is('quotations', 'new-quotation', 'quotation/*', 'edit-quotation/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('quotations') }}">
                    <i class="ti-layers-alt menu-icon"></i>
                    <span class="menu-title">Quotations</span>
                </a>
            </li>
        @endif

        @if (Auth::user()->role != 6)
            <li
                class="nav-item {{ Request::is('saleorders', 'new-saleorder', 'saleorder/*', 'edit-saleorder/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('saleorders') }}">
                    <i class="ti-layers-alt menu-icon"></i>
                    <span class="menu-title">Sales Orders</span>
                </a>
            </li>
        @endif

        @if (in_array(Auth::user()->role, [1, 2, 3, 4, 5]))
            <li
                class="nav-item {{ Request::is('price-requests', 'new-price-request', 'price-request/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('price-requests') }}">
                    <i class="ti-write menu-icon"></i>
                    <span class="menu-title">Price Request</span>
                </a>
            </li>
        @endif
        
        <li class="nav-item">
            <a class="nav-link" href="{{ url('items') }}">
                <i class="ti-layers-alt menu-icon"></i>
                <span class="menu-title">Item Master</span>
            </a>
        </li>


        @if (Auth::user()->role <= 1)
            <li class="nav-item">
                <a class="nav-link" href="{{ url('users') }}">
                    <i class="ti-user menu-icon"></i>
                    <span class="menu-title">Users</span>
                </a>
            </li>
        @endif


        @if (Auth::user()->role <= 1)
            <li class="nav-item">
                <a class="nav-link" href="{{ url('user_assigned') }}">
                    <i class="ti-user menu-icon"></i>
                    <span class="menu-title">Manging Team</span>
                </a>
            </li>
        @endif

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false"
                aria-controls="ui-basic">
                <i class="ti-palette menu-icon"></i>
                <span class="menu-title">Reports</span>
                <i class="menu-arrow"></i>
            </a>

            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">

                    @if (in_array(Auth::user()->role, [1, 6]) ||
                            Auth::user()->name == 'B. Ravi-AMP' ||
                            Auth::user()->name == 'PVS Nehru-AMP')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('opportunity-reports') }}">
                                Opportunity Reports
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('sap-sales-excel') }}">
                            Sales Reports
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('sap-consolidate-report') }}">
                            Os Consolidate Reports
                        </a>
                    </li>

                    <!--------------22-05-2026------------------>
                    @if (Auth::user()->role <= 1 ||
                            Auth::user()->name == 'B. Ravi-AMP' ||
                            Auth::user()->name == 'PVS Nehru-AMP' ||
                            // Auth::user()->name == 'Tuhin-BLR' ||
                            Auth::user()->name == 'Mukesh - AMP' ||
                            Auth::user()->name == 'K.Naveen-AMP' ||
                            Auth::user()->name == 'Venkat-AMP' ||
                            Auth::user()->name == 'davidsamuel-BLR' ||
                            Auth::user()->role <= 6)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('sales-ct-grouptype') }}">
                                CT Reports
                            </a>
                        </li>
                    @endif

                    <!--------------28-05-2026------------------>
                    @if (Auth::user()->role <= 1 || Auth::user()->role <= 6)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('sales-top-bottom-reports') }}">
                                Bottom Line Reports
                            </a>
                        </li>
                    @endif


                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('warranty_refresh_report') }}">Refresh Report</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('accounts_report') }}">
                            Account Details Report
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('apple-sales') }}">
                            Apple Sales Report
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('check-in-out-reports') }}">
                            Check In-Out Reports
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('open-sales-orders') }}">
                            Open Sales Orders
                        </a>
                    </li>

                </ul>
            </div>
        </li>


        <li style="margin:0 auto; position:fixed; padding:0px 0px 8px 40px; bottom:0;"><img
                src="https://c360.zone/aarnext/images/360_logo1.png" class="me-2" alt="logo" width="90"
                style="background:#ffffff; padding:4px 10px; border-radius:8px;"></li>

    </ul>
</nav>
