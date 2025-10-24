<?php $this->load->view('layout/header', ['title' => 'Presensi Mahasiswa']); ?>

<div class="row">
  <div class="col-md-8 offset-md-2">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h4 class="card-title">Form Presensi</h4>
        <form method="post">
          <div class="input-group">
            <input type="text" name="kode" class="form-control" placeholder="Masukkan kode sesi" required>
            <button type="submit" class="btn btn-success">Presensi</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title">Riwayat Presensi Anda</h4>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Kode Sesi</th>
              <th>Tanggal</th>
              <th>Jam Presensi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($riwayat as $r): ?>
              <tr>
                <td><?= $r->kode ?></td>
                <td><?= date('Y-m-d', strtotime($r->waktu_presensi)) ?></td>
                <td><?= date('H:i:s', strtotime($r->waktu_presensi)) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3 text-end">
      <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger">Logout</a>
    </div>
  </div>
</div>

<?php $this->load->view('layout/footer'); ?>
