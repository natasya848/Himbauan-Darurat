<div id="main-content">
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3><?=$title?></h3>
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
                <?=$title?>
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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('instansi/update/' . $instansi->id_instansi) ?>" method="post" enctype="multipart/form-data">
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <!-- Kolom kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Instansi</label>
                                <input type="text" id="nama" class="form-control" name="nama_instansi" value="<?= $instansi->nama_instansi ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Instansi</label>
                                <select id="jenis" class="form-control" name="jenis_instansi" required>
                                    <option value="Polisi" <?= $instansi->jenis_instansi == 'Polisi' ? 'selected' : '' ?>>Polisi</option>
                                    <option value="Damkar" <?= $instansi->jenis_instansi == 'Damkar' ? 'selected' : '' ?>>Damkar</option>
                                    <option value="RS" <?= $instansi->jenis_instansi == 'RS' ? 'selected' : '' ?>>RS</option>
                                </select>
                            </div>

                             <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" id="telepon" class="form-control" name="telepon" value="<?= $instansi->telepon ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <textarea id="lokasi" class="form-control" name="lokasi" rows="2" required><?= $instansi->lokasi ?></textarea>
                            </div>
                        </div>

                        <!-- Kolom kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_operasional" class="form-label">Jam Operasional</label>
                                <input type="text" id="jam_operasional" class="form-control" name="jam_operasional" value="<?= $instansi->jam_operasional ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" class="form-control" name="status" required>
                                    <option value="Aktif" <?= $instansi->status == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Tidak Aktif" <?= $instansi->status == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Lokasi di Peta</label>
                                <div id="map" style="height: 350px;"></div>
                                <small class="text-muted">Klik, drag, atau cari nama lokasi.</small>
                            </div>

                            <input type="hidden" id="latitude" name="latitude" value="<?= $instansi->latitude ?>">
                            <input type="hidden" id="longitude" name="longitude" value="<?= $instansi->longitude ?>">
                        </div>
                    </div>

                      <div class="col-sm-12 d-flex justify-content-end">
                        <button
                        type="submit"
                        class="btn btn-primary me-1 mb-1"
                        >
                        Submit
                      </button>
                      <button
                      type="reset"
                      class="btn btn-light-secondary me-1 mb-1"
                      >
                      Reset
                    </button>
                  </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

<script>
  const lat = <?= $instansi->latitude ?>;
  const lng = <?= $instansi->longitude ?>;

  const map = L.map('map').setView([lat, lng], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 18
  }).addTo(map);

  const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

  marker.on('dragend', function (e) {
    const { lat, lng } = marker.getLatLng();
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
      .then(res => res.json())
      .then(data => {
        if (data.display_name) {
          document.getElementById('lokasi').value = data.display_name;
        }
      });
  });

  L.Control.geocoder({
    defaultMarkGeocode: false
  })
  .on('markgeocode', function (e) {
    const latlng = e.geocode.center;
    marker.setLatLng(latlng);
    map.setView(latlng, 15);
    document.getElementById('latitude').value = latlng.lat;
    document.getElementById('longitude').value = latlng.lng;
    document.getElementById('lokasi').value = e.geocode.name;
  })
  .addTo(map);
</script>
