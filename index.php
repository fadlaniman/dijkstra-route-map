<?php

include_once("model/connection.php");
include_once("controller/nodeController.php");
include_once("controller/graphController.php");
include_once("controller/dijkstraController.php");

$db = new Database($servername, $username, $password, $dbname);
$nodesController = new NodesController($db);
$graphController = new GraphController($db);
$res = $nodesController->index();
$node = $nodesController->index();
$graph = $graphController->index();
$graphs = [];
$nodes = [];
$coordinates = [];

while ($row = $node->fetch_assoc()) {
    $nodes[] = $row;
}
while ($row = $graph->fetch_assoc()) {
    $graphs[] = $row;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $djikstraController = new DijkstraController(count($res->fetch_all()));
    $lat = $_POST['start_lat'];
    $lng = $_POST['start_lng'];
    $end_node_name = $_POST['end_id'];
    foreach ($res as $data) {
        $djikstraController->addVertexData($data['id'], $data['name'], $data['latitude'], $data['longitude']);
    }
    foreach ($graph as $data) {
        $djikstraController->addEdge($data['start_node_id'], $data['end_node_id'], $data['distance']);
    }
    list($distance, $path) = $djikstraController->findShortestPathFromLocation($lat, $lng, $end_node_name, $nodes);
    $coordinates = $path['coordinates'];
}


?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rute Terdekat | Dijkstra</title>

    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE | Dashboard v2" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    <!--end::Primary Meta Tags-->

    <!--begin::Fonts-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
        crossorigin="anonymous" />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg="
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="public/assets/dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::Required Plugin(Leaflet Js)-->
    <link rel="stylesheet" href="node_modules/leaflet/dist/leaflet.css" />
    <!--end::Required Plugin(Leaflet Js)-->
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <?php include_once('views/components/header.php') ?>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <?php include_once('views/components/sidebar.php') ?>
        <!--end::Sidebar-->

        <!--begin::App Main-->
        <main class="app-main">

            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->

                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Cari Rute Terdekat</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="./dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Rute</li>
                            </ol>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <?php
                            if (isset($_SESSION['success'])) {
                                include_once('views/components/modals/success.php');
                                unset($_SESSION['success']);
                            } elseif (isset($_SESSION['error'])) {
                                include_once('views/components/modals/error.php');
                                unset($_SESSION['error']);
                            }
                            ?>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content Header-->

            <!--begin::App Content-->
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col">
                            <div id="map" style="height: 500px;"></div>
                        </div>
                        <div class="col-2">
                            <form action="index.php" method="post">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="start_lat" name="start_lat" value="<?php echo isset($_POST['start_lat']) ? $_POST['start_lat'] : '' ?>" hidden>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="start_lng" name="start_lng" value="<?php echo isset($_POST['start_lng']) ? $_POST['start_lng'] : '' ?>" hidden>
                                </div>
                                <select id=" end_id" name="end_id" class="form-select mb-2" required>
                                    <option selected disabled>Pilih Lokasi Tambak</option>
                                    <?php
                                    // Menampilkan pilihan lokasi akhir
                                    $res = $nodesController->index();
                                    if ($res->num_rows > 0)
                                        while ($row = $res->fetch_assoc()) {
                                            if ($row['category'] == 'tambak') {
                                                // Memeriksa apakah nilai dipilih, jika ya beri atribut 'selected'
                                                $selected = (isset($_POST['end_id']) && $_POST['end_id'] == $row['name']) ? 'selected' : '';
                                                echo "<option value='" . $row['name'] . "' $selected>" . $row['name'] . "</option>";
                                            }
                                        }
                                    ?>
                                </select>

                                <button class="btn btn-primary">Cari</button>

                            </form>
                        </div>

                    </div>
                </div>
                <!--end::Container-->

            </div>
            <!--end::App Content-->

        </main>
        <!--end::App Main-->

        <!--begin::Footer-->
        <?php include_once('views/components/footer.php') ?>
        <!--end::Footer-->

    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="public/assets/dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <script src="node_modules/leaflet/dist/leaflet.js"></script>

    <script>
        var nodes = <?php echo json_encode($nodes); ?>;
        var graphs = <?php echo json_encode($graphs); ?>;
        var coordinates = <?php echo json_encode($coordinates); ?>;
        var bounds = [];

        function findNodeByCoordinates(lat, lng) {
            return nodes.find(function(node) {
                return Math.abs(node.latitude - lat) < 0.0001 && Math.abs(node.longitude - lng) < 0.0001;
            });
        }

        // Membuat peta
        var map = L.map('map').setView([51.505, -0.09], 13);

        // Menambahkan tile layer ke peta
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        L.icon({
            className: "marker",
            iconUrl: "node_modules/leaflet/dist/images/marker-icon-2x.png",
            iconSize: [24],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32],
        });

        var icon = L.icon({
            iconUrl: "node_modules/leaflet/dist/images/marker.png",
            iconSize: [29],
            iconAnchor: [12, 40],
            popupAnchor: [1, -34],
        });


        // Menambahkan marker untuk setiap titik koordinat
        var marker = nodes.forEach(function(coord) {
            if (coord.category == 'tambak') {
                var marker = L.marker([coord.latitude, coord.longitude], {
                    icon: icon,
                }).addTo(map);


                var popupContent =
                    `<div class="card" style="width: 18rem;">
                        <img src="./${coord.image}" class="card-img-top" alt="photo" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                        <h4 class="card-text"><strong>${coord.name}</strong></h4>
                        <p class="card-text"><strong>Pemilik:</strong> ${coord.author}</p>
                        <p class="card-text"><strong>Keterangan:</strong> ${coord.description}</p>
                        <p class="card-text"><strong>Harga:</strong> ${Intl.NumberFormat('id-ID', {style: 'currency',currency: 'IDR'}).format(coord.price)}</p>
                        <p class="card-text"><strong>Telepon:</strong> ${coord.phone}</p>
                        </div>
                        </div>`;
                marker.bindPopup(popupContent);
            } else {

                var marker = L.marker([coord.latitude, coord.longitude]).addTo(map);
            }
            marker
                .bindTooltip(coord.name.toString(), {
                    permanent: true,
                    direction: "top",
                    className: "marker-label",
                    offset: coord.category == 'tambak' ? [15, -30] : [0, 0]
                })
                .openTooltip();

            bounds.push([coord.latitude, coord.longitude]);


        });

        // Menampilkan rute
        graphs.forEach(function(graph) {
            L.polyline(
                [
                    [graph.start_latitude, graph.start_longitude],
                    [graph.end_latitude, graph.end_longitude],
                ], {
                    color: "blue",
                    weight: 2,
                }
            ).addTo(map);
        });
        map.fitBounds(bounds);

        var marker = L.marker([51.505, -0.09]).addTo(map)
        marker
            .bindTooltip('T0'.toString(), {
                permanent: true,
                direction: "top",
                className: "marker-label",
            })
            .openTooltip();

        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            marker.setLatLng([lat, lng])
            document.getElementById('start_lat').value = lat;
            document.getElementById('start_lng').value = lng;
        });

        var latlngs = [];

        // Memberi tanda marker untuk rute terdekat
        coordinates.forEach(function(coord, $index) {
            var node = findNodeByCoordinates(coord.lat, coord.lng);
            if ($index === 0) {
                var marker = L.marker([coord.lat, coord.lng]).addTo(map);
                marker
                    .bindTooltip('T0'.toString(), {
                        permanent: true,
                        direction: "top",
                        className: "marker-label",
                    })
                    .openTooltip();
            }
            latlngs.push(coord);
            if (node) {
                map.fitBounds(latlngs);
                bounds.push([coord.lat, coord.lng]);

            }
        });

        // Menampilkan rute terdekat
        var polyline = L.polyline(latlngs, {
            color: "red",
            weight: 3,
        }).addTo(map);
    </script>


</body>
<!--end::Body-->

</html>