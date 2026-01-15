<?php
$userNama = session()->get('nama') ?? 'User';
$userRole = session()->get('role') ?? '';
?>
<header class="pc-header">
  <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
    <div class="me-auto pc-mob-drp">
      <ul class="list-unstyled">
        <!-- ======= Menu collapse Icon ===== -->
        <li class="pc-h-item pc-sidebar-collapse">
          <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <li class="pc-h-item pc-sidebar-popup">
          <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <li class="pc-h-item d-none d-md-inline-flex">
          <form action="<?= base_url('admin/search') ?>" method="get">
            <input
              type="search"
              name="q"
              class="form-control"
              placeholder="Cari produk, transaksi, supplier..."
              required>
          </form>
        </li>

      </ul>
    </div>
    <!-- [Mobile Media Block end] -->


<div class="ms-auto">
  <ul class="list-unstyled mb-0">
    <li class="dropdown pc-h-item header-user-profile">
      <a
        class="pc-head-link dropdown-toggle arrow-none me-0"
        data-bs-toggle="dropdown"
        href="#"
        role="button"
        aria-expanded="false">

        <img src="<?= base_url('assets/images/logo.jpg') ?>" 
             alt="user-image" 
             class="user-avtar">

        <span><?= esc($userNama) ?></span>
      </a>

      <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
        <div class="dropdown-header">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <img src="<?= base_url('assets/images/logo.jpg') ?>" 
                   class="user-avtar wid-35">
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0"><?= esc($userNama) ?></h6>
              <small class="text-muted"><?= ucfirst($userRole) ?></small>
            </div>
          </div>
        </div>

        <div class="dropdown-divider"></div>

        <a href="<?= base_url('logout') ?>" class="dropdown-item text-danger">
          <i class="ti ti-power"></i>
          Logout
        </a>
      </div>
    </li>
  </ul>
</div>

  </div>
</header>