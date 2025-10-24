<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Wajib login dan harus role mahasiswa
        if (!$this->session->userdata('user_id') || $this->session->userdata('role') !== 'mahasiswa') {
            $this->session->set_flashdata('error', 'Akses ditolak. Silakan login sebagai mahasiswa.');
            redirect('auth/login');
        }
    }

    public function presensi() {
        $this->load->model(['Session_model','Presensi_model','User_model']);
        $user_id = $this->session->userdata('user_id');
        $user = $this->User_model->getById($user_id);

        if ($this->input->post()) {
            $kode = $this->input->post('kode');
            $session = $this->Session_model->getByKode($kode);

            if (!$session) {
                $this->session->set_flashdata('error', 'Maaf kode yang kamu masukan salah');
            } elseif (strtotime($session->expired_at) < time()) {
                $this->session->set_flashdata('error', 'Sesi sudah berakhir');
            } elseif ($this->Presensi_model->alreadyPresensi($session->id, $user_id)) {
                $this->session->set_flashdata('error', 'Anda sudah presensi pada sesi ini');
            } else {
                // Presensi hanya untuk mahasiswa (constructor sudah memastikan)
                $this->Presensi_model->insert([
                    'session_id' => $session->id,
                    'user_id' => $user_id
                ]);
                $jam = date('H:i:s');
                $this->session->set_flashdata('success', $user->name . " berhasil melakukan presensi pada " . $jam);
            }
            redirect('mahasiswa/presensi');
        }

        // Riwayat presensi mahasiswa
        $data['riwayat'] = $this->Presensi_model->getByUser($user_id);
        $this->load->view('mahasiswa/presensi', $data);
    }
}
