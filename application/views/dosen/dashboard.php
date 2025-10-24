<?php $this->load->view('layout/header', ['title' => 'Dashboard Dosen']); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Dashboard Dosen</h3>
  <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
</div>

<?php if($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<a href="<?= site_url('dosen/create_session') ?>" class="btn btn-primary mb-3">Buat Sesi Presensi</a>

<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Daftar Sesi Presensi</h5>
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>Kode</th>
          <th>Expired</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($sessions as $s): ?>
          <tr>
            <td><?= $s->kode ?></td>
            <td><?= $s->expired_at ?></td>
            <td>
              <a href="<?= site_url('dosen/detail_session/'.$s->id) ?>" class="btn btn-sm btn-info">Lihat</a>
              <a href="<?= site_url('dosen/delete_session/'.$s->id) ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('Yakin ingin menghapus sesi ini?')">
                 Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>


<?php $this->load->view('layout/footer'); ?>
