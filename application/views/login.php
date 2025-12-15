<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= $title; ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- ======================================================= -->
  <!-- BAGIAN FAVICON DINAMIS (Mengambil dari Database) -->
  <?php 
    // Ambil baris pertama dari hasil query aplikasi untuk favicon
    // Pastikan $aplikasi dikirim dari controller (misal: $data['aplikasi'] = $this->db->get('tb_aplikasi');)
    $app_data = $aplikasi->row_array(); 
    $favicon  = $app_data['logo']; 
  ?>
  <link rel="icon" href="<?= base_url('assets/logo/').$favicon ?>" type="image/x-icon">
  <!-- ======================================================= -->

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/plugins/iCheck/square/blue.css">
  <!-- Sweet Alert -->
  <link rel="stylesheet" href="<?= base_url('assets') ?>/bower_components/sweetalert/sweetalert.css">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f1f5f9;
    }
    .login-box {
      width: 400px;
      margin: 80px auto;
    }
    .login-logo img {
      margin-bottom: 15px;
    }
    .login-box-body {
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.08);
      padding: 35px 30px;
      background: #fff;
    }
    .login-logo h3 {
      margin-top: 10px;
      font-weight: 600;
      color: #003366;
      letter-spacing: 0.5px;
    }
    .login-box-msg {
      font-size: 15px;
      color: #555;
      margin-bottom: 25px;
    }
    .form-control {
      height: 40px;
      border-radius: 6px;
    }
    .btn-primary {
      background-color: #3c8dbc;
      border-color: #367fa9;
      border-radius: 6px;
      font-weight: 500;
      letter-spacing: 0.3px;
    }
    .btn-primary:hover {
      background-color: #367fa9;
    }
    .checkbox label {
      font-size: 13px;
      color: #444;
    }
    footer {
      margin-top: 40px;
      text-align: center;
      color: #777;
      font-size: 13px;
    }
  </style>
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <!-- Kita bisa pakai variabel $app_data yang sudah diambil di atas -->
      <center>
        <img src="<?= base_url('assets/logo/').$app_data['logo'] ?>" alt="Logo" class="img-responsive" width="130">
        <h3><?= strtoupper($app_data['nama']); ?></h3>
      </center>
    </div>

    <div class="login-box-body">
      <div class="flash-data" data-flashdata="<?php echo $this->session->flashdata('pesan') ?>"></div>
      <p class="login-box-msg">Silakan masukkan <b>username</b> dan <b>password</b> untuk melanjutkan</p>

      <form action="<?= base_url('index.php/home/auth') ?>" method="POST">
        <div class="form-group has-feedback">
          <input type="text" class="form-control" name="username" placeholder="Username" required autofocus>
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row" style="margin-bottom:15px;">
          <div class="col-xs-8">
            <label><input type="checkbox" id="checkbox"> Tampilkan Password</label>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">
          <i class="fa fa-sign-in"></i> Masuk ke Sistem
        </button>
      </form>
    </div>
  </div>

  <footer>
    <p>&copy; <?= date('Y'); ?> <?= $app_data['nama']; ?> — Semua Hak Dilindungi</p>
  </footer>

  <!-- Sweet Alert -->
  <script src="<?= base_url('assets') ?>/bower_components/sweetalert/sweetalert.min.js"></script>
  <!-- jQuery 3 -->
  <script src="<?= base_url('assets') ?>/bower_components/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.3.7 -->
  <script src="<?= base_url('assets') ?>/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <!-- iCheck -->
  <script src="<?= base_url('assets') ?>/plugins/iCheck/icheck.min.js"></script>

  <script>
    // Notifikasi
    const flashData = $('.flash-data').data('flashdata');
    if (flashData) {
      swal({
        title: "Login Gagal!",
        text: flashData,
        icon: "error",
      });
    }

    // Show Password
    $(document).ready(function() {
      $('#checkbox').click(function() {
        $('#password').attr('type', $(this).is(':checked') ? 'text' : 'password');
      });
    });
  </script>
</body>
</html>
