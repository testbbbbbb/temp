<?php
    $uri = service('uri');
    $segment1 = $uri->getSegment(1); // e.g., 'dashboard', 'admin_list'
?>
<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="<?= base_url('/dashboard');?>" class="brand-link">
      <!--begin::Brand Image-->
      <img src="<?= base_url('assets/images/Ward-Wiz-White-Logo.png');?>" alt="d-none AdminLTE Logo" class="brand-image" />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="d-none brand-text fw-light">Admin</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="<?= base_url('/dashboard');?>" class="nav-link <?= $segment1 == 'dashboard' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-palette"></i>
                    <p>Dashboard</p>
                </a>
            </li>


            <!-- rd Profile -->
            <li class="nav-header">RD Portal</li>
            <!-- rd Dashboard -->
            <li class="nav-item">
                <a href="<?= base_url('/rd_dashboard');?>" class="nav-link <?= $segment1 == 'rd_dashboard' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-circle text-info"></i>
                    <p>RD Dashboard</p>
                </a>
            </li>
            <!-- rd List -->
            <li class="nav-item">
                <a href="<?= base_url('/rd_list');?>" class="nav-link <?= $segment1 == 'rd_list' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-card-list text-info"></i>
                    <p>RD List</p>
                </a>
            </li>
            <!-- rd Super -->
            <li class="nav-item">
                <a href="<?= base_url('/create_rd');?>" class="nav-link <?= $segment1 == 'create_rd' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-people text-info"></i>
                    <p>Create RD</p>
                </a>
            </li>
            
            
            <!-- retailer Profile -->
            <li class="nav-header">Direct Retailer Portal</li>
            <!-- retailer Dashboard -->
            <li class="nav-item">
                <a href="<?= base_url('/retailer_dashboard');?>" class="nav-link <?= $segment1 == 'retailer_dashboard' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-circle text-info"></i>
                    <p>Retailer Dashboard</p>
                </a>
            </li>
            <!-- Super List -->
            <li class="nav-item">
                <a href="<?= base_url('/retailer_list');?>" class="nav-link <?= $segment1 == 'retailer_list' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-card-list text-info"></i>
                    <p>Retailer List</p>
                </a>
            </li>
            <!-- Create Super -->
            <li class="nav-item">
                <a href="<?= base_url('/create_retailer');?>" class="nav-link <?= $segment1 == 'create_retailer' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-people text-info"></i>
                    <p>Create Retailer</p>
                </a>
            </li>

            
            <!-- Keys Dashboard -->
            <li class="nav-item">
                <a href="<?= base_url('/keys_dashboard');?>" class="nav-link <?= $segment1 == 'keys_dashboard' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-key"></i>
                    <p>Assign Key</p>
                </a>
            </li>


            <!-- Finance Dashboard -->
            <li class="nav-item">
                <a href="<?= base_url('/finance_dashboard');?>" class="nav-link <?= $segment1 == 'finance_dashboard' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-cash"></i>
                    <p>Finance</p>
                </a>
            </li>

            <!-- Logout -->
            <li class="nav-item">
                <a href="<?= base_url('/logout');?>" class="nav-link <?= $segment1 == 'logout' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-box-arrow-right"></i>
                    <p>Log Out</p>
                </a>
            </li>

        </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->

