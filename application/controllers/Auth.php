<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    

    public function register() {
        if ($this->input->post()) {
            $this->load->model('User_model');
            $data = [
                'name' => $this->input->post('name'),
                'nim' => $this->input->post('nim'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role' => 'mahasiswa'
            ];
            $this->User_model->insert($data);
            redirect('auth/login');
        }
        $this->load->view('auth/register');
    }
    
    public function login() {
        if ($this->input->post()) {
            $this->load->model('User_model');
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user = $this->User_model->getByEmail($email);

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata(['user_id' => $user->id, 'role' => $user->role]);
                redirect($user->role == 'dosen' ? 'dosen/dashboard' : 'mahasiswa/presensi');
            } else {
                $this->session->set_flashdata('error', 'Email atau password salah');
            }
        }
        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
