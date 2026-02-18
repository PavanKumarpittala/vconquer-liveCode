<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
      <a class="navbar-brand  brand-logo me-5" href="#"><img src="{{ asset('images/app-logo.png') }}" class="me-2" alt="logo"/></a>
      <a class="navbar-brand brand-logo-mini" href="#"><img src="{{ asset('images/app-logo.png') }}" alt="logo"/></a>
    </div>
    <div class="navbar-menu-wrapper menu-bg d-flex align-items-center justify-content-end">
      <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
        <span class="ti-layout-grid2"></span>
      </button>
      <ul class="navbar-nav me-lg-2">
        <li class="nav-item nav-search d-none d-lg-block">
          {{-- <div class="input-group">
            <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
              <span class="input-group-text" id="search">
                <i class="ti-search"></i>
              </span>
            </div>
            <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
          </div> --}}
        </li>
      </ul>
      <div style="margin:0 auto;"><img src="https://c360.zone/aarnext/images/SAP_BOne2.png" class="me-2" alt="logo" width="120"></div>
      <ul class="navbar-nav navbar-nav-right">
        <li class="nav-item nav-profile dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
            <img src="{{ asset('images/people.png') }}" alt="profile"/>
          </a>
          <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
            <a class="dropdown-item">
              <i class="ti-user text-primary"></i>
              <?php if (Auth::check()) { echo Auth::user()->name; }  ?>
            </a>
            <a class="dropdown-item" href="{{ route('changePasswordGet') }}">
              <i class="ti-settings text-primary"></i>
              Change Password
            </a>

            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
              <i class="ti-power-off text-primary"></i>
              Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>

          </div>
        </li>
      </ul>
      <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
        <span class="ti-layout-grid2"></span>
      </button>
    </div>
  </nav>



 <script type="text/javascript" src="{{asset('js/jquery-3.4.1.min.js')}}"></script>
 <script src="{{asset('vendors/js/vendor.bundle.base.js')}}"></script>
<script src="{{asset('js/jquery.validate.min.js')}}"></script>
 <script src="{{asset('js/plugins/jquery.dataTables.min.js')}}"></script>
 <script src="{{asset('js/plugins/dataTables.tableTools.js')}}"></script>
 <script src="{{asset('js/plugins/dataTables.editor.min.js')}}"></script>
 <script src="{{asset('js/plugins/dataTables.buttons.min.js')}}"></script>
 <script src="{{asset('js/plugins/dataTables.colReorder.min.js')}}"></script>
 <script src="{{asset('js/plugins/jszip.min.js')}}"></script>
 <script src="{{asset('js/plugins/buttons.html5.min.js')}}"></script>
<script src="{{asset('js/plugins/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('js/plugins/dataTables.bootstrap.min.js')}}"></script>
 <script src="{{asset('js/dt/fnPagingInfo.js')}}?r=<?php echo time();?>"></script>
