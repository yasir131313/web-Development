<?php 
include_once 'server/validate_user.php';

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="enable"
    data-theme="default" data-topbar="light" data-bs-theme="light">
<head>

    <meta charset="utf-8">
    <title>Profile | MGL Factory</title>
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
                    <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    
                                    <div class="text-center border-bottom border-dashed pb-4">
                                        <img src="assets/images/users/user-dummy-img.jpg" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                        <div class="mt-3">
                                            <h5><?php echo ucfirst($_SESSION['user_name'] ?? 'No Name'); ?> <i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="text-muted"><?php echo ($_SESSION['user_type'] ?? 'Unknown'); ?></p>
                                        </div>

                                    </div>

                                    <div class="border-bottom border-dashed py-4">
                                        <h5 class="card-title mb-3">Information</h5>
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-sm align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th class="ps-0" scope="row">User ID</th>
                                                        <td class="text-muted text-end"><?php echo ($_SESSION['user_id'] ?? 'No ID'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row">Full Name</th>
                                                        <td class="text-muted text-end"><?php echo ucfirst($_SESSION['user_name'] ?? 'No Name'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row">Username</th>
                                                        <td class="text-muted text-end"><?php echo ($_SESSION['username'] ?? 'No Username'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row">KYC</th>
                                                        <td class="text-muted text-end"><?php echo ($_SESSION['user_kyc'] ?? 'No KYC'); ?></td>
                                                    </tr>
                                                   
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div>
                            </div><!--end card-->
                        </div>
                    </div>
                    <!--end row-->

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

    <script>
        countManagers();
        countParties();
    </script>
</body>



</html>