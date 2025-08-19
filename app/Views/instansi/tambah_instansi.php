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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('instansi/simpan')?>" method="post" enctype="multipart/form-data">
                <form class="form form-horizontal">
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Instansi</label>
                                <input type="text" id="nama" class="form-control" name="nama_instansi" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Instansi</label>
                                <select id="jenis" class="form-control" name="jenis_instansi" required>
                                    <option value="Polisi">Polisi</option>
                                    <option value="Damkar">Damkar</option>
                                    <option value="RS">RS</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" id="telepon" class="form-control" name="telepon" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <textarea id="lokasi" class="form-control" name="lokasi" rows="2" required></textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_operasional" class="form-label">Jam Operasional</label>
                                <input type="text" id="jam_operasional" class="form-control" name="jam_operasional" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" class="form-control" name="status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Lokasi di Peta</label>
                                <div id="map" style="height: 350px;"></div>
                                <small class="text-muted">Klik, drag, atau cari nama lokasi.</small>
                            </div>

                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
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
  const map = L.map('map').setView([-2.5489, 118.0149], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 18
  }).addTo(map);

  const marker = L.marker([-2.5489, 118.0149], { draggable: true }).addTo(map);

  // Saat marker digeser
  marker.on('dragend', function (e) {
    const { lat, lng } = marker.getLatLng();
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    // Reverse geocode (cari nama lokasi dari koordinat)
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
      .then(res => res.json())
      .then(data => {
        if (data.display_name) {
          document.getElementById('lokasi').value = data.display_name;
        }
      });
  });

  // Geocoder (fitur pencarian)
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
