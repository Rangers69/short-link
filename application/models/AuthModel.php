<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthModel extends CI_Model {
    public function register_user($data) {
        return $this->db->insert('users', $data);
    }

    public function cek_admin($username, $password) {
        $admin = $this->db->get_where('admins', ['username' => $username])->row();
        if (!$admin) {
            return null;
        }

        if (password_verify($password, $admin->password)) {
            return $admin;
        }

        // Password lama yang masih polos: terima sekali, lalu langsung simpan sebagai hash
        $info = password_get_info($admin->password);
        if (empty($info['algo']) && hash_equals($admin->password, (string) $password)) {
            $this->db->where('id', $admin->id)
                     ->update('admins', ['password' => password_hash($password, PASSWORD_BCRYPT)]);
            return $admin;
        }

        return null;
    }

    public function cek_user($username) {
        // Ambil data user berdasarkan username saja (password dicek di controller)
        $this->db->where('username', $username);
        $this->db->where('status', 'aktif');
        return $this->db->get('users')->row();
    }
}