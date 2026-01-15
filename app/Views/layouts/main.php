<!DOCTYPE html>
<html lang="en" data-pc-theme="light">
<head>
    <?= $this->include('layouts/head') ?>
</head>

<body data-pc-font="Public-Sans">

<div class="loader-bg">
  <div class="loader-track">
    <div class="loader-fill"></div>
  </div>
</div>

<div class="pc-body">
    <div class="pc-wrapper">

        <?= $this->include('layouts/sidebar') ?>

        <?= $this->include('layouts/header') ?>

        <div class="pc-container">
            <div class="pc-content">
                <?= $this->renderSection('content') ?>
            </div>
        </div>

        <?= $this->include('layouts/footer') ?>

    </div>
</div>

<?= $this->include('layouts/script') ?>

</body>
</html>