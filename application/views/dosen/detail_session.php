<?php $this->load->view('layout/header', ['title' => 'Detail Sesi Presensi']); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Detail Presensi Sesi: <?= $session->kode ?></h3>
  <div>
    <a href="<?= site_url('dosen/dashboard') ?>" class="btn btn-secondary btn-sm">Kembali</a>
    <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Daftar Mahasiswa yang Presensi</h5>
    <table class="table table-striped table-hover">
      <thead class="table-light">
        <tr>
          <th>Nama</th>
          <th>NIM</th>
          <th>Waktu Presensi</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($presensi)): ?>
          <?php foreach($presensi as $p): ?>
            <tr>
              <td><?= $p->name ?></td>
              <td><?= $p->nim ?></td>
              <td><?= date('Y-m-d H:i:s', strtotime($p->waktu_presensi)) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" class="text-center text-muted">Belum ada mahasiswa yang presensi</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $this->load->view('layout/footer'); ?>
