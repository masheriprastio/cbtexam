<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/util.php';
$title = 'Kelola Ujian';
include __DIR__ . '/../templates/head.php';


$action = $_POST['action'] ?? '';
if ($action === 'save_exam') {
    $code = trim($_POST['code'] ?? '');
    $titleExam = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $dur = (int) ($_POST['duration_min'] ?? 0);
    $ma = (int) ($_POST['max_alerts'] ?? 3);
    $mv = (int) ($_POST['max_violations'] ?? 2);
    if ($code === '' || $titleExam === '') {
        flash_add('err', 'Kode & Judul wajib.');
    } else {
        $st = $mysqli->prepare("INSERT INTO exams(code,title,subject,duration_min,max_alerts,max_violations,active) VALUES(?,?,?,?,?,?,1) ON DUPLICATE KEY UPDATE title=VALUES(title),subject=VALUES(subject),duration_min=VALUES(duration_min),max_alerts=VALUES(max_alerts),max_violations=VALUES(max_violations),active=1");
        $st->bind_param('sssiii', $code, $titleExam, $subject, $dur, $ma, $mv);
        if ($st->execute())
            flash_add('ok', 'Ujian disimpan/diupdate.');
        else
            flash_add('err', 'DB error: ' . $st->error);
    }
}
?>
<div class="panel">
    <h3 style="margin:0 0 8px 0">Buat/Update Ujian</h3>
    <form method="post" action="">
        <input type="hidden" name="action" value="save_exam">
        <div class="row">
            <label style="flex:1 1 220px">Kode<input name="code" required placeholder="UJIAN01"></label>
            <label style="flex:2 1 300px">Judul<input name="title" required placeholder="UTS Matematika"></label>
            <label style="flex:1 1 200px">Mapel<input name="subject" placeholder="Matematika"></label>
        </div>
        <div class="row" style="margin-top:8px">
            <label>Durasi (menit)<input type="number" name="duration_min" value="30" min="0"></label>
            <label>Max Alerts<input type="number" name="max_alerts" value="3" min="0"></label>
            <label>Max Pelanggaran<input type="number" name="max_violations" value="2" min="0"></label>
            <button type="submit" class="right">Simpan</button>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>