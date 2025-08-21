<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/util.php';
$title = 'Ujian Siswa';
define('HIDE_ADMIN_NAV', true);
include __DIR__ . '/../templates/head.php';




$action = $_POST['action'] ?? '';
if ($action === 'start') {
    $_SESSION['exam_name'] = trim($_POST['name'] ?? '');
    $_SESSION['exam_code'] = trim($_POST['code'] ?? '');
}
if ($action === 'submit') {
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    if ($name === '' || $code === '') {
        flash_add('err', 'Nama & Kode wajib.');
    } else {
        // Fetch exam_id
        $ex = $mysqli->prepare('SELECT id,subject FROM exams WHERE code=? AND active=1');
        $ex->bind_param('s', $code);
        $ex->execute();
        $exam = $ex->get_result()->fetch_assoc();
        if (!$exam) {
            flash_add('err', 'Ujian tidak ditemukan/aktif.');
        } else {
            $exam_id = (int) $exam['id'];
            $subject = $exam['subject'] ?? '';
            $startAt = time();
            $endAt = time();
            // Auto-score MCQ
            $auto = 0.0;
            $answers = [];
            // Ambil semua pertanyaan untuk kode ini
            $qs = $mysqli->prepare('SELECT q.id,q.qtype,q.points FROM questions q WHERE q.exam_id=? ORDER BY q.id ASC');
            $qs->bind_param('i', $exam_id);
            $qs->execute();
            $qr = $qs->get_result();
            // Build key untuk MCQ
            $key = [];
            $qidList = [];
            while ($q = $qr->fetch_assoc()) {
                if ($q['qtype'] === 'mcq_single') {
                    $qidList[] = (int) $q['id'];
                    $key[(int) $q['id']] = ['points' => (float) $q['points'], 'correct' => null];
                }
            }
            if ($qidList) {
                $in = implode(',', array_fill(0, count($qidList), '?'));
                $types = str_repeat('i', count($qidList));
                $stmt = $mysqli->prepare("SELECT q.id AS qid, c.id AS cid, c.is_correct, q.points FROM questions q JOIN choices c ON c.question_id=q.id WHERE q.id IN ($in)");
                $stmt->bind_param($types, ...$qidList);
                $stmt->execute();
                $rs = $stmt->get_result();
                while ($r = $rs->fetch_assoc()) {
                    $qid = (int) $r['qid'];
                    if ((int) $r['is_correct'] === 1) {
                        $key[$qid]['correct'] = (int) $r['cid'];
                    }
                }
            }
            // Simpan attempt
            $st = $mysqli->prepare('INSERT INTO attempts (exam_id,exam_code,student_name,subject,started_at,submitted_at,violations,alerts,remedial,auto_score,manual_score,total_score,status,ip,user_agent) VALUES (?,?,?,?,NOW(),NOW(),0,0,0,0,0,0,\'submitted\',?,?)');
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $st->bind_param('issssss', $exam_id, $code, $name, $subject, $ip, $ua);
            $st->execute();
            $attempt_id = $st->insert_id;
            // Iterasi input
            foreach ($_POST as $k => $v) {
                if (strpos($k, 'q_') === 0) {
                    $qid = (int) substr($k, 2);
                    $val = trim($v);
                    if ($val === '')
                        $val = null;
                    $answers[] = ['qid' => $qid, 'val' => $val];
                }
            }
            $ins = $mysqli->prepare('INSERT INTO attempt_answers (attempt_id,question_id,choice_id,answer_text,is_correct,points_awarded) VALUES (?,?,?,?,?,?)');
            foreach ($answers as $a) {
                $qid = $a['qid'];
                if (isset($key[$qid])) { // MCQ
                    $cid = is_numeric($a['val']) ? (int) $a['val'] : null;
                    $correct = null;
                    $award = null;
                    if ($cid && $key[$qid]['correct'] !== null) {
                        $correct = (int) ($cid === $key[$qid]['correct']);
                        $award = $correct ? (float) $key[$qid]['points'] : 0.0;
                        $auto += (float) $award;
                    }
                    $nullText = null;
                    $ins->bind_param('iiisid', $attempt_id, $qid, $cid, $nullText, $correct, $award);
                    $ins->execute();
                } else { // essay
                    $text = $a['val'];
                    $nullCid = null;
                    $nullCorrect = null;
                    $nullAward = null;
                    $ins->bind_param('iiisid', $attempt_id, $qid, $nullCid, $text, $nullCorrect, $nullAward);
                    $ins->execute();
                }
            }
            // update skor total
            $tot = $auto + 0.0;
            $up = $mysqli->prepare('UPDATE attempts SET auto_score=?, total_score=? WHERE id=?');
            $up->bind_param('ddi', $auto, $tot, $attempt_id);
            $up->execute();
            flash_add('ok', 'Jawaban terkirim. Skor otomatis (PG): ' . number_format($auto, 2));
        }
    }
}
?>
<div class="panel">
    <h3 style="margin:0 0 8px 0">Mulai Ujian</h3>
    <form method="post" action="" class="row" style="gap:8px">
        <input type="hidden" name="action" value="start">
        <label>Nama<input name="name" required value="<?= esc($_SESSION['exam_name'] ?? '') ?>"></label>
        <label>Kode Ujian<input name="code" required value="<?= esc($_SESSION['exam_code'] ?? '') ?>"></label>
        <button type="submit">Muat Soal</button>
    </form>
</div>
<?php
$name = trim($_SESSION['exam_name'] ?? '');
$code = trim($_SESSION['exam_code'] ?? '');
if ($name && $code) {
    $ex = $mysqli->prepare('SELECT id,title,subject,duration_min FROM exams WHERE code=? AND active=1');
    $ex->bind_param('s', $code);
    $ex->execute();
    $exam = $ex->get_result()->fetch_assoc();
    if ($exam) {
        echo '<div class="panel"><div class="muted">' . esc($exam['title']) . ' · ' . esc($exam['subject'] ?? '') . '</div>';
    }
    // Ambil soal
    if ($exam) {
        $qs = $mysqli->prepare('SELECT q.id,q.question_text,q.qtype FROM questions q WHERE q.exam_id=? ORDER BY q.id ASC');
        $qs->bind_param('i', $exam['id']);
        $qs->execute();
        $rs = $qs->get_result();
        echo '<form method="post" action=""><input type="hidden" name="action" value="submit"><input type="hidden" name="name" value="' . esc($name) . '"><input type="hidden" name="code" value="' . esc($code) . '">';
        $n = 1;
        while ($r = $rs->fetch_assoc()) {
            echo '<div class="panel"><strong>' . $n . '. ' . esc($r['question_text']) . '</strong><div style="margin-top:6px">';
            if ($r['qtype'] === 'mcq_single') {
                // render pilihan
                $ch = $mysqli->prepare('SELECT id,label,choice_text FROM choices WHERE question_id=? ORDER BY sort_order ASC');
                $ch->bind_param('i', $r['id']);
                $ch->execute();
                $cr = $ch->get_result();
                while ($c = $cr->fetch_assoc()) {
                    echo '<label style="display:block;margin-top:4px"><input type="radio" name="q_' . $r['id'] . '" value="' . $c['id'] . '"> ' . esc($c['label']) . '. ' . esc($c['choice_text']) . '</label>';
                }
            } else {
                echo '<textarea name="q_' . $r['id'] . '" placeholder="Jawaban esai..."></textarea>';
            }
            echo '</div></div>';
            $n++;
        }
        echo '<div class="row" style="justify-content:flex-end"><button type="submit">Kumpulkan</button></div></form></div>';
    } else {
        echo '<div class="panel">Ujian tidak ditemukan/aktif.</div>';
    }
}
?>
<?php include __DIR__ . '/../templates/footer.php'; ?>