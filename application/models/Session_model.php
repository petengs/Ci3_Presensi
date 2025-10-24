<?php
class Session_model extends CI_Model {
    public function insert($data) {
        return $this->db->insert('sessions', $data);
    }
    public function getByKode($kode) {
        return $this->db->get_where('sessions', ['kode' => $kode])->row();
    }
    public function getAll() {
        return $this->db->get('sessions')->result();
    }
    public function getById($id) {
    return $this->db->get_where('sessions', ['id' => $id])->row();
}
public function delete($id) {
    // hapus presensi terkait
    $this->db->delete('presensi', ['session_id' => $id]);
    // hapus sesi
    return $this->db->delete('sessions', ['id' => $id]);
}



}
