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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('user/simpan')?>" method="post" enctype="multipart/form-data">
                <form class="form form-horizontal">
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="Masyarakat">Masyarakat</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Instansi">Instansi</option>
                                    <option value="Super Admin">Super Admin</option>
                                </select>
                            </div>   
                            
                             <div class="mb-3">
                                <label>Nomor HP</label>
                                <input type="text" name="nomor" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Foto</label>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            </div>
                            <div id="preview" class="mt-2"></div>
                        </div>

                        <div class="col-md-6">
                             <div class="mb-3">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat_lengkap" id="alamat_lengkap" class="form-control" rows="2" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Pilih Lokasi di Peta</label>
                                <div id="map" style="height: 300px;"></div>
                                <input type="hidden" name="lokasi_lat" id="latitude">
                                <input type="hidden" name="lokasi_lng" id="longitude">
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
    const map = L.map('map').setView([-2.5489, 118.0149], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 18
    }).addTo(map);

    const marker = L.marker([-2.5489, 118.0149], { draggable: true }).addTo(map);

    function setLatLng(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    marker.on('dragend', function (e) {
        const { lat, lng } = marker.getLatLng();
        setLatLng(lat, lng);

        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
            .then(res => res.json())
            .then(data => {
                if (data.display_name) {
                    document.getElementById('alamat_lengkap').value = data.display_name;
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
        setLatLng(latlng.lat, latlng.lng);
        document.getElementById('alamat_lengkap').value = e.geocode.name;
    })
    .addTo(map);
</script>

<script>
    const input = document.getElementById('foto');
    const preview = document.getElementById('preview');

    input.addEventListener('change', function(event){
        const file = event.target.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px; border: 1px solid #ccc;" />
            `;
        };
        reader.readAsDataURL(file);
    });
</script>
