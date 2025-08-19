<table class="table table-striped" id="table-konfirmasi">
    <thead>
        <tr>
            <th>No</th>
            <th>Laporan</th>
            <th>Status Tindak</th>
            <th>Instansi</th>
            <th>Catatan</th>
            <th>Waktu Konfirmasi</th>
            <th>Waktu Tindak</th>
            <th>Admin</th>
            <th>Action</th>
        </tr>
    </thead>
        <?php
            $no=1; foreach ($konfirmasi as $row) {
        ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalLaporan<?= $row['id_laporan'] ?>">
                    <i class="fa fa-eye"></i> Detail
                </button>
                                    
                <div class="modal fade" id="modalLaporan<?= $row['id_laporan'] ?>" tabindex="-1" aria-labelledby="labelLaporan<?= $row['id_laporan'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="labelLaporan<?= $row['id_laporan'] ?>"><?= esc($row['judul']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">

                            <h6><strong>Pelapor:</strong></h6>
                            <p><?= esc($row['nama_pelapor']) ?><br><?= esc($row['nomor']) ?></p>

                            <h6><strong>Deskripsi:</strong></h6>
                            <p><?= esc($row['deskripsi']) ?></p>

                            <h6><strong>Alamat Lengkap:</strong></h6>
                            <p><?= esc($row['alamat_lengkap']) ?></p>

                            <h6><strong>Foto Bukti:</strong></h6>
                            <?php 
                                $gambarList = json_decode($row['foto_bukti'], true); 
                                    if (is_array($gambarList) && count($gambarList) > 0): 
                                        foreach ($gambarList as $i => $gambar): 
                                        $gambarUrl = base_url('uploads/foto_bukti/' . $gambar);
                                    ?>
                                    <a href="<?= $gambarUrl ?>" data-lightbox="laporan-<?= $row['id_laporan'] ?>" data-title="<?= esc($row['judul']) ?>">
                                        <img src="<?= $gambarUrl ?>" width="200" height="200" style="object-fit:cover; border-radius:6px; border:1px solid #ddd; margin: 5px;">
                                    </a>
                                    <?php 
                                        endforeach;
                                        else: 
                                    ?>
                                    <p class="text-muted">Tidak ada foto bukti</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
            <td>
                <?php if ($row['status_tindak'] === 'Diproses'): ?>
                    <button class="btn btn-sm btn-outline-success mt-1" data-bs-toggle="modal" data-bs-target="#modalTindak<?= $row['id_konfirmasi'] ?>">Tandai Selesai</button>
                    <button class="btn btn-sm btn-outline-danger mt-1" data-bs-toggle="modal" data-bs-target="#modalGagal<?= $row['id_konfirmasi'] ?>">Tandai Gagal</button>
                                        
                    <div class="modal fade" id="modalTindak<?= $row['id_konfirmasi'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="<?= base_url('konfirmasi/tindak_selesai/' . $row['id_konfirmasi']) ?>" method="post">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tandai sebagai Selesai</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label>Catatan Tindak Lanjut (opsional)</label>
                                        <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Tulis catatan jika diperlukan..."></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Tandai Selesai</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="modal fade" id="modalGagal<?= $row['id_konfirmasi'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="<?= base_url('konfirmasi/tindak_gagal/' . $row['id_konfirmasi']) ?>" method="post">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tandai sebagai Gagal</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label>Catatan Alasan Gagal</label>
                                        <textarea name="catatan_admin" class="form-control" rows="3" required placeholder="Harap isi alasan kegagalan..."></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-danger">Tandai Gagal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php elseif ($row['status_tindak'] === 'Selesai'): ?>
                        <span class="badge bg-success">Kasus Selesai</span>

                    <?php elseif ($row['status_tindak'] === 'Gagal'): ?>
                        <span class="badge bg-danger">Kasus Gagal</span>
                    <?php endif; ?>
                </td>

                <td>
                    <select class="form-select pilih-instansi" data-id="<?= $row['id_konfirmasi'] ?>">
                        <option value="">Pilih Instansi</option>
                            <?php foreach ($instansi as $ins): ?>
                                <option value="<?= $ins['id_instansi'] ?>" 
                                    <?= $row['id_instansi'] == $ins['id_instansi'] ? 'selected' : '' ?>>
                                    <?= $ins['nama_instansi'] ?>
                                </option>
                            <?php endforeach ?>
                    </select>
                </td>

                <td>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCatatan<?= $row['id_konfirmasi'] ?>">
                        <?= $row['catatan_admin'] ? 'Edit Catatan' : 'Tambah Catatan' ?>
                    </button>
                                    
                    <div class="modal fade" id="modalCatatan<?= $row['id_konfirmasi'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Catatan Admin</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control catatan-admin" data-id="<?= $row['id_konfirmasi'] ?>" rows="4"><?= esc($row['catatan_admin']) ?></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-success simpan-catatan" data-id="<?= $row['id_konfirmasi'] ?>">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                 </td>

                <td><?= $row['waktu_konfirmasi'] ?></td>
                <td>
                    <?php if (empty($row['waktu_tindak'])): ?>
                        <input type="datetime-local" class="form-control form-control-sm waktu-tindak-input" data-id="<?= $row['id_konfirmasi'] ?>">
                        <button class="btn btn-sm btn-success mt-1 simpan-waktu-tindak" data-id="<?= $row['id_konfirmasi'] ?>">Simpan</button>
                    <?php else: ?>
                        <?= $row['waktu_tindak'] ?>
                    <?php endif; ?>
                </td>

                <td><?= $row['nama_admin'] ?></td>
                <td>
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-cog"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item text-info" href="<?= base_url('konfirmasi/detail/' . $row['id_konfirmasi']) ?>">
                                    <i class="fa-solid fa-info me-1"></i> Detail
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= base_url('konfirmasi/delete/' . $row['id_konfirmasi']) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </a>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        <?php
            }
        ?>
    </table>

<script>
	$(document).ready(function() {
		$('#table-konfirmasi').DataTable({
		});
	});

    document.querySelectorAll('.pilih-instansi').forEach(select => {
        select.addEventListener('change', function () {
            const idKonfirmasi = this.getAttribute('data-id');
            const idInstansi = this.value;

            fetch('<?= base_url("/konfirmasi/update_instansi") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id_konfirmasi=${idKonfirmasi}&id_instansi=${idInstansi}`
            })
            .then(response => response.json())
            .then(response => {
                if(response.status === 'success') {
                    console.log('Instansi berhasil diperbarui');
                }
            });
        });
    });

    document.querySelectorAll('.simpan-catatan').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const catatan = document.querySelector(`textarea.catatan-admin[data-id="${id}"]`).value;

            fetch("<?= base_url('konfirmasi/update_catatan') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id_konfirmasi=${id}&catatan_admin=${encodeURIComponent(catatan)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Catatan berhasil disimpan');
                    location.reload();
                }
            });
        });
    });

    document.querySelectorAll('.simpan-waktu-tindak').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const waktu = document.querySelector(`.waktu-tindak-input[data-id="${id}"]`).value;

            fetch("<?= base_url('konfirmasi/update_waktu') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id_konfirmasi=${id}&waktu_tindak=${encodeURIComponent(waktu)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Waktu Tindak berhasil disimpan');
                    location.reload();
                }
            });
        });
    });
</script>