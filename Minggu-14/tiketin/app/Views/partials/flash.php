<?php /* esc() di semua output -> cegah XSS walaupun pesan berasal dari input user */ ?>
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ((array) $errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
    </ul></div>
<?php endif ?>
