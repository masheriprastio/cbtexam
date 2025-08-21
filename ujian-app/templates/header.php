<?php require_once __DIR__ . '/../config/config.php'; ?>
<?php $showNav = !defined('HIDE_ADMIN_NAV') || HIDE_ADMIN_NAV === false; ?>
<header class="app">
    <strong><?= esc($APP_NAME) ?></strong>
    <div class="row right">
        <?php if( $showNav ) :?>
        <nav class="row" style="gap:6px;margin-right:10px">
            <a class="btn" href="<?= esc($URL_PREFIX) ?>/admin/exam.php">Ujian</a>
            <a class="btn" href="<?= esc($URL_PREFIX) ?>/admin/questions_batch.php">Bank Soal</a>
            <a class="btn" href="<?= esc($URL_PREFIX) ?>/admin/grading.php">Koreksi</a>
            <a class="btn" href="<?= esc($URL_PREFIX) ?>/student/exam.php">Halaman Siswa</a>
        </nav>
        <?php endif;?>
        <button id="themeToggle" title="Toggle tema">🌙</button>
    </div>
</header>