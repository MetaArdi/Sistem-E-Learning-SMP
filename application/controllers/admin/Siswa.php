<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Siswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login Administrator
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
        $data['title']  = 'Data Siswa';
        
        // Ambil data siswa (Level = Siswa)
        $this->db->where('level', 'Siswa');
        $this->db->order_by('id', 'DESC');
        $data['siswa']  = $this->db->get('tb_user');

        // Ambil data kelas untuk dropdown
        $this->db->order_by('kelas', 'ASC');
        $data['kelas']  = $this->db->get('tb_kelas');
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/siswa');
        $this->load->view('admin/templates/footer');
    }
    
    public function insert()
    {
        date_default_timezone_set('Asia/Jakarta');

        // Tangkap Data
        $nama           = $this->input->post('nama', TRUE);
        $jenisKelamin   = $this->input->post('jenisKelamin', TRUE);
        $tptLahir       = $this->input->post('tptLahir', TRUE);
        $tglLahir       = $this->input->post('tglLahir', TRUE);
        $telp           = $this->input->post('telp', TRUE);
        $alamat         = $this->input->post('alamat', TRUE);
        $nis            = $this->input->post('nis', TRUE); // Username = NIS
        $idKelas        = $this->input->post('idKelas', TRUE);
        
        // Password default: dmY (01012000)
        $password_raw   = date('dmY', strtotime($tglLahir));
        $options        = ['cost' => 10];
        $enkripPassword = password_hash($password_raw, PASSWORD_BCRYPT, $options);

        // Data Default Lainnya
        $skin           = 'red';
        $level          = 'Siswa';
        $terdaftar      = date('Y-m-d H:i:s');
        $foto           = 'no-image.png';

        $data = array(
            'nama'          => $nama,
            'jenisKelamin'  => $jenisKelamin,
            'tptLahir'      => $tptLahir,
            'tglLahir'      => $tglLahir,
            'telp'          => $telp,
            'alamat'        => $alamat,
            'username'      => $nis,
            'idKelas'       => $idKelas,
            'password'      => $enkripPassword,
            'skin'          => $skin,
            'level'         => $level,
            'terdaftar'     => $terdaftar,
            'foto'          => $foto,
        );

        $this->db->insert('tb_user', $data);
        $this->session->set_flashdata('pesan', 'Data siswa berhasil ditambahkan!');
        redirect('admin/siswa');
    }

    public function update()
    {
        date_default_timezone_set('Asia/Jakarta');
        
        $id = $this->input->post('id'); // ID Wajib ada

        if(empty($id)) {
            redirect('admin/siswa');
        }

        // Tangkap Data Update
        $data = array(
            'nama'          => $this->input->post('nama', TRUE),
            'jenisKelamin'  => $this->input->post('jenisKelamin', TRUE),
            'tptLahir'      => $this->input->post('tptLahir', TRUE),
            'tglLahir'      => $this->input->post('tglLahir', TRUE),
            'telp'          => $this->input->post('telp', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
            'username'      => $this->input->post('nis', TRUE), // Update NIS/Username
            'idKelas'       => $this->input->post('idKelas', TRUE),
        );

        // Cek apakah password di-reset manual?
        $password = $this->input->post('password');
        if(!empty($password)) {
            $options = ['cost' => 10];
            $data['password'] = password_hash($password, PASSWORD_BCRYPT, $options);
        }

        // Eksekusi Update
        $this->db->where('id', $id);
        $this->db->update('tb_user', $data);

        $this->session->set_flashdata('pesan', 'Data siswa berhasil diperbarui!');
        redirect('admin/siswa');
    }

    public function delete($id)
    {
        if(empty($id)) return redirect('admin/siswa');

        $this->db->where('id', $id);
        $this->db->delete('tb_user');
        
        $this->session->set_flashdata('pesan', 'Data siswa berhasil dihapus!');
        redirect('admin/siswa');
    }
}
