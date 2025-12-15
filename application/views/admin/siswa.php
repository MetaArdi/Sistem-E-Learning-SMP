<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Data Siswa
            <small>Semua data siswa</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('index.php/admin/dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a>
            </li>
            <li class="active">Siswa</li>
        </ol>
    </section>
    <section class="content">

        <?= $this->session->flashdata('pesan'); ?>

        <div class="box">
            <div class="box-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#tambahData">
                    <div class="fa fa-user-plus"></div> Tambah Siswa
                </button>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>Jenis Kelamin</th>
                                <th>TTL</th>
                                <th>No. Telp</th>
                                <th>Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($siswa->result_array() as $row) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td><?= $row['jenisKelamin'] ?></td>
                                    <td><?= $row['tptLahir'] . ', ' . date('d M Y', strtotime($row['tglLahir'])) ?></td>
                                    <td><?= $row['telp'] ?></td>
                                    <td>
                                        <?php
                                        // Ambil nama kelas manual (query kecil di view)
                                        $kelasSiswa = $this->db->get_where('tb_kelas', ['id' => $row['idKelas']])->row_array();
                                        echo isset($kelasSiswa['kelas']) ? $kelasSiswa['kelas'] : '-';
                                        ?>
                                    </td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-success btn-xs" data-toggle="modal"
                                            data-target="#editData<?= $row['id'] ?>">
                                            <div class="fa fa-edit"></div> Edit
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <a href="<?= base_url('index.php/admin/siswa/delete/') . $row['id'] ?>"
                                            class="btn btn-danger btn-xs tombol-yakin"
                                            data-isidata="Data siswa ini akan dihapus permanen!">
                                            <div class="fa fa-trash"></div> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="tambahData" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">
                    <div class="fa fa-user-plus"></div> Tambah Siswa
                </h4>
            </div>
            <form action="<?= base_url('index.php/admin/siswa/insert') ?>" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIS (Username Login)</label>
                        <input type="text" name="nis" class="form-control" placeholder="NIS Siswa" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenisKelamin" class="form-control" required>
                            <option value="" disabled selected> -- Pilih Jenis Kelamin -- </option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tptLahir" class="form-control" placeholder="Tempat Lahir"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tglLahir" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>No. Telephone</label>
                        <input type="number" name="telp" class="form-control" placeholder="Contoh: 0812xxx" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat Lengkap"
                            required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="idKelas" class="form-control" required>
                            <option value="" disabled selected> -- Pilih Kelas -- </option>
                            <?php foreach ($kelas->result() as $kls) { ?>
                                <option value="<?= $kls->id ?>"><?= $kls->kelas ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> <b>Info Login:</b><br>
                        Username = NIS<br>
                        Password = Tanggal Lahir (Format: ddmmyyyy, cth: 01012005)
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <div class="fa fa-save"></div> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Siswa (Looping untuk setiap data) -->
<?php foreach ($siswa->result_array() as $row) { ?>
    <div class="modal fade" id="editData<?= $row['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">
                        <div class="fa fa-edit"></div> Edit Data Siswa
                    </h4>
                </div>
                <form action="<?= base_url('index.php/admin/siswa/update') ?>" method="POST">
                    <div class="modal-body">

                        <!-- Hidden ID (PENTING) -->
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <div class="form-group">
                            <label>NIS (Username)</label>
                            <input type="text" name="nis" class="form-control" value="<?= $row['username'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenisKelamin" class="form-control" required>
                                <option value="Laki-Laki" <?= ($row['jenisKelamin'] == 'Laki-Laki') ? 'selected' : '' ?>>
                                    Laki-Laki</option>
                                <option value="Perempuan" <?= ($row['jenisKelamin'] == 'Perempuan') ? 'selected' : '' ?>>
                                    Perempuan</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tempat Lahir</label>
                                    <input type="text" name="tptLahir" class="form-control" value="<?= $row['tptLahir'] ?>"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" name="tglLahir" class="form-control" value="<?= $row['tglLahir'] ?>"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. Telephone</label>
                            <input type="number" name="telp" class="form-control" value="<?= $row['telp'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" required><?= $row['alamat'] ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Kelas</label>
                            <select name="idKelas" class="form-control" required>
                                <option value="" disabled> -- Pilih Kelas -- </option>
                                <?php foreach ($kelas->result() as $kls) { ?>
                                    <option value="<?= $kls->id ?>" <?= ($row['idKelas'] == $kls->id) ? 'selected' : '' ?>>
                                        <?= $kls->kelas ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Reset Password (Opsional)</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Isi jika ingin mengganti password">
                            <small class="text-danger">*Kosongkan jika password tidak diubah.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <div class="fa fa-save"></div> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php } ?>