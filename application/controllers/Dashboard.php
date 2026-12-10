<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat semua model yang dibutuhkan
        $this->load->model(['LinkModel', 'AffiliateModel', 'UserModel', 'StatModel']);
        
        // Proteksi Halaman: Pastikan user sudah login
        // Asumsi session 'user_id' diatur saat login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    // 1. HALAMAN UTAMA (Dashboard)
    public function index() {
        // Pastikan session ID diambil dengan benar
        $user_id = $this->session->userdata('user_id');
        
        $this->load->model('LinkModel');

        // Ambil data (Model sekarang menjamin output array)
        $all_links = $this->LinkModel->get_links_by_user($user_id);

        // Siapkan data untuk dikirim ke view
        $data['my_links']     = $all_links;
        $data['total_links']  = count($all_links);
        $data['total_clicks'] = 0;

        foreach ($all_links as $l) {
            $data['total_clicks'] += (int)$l['clicks'];
        }

        $data['title'] = "Dashboard - Bitlytic";
       
        // Load view
        $this->load->view('public/dashboard/index', $data);
    }

    // 2. BUAT LINK BARU
    public function create_link() {
        if ($this->input->method() !== 'post') {
            redirect('dashboard');
        }

        $url   = trim((string) $this->input->post('original_url'));
        $code  = trim((string) $this->input->post('short_code'));
        $title = trim((string) $this->input->post('custom_title'));

        // Produk milik kreator (opsional)
        $p_name  = trim((string) $this->input->post('product_name'));
        $p_url   = trim((string) $this->input->post('product_url'));
        $p_note  = trim((string) $this->input->post('product_note'));
        $p_image = trim((string) $this->input->post('product_image'));

        // Kata yang sudah dipakai halaman atau folder aplikasi
        $reserved = ['welcome', 'auth', 'login', 'logout', 'register', 'dashboard', 'admin', 'link',
                     'application', 'system', 'database', 'docs', 'vendor', 'tests', 'dockerfile'];
        $error = null;

        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
            $error = 'URL harus diawali http:// atau https://';
        } elseif (mb_strlen($title) > 100) {
            $error = 'Judul maksimal 100 karakter.';
        } elseif ($code !== '' && !preg_match('/^[A-Za-z0-9_-]{3,50}$/D', $code)) {
            $error = 'Kode pendek 3-50 karakter: huruf, angka, - atau _';
        } elseif ($code !== '' && (in_array(strtolower($code), $reserved) || $this->LinkModel->get_link_by_code($code))) {
            $error = 'Kode pendek sudah dipakai, pilih yang lain.';
        }

        if (!$error && ($p_name.$p_url.$p_note.$p_image) !== '') {
            if ($p_name === '' || mb_strlen($p_name) > 150) {
                $error = 'Isi nama produk (maksimal 150 karakter).';
            } elseif (!$this->LinkModel->is_shopee_url($p_url)) {
                $error = 'Link produk harus link Shopee (shopee.co.id atau shope.ee).';
            } elseif (mb_strlen($p_note) > 200) {
                $error = 'Keterangan produk maksimal 200 karakter.';
            } elseif ($p_image !== '' && (!filter_var($p_image, FILTER_VALIDATE_URL) || !preg_match('#^https://#i', $p_image))) {
                $error = 'Link foto harus diawali https://';
            }
        }

        if ($error) {
            $this->session->set_flashdata('error', $error);
            redirect('dashboard');
        }

        if ($code === '') {
            $this->load->helper('string');
            do {
                $code = random_string('alnum', 6);
            } while ($this->LinkModel->get_link_by_code($code));
        }

        $this->LinkModel->insert_link([
            'user_id'      => $this->session->userdata('user_id'),
            'original_url' => $url,
            'short_code'   => $code,
            'custom_title' => $title !== '' ? $title : null,
            'status'       => 'aktif',
            'product_name'  => $p_name !== '' ? $p_name : null,
            'product_url'   => $p_url !== '' ? $p_url : null,
            'product_note'  => $p_note !== '' ? $p_note : null,
            'product_image' => $p_image !== '' ? $p_image : null
        ]);

        $this->session->set_flashdata('success', 'Link berhasil dibuat: '.base_url($code));
        redirect('dashboard');
    }

    // 3. AKTIF / NONAKTIF (hanya link milik sendiri)
    public function toggle_status($id) {
        if ($this->input->method() === 'post') {
            $link = $this->db->get_where('links', [
                'id'      => (int) $id,
                'user_id' => $this->session->userdata('user_id')
            ])->row();

            if ($link) {
                $this->LinkModel->update_status($link->id, $link->status === 'aktif' ? 'nonaktif' : 'aktif');
            }
        }
        redirect('dashboard');
    }

    // 5. HALAMAN STATISTIK
    public function statistics() {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = "Statistik Link";
        $data['chart_data'] = $this->Stat_model->get_click_chart($user_id);
        $data['country_data'] = $this->Stat_model->get_clicks_by_country($user_id);
        $data['peak_hours'] = $this->Stat_model->get_peak_hours($user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/statistics', $data);
        $this->load->view('layout/footer');
    }

    // 6. HALAMAN AKUN
    public function profile() {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = "Pengaturan Akun";
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        if ($this->input->post()) {
            $update_data = [
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email')
            ];
            
            // Cek jika password ingin diubah
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            $this->User_model->update_user($user_id, $update_data);
            $this->session->set_flashdata('success', 'Profil diperbarui!');
            redirect('dashboard/profile');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/profile', $data);
        $this->load->view('layout/footer');
    }
}