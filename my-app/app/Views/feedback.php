<?= $this->extend('main_layout') ?>

<?= $this->section('content') ?>

<h2>Feedback Form</h2>

<?php if (isset($validation)): ?>
    <div style="color:red;">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('feedback/submit') ?>" method="post">

    <label>Pangalan:</label><br>
    <input type="text" name="name" value="<?= old('name') ?>"><br><br>

    <label>Mensahe:</label><br>
    <textarea name="message"><?= old('message') ?></textarea><br><br>

    <button type="submit">Submit</button>

</form>

<?= $this->endSection() ?>
