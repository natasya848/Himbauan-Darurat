<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda | Himbauan Darurat</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff;
    }

     #profile-container {
      max-width: 700px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .form-control:focus {
      border-color: #c1121f;
      box-shadow: 0 0 0 0.2rem rgba(193, 18, 31, 0.25);
    }

    .btn-danger {
      background-color: #c1121f;
      border: none;
    }

    .btn-danger:hover {
      background-color: #9b0c18;
    }

    .logo-navbar {
        height: 80px; 
        object-fit: contain;
    }

    .footer {
      background-color: #d32f2f;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 3rem;
    }
  </style>
</head>
<body>
<?= view('masyarakat/navbar'); ?>

  <div id="profile-container">
  <h4 class="mb-4 text-center">Profil Saya</h4>

  <form action="<?= base_url('masyarakat/update') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field(); ?>

    <div class="mb-3 text-center">
      <?php if ($user['foto']): ?>
        <img src="<?= base_url('uploads/profil/' . $user['foto']) ?>" class="rounded-circle" width="120" height="120" style="object-fit: cover;">
      <?php else: ?>
        <i class="bi bi-person-circle" style="font-size: 120px; color: #c1121f;"></i>
      <?php endif; ?>
      <div class="mt-2">
        <input type="file" name="foto" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= $user['nama'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" class="form-control" value="<?= $user['email'] ?>" readonly>
    </div>

    <div class="mb-3">
      <label>Nomor HP</label>
      <input type="text" name="nomor" class="form-control" value="<?= $user['nomor'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="provinsi">Provinsi</label>
        <select id="provinsi" name="provinsi_id" class="form-control" required>
            <option value="">Memuat data...</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="kabupaten">Kabupaten/Kota</label>
        <select id="kabupaten" name="kabupaten_id" class="form-control" required>
            <option value="">Pilih kabupaten...</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Alamat Lengkap</label>
        <textarea name="alamat_lengkap" id="alamat_lengkap" class="form-control" rows="3" required><?= $user['alamat_lengkap'] ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Pilih Lokasi di Peta</label>
        <div id="map" style="height: 350px;"></div>
        <small class="text-muted">Klik, drag, atau cari nama lokasi.</small>
    </div>

    <input type="hidden" id="lokasi_lat" name="lokasi_lat" value="<?= $user['lokasi_lat'] ?>">
    <input type="hidden" id="lokasi_lng" name="lokasi_lng" value="<?= $user['lokasi_lng'] ?>">

    <div class="d-grid">
      <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
    </div>
  </form>
</div>

<footer class="footer">
  &copy; <?= date('Y') ?> Himbauan Darurat. Indonesia Tangguh, Indonesia Tumbuh.
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    const userProv = "<?= $user['provinsi_id'] ?>";
    const userKab = "<?= $user['kabupaten_id'] ?>";

    $.getJSON("<?= base_url('masyarakat/get_provinsi') ?>", function (data) {
      const provinsiSelect = $('#provinsi').empty().append('<option value="">Pilih Provinsi</option>');
      data.forEach(function (prov) {
        const selected = prov.provinsi_id === userProv ? 'selected' : '';
        provinsiSelect.append(`<option value="${prov.provinsi_id}" ${selected}>${prov.provinsi}</option>`);
      });

      if (userProv) loadKabupaten(userProv, userKab);
    });

    $('#provinsi').change(function () {
      loadKabupaten($(this).val(), null);
    });

    function loadKabupaten(provinsiId, selectedKab = null) {
      $.getJSON("<?= site_url('masyarakat/get_kabupaten/') ?>" + provinsiId, function (data) {
        const kabupatenSelect = $('#kabupaten').empty().append('<option value="">Pilih Kabupaten/Kota</option>');
        data.forEach(function (kab) {
          const selected = kab.kabupaten_id === selectedKab ? 'selected' : '';
          kabupatenSelect.append(`<option value="${kab.kabupaten_id}" ${selected}>${kab.kabupaten}</option>`);
        });
      });
    }
  });
</script>

<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
  let defaultLat = <?= $user['lokasi_lat'] ? $user['lokasi_lat'] : '-2.5489' ?>;
  let defaultLng = <?= $user['lokasi_lng'] ? $user['lokasi_lng'] : '118.0149' ?>;
  const hasCoords = <?= $user['lokasi_lat'] && $user['lokasi_lng'] ? 'true' : 'false' ?>;

  const map = L.map('map').setView([defaultLat, defaultLng], hasCoords ? 12 : 5);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  L.Control.geocoder({
    defaultMarkGeocode: false
  })
    .on('markgeocode', function (e) {
      const { center } = e.geocode;
      marker.setLatLng(center);
      map.setView(center, 14);
      $('#lokasi_lat').val(center.lat);
      $('#lokasi_lng').val(center.lng);
    })
    .addTo(map);

  const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    if (!hasCoords) {
    marker.setLatLng(map.getCenter()); 
    }

    marker.on('dragend', function (e) {
    const { lat, lng } = marker.getLatLng();
    $('#lokasi_lat').val(lat);
    $('#lokasi_lng').val(lng);

    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
        if (data.display_name) {
            $('#alamat_lengkap').val(data.display_name);
        }
        });
    });

  $('#kabupaten').change(function () {
    const kabupatenId = $(this).val();
    if (!kabupatenId) return;

    fetch(`<?= site_url('masyarakat/get_koordinat_kabupaten/') ?>${kabupatenId}`)
      .then(res => res.json())
      .then(data => {
        if (data.lat && data.lng) {
          const newLatLng = [parseFloat(data.lat), parseFloat(data.lng)];
          marker.setLatLng(newLatLng).setOpacity(1);
          map.setView(newLatLng, 12);
          $('#lokasi_lat').val(data.lat);
          $('#lokasi_lng').val(data.lng);
        }
      });
  });

  document.querySelector('form').addEventListener('submit', function () {
    const latlng = marker.getLatLng();
    document.getElementById('lokasi_lat').value = latlng.lat;
    document.getElementById('lokasi_lng').value = latlng.lng;
  });
</script>
</body>
</html>
