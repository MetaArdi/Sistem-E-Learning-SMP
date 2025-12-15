<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_DB_query_builder $db
 * @method int affected_rows()
 */
class Guru extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek sesi login
        if(!$this->session->userdata('level')){
            $this->session->set_flashdata('pesan', 'Anda harus masuk terlebih dahulu!');
            redirect('home');
        } elseif($this->session->userdata('level') != 'Administrator') {
            $this->session->set_flashdata('pesan', 'Anda bukan administrator!');
            redirect('home');
        }
    }

    public function index()
    {
        $data['title']  = 'Data Guru';
        // Ambil data hanya yang levelnya Guru
        $this->db->where('level', 'Guru');
        $this->db->order_by('id', 'DESC'); // Tambahan: Urutkan dari yang terbaru
        $data['guru']   = $this->db->get('tb_user'); // Langsung pakai db->get agar lebih stabil
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/guru');
        $this->load->view('admin/templates/footer');
    }
    
    public function insert()
    {
        date_default_timezone_set('Asia/Jakarta');

        // Tangkap inputan dengan keamanan xss_clean (opsional tapi disarankan)
        $nama           = $this->input->post('nama', TRUE);
        $jenisKelamin   = $this->input->post('jenisKelamin', TRUE);
        $tptLahir       = $this->input->post('tptLahir', TRUE);
        $tglLahir       = $this->input->post('tglLahir', TRUE);
        $telp           = $this->input->post('telp', TRUE);
        $alamat         = $this->input->post('alamat', TRUE);
        $username       = $this->input->post('username', TRUE);
        $password       = $this->input->post('password', TRUE);
        
        // Data default
        $skin           = 'green';
        $level          = 'Guru';
        $terdaftar      = date('Y-m-d H:i:s');
        $foto           = 'no-image.png';

        // Enkripsi Password
        $options = ['cost' => 10];
        $enkripPassword = password_hash($password, PASSWORD_BCRYPT, $options);

        $data = array(
            'nama'          => $nama,
            'jenisKelamin'  => $jenisKelamin,
            'tptLahir'      => $tptLahir,
            'tglLahir'      => $tglLahir,
            'telp'          => $telp,
            'alamat'        => $alamat,
            'username'      => $username,
            'password'      => $enkripPassword,
            'skin'          => $skin,
            'level'         => $level,
            'terdaftar'     => $terdaftar,
            'foto'          => $foto,
        );

        // Eksekusi Insert
        $this->db->insert('tb_user', $data);
        
        $this->session->set_flashdata('pesan', 'Data guru berhasil ditambahkan!');
        redirect('admin/guru');
    }

    public function update()
    {
        date_default_timezone_set('Asia/Jakarta');

        // 1. Tangkap ID (KUNCI UTAMA)
        $id = $this->input->post('id');

        // Cek jika ID kosong (mencegah error)
        if (empty($id)) {
            $this->session->set_flashdata('pesan', 'Gagal: ID Guru tidak ditemukan!');
            redirect('admin/guru');
        }

        // 2. Siapkan data update
        $data = array(
            'nama'          => $this->input->post('nama', TRUE),
            'jenisKelamin'  => $this->input->post('jenisKelamin', TRUE),
            'tptLahir'      => $this->input->post('tptLahir', TRUE),
            'tglLahir'      => $this->input->post('tglLahir', TRUE),
            'telp'          => $this->input->post('telp', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
            'username'      => $this->input->post('username', TRUE),
        );

        // 3. Cek apakah password diisi?
        $password = $this->input->post('password');
        if(!empty($password)) {
            // Jika diisi, enkripsi dan masukkan ke array data
            $options = ['cost' => 10];
            $data['password'] = password_hash($password, PASSWORD_BCRYPT, $options);
        }

        // 4. Eksekusi Update (Menggunakan Query Builder CI Langsung)
        $this->db->where('id', $id);
        $this->db->update('tb_user', $data);

        // Debugging: Cek apakah berhasil
        if ($this->db->affected_rows() >= 0) {
            $this->session->set_flashdata('pesan', 'Data guru berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('pesan', 'Gagal memperbarui data!');
        }

        redirect('admin/guru');
    }

    public function delete($id)
    {
        if (empty($id)) {
            redirect('admin/guru');
        }

        $this->db->where('id', $id);
        $this->db->delete('tb_user');
        
        $this->session->set_flashdata('pesan', 'Data guru berhasil dihapus!');
        redirect('admin/guru');
    }
}
