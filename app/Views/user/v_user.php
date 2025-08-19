<div id="main-content">
	<div class="page-heading">
		<div class="page-title">
			<div class="row">
				<div class="col-12 col-md-6 order-md-1 order-last">
					<h3><?=$title?></h3>
					<p class="text-subtitle text-muted">Anda dapat melihat <?=$title?> di bawah</p>
				</div>
				<div class="col-12 col-md-6 order-md-2 order-first">
					<nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="<?=base_url('admin')?>">Dashboard</a></li>
							<li class="breadcrumb-item active" aria-current="page"><?=$title?></li>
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
                        <a href="<?php echo base_url('user/tambah/')?>"><button class="btn btn-primary mt-2"><i class="fa-solid fa-plus"></i>
                            Tambah</button>
                        </a>
                    </div>
                </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-user">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Profile</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Nomor</th>
                                <th>Role</th>
                                <th>Lokasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <?php
                            $no=1; foreach ($user as $row) {
                                $lat = $row['lokasi_lat'];
                                $lng = $row['lokasi_lng'];
                                $url_map = "https://www.google.com/maps?q=$lat,$lng";
                        ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/profil/' . $row['foto']) ?>" 
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                </td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['nomor'] ?></td>
                                <td>
                                    <?php if ($row['role'] === 'Masyarakat'): ?>
                                        <span class="badge bg-primary">Masyarakat</span>

                                    <?php elseif (in_array($row['role'], ['Admin', 'Super Admin'])): ?> 
                                        <span class="badge bg-warning">Admin</span>

                                    <?php elseif ($row['role'] === 'Instansi'): ?>
                                        <span class="badge bg-danger">Instansi</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row['alamat_lengkap'] ?>
                                    <a href="<?= $url_map ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        📍 Lihat di Peta
                                    </a>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa fa-cog"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item text-info" href="<?= base_url('user/detail/' . $row['id_user']) ?>">
                                                    <i class="fa-solid fa-info me-1"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-warning" href="<?= base_url('user/edit/' . $row['id_user']) ?>">
                                                    <i class="fa fa-key me-1"></i> Reset Password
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
                </div>
            </div>
        </div>

<script>
	$(document).ready(function() {
		$('#table-user').DataTable({
		});
	});
</script>