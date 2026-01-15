<!-- [Page Specific JS] start -->
<script src="<?= base_url('/assets/js/plugins/apexcharts.min.js') ?>"></script>
<script src="<?= base_url('/assets/js/pages/dashboard-default.js') ?>"></script>
<!-- [Page Specific JS] end -->

<!-- Required Js -->
<script src="<?= base_url('assets/js/plugins/popper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/plugins/simplebar.min.js') ?>"></script>
<script src="<?= base_url('assets/js/plugins/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/js/fonts/custom-font.js') ?>"></script>
<script src="<?= base_url('assets/js/pcoded.js') ?>"></script>
<script src="<?= base_url('assets/js/plugins/feather.min.js') ?>"></script>

<script src="<?= base_url('assets/js/plugins/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/js/plugins/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/plugins/dataTables.responsive.min.js') ?>"></script>

<script src="<?= base_url('assets/js/plugins/dataTables.autofill.min.js') ?>"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?= $this->renderSection('script') ?>


<script>
  setTimeout(() => {
    const alert = document.getElementById('flash-alert');
    if (alert) {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }
  }, 3000); // 3 detik
</script>

<script>
  layout_change('light');
</script>
<script>
  change_box_container('false');
</script>
<script>
  layout_rtl_change('false');
</script>
<script>
  preset_change("preset-1");
</script>
<script>
  font_change("Public-Sans");
</script>

<script>
$(document).ready(function () {
  $('.select-produk').select2({
    placeholder: 'Ketik nama produk...',
    width: '100%'
  });
});
</script>


