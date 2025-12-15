<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index()
    {
        if ($this->session->userdata('level') == 'Administrator') {
            redirect('admin/dashboard');
        } elseif ($this->session->userdata('level') == 'Guru') {
            redirect('guru/dashboard');
        } elseif ($this->session->userdata('level') == 'Siswa') {
            redirect('siswa/dashboard');
        } else {
            $data['title']  = 'Login';
            $data['aplikasi'] = $this->m_model->get_desc('tb_aplikasi');
            $this->load->view('login', $data);
        }
    }
    
    public function auth()
    {
        $username   = $_POST['username'];
        $password   = $_POST['password'];

        $where = array( 'username' => $username );

        $cek = $this->m_model->get_where($where, 'tb_user');

        if ($cek->num_rows() > 0) {
            foreach ($cek->result_array() as $row) {

                if(password_verify($password, $row['password'])) {

                    $datauser = array(
                        'id'            => $row['id'], 
                        'nama'          => $row['nama'],  
                        'jenisKelamin'  => $row['jenisKelamin'],  
                        'telp'          => $row['telp'],  
                        'alamat'        => $row['alamat'],  
                        'username'      => $row['username'],
                        'tptLahir'      => $row['tptLahir'],
                        'tglLahir'      => $row['tglLahir'],
                        'skin'          => $row['skin'],
                        'level'         => $row['level'],
                        'terdaftar'     => $row['terdaftar'],
                        'idKelas'       => $row['idKelas'],
                        'foto'          => $row['foto'],
                    );

                    $this->session->set_userdata($datauser);
                    
                    if($row['level'] == 'Administrator') {
                        redirect('admin/dashboard');
                    } elseif($row['level'] == 'Guru') {
                        redirect('guru/dashboard');
                    } elseif($row['level'] == 'Siswa') {
                        redirect('siswa/dashboard');
                    }
                    
                } else {
                    $this->session->set_flashdata('pesan', 'Password anda salah!');
                    redirect('home');
                }
            }
        } else {
            $this->session->set_flashdata('pesan', 'Username tidak ditemukan!');
            redirect('home');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('home');
    }
}