<?php

$action = $_POST['action'] ?? '';
<div class="row" style="margin-top:12px">
  <strong class="muted">Esai</strong>
  <label>Jumlah<input type="number" name="essay_count" value="2" min="0"></label>
  <label>Poin/Soal<input type="number" step="0.5" name="essay_points" value="5" min="0"></label>
</div>
<?php $essay_preview = 1; ?>
<?php for ($j = 0; $j < $essay_preview; $j++): ?>
  <div class="panel" style="margin-top:8px">
    <strong>Contoh Soal Esai #<?= ($j + 1) ?></strong>
    <label>Pertanyaan<textarea name="essay_q_<?= $j ?>" placeholder="(contoh) Jelaskan ..."></textarea></label>
  </div>
<?php endfor; ?>


<div class="row" style="margin-top:10px;justify-content:space-between">
  <span class="muted">Tip: Anda bisa isi contoh di atas; saat submit, sistem akan membaca hingga jumlah yang Anda
    set.</span>
  <button type="submit">Simpan Batch Soal</button>
</div>
</form>
</div>


<a id="list"></a>
<div class="panel">
  <div class="row" style="justify-content:space-between">
    <strong>Daftar Soal (Kode: <?= $exam_code ? esc($exam_code) : '-' ?>)</strong>
    <form method="get" class="row" style="gap:6px">
      <input name="code" placeholder="UJIAN01" value="<?= esc($exam_code) ?>">
      <button type="submit">Refresh</button>
    </form>
  </div>
  <div style="overflow:auto;margin-top:8px">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Jenis</th>
          <th>Poin</th>
          <th>Pertanyaan</th>
          <th>Pilihan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$questions): ?>
          <tr>
            <td colspan="6" class="muted">Belum ada data atau belum pilih kode ujian.</td>
          </tr>
        <?php else:
          foreach ($questions as $r): ?>
            <tr>
              <td><?= (int) $r['id'] ?></td>
              <td><?= esc($r['qtype']) ?></td>
              <td><?= esc($r['points']) ?></td>
              <td><?= nl2br(esc($r['question_text'])) ?></td>
              <td><?= (int) $r['choice_count'] ?></td>
              <td>
                <form method="post" action="" onsubmit="return confirm('Hapus soal #<?= (int) $r['id'] ?>?')">
                  <input type="hidden" name="action" value="delete_question">
                  <input type="hidden" name="qid" value="<?= (int) $r['id'] ?>">
                  <button class="danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>


</div>
</div>
</div>


<script>
  // Theme toggle with localStorage
  const btn = document.getElementById('themeToggle');
  const apply = (t) => { document.body.classList.toggle('dark', t === 'dark'); btn.textContent = (t === 'dark') ? '☀️' : '🌙'; };
  const saved = localStorage.getItem('theme') || 'light';
  apply(saved);
  btn.onclick = () => { const next = document.body.classList.contains('dark') ? 'light' : 'dark'; localStorage.setItem('theme', next); apply(next); };
</script>
</body>

</html>