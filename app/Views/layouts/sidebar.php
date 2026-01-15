<?php $role = session()->get('role'); ?>

<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">

      <?php if ($role === 'admin'): ?>
        <a href="<?= base_url('admin/dashboard') ?>" class="b-brand text-primary">
          <img src="<?= base_url('/assets/images/logopanjang.png') ?>" width="210" height="50" alt="logo">
        </a>
      <?php elseif ($role === 'kasir'): ?>
        <a href="<?= base_url('kasir/dashboard') ?>" class="b-brand text-primary">
          <img src="<?= base_url('/assets/images/logopanjang.png') ?>" width="210" height="50" alt="logo">
        </a>
      <?php endif; ?>

    </div>

    <div class="navbar-content">
      <ul class="pc-navbar">

        <!-- ================= ADMIN ================= -->
        <?php if ($role === 'admin'): ?>

          <li class="pc-item">
            <a href="<?= base_url('admin/dashboard') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
              <span class="pc-mtext">Dashboard</span>
            </a>
          </li>

          <li class="pc-item pc-caption">
            <label>Manajemen Toko</label>
            <i class="ti ti-dashboard"></i>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/produk') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-car"></i></span>
              <span class="pc-mtext">Produk</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/transaksi') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-activity"></i></span>
              <span class="pc-mtext">Transaksi</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/dashboard/laporan-mingguan') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-report"></i></span>
              <span class="pc-mtext">Laporan</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/supplier') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-building-warehouse"></i></span>
              <span class="pc-mtext">Supplier</span>
            </a>
          </li>

          <li class="pc-item pc-caption">
            <label>Manajemen Pengguna</label>
            <i class="ti ti-news"></i>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/mimin') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-circle-plus"></i></span>
              <span class="pc-mtext">Admin</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('admin/kasir') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-cash"></i></span>
              <span class="pc-mtext">Kasir</span>
            </a>
          </li>

        <?php endif; ?>

        <!-- ================= KASIR ================= -->
        <?php if ($role === 'kasir'): ?>

          <li class="pc-item">
            <a href="<?= base_url('kasir/dashboard') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
              <span class="pc-mtext">Dashboard</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('kasir/produk') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-car"></i></span>
              <span class="pc-mtext">Produk</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="<?= base_url('kasir/transaksi') ?>" class="pc-link">
              <span class="pc-micon"><i class="ti ti-activity"></i></span>
              <span class="pc-mtext">Transaksi</span>
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
