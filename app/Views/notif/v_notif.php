<div id="main-content">
	<div class="page-heading">
		<div class="page-title">
			<div class="row">
				<div class="col-12 col-md-6 order-md-1 order-last">
					<h3>Notifikasi Himbauan Darurat</h3>
					<p class="text-subtitle text-muted">Anda dapat melihat Notifikasi Himbauan Darurat di bawah</p>
				</div>
				<div class="col-12 col-md-6 order-md-2 order-first">
					<nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="<?=base_url('admin')?>">Dashboard</a></li>
							<li class="breadcrumb-item active" aria-current="page">Notifikasi Himbauan Darurat</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>

		<?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible show fade">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible show fade">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex gap-2">
                        <a href="<?php echo base_url('notifikasi/tambah/')?>"><button class="btn btn-primary mt-2"><i class="fa-solid fa-plus"></i>
                            Tambah</button>
                        </a>
                    </div>
                </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-notifikasi">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Laporan</th>
                                <th>Tujuan</th>
                                <th>Pesan</th>
                                <th>Dikirim pada</th>
                                <th>Dikirim oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($notifikasi as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['laporan_judul'] ?></td>
                                    <td><?= $row['tujuan'] ?></td>
                                    <td><?= $row['pesan'] ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($row['dikirim_pada'])) ?></td>

                                    <td>
                                        <?php if (!empty($row['dikirim_oleh'])): ?>
                                            <?= $row['dikirim_oleh'] ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fa fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item text-info" href="<?= base_url('notifikasi/detail/' . $row['id_notif']) ?>">
                                                        <i class="fa-solid fa-info me-1"></i> Detail
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-warning" href="<?= base_url('notifikasi/edit/' . $row['id_notif']) ?>">
                                                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="<?= base_url('notifikasi/delete/' . $row['id_notif']) ?>" onclick="return confirm('Hapus notifikasi ini?')">
                                                        <i class="fa fa-trash me-1"></i> Hapus
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>


<script>
	$(document).ready(function() {
		$('#table-notifikasi').DataTable({
		});
	});
</script>