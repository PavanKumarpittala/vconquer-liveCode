<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item {{ Request::is('/') || Request::is('home') ? 'active' : '' }}">
        <a class="nav-link" href="{{url('')}}/">
          <i class="ti-home menu-icon"></i>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>
      <li class="nav-item"  {{ Request::is('/new-customer') ? 'active' : '' }}>
        <a
          class="nav-link"
          href="{{url('new-customer')}}">
          <i class="ti-write menu-icon"></i>
          <span class="menu-title">New Lead</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{url('sap-webid-customers')}}">
          <i class="ti-settings menu-icon"></i>
          <span class="menu-title">Customers</span>
        </a>
      </li>

      <li class="nav-item"  {{ Request::is('/opportunities') ? 'active' : '' }}>
        <a
          class="nav-link"
          href="{{url('opportunities')}}">
          <i class="ti-write menu-icon"></i>
          <span class="menu-title">Opportunities</span>
        </a>
      </li>


     <li class="nav-item {{ Request::is('quotations', 'new-quotation', 'quotation/*', 'edit-quotation/*') ? 'active' : '' }}">
        <a
          class="nav-link"
          href="{{url('quotations')}}">
          <i class="ti-layers-alt menu-icon"></i>
          <span class="menu-title">Quotations</span>
        </a>
      </li>

      <li class="nav-item {{ Request::is('saleorders', 'new-saleorder', 'saleorder/*', 'edit-saleorder/*') ? 'active' : '' }}">
        <a
          class="nav-link"
          href="{{url('saleorders')}}">
          <i class="ti-layers-alt menu-icon"></i>
          <span class="menu-title">Sales Orders</span>
        </a>
      </li>

      <li class="nav-item">
        <a
          class="nav-link"
          href="{{url('items')}}">
          <i class="ti-layers-alt menu-icon"></i>
          <span class="menu-title">Item Master</span>
        </a>
      </li>

      <!-- Submenu Design Sample -->
      {{-- <li class="nav-item">
        <a
          class="nav-link"
          data-bs-toggle="collapse"
          href="#ui-basic"
          aria-expanded="false"
          aria-controls="ui-basic">
          <i class="ti-palette menu-icon"></i>
          <span class="menu-title">UI Elements</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="ui-basic">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
              <a class="nav-link" href="#">
                Accordions
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">
                Buttons
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">
                Badges
              </a>
            </li>
          </ul>
        </div>
      </li> --}}

      @if (Auth::user()->role  <= 2)

      <li class="nav-item">
          <a
          class="nav-link"
          href="{{url('users')}}">
          <i class="ti-user menu-icon"></i>
          <span class="menu-title">Users</span>
          </a>
      </li>

    @endif


      <li style="margin:0 auto; position:fixed; padding:0px 0px 8px 40px; bottom:0;"><img src="https://c360.zone/aarnext/images/360_logo1.png" class="me-2" alt="logo" width="90" style="background:#ffffff; padding:4px 10px; border-radius:8px;"></li>

    </ul>
  </nav>
