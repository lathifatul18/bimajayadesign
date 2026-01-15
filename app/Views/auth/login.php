<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/style-preset.css') ?>">
</head>

<body>
<div class="auth-main">
  <div class="auth-wrapper v3">
    <div class="auth-form">
      <div class="card my-5">
        <div class="card-body">

          <h3 class="mb-4"><b>Login</b></h3>

          <?php if (session()->getFlashdata('error')): ?>
              <div class="alert alert-danger">
                  <?= session()->getFlashdata('error') ?>
              </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
              <div class="alert alert-success">
                  <?= session()->getFlashdata('success') ?>
              </div>
          <?php endif; ?>

          <form method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>

            <div class="form-group mb-3">
              <label class="form-label">Username</label>
              <input 
                type="text"
                name="username"
                class="form-control"
                placeholder="Username"
                required>
            </div>

            <div class="form-group mb-3">
              <label class="form-label">Password</label>
              <input 
                type="password"
                name="password"
                class="form-control"
                placeholder="Password"
                required>
            </div>

            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-primary">
                Login
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
