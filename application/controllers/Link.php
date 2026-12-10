<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Link extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(['url', 'string']);
		$this->load->model('LinkModel');
	}

	public function createPublic() {
		$original_url = $this->input->post('link');

		// 1. Validasi: Pastikan URL tidak kosong dan formatnya benar
		if (empty($original_url) || !filter_var($original_url, FILTER_VALIDATE_URL) || !$this->_is_web_url($original_url)) {
			$this->session->set_flashdata('error', 'URL tidak valid atau kosong.');
			redirect('/');
		}

		// 2. Logic Generate Short Code: Random Alfanumerik 6 karakter
		$short_code = $this->_generate_unique_code();

		// 3. Simpan ke Database
		$data = [
			'original_url' => $original_url,
			'short_code'   => $short_code,
			'user_id'      => NULL, // Public link (akses tanpa login)
			'status'       => 'aktif',
			'created_at'   => date('Y-m-d H:i:s')
		];

		$this->LinkModel->insert_link($data);

		// 4. Set Flashdata untuk menampilkan hasil di Landing Page (welcome_page)
		$this->session->set_flashdata('short_result', base_url($short_code));
		
		redirect('/');
	}

	private function _generate_unique_code() {
		do {
			// Generate string random (huruf & angka) sepanjang 6 karakter
			$code = random_string('alnum', 6);
			// Cek apakah short_code sudah digunakan di database
			$exists = $this->db->get_where('links', ['short_code' => $code])->num_rows();
		} while ($exists > 0); // Ulangi jika kode sudah ada
		return $code;
	}

	public function go($code) {
		$link = $this->LinkModel->get_link_by_code($code);

		if (!$link || $link['status'] != 'aktif' || !$this->_is_web_url($link['original_url'])) {
			redirect('/');
		}

		$this->LinkModel->increment_clicks($link['id']);

		// Setiap klik ke-4: tampilkan halaman perantara. Pengunjung memilih sendiri.
		// Link yang tujuannya memang Shopee langsung diteruskan.
		$clicks = $link['clicks'] + 1;
		if ($clicks % 4 == 0 && !$this->LinkModel->is_shopee_url($link['original_url'])) {
			$product = $this->_pick_product($link, $clicks / 4);

			if ($product) {
				$this->load->library('user_agent');
				$this->session->set_userdata('aff_ref', $this->agent->is_referral() ? $this->agent->referrer() : 'Direct');
				$this->load->view('link/interstitial', [
					'destination' => $link['original_url'],
					'product'     => $product
				]);
				return;
			}
		}

		redirect($link['original_url']);
	}

	// Giliran paket gratis: dari 4 rekomendasi, 3 produk kreator dan 1 produk pemilik web.
	// Link tanpa produk kreator selalu menampilkan produk pemilik web.
	private function _pick_product($link, $turn) {
		$has_own = $link['user_id'] && !empty($link['product_url'])
			&& $this->LinkModel->is_shopee_url($link['product_url']);

		if ($has_own && $turn % 4 != 0) {
			$this->LinkModel->add_counter($link['id'], 'product_shown');
			return [
				'name'  => $link['product_name'],
				'note'  => $link['product_note'],
				'image' => $link['product_image'],
				'href'  => site_url('link/pilih/'.(int) $link['id']),
				'owner' => 'pembuat link ini'
			];
		}

		$this->load->model('AffiliateModel');
		$affiliate = $this->AffiliateModel->get_random_active();

		if (!$affiliate || !$this->_is_web_url($affiliate->affiliate_url)) {
			return null;
		}

		return [
			'name'  => $affiliate->product_name,
			'note'  => $affiliate->category,
			'image' => null,
			'href'  => site_url('link/produk/'.(int) $affiliate->id),
			'owner' => 'Bitlytic'
		];
	}

	// Pengunjung menekan tombol produk milik kreator
	public function pilih($id) {
		$link = $this->db->get_where('links', ['id' => (int) $id, 'status' => 'aktif'])->row_array();

		if (!$link || empty($link['product_url']) || !$this->LinkModel->is_shopee_url($link['product_url'])) {
			redirect('/');
		}

		$this->LinkModel->add_counter($link['id'], 'product_clicks');
		redirect($link['product_url']);
	}

	// Hanya dipanggil saat pengunjung menekan tombol produk affiliate
	public function produk($id) {
		$this->load->model('AffiliateModel');
		$this->load->library('user_agent');

		$affiliate = $this->db->get_where('master_affiliate', ['id' => (int) $id, 'status' => 'aktif'])->row();

		if (!$affiliate || !$this->_is_web_url($affiliate->affiliate_url)) {
			redirect('/');
		}

		$device = $this->agent->is_mobile() ? 'Mobile' : 'Desktop';
		$ref = $this->session->userdata('aff_ref') ?: 'Direct';
		$this->AffiliateModel->update_stats($affiliate->id, $device, substr($ref, 0, 255));

		redirect($affiliate->affiliate_url);
	}

	private function _is_web_url($url) {
		return (bool) preg_match('#^https?://#i', (string) $url);
	}
}
