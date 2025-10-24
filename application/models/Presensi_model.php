<?php
class Presensi_model extends CI_Model {
    public function insert($data) {
        return $this->db->insert('presensi', $data);
    }
    public function alreadyPresensi($session_id, $user_id) {
        return $this->db->get_where('presensi', [
            'session_id' => $session_id,
            'user_id' => $user_id
        ])->num_rows() > 0;
    }
    public function getBySession($session_id) {
    $this->db->select('presensi.*, users.name, users.nim');
    $this->db->from('presensi');
    $this->db->join('users', 'users.id = presensi.user_id');
    $this->db->where('session_id', $session_id);
    return $this->db->get()->result();
}

public function getByUser($user_id) {
    $this->db->select('presensi.*, sessions.kode, sessions.created_at');
    $this->db->from('presensi');
    $this->db->join('sessions', 'sessions.id = presensi.session_id');
    $this->db->where('user_id', $user_id);
    $this->db->order_by('waktu_presensi', 'DESC');
    return $this->db->get()->result();
}

}
