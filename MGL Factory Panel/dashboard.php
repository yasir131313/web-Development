<?php 
include_once 'server/validate_user.php';

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="enable"
    data-theme="default" data-topbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title>Dashboard | MGL Factory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Dashboard | MGL Factory" name="description">
    <meta content="boltXpert" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">

    <!-- jsvectormap css -->
    <link href="assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css">

    <!--Swiper slider css-->
    <link href="assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css">

    <!-- Layout config Js -->
    <script src="assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css">
    <!-- custom Css-->
    <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css">

    <!-- Sweet Alert css-->
    <link href="assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css">

    <!-- Timeout -->
    <script src="scripts/timeout.js"></script>

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <?php include_once 'includes/navbar.php'; ?>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <?php include_once 'includes/topbar.php'; ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card card-height-100 border-0 overflow-hidden">
                                <div class="card-body p-0">
                                    <div class="row g-0">
                                        <?php if($_SESSION['user_type']=='admin'){  ?>
                                        <!-- Revenue -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-end-md border-bottom rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-primary-subtle text-primary rounded-circle fs-3">
                                                            <i class="ph-wallet"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Total Revenue</p>
                                                        <h4 class="fw-semibold mb-3">₹<span class="revenue-counter"
                                                                data-target="0">0</span> </h4>

                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                        <!-- Orders -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-bottom rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-dark-subtle text-dark rounded-circle fs-3">
                                                            <i class="ph-bag"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Orders</p>
                                                        <h4 class="fw-semibold mb-3"><span class="order-counter"
                                                                data-target="0">0</span></h4>

                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                        <!-- Parties -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-end-md rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-light text-body rounded-circle fs-3">
                                                            <i class="ph-eye"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Total Parties</p>
                                                        <h4 class="fw-semibold mb-3"><span class="party-counter"></span>
                                                        </h4>
                                                        <!-- <div class="d-flex align-items-center gap-2">
                                                            <h5 class="text-danger fs-xs mb-0">
                                                                <i
                                                                    class="ri-arrow-right-down-line fs-sm align-middle"></i>
                                                                +0 %
                                                            </h5>
                                                            <p class="text-muted mb-0">than last week</p>
                                                        </div> -->
                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                        <!-- Managers -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-top border-top-md-0 rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-info-subtle text-info rounded-circle fs-3">
                                                            <i class="ph-users-three"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Managers</p>
                                                        <h4 class="fw-semibold mb-3"><span
                                                                class="manager-counter"></span> </h4>
                                                        <!-- <div class="d-flex align-items-center gap-2">
                                                            <h5 class="text-success fs-xs mb-0">
                                                                <i
                                                                    class="ri-arrow-right-up-line fs-sm align-middle"></i>
                                                                +0 %
                                                            </h5>
                                                            <p class="text-muted mb-0">than last week</p>
                                                        </div> -->
                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                        <?php }else { ?>
                                        <!-- Orders -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-bottom rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-dark-subtle text-dark rounded-circle fs-3">
                                                            <i class="ph-bag"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Orders</p>
                                                        <h4 class="fw-semibold mb-3"><span class="manager-order-counter"
                                                                data-target="0">0</span></h4>

                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                        <!-- Parties -->
                                        <div class="col-md-6">
                                            <!-- card -->
                                            <div class="card shadow-none border-end-md rounded-0 mb-0">
                                                <div class="card-body">
                                                    <div class="dropdown float-end">
                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted fs-lg"><i
                                                                    class="mdi mdi-dots-vertical align-middle"></i></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="#">Today</a>
                                                            <a class="dropdown-item" href="#">Last Week</a>
                                                            <a class="dropdown-item" href="#">Last Month</a>
                                                            <a class="dropdown-item" href="#">Current Year</a>
                                                        </div>
                                                    </div>
                                                    <div class="avatar-sm">
                                                        <span
                                                            class="avatar-title bg-light text-body rounded-circle fs-3">
                                                            <i class="ph-eye"></i>
                                                        </span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <p
                                                            class="text-uppercase fw-medium text-muted text-truncate fs-sm">
                                                            Total Drivers</p>
                                                        <h4 class="fw-semibold mb-3"><span class="driver-counter"></span>
                                                        </h4>
                                                        <!-- <div class="d-flex align-items-center gap-2">
                                                            <h5 class="text-danger fs-xs mb-0">
                                                                <i
                                                                    class="ri-arrow-right-down-line fs-sm align-middle"></i>
                                                                +0 %
                                                            </h5>
                                                            <p class="text-muted mb-0">than last week</p>
                                                        </div> -->
                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->

                                        <?php } ?>
                                    </div> <!-- end row-->
                                </div>
                            </div>
                        </div>
                        <!--end col-->
                        <?php if($_SESSION['user_type']=='admin'){  ?>
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="row g-0">
                                    <div class="col-xl-9">
                                        <div class="card-header border-0 align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Revenue</h4>
                                            <div>
                                                <button type="button" class="btn btn-subtle-secondary btn-sm">
                                                    ALL
                                                </button>
                                                <button type="button" class="btn btn-subtle-secondary btn-sm">
                                                    1M
                                                </button>
                                                <button type="button" class="btn btn-subtle-secondary btn-sm">
                                                    6M
                                                </button>
                                                <button type="button" class="btn btn-subtle-primary btn-sm">
                                                    1Y
                                                </button>
                                            </div>
                                        </div><!-- end card header -->
                                        <div class="card-body ps-0">
                                            <div class="w-100">
                                                <div id="market-overview"
                                                    data-colors='["--tb-primary", "--tb-secondary"]' class="apex-charts"
                                                    dir="ltr"></div>
                                            </div>
                                        </div><!-- end card body -->
                                    </div>

                                </div>
                            </div><!-- end card -->
                        </div><!-- end col -->
                        <?php } ?>
                    </div>
                    <!--end row-->


                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header d-flex align-items-center">
                                    <h5 class="card-title mb-0 flex-grow-1">Orders Status</h5>
                                    <div class="dropdown card-header-dropdown">
                                        <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            <i class="ph-dots-three-outline-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#">Current Years</a>
                                            <a class="dropdown-item" href="#">Last Years</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3 pb-1 text-center">
                                        <h6 class="mb-0">01 Jan, 2023 - 01 Jan, 2024</h6>
                                    </div>

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">New</p>
                                                <h6 class="mb-0">307</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                                    style="width: 50%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Pending</p>
                                                <h6 class="mb-0">177</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                                    style="width: 37%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Rejected</p>
                                                <h6 class="mb-0">39</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary"
                                                    style="width: 12%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Returns</p>
                                                <h6 class="mb-0">17</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger bg-opacity-75"
                                                    style="width: 3%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Dispatched</p>
                                                <h6 class="mb-0">661</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                                    style="width: 57%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Delivered</p>
                                                <h6 class="mb-0">1320</h6>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                                    style="width: 86%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->

                                    <div class="row align-items-center">
                                        <div class="col-lg-4">
                                            <div class="hstack gap-2">
                                                <p class="mb-0 flex-grow-1">Cancelled</p>
                                                <h6 class="mb-0">74</h6>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-8">
                                            <div class="progress animated-progress" role="progressbar"
                                                aria-label="Basic example" aria-valuenow="0" aria-valuemin="0"
                                                aria-valuemax="100">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                                    style="width: 13%"></div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </div>
                            </div>
                        </div>
                        <!--end col-->

                    </div>
                    <!--end row-->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <!-- Footer -->
            <?php include_once 'includes/footer.php'; ?>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
    <!-- Theme Settings -->
    <?php include_once 'includes/customizer.php'; ?>
    <!-- JAVASCRIPT -->
    <script src="assets/libs/jquery-3.6.0.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <!-- apexcharts -->
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
    <!-- Vector map-->
    <script src="assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="assets/libs/jsvectormap/maps/world-merc.js"></script>
    <!--Swiper slider js-->
    <script src="assets/libs/swiper/swiper-bundle.min.js"></script>
    <script src="assets/libs/list.js/list.min.js"></script>
    <!-- Dashboard init -->
    <script src="assets/js/pages/dashboard-ecommerce.init.js"></script>
    <!-- App js -->
    <script src="assets/js/app.js"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

    <script src="scripts/main.js"></script>
    <script src="scripts/preferences.js"></script>

    
    <?php if($_SESSION['user_type']=='admin'){  ?>
    <script>
        var addedBy="<?php echo $_SESSION['user_id']; ?>";
        countAdminOrders(addedBy);
        countManagers();
        countParties();
        
    </script>
    <?php }else{  ?>
        <script>
            var managerId="<?php echo $_SESSION['user_id']; ?>";
        countManagerOrders(managerId);
        countDrivers();
    </script>
    <?php } ?>
</body>



</html>