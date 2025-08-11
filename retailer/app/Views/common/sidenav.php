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
      <span class="d-none brand-text fw-light">Retailer</span>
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
            
            <li class="nav-item">
                <a href="<?= base_url('/loan_history');?>" class="nav-link <?= $segment1 == 'loan_history' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-list"></i>
                    <p>Loan History</p>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?= base_url('/create_loan');?>" class="nav-link <?= $segment1 == 'create_loan' ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Create Loan</p>
                </a>
            </li>
            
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

