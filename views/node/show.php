<?php
include_once("../../model/connection.php");
include_once("../../controller/nodeController.php");

$db = new Database($servername, $username, $password, $dbname);
$nodesController = new NodesController($db);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $nodesController->show($_GET['id'])->fetch_assoc();
}
?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rute Terdekat | Djikstra</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE | Dashboard v2" />
    <meta name="author" content="ColorlibHQ" />
    <meta
        name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta
        name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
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
    <link rel="stylesheet" href="../../public/assets/dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::Required Plugin(Leaflet Js)-->
    <link rel="stylesheet" href="../../node_modules/leaflet/dist/leaflet.css" />
    <!--end::Required Plugin(Leaflet Js)-->
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">

        <!--begin::Header-->
        <?php include_once('../../views/components/header.php') ?>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <?php include_once('../../views/components/sidebar.php') ?>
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
                            <h3 class="mb-0"><?php echo $res['id'] . ' - ' . $res['name'] ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="../node.php">Node</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo $res['id'] ?></li>
                            </ol>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>

            <!--begin::App Content-->
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-8">
                            <div id="map" style="height: 500px;"></div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Information</h3>

                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group mb-2">
                                        <label for="name">Name</label>
                                        <input type="text" id="name" name="name" value="<?php echo $res['name'] ?>" class="form-control" readonly>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="latitude">Latitude</label>
                                        <input type="number" id="latitude" name="latitude" value="<?php echo $res['latitude'] ?>" class="form-control" readonly>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="longitude">Longitude</label>
                                        <input type="number" id="longitude" name="longitude" value="<?php echo $res['longitude'] ?>" class="form-control" readonly>
                                    </div>

                                    <?php if ($res['category'] === 'tambak') : ?>
                                        <div class="form-group mb-2">
                                            <label for="author">Author</label>
                                            <input type="text" id="author" name="author" value="<?php echo $res['author'] ?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="phone">Phone</label>
                                            <input type="text" id="phone" name="phone" value="<?php echo $res['phone'] ?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="description">Description</label>
                                            <textarea name="description" id="description" class="form-control" readonly><?php echo $res['description'] ?></textarea>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="price">Price</label>
                                            <input type="number" id="price" name="price" value="<?php echo $res['price'] ?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="image">Photo</label>
                                            <div class="img-thumbnail">
                                                <img src="<?php echo '../../' .  $res['image'] ?>" alt="Image" class="img-fluid rounded" style="width:40%;">
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-group mb-2">
                                        <a href="../node.php" class="btn btn-secondary">Kembali</a>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.col -->
                        </div>
                    </div>
                    <!--end::Container-->


                </div>
                <!--end::App Content-->

        </main>
        <!--end::App Main-->

        <!--begin::Footer-->
        <?php include_once('../../views/components/footer.php') ?>
        <!--end::Footer-->

    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->

    <!--begin::Required Plugin(AdminLTE)-->
    <script src="../../public/assets/dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <script src="../../node_modules/leaflet/dist/leaflet.js"></script>

    <script>
        var data = <?php echo json_encode($res); ?>;
        var map = L.map("map", {
            center: [data['latitude'], data['longitude']],
            zoom: 13,
        });

        L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png?{foo}", {
            foo: "bar",
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        L.marker([data['latitude'], data['longitude']]).addTo(map)
    </script>


    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
        crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->

    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(Bootstrap 5)-->

    <!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--end::Script-->
</body>
<!--end::Body-->

</html>