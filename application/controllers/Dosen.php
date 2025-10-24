<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Wajib login dan harus role dosen
        if (!$this->session->userdata('user_id') || $this->session->userdata('role') !== 'dosen') {
            $this->session->set_flashdata('error', 'Akses ditolak. Silakan login sebagai dosen.');
            redirect('auth/login');
        }
    }

    public function dashboard() {
        $this->load->model('Session_model');
        $data['sessions'] = $this->Session_model->getAll();
        $this->load->view('dosen/dashboard', $data);
    }

    public function create_session() {
    $this->load->model('Session_model');
    
    $kode = strtoupper(substr(md5(time()), 0, 6));
    $created_at = date('Y-m-d H:i:s'); // waktu sekarang
    $expired_at = date('Y-m-d H:i:s', strtotime('+20 minutes')); // tambah 20 menit

    $this->Session_model->insert([
        'kode'       => $kode,
        'created_at' => $created_at,
        'expired_at' => $expired_at
    ]);

    $this->session->set_flashdata('success', "Sesi dibuat dengan kode: $kode (berlaku 20 menit)");
    redirect('dosen/dashboard');
}

public function delete_session($id) {
    $this->load->model('Session_model');
    $this->Session_model->delete($id);
    $this->session->set_flashdata('success', 'Sesi presensi berhasil dihapus');
    redirect('dosen/dashboard');
}



    public function detail_session($id) {
        $this->load->model(['Session_model','Presensi_model','User_model']);
        $data['session'] = $this->Session_model->getById($id);
        $data['presensi'] = $this->Presensi_model->getBySession($id);
        $this->load->view('dosen/detail_session', $data);
    }
}
