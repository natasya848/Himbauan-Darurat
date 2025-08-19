<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<div id="main-content">
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3>Input <?=$title?></h3>
          <p class="text-subtitle text-muted">
            Silakan Masukkan <?=$title?>
          </p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
          <nav
          aria-label="breadcrumb"
          class="breadcrumb-header float-start float-lg-end"
          >
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?=base_url('admin')?>">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              Input <?=$title?>
            </li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
  <section id="basic-horizontal-layouts">
    <div class="row match-height">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <form action="<?= base_url('notifikasi/simpan') ?>" method="post">
                <div class="row">

                    <fieldset class="border p-3 mb-4">
                    <legend class="w-auto px-2">Judul Laporan</legend>
                    
                    <div class="col-md-6 mb-3">
                        <label for="laporan" class="form-label">Pilih Laporan</label>
                        <select name="id_laporan" id="laporan" class="form-control">
                        <option value="">- Pilih Laporan -</option>
                        <?php foreach ($laporan as $row): ?>
                        <option value="<?= $row['id_laporan'] ?>">
                            <?= $row['judul'] ?> (<?= $row['status'] ?>)
                        </option>
                        <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="judul_manual" class="form-label">Atau Tulis Judul Manual</label>
                        <input type="text" name="judul_manual" id="judul_manual" class="form-control" placeholder="Tulis judul jika tidak memilih laporan">
                    </div>
                    </fieldset>

                    <fieldset class="border p-3 mb-4">
                    <legend class="w-auto px-2">Tujuan Notifikasi</legend>

                    <div class="col-md-6 mb-3">
                        <label for="id_user" class="form-label">Kirim ke User Tertentu</label>
                        <select name="id_user" id="id_user" class="form-control">
                        <option value="">- Opsional -</option>
                        <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id_user'] ?>"><?= $u['nama'] ?> (<?= $u['email'] ?>)</option>
                        <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="provinsi" class="form-label">Provinsi</label>
                        <select id="provinsi" name="provinsi_id" class="form-control">
                        <option value="">Pilih Provinsi</option>
                        <?php foreach ($provinsi as $row): ?>
                            <option value="<?= $row->provinsi_id ?>"><?= $row->provinsi ?></option>
                        <?php endforeach ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kabupaten" class="form-label">Kabupaten</label>
                        <select id="kabupaten" name="kabupaten_id" class="form-control">
                        <option value="">Pilih Kabupaten</option>
                        </select>
                    </div>
                    </fieldset>

                    <fieldset class="border p-3 mb-4">
                    <legend class="w-auto px-2">Tulis Pesan</legend>
                    <div class="col-12 mb-3">
                        <label for="pesan" class="form-label">Isi Pesan Notifikasi</label>
                        <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan notifikasi..." required></textarea>
                    </div>
                    </fieldset>

                    <!-- Tombol Submit -->
                    <div class="col-12 text-end">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-send-fill"></i> Kirim Notifikasi
                    </button>
                    </div>

                </div>
            </form>

          </div>
        </div>
      </div>
    </div>

<script>
  $('#provinsi').change(function () {
        let provinsi_id = $(this).val();

        $.ajax({
            url: "<?= base_url('notifikasi/getKabupaten') ?>",
            method: "POST",
            data: { provinsi_id: provinsi_id },
            dataType: "json",
            success: function (data) {
                $('#kabupaten').html('<option value="">Pilih Kabupaten</option>');
                $.each(data, function (i, item) {
                    $('#kabupaten').append(`<option value="${item.kabupaten_id}">${item.kabupaten}</option>`);
                });
            }
        });
    });
</script>
