<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPage = basename($currentPath);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="/djikstra/views/index.php" class="brand-link">
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Dijkstra</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="/djikstra/views/dashboard.php" class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header text-uppercase">organize</li>
                <li class="nav-item">
                    <a href="/djikstra/views/index.php" class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-crosshair"></i>
                        <p>Rute</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/djikstra/views/node.php" class="nav-link <?php echo ($currentPage == 'node.php') ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-geo-alt"></i>
                        <p>Node</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/djikstra/views/graph.php" class="nav-link <?php echo ($currentPage == 'graph.php') ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-map"></i>
                        <p>Graph</p>
                    </a>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>