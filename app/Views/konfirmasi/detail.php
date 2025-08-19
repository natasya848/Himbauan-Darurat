<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

       <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Waktu Konfirmasi</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Instansi</th>
                        <th>Status Tindak</th>
                        <th>Lokasi</th>
                        <th>Admin</th>
                        <th>Waktu Tindak</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($konfirmasi->judul) ?></td>
                        <td><?= esc($konfirmasi->waktu_konfirmasi) ?></td>
                        <td>
                            <?= esc($konfirmasi->nama_pelapor) ?><br>
                            (<?= esc($konfirmasi->nomor) ?>)
                        </td>
                        <td>
                            <?= esc($konfirmasi->kategori) === 'Lainnya' 
                                ? esc($konfirmasi->kategori_lainnya) 
                                : esc($konfirmasi->kategori) ?>
                        </td>
                        <td><?= esc($konfirmasi->nama_instansi) ?></td>
                        <td>
                            <?php if ($konfirmasi->status_tindak === 'Diproses'): ?>
                                <span class="badge bg-warning">Menunggu</span>
                            <?php elseif ($konfirmasi->status_tindak === 'Selesai'): ?>
                                <span class="badge bg-success">Aksi Selesai</span>
                            <?php elseif ($konfirmasi->status_tindak === 'Gagal'): ?>
                                <span class="badge bg-danger">Aksi Gagal</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($konfirmasi->alamat_lengkap) ?></td>
                        <td><?= esc($konfirmasi->nama_admin) ?></td>
                        <td><?= esc($konfirmasi->waktu_tindak) ?></td>
                    </tr>
                </tbody>
            </table>

            <a href="<?= base_url('konfirmasi') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>