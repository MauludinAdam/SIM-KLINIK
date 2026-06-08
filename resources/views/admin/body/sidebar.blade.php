<div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img
                src="{{ asset('image/logoseh.webp') }}" width="40" alt="navbar brand"
                class="navbar-brand rounded-circle" height="40"/>
                <b class="fs-4 mx-3 text-white">SIM KLINIK</b>
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item {{ $menu === 'dashboard' ? 'active' : '' }}">
                 <a href="{{ route('dashboard.index') }}" class="nav-link">
                  <i class="fas fa-home"></i>
                      <span class="sub-item">Dashboard</span>
                  </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Master Data Medication</h4>
              </li>

              <li class="nav-item {{ $menu === 'queue' ? 'active' : ''}}">
                 <a href="{{ route('patient-queue.index') }}" class="nav-link">
                  <i class="fas fa-user-doctor"></i>
                      <span class="sub-item">Queue</span>
                  </a>
              </li>
              <li class="nav-item {{ $menu === 'medical' ? 'active' : ''}}">
                 <a href="{{ route('medical-record.index') }}" class="nav-link">
                  <i class="fa-solid fa-book-medical"></i>
                      <span class="sub-item">Medical Record</span>
                  </a>
              </li>
              <li class="nav-item {{ $menu === 'report' ? 'active' : ''}}">
                 <a href="{{ route('daily-report.index') }}" class="nav-link">
                  <i class="fa-solid fa-bookmark"></i>
                      <span class="sub-item">Dayli Report </span>
                  </a>
              </li>
            
              <li class="nav-item {{ $menu === 'doctor' ? 'active' : ''}}">
                 <a href="{{ route('doctor.index') }}" class="nav-link">
                  <i class="fas fa-user-doctor"></i>
                      <span class="sub-item">Doctors</span>
                  </a>
              </li>

              <li class="nav-item {{ $menu === 'clinic' ? 'active' : ''}}">
                 <a href="{{ route('clinic.index') }}" class="nav-link">
                  <i class="fas fa-hospital"></i>
                      <span class="sub-item">Clinics</span>
                  </a>
              </li>

              <li class="nav-item {{ $menu === 'schedule' ? 'active' : ''}}">
                 <a href="{{ route('schedule.index') }}" class="nav-link">
                  <i class="fas fa-calendar"></i>
                      <span class="sub-item">Schedules</span>
                  </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Master Data Medication</h4>
              </li>

              <li class="nav-item {{ $menu == 'medication' ? 'active' : '' }}">
                 <a href="{{ route('medication.index') }}" class="nav-link">
                  <i class="fas fa-capsules"></i>
                      <span class="sub-item">Medication Type</span>
                  </a>
              </li>

              <li class="nav-item {{ $menu == 'medikasi' ? 'active' : '' }}">
                 <a href="{{ route('medikasi.index') }}" class="nav-link">
                  <i class="fas fa-pills"></i>
                      <span class="sub-item">Medications</span>
                  </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Master Data Employees</h4>
              </li>

              <li class="nav-item {{ $menu == 'employes' ? 'active' : '' }}">
                 <a href="{{ route('employees.index') }}" class="nav-link">
                  <i class="fas fa-address-card"></i>
                      <span class="sub-item">Employees</span>
                  </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Master Data Patients</h4>
              </li>
              
              <li class="nav-item {{ $menu == 'patient' ? 'active' : '' }}">
                 <a href="{{ route('patient.index') }}" class="nav-link">
                  <i class="fa-solid fa-hospital-user"></i>
                      <span class="sub-item">Patients</span>
                  </a>
              </li>

              @if (auth()->check() && auth()->user()->is_super_admin)  

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">General Settings</h4>
              </li>
              <li class="nav-item {{ $menu === 'user' ? 'active' : ''}}">
                 <a href="{{ route('user.index') }}" class="nav-link">
                  <i class="fas fa-users"></i>
                      <span class="sub-item">Users Manajement</span>
                  </a>
              </li>
              <li class="nav-item {{ $menu === 'setting' ? 'active' : ''}}">
                 <a href="{{ route('setting.index') }}" class="nav-link">
                  <i class="fas fa-gears"></i>
                      <span class="sub-item">Setting</span>
                  </a>
              </li>
              @endif
            </ul>
          </div>
        </div>
      </div>