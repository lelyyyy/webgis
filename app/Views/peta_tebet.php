<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RasaTebet | WebGIS Kuliner Tebet Timur & Indonesia</title>

    <!-- Google Fonts khas Foodee -->
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,700,400italic,700italic|Merriweather:300,400italic,300italic,400,700italic" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- CSS dari foodee-master.zip -->
    <link rel="stylesheet" href="foodee/css/bootstrap.css">
    <link rel="stylesheet" href="foodee/css/style.css">

    <!-- Leaflet 1.9.4 & Plugins -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-groupedlayercontrol/0.6.1/leaflet.groupedlayercontrol.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-groupedlayercontrol/0.6.1/leaflet.groupedlayercontrol.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.js"></script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: "Merriweather", serif; color: #5e493a; background: #fff; margin: 0; }

        /* Navbar Sticky khas Foodee */
        .foodee-navbar {
            position: sticky; top: 0; z-index: 1050;
            background: #fff;
            border-bottom: 2px solid #fb6e14;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 12px 0;
        }
        .foodee-navbar .nav-wrap {
            display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 24px;
        }
        .foodee-navbar a {
            color: #333; text-decoration: none; font-size: 14px; transition: 0.2s;
        }
        .foodee-navbar a:hover { color: #fb6e14; }
        .foodee-navbar .brand {
            font-family: "Playfair Display", serif; font-size: 32px; font-style: italic; font-weight: 700; color: #1a1a1a; padding: 0 15px;
        }

        /* Hero Banner */
        .foodee-hero {
            position: relative;
            height: 60vh; min-height: 360px;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.55)), url('foodee/images/slide_1.jpg') center/cover no-repeat;
            display: flex; align-items: center; justify-content: center; text-align: center; color: #fff;
        }
        .foodee-hero h1 {
            font-family: "Playfair Display", serif; font-size: 68px; font-style: italic; font-weight: 700; margin: 0; color: #fff;
        }
        .foodee-hero p {
            font-size: 20px; margin: 15px 0 25px; color: #f5f5f5;
        }
        .btn-foodee {
            background: #fb6e14; color: #fff !important; border: none; padding: 12px 26px;
            border-radius: 4px; font-weight: bold; text-decoration: none; display: inline-block; cursor: pointer;
        }
        .btn-foodee:hover { background: #e05b09; }
        .btn-foodee-outline {
            background: transparent; color: #fff !important; border: 2px solid #fff; padding: 10px 24px;
            border-radius: 4px; font-weight: bold; text-decoration: none; display: inline-block; margin-left: 10px;
        }
        .btn-foodee-outline:hover { background: #fff; color: #333 !important; }

        /* Section Umum */
        .section-pad { padding: 60px 0; }
        .section-title { text-align: center; margin-bottom: 35px; }
        .section-title h2 {
            font-family: "Playfair Display", serif; font-size: 38px; font-style: italic; color: #1a1a1a; margin-bottom: 8px;
        }
        .section-title .divider {
            width: 60px; height: 3px; background: #fb6e14; margin: 0 auto 12px;
        }

        /* Section Peta */
        .map-toolbar {
            display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px;
        }
        .map-card {
            border: 4px solid #fb6e14; border-radius: 8px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }
        #map { width: 100%; height: 75vh; min-height: 520px; }

        .info-koordinat {
            background: rgba(255,255,255,0.92); padding: 5px 10px; border-radius: 4px;
            font-size: 12px; font-weight: bold; color: #333; box-shadow: 0 1px 5px rgba(0,0,0,0.3); border-left: 3px solid #fb6e14;
        }
        .north-arrow img { width: 80px; height: auto; display: block; }

        /* Daftar Kuliner */
        .menu-section {
            background: #f9f6f2 url('foodee/images/wood_1.png'); color: #fff;
        }
        .menu-section .section-title h2 { color: #fff; }
        .menu-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 20px;
        }
        .menu-item-card {
            background: rgba(255,255,255,0.96); color: #333; border-radius: 8px; overflow: hidden;
            border-bottom: 4px solid #fb6e14; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;
        }
        .menu-item-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.25); }
        .menu-item-card img.thumb {
            width: 100%; height: 160px; object-fit: cover; display: block;
        }
        .menu-item-card .card-body-custom { padding: 14px 16px; }
        .menu-item-card h4 {
            font-family: "Playfair Display", serif; font-size: 19px; margin: 0 0 6px; color: #1a1a1a;
        }
        .menu-item-card .meta { font-size: 12px; color: #666; line-height: 1.6; }
        .badge-kat {
            display: inline-block; background: #fb6e14; color: #fff; font-size: 11px;
            padding: 2px 8px; border-radius: 3px; text-transform: capitalize; margin-bottom: 6px;
        }
        .badge-kat.resto { background: #c0392b; }

        /* Section Kontributor */
        .contributor-section { background: #faf8f5; }
        .contributor-grid {
            display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;
        }
        .contributor-card {
            background: #fff; border-radius: 12px; padding: 30px 25px; width: 260px;
            text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border-top: 4px solid #fb6e14; transition: transform 0.2s;
        }
        .contributor-card:hover { transform: translateY(-5px); }
        .contributor-card img {
            width: 130px; height: 130px; object-fit: cover; object-position: top;
            border-radius: 50%; border: 4px solid #fb6e14; margin-bottom: 16px;
        }
        .contributor-card h4 {
            font-family: "Playfair Display", serif; font-size: 20px; color: #1a1a1a; margin: 0 0 6px;
        }
        .contributor-card p {
            font-size: 13px; color: #777; margin: 0;
        }

        /* Footer */
        .foodee-footer {
            background: #130d08; color: #a99c92; text-align: center; padding: 30px 15px; font-size: 13px;
        }
        .foodee-footer b { color: #fb6e14; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="foodee-navbar">
        <div class="container nav-wrap">
            <a href="#home">Home</a>
            <a href="#tentang">Tentang</a>
            <a href="#home" class="brand">RasaTebet</a>
            <a href="#peta-gis">Peta WebGIS</a>
            <a href="#daftar-kuliner">Daftar Kuliner</a>
            <a href="#kontributor">Kontributor</a>
        </div>
    </nav>

    <!-- HERO BANNER -->
    <header id="home" class="foodee-hero">
        <div class="container">
            <h1>RasaTebet</h1>
            <p>WebGIS Peta Dasar Indonesia &amp; Kuliner Tebet Timur</p>
            <a href="#peta-gis" class="btn-foodee" onclick="zoomTebet()">
                <i class="fas fa-map-marked-alt"></i> Jelajahi Kuliner Tebet
            </a>
            <a href="#peta-gis" class="btn-foodee-outline" onclick="zoomIndonesia()">
                Lihat 1 Indonesia
            </a>
        </div>
    </header>

    <!-- SECTION TENTANG -->
    <section id="tentang" class="section-pad">
        <div class="container">
            <div class="section-title">
                <h2>Tentang WebGIS Ini</h2>
                <div class="divider"></div>
                <p style="max-width: 700px; margin: 0 auto;">
                    Sistem Informasi Geografis berbasis web yang menampilkan peta dasar skala nasional
                    (poligon provinsi, titik ibu kota provinsi, dan jaringan jalan dari QGIS) sekaligus
                    pemetaan khusus 25 lokasi kuliner dan kafe pilihan di kawasan Tebet Timur lengkap dengan galeri fotonya.
                </p>
            </div>
        </div>
    </section>

    <!-- SECTION PETA INTERAKTIF -->
    <section id="peta-gis" class="section-pad" style="padding-top: 10px; background: #faf8f5;">
        <div class="container-fluid" style="max-width: 1350px;">
            <div class="section-title">
                <h2>Peta Interaktif</h2>
                <div class="divider"></div>
            </div>

            <div class="map-toolbar">
                <button class="btn-foodee" style="background:#2c3e50;" onclick="zoomIndonesia()">
                    <i class="fas fa-globe-asia"></i> Zoom 1 Indonesia
                </button>
                <button class="btn-foodee" onclick="zoomTebet()">
                    <i class="fas fa-utensils"></i> Zoom Kuliner Tebet Timur
                </button>
            </div>

            <div class="map-card">
                <div id="map"></div>
            </div>
        </div>
    </section>

    <!-- SECTION DAFTAR KULINER -->
    <section id="daftar-kuliner" class="section-pad menu-section">
        <div class="container">
            <div class="section-title">
                <h2>Daftar Kuliner Tebet Timur</h2>
                <div class="divider"></div>
                <p style="color:#eee;">Klik salah satu tempat makan di bawah untuk langsung mengarahkan peta ke lokasi &amp; galeri fotonya.</p>
            </div>
            <div id="menu-grid" class="menu-grid"></div>
        </div>
    </section>

    <!-- SECTION KONTRIBUTOR -->
    <section id="kontributor" class="section-pad contributor-section">
        <div class="container">
            <div class="section-title">
                <h2>Tim Kontributor</h2>
                <div class="divider"></div>
                <p>Dibuat dan dikembangkan oleh mahasiswa Sistem Informasi UIN Syarif Hidayatullah Jakarta.</p>
            </div>
            <div class="contributor-grid">
                <div class="contributor-card">
                    <img src="assets/kontributor/ZakiyaHafizhaShaliha.jpg" alt="Zakiya Hafizha Shaliha" onerror="this.src='foodee/images/res_img_1.jpg'">
                    <h4>Zakiya Hafizha Shaliha</h4>
                    <p>Pengembang WebGIS &amp; Kurator Data</p>
                </div>
                <div class="contributor-card">
                    <img src="assets/kontributor/LeyliNoorAfifa.jpeg" alt="Leyli Noor Afifa" onerror="this.src='foodee/images/res_img_2.jpg'">
                    <h4>Leyli Noor Afifa</h4>
                    <p>Pengembang WebGIS &amp; Kurator Data</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="foodee-footer">
        <p>&copy; 2026 <b>RasaTebet WebGIS</b> — Peta Indonesia &amp; Kuliner Tebet Timur. Dibangun dengan CodeIgniter 4, Leaflet.js &amp; Template Foodee.</p>
    </footer>

<script>
    // 1. Layer Groups
    var prov       = new L.LayerGroup();
    var provin     = new L.LayerGroup();
    var jalan      = new L.LayerGroup();
    var layerCafe  = new L.LayerGroup();
    var layerMakan = new L.LayerGroup();

    // 2. Inisialisasi Peta (Default: 1 Indonesia)
    var map = L.map('map', {
        center: [-2.5489, 118.0149],
        zoom: 5,
        layers: [prov]
    });

    function zoomIndonesia() {
        map.flyTo([-2.5489, 118.0149], 5);
    }
    function zoomTebet() {
        map.addLayer(layerCafe);
        map.addLayer(layerMakan);
        map.flyTo([-6.2305, 106.8555], 16);
    }

    // 3. Basemap (Default: Google Satellite Hybrid agar tetap tajam saat di-zoom)
    var GoogleSatelliteHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', { maxZoom: 22, attribution: 'RasaTebet WebGIS' }).addTo(map);
    var Esri_NatGeoWorldMap   = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', { maxZoom: 16, attribution: 'Tiles &copy; Esri' });
    var GoogleMaps            = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 22, attribution: 'RasaTebet WebGIS' });
    var GoogleRoads           = L.tileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}', { maxZoom: 22, attribution: 'RasaTebet WebGIS' });

    var baseLayers = {
        'Google Satellite Hybrid': GoogleSatelliteHybrid,
        'Esri_NatGeoWorldMap': Esri_NatGeoWorldMap,
        'GoogleMaps': GoogleMaps,
        'GoogleRoads': GoogleRoads
    };

    var groupedOverlays = {
        "Peta Dasar": {
            "Ibu Kota Provinsi": prov,
            "Jaringan Jalan": jalan,
            "Provinsi": provin
        },
        "Peta Khusus (Tebet Timur)": {
            "Cafe & Bakery": layerCafe,
            "Restoran & Makanan Berat": layerMakan
        }
    };

    L.control.groupedLayers(baseLayers, groupedOverlays, { collapsed: false }).addTo(map);

    // 4. Plugin Peta
    L.Control.geocoder({ position: "topleft", collapsed: true }).addTo(map);
    L.control.locate({ position: "topleft", strings: { title: "Lokasi Saya" } }).addTo(map);

    var north = L.control({ position: "bottomleft" });
    north.onAdd = function() {
        var div = L.DomUtil.create("div", "north-arrow");
        div.innerHTML = '<img src="assets/arah-mata-angin.png" alt="Mata Angin" onerror="this.style.display=\'none\'">';
        return div;
    };
    north.addTo(map);

    L.control.scale({ metric: true, imperial: true, position: "bottomleft" }).addTo(map);

    var coordControl = L.control({ position: 'bottomleft' });
    coordControl.onAdd = function() {
        var div = L.DomUtil.create('div', 'info-koordinat');
        div.innerHTML = 'Gerakkan kursor di peta';
        return div;
    };
    coordControl.addTo(map);

    map.on('mousemove', function(e) {
        document.querySelector('.info-koordinat').innerHTML =
            'Longitude: ' + e.latlng.lng.toFixed(2) + ' | Latitude: ' + e.latlng.lat.toFixed(2);
    });

    var miniMapLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', { minZoom: 0, maxZoom: 13 });
    new L.Control.MiniMap(miniMapLayer, { toggleDisplay: true, minimized: false, position: 'bottomright' }).addTo(map);

    // 5. Load GeoJSON QGIS
    fetch("assets/provinsi.geojson")
        .then(res => res.ok ? res.json() : null)
        .then(data => {
            if (!data) return;
            L.geoJson(data, {
                onEachFeature: function(feature, layer) {
                    var namaKota = feature.properties.CITY_NAME || feature.properties.ADMIN_NAME || feature.properties.nama || "Ibu Kota Provinsi";
                    layer.bindPopup("<b>Ibu Kota Provinsi:</b> " + namaKota);
                }
            }).addTo(prov);
        });

    fetch("assets/provinsi_poligon.geojson")
        .then(res => res.ok ? res.json() : null)
        .then(data => {
            if (!data) return;
            L.geoJson(data, {
                style: function(feature) {
                    var kode = feature.properties.kode || 1;
                    var fillColor = "#31a354";
                    if (kode > 20) fillColor = "#006837";
                    else if (kode > 15) fillColor = "#fec44f";
                    else if (kode > 10) fillColor = "#3182bd";
                    else if (kode > 5) fillColor = "#e41a1c";
                    else fillColor = "#756bb1";
                    return { color: "#666", weight: 1, fillColor: fillColor, fillOpacity: 0.5 };
                },
                onEachFeature: function(feature, layer) {
                    var namaProv = feature.properties.PROV || feature.properties.PROVINSI || feature.properties.nama || "Provinsi";
                    layer.bindPopup("<b>Provinsi:</b> " + namaProv);
                }
            }).addTo(provin);
        });

    fetch("assets/jalan.geojson")
        .then(res => res.ok ? res.json() : null)
        .then(data => {
            if (!data) return;
            L.geoJson(data, {
                style: function() { return { color: "#ff9900", weight: 2, opacity: 0.9 }; },
                onEachFeature: function(feature, layer) {
                    layer.bindPopup("<b>Jalan:</b> " + (feature.properties.nama || "Jaringan Jalan"));
                }
            }).addTo(jalan);
        });

    // 6. Data 25 Titik Kuliner Tebet Timur + Array 3 Foto Sesuai Folder assets/kuliner/
    var dataKuliner = [
        { id: "KUL001", nama: "Warpopski", jenis: "makanan_berat", lat: -6.229140, lng: 106.854890, rating: "4.7/5", harga: "Rp 20.000 - 45.000", jam: "11.00 - 20.00", alamat: "Jl. Tebet Timur Dalam Raya No.6A",
          foto: ["assets/kuliner/warpopski_1.webp", "assets/kuliner/warpopski_2.webp", "assets/kuliner/warpopski_3.webp"] },
        { id: "KUL002", nama: "Sky Pasta", jenis: "restoran", lat: -6.229520, lng: 106.854950, rating: "4.8/5", harga: "Rp 18.000 - 45.000", jam: "10.00 - 23.00", alamat: "Jl. Tebet Timur Dalam Raya No.5",
          foto: ["assets/kuliner/SkyPasta_1.webp", "assets/kuliner/SkyPasta_2.webp", "assets/kuliner/SkyPasta_3.webp"] },
        { id: "KUL003", nama: "Loffee Coffee & Eatery", jenis: "food_and_beverage", lat: -6.235120, lng: 106.856910, rating: "4.8/5", harga: "Rp 25.000 - 75.000", jam: "10.00 - 22.00", alamat: "Jl. Tebet Timur Dalam Raya No.44B",
          foto: ["assets/kuliner/LoffeeCoffee&Eatery_1.webp", "assets/kuliner/LoffeeCoffee&Eatery_2.webp", "assets/kuliner/LoffeeCoffee&Eatery_3.webp"] },
        { id: "KUL004", nama: "Cafe & Resto Bolone Tebet", jenis: "restoran", lat: -6.232310, lng: 106.856120, rating: "5.0/5", harga: "Rp 25.000 - 65.000", jam: "10.00 - 24.00", alamat: "Jl. Tebet Timur Dalam Raya No.57D",
          foto: ["assets/kuliner/Cafe&RestoBoloneTebet_1.jpg", "assets/kuliner/Cafe&RestoBoloneTebet_2.webp", "assets/kuliner/Cafe&RestoBoloneTebet_3.jpg"] },
        { id: "KUL005", nama: "Etera Tebet", jenis: "food_and_beverage", lat: -6.226840, lng: 106.853210, rating: "4.6/5", harga: "Rp 30.000 - 95.000", jam: "10.00 - 23.00", alamat: "Jl. Tebet Raya No.73",
          foto: ["assets/kuliner/EteraTebet_1.webp", "assets/kuliner/EteraTebet_2.webp", "assets/kuliner/EteraTebet_3.webp"] },
        { id: "KUL006", nama: "3Point Cafe & Resto Tebet", jenis: "food_and_beverage", lat: -6.227450, lng: 106.854100, rating: "4.6/5", harga: "Rp 25.000 - 85.000", jam: "10.00 - 22.00", alamat: "Jl. Tebet Raya No.90",
          foto: ["assets/kuliner/3PointCafe&RestoTebet_1.webp", "assets/kuliner/3PointCafe&RestoTebet_2.webp", "assets/kuliner/3PointCafe&RestoTebet_3.webp"] },
        { id: "KUL007", nama: "Black Champ Cafe", jenis: "food_and_beverage", lat: -6.229890, lng: 106.854150, rating: "4.8/5", harga: "Rp 25.000 - 80.000", jam: "11.00 - 01.00", alamat: "Jl. Tebet Timur Dalam II No.28",
          foto: ["assets/kuliner/BlackChampCafe_1.webp", "assets/kuliner/BlackChampCafe_2.webp", "assets/kuliner/BlackChampCafe_3.webp"] },
        { id: "KUL008", nama: "Bakso Soun dan Mie Ayam TTD 47", jenis: "bakso_dan_mie", lat: -6.231550, lng: 106.855820, rating: "4.6/5", harga: "Rp 20.000 - 40.000", jam: "11.00 - 21.00", alamat: "Jl. Tebet Timur Dalam Raya No.47",
          foto: ["assets/kuliner/BaksoSoundanMieAyamTTD47_1.webp", "assets/kuliner/BaksoSoundanMieAyamTTD47_2.webp", "assets/kuliner/BaksoSoundanMieAyamTTD47_3.webp"] },
        { id: "KUL009", nama: "Mie Ayam dan Bakso Deo", jenis: "bakso_dan_mie", lat: -6.230120, lng: 106.854680, rating: "4.6/5", harga: "Rp 18.000 - 35.000", jam: "08.00 - 22.00", alamat: "Jl. Tebet Timur Dalam II No.16",
          foto: ["assets/kuliner/MieAyamdanBaksoDeo_1.webp", "assets/kuliner/MieAyamdanBaksoDeo_2.webp", "assets/kuliner/MieAyamdanBaksoDeo_3.webp"] },
        { id: "KUL010", nama: "Bakso dan Mie Ayam Amigos Tebet", jenis: "bakso_dan_mie", lat: -6.235850, lng: 106.855410, rating: "4.9/5", harga: "Rp 15.000 - 30.000", jam: "09.00 - 21.00", alamat: "Jl. Tebet Timur Dalam XI No.45F",
          foto: ["assets/kuliner/BaksodanMieAyamAmigosTebet_1.webp", "assets/kuliner/BaksodanMieAyamAmigosTebet_2.webp", "assets/kuliner/BaksodanMieAyamAmigosTebet_3.webp"] },
        { id: "KUL011", nama: "Mie Ayam Papi Gendut", jenis: "bakso_dan_mie", lat: -6.229180, lng: 106.854910, rating: "4.4/5", harga: "Rp 18.000 - 38.000", jam: "08.30 - 19.30", alamat: "Jl. Tebet Timur Dalam Raya No.6B",
          foto: ["assets/kuliner/MieAyamPapiGendut_1.webp", "assets/kuliner/MieAyamPapiGendut_2.webp", "assets/kuliner/MieAyamPapiGendut_3.webp"] },
        { id: "KUL012", nama: "DEMIE Bakmie 69 Tebet", jenis: "bakso_dan_mie", lat: -6.224810, lng: 106.852950, rating: "4.8/5", harga: "Rp 28.000 - 55.000", jam: "08.00 - 24.00", alamat: "Jl. KH Abdullah Syafei No.2A",
          foto: ["assets/kuliner/DEMIEBakmie69Tebet_1.webp", "assets/kuliner/DEMIEBakmie69Tebet_2.webp", "assets/kuliner/DEMIEBakmie69Tebet_3.webp"] },
        { id: "KUL013", nama: "Little House Baked Goods", jenis: "bakery_and_sweets", lat: -6.229650, lng: 106.854220, rating: "4.9/5", harga: "Rp 25.000 - 75.000", jam: "08.30 - 19.00", alamat: "Jl. Tebet Timur Dalam I No.34",
          foto: ["assets/kuliner/LittleHouseBakedGoods_1.webp", "assets/kuliner/LittleHouseBakedGoods_2.webp", "assets/kuliner/LittleHouseBakedGoods_3.webp"] },
        { id: "KUL014", nama: "oey_dessert", jenis: "bakery_and_sweets", lat: -6.230250, lng: 106.855120, rating: "5.0/5", harga: "Rp 20.000 - 50.000", jam: "08.00 - 20.00", alamat: "Jl. Tebet Timur Dalam II No.4",
          foto: ["assets/kuliner/oey_dessert_1.webp", "assets/kuliner/oey_dessert_2.webp", "assets/kuliner/oey_dessert_3.webp"] },
        { id: "KUL015", nama: "Paneterie Tebet Timur", jenis: "bakery_and_sweets", lat: -6.233420, lng: 106.857350, rating: "4.8/5", harga: "Rp 20.000 - 60.000", jam: "07.00 - 19.00", alamat: "Jl. Tebet Timur Raya No.5",
          foto: ["assets/kuliner/PaneterieTebetTimur_1.webp", "assets/kuliner/PaneterieTebetTimur_2.webp", "assets/kuliner/PaneterieTebetTimur_3.webp"] },
        { id: "KUL016", nama: "Animo Bakery Tebet", jenis: "bakery_and_sweets", lat: -6.224620, lng: 106.853150, rating: "4.1/5", harga: "Rp 15.000 - 45.000", jam: "07.00 - 21.00", alamat: "Jl. KH Abdullah Syafei No.5",
          foto: ["assets/kuliner/AnimoBakeryTebet_1.webp", "assets/kuliner/AnimoBakeryTebet_2.webp", "assets/kuliner/AnimoBakeryTebet_3.webp"] },
        { id: "KUL017", nama: "ROSCIK Tebet Timur", jenis: "makanan_cepat_saji", lat: -6.232450, lng: 106.856180, rating: "4.8/5", harga: "Rp 15.000 - 40.000", jam: "10.00 - 22.00", alamat: "Jl. Tebet Timur Dalam Raya No.60A",
          foto: ["assets/kuliner/ROSCIKTebetTimur_1.webp", "assets/kuliner/ROSCIKTebetTimur_2.webp", "assets/kuliner/ROSCIKTebetTimur_3.webp"] },
        { id: "KUL018", nama: "Se'Indonesia - Tebet", jenis: "makanan_cepat_saji", lat: -6.227120, lng: 106.853550, rating: "4.7/5", harga: "Rp 25.000 - 65.000", jam: "00.00 - 23.59", alamat: "Jl. Tebet Raya No.58",
          foto: ["assets/kuliner/Se'IndonesiaTebet_1.webp", "assets/kuliner/Se'IndonesiaTebet_2.webp", "assets/kuliner/Se'IndonesiaTebet_3.webp"] },
        { id: "KUL019", nama: "Kober Mie Jakarta Tebet", jenis: "makanan_cepat_saji", lat: -6.235650, lng: 106.857450, rating: "4.8/5", harga: "Rp 15.000 - 35.000", jam: "10.00 - 22.00", alamat: "Jl. Tebet Timur Raya No.56",
          foto: ["assets/kuliner/KoberMieJakartaTebet_1.jfif", "assets/kuliner/KoberMieJakartaTebet_2.webp", "assets/kuliner/KoberMieJakartaTebet_3.webp"] },
        { id: "KUL020", nama: "Warung Ojo Lali Tebet", jenis: "makanan_berat", lat: -6.234150, lng: 106.856450, rating: "4.6/5", harga: "Rp 20.000 - 45.000", jam: "11.00 - 20.00", alamat: "Jl. Tebet Timur Dalam Raya Kav.81 No.9",
          foto: ["assets/kuliner/WarungOjoLaliTebet_1.webp", "assets/kuliner/WarungOjoLaliTebet_2.webp", "assets/kuliner/WarungOjoLaliTebet_3.webp"] },
        { id: "KUL021", nama: "Soto H. Nandar Asli", jenis: "makanan_berat", lat: -6.228950, lng: 106.853450, rating: "4.6/5", harga: "Rp 22.000 - 40.000", jam: "08.00 - 21.30", alamat: "Jl. Tebet Timur Dalam II No.72",
          foto: ["assets/kuliner/SotoNandarAsli_1.jfif", "assets/kuliner/SotoNandarAsli_2.webp", "assets/kuliner/SotoNandarAsli_3.webp"] },
        { id: "KUL022", nama: "Pondok Lesehan 08", jenis: "makanan_berat", lat: -6.234550, lng: 106.856850, rating: "4.5/5", harga: "Rp 20.000 - 50.000", jam: "11.00 - 22.00", alamat: "Jl. Tebet Timur III No.42",
          foto: ["assets/kuliner/PondokLesehan08_1.webp", "assets/kuliner/PondokLesehan08_2.webp", "assets/kuliner/PondokLesehan08_3.webp"] },
        { id: "KUL023", nama: "Soto Gebraak Tebet", jenis: "makanan_berat", lat: -6.225950, lng: 106.854850, rating: "4.2/5", harga: "Rp 20.000 - 45.000", jam: "09.00 - 22.00", alamat: "Jl. Tebet Utara I No.54C",
          foto: ["assets/kuliner/SotoGebraakTebet_1.webp", "assets/kuliner/SotoGebraakTebet_2.webp", "assets/kuliner/SotoGebraakTebet_3.webp"] },
        { id: "KUL024", nama: "Soto Tangkar 99 Kang Yopie", jenis: "makanan_berat", lat: -6.232150, lng: 106.856050, rating: "5.0/5", harga: "Rp 25.000 - 45.000", jam: "08.00 - 22.00", alamat: "Jl. Tebet Timur Dalam Raya",
          foto: ["assets/kuliner/SotoTangkar99KangYopie_1.webp", "assets/kuliner/SotoTangkar99KangYopie_2.webp", "assets/kuliner/SotoTangkar99KangYopie_3.jpg"] },
        { id: "KUL025", nama: "Chikyo Tebet", jenis: "makanan_cepat_saji", lat: -6.226450, lng: 106.853950, rating: "4.9/5", harga: "Rp 18.000 - 38.000", jam: "14.00 - 22.00", alamat: "Jl. Tebet Utara Dalam No.12",
          foto: ["assets/kuliner/ChikyoTebet_1.webp", "assets/kuliner/ChikyoTebet_2.webp", "assets/kuliner/ChikyoTebet_3.webp"] }
    ];

    var iconCafe = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });
    var iconMakan = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });

    var menuGrid = document.getElementById('menu-grid');

    dataKuliner.forEach(function(item) {
        var isCafe = (item.jenis === "food_and_beverage" || item.jenis === "bakery_and_sweets");
        var marker = L.marker([item.lat, item.lng], { icon: isCafe ? iconCafe : iconMakan });

        var daftarFoto = Array.isArray(item.foto) ? item.foto : [item.foto];
        var htmlFoto = "<div style='display:flex; gap:6px; overflow-x:auto; scroll-snap-type:x mandatory; margin-bottom:6px; padding-bottom:4px;'>";
        daftarFoto.forEach(function(src) {
            htmlFoto += "<img src=\"" + src + "\" alt=\"" + item.nama + "\" onerror=\"this.src='foodee/images/res_img_1.jpg'\" style='flex:0 0 100%; width:100%; height:135px; object-fit:cover; border-radius:6px; scroll-snap-align:start;'>";
        });
        htmlFoto += "</div>";
        if (daftarFoto.length > 1) {
            htmlFoto += "<small style='display:block; color:#888; text-align:center; margin-top:-2px; margin-bottom:6px;'>Geser foto → (" + daftarFoto.length + " foto)</small>";
        }

        marker.bindPopup(
            "<div style='width:230px'>" +
            htmlFoto +
            "<b style='font-family:Playfair Display,serif;font-size:15px'>" + item.nama + "</b><br>" +
            "<span class='badge-kat " + (isCafe ? "" : "resto") + "'>" + item.jenis.replace(/_/g, " ") + "</span><br>" +
            "<b>Rating:</b> ⭐ " + item.rating + "<br>" +
            "<b>Harga:</b> " + item.harga + "<br>" +
            "<b>Jam:</b> " + item.jam + "<br>" +
            "<b>Alamat:</b> " + item.alamat +
            "</div>"
        );

        if (isCafe) { marker.addTo(layerCafe); } else { marker.addTo(layerMakan); }

        // Buat kartu menu dengan foto utama di bawah peta
        var card = document.createElement('div');
        card.className = 'menu-item-card';
        card.innerHTML =
            "<img class='thumb' src=\"" + daftarFoto[0] + "\" alt=\"" + item.nama + "\" onerror=\"this.src='foodee/images/res_img_1.jpg'\">" +
            "<div class='card-body-custom'>" +
            "<span class='badge-kat " + (isCafe ? "" : "resto") + "'>" + item.jenis.replace(/_/g, " ") + "</span>" +
            "<h4>" + item.nama + "</h4>" +
            "<div class='meta'>⭐ " + item.rating + " &bull; " + item.harga + "<br><i class='fas fa-map-marker-alt'></i> " + item.alamat + "</div>" +
            "</div>";
        card.onclick = function() {
            document.getElementById('peta-gis').scrollIntoView({ behavior: 'smooth' });
            map.addLayer(layerCafe);
            map.addLayer(layerMakan);
            map.flyTo([item.lat, item.lng], 18);
            setTimeout(function() { marker.openPopup(); }, 1000);
        };
        menuGrid.appendChild(card);
    });
</script>
</body>
</html>
