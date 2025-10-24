<?php $this->load->view('layout/header', ['title' => 'Register']); ?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3 text-center">Register Akun</h4>

        <?php if($this->session->flashdata('error')): ?>
          <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('success')): ?>
          <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>NIM (opsional untuk dosen kosongkan)</label>
            <input type="text" name="nim" class="form-control">
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          
          <!--<div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
              <option value="mahasiswa">Mahasiswa</option>
              <option value="dosen">Dosen</option>
            </select>
          </div>--!>

          <div class="mb-3">
          <button type="submit" class="btn btn-primary w-100">Register</button>
          </div>
        </form>

        <div class="mt-3 text-center">
          <a href="<?= site_url('auth/login') ?>">Sudah punya akun? Login</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layout/footer'); ?>
