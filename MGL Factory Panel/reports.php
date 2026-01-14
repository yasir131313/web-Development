<?php 
include_once 'server/validate_user.php';

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="enable"
    data-theme="default" data-topbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title>Reports | MGL Factory</title>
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

    <style>
        table {
  page-break-inside: auto; 
}
table {
    width: 100%;
    font-size:6pt;
  }
  th, td {
    padding: 1px;
  }
@media print {
  
}

    </style>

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
                <div class="card" id="report-header">
                        <div class="card-header">
                            <h4 class="card-title">Order Report</h4>

                        </div>
                        <div class="card-body">
                            <div id="">
                                <div class="row g-4 mb-3">
                                <button type="button" class="btn btn-info show-report-btn"  data-bs-toggle="modal" data-bs-target="#orderReportModal" data-manager-id="<?php echo $_SESSION['user_id']; ?>">Print Orders</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Orders List (for Manager)</h4>

                        </div>
                        <div class="card-body">
                            <div id="">

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap table-striped-columns" id="reportTable">
                                        <thead class="table-light">
                                            <tr>
                                            
                                                <th data-sort="action">Action</th>
                                                <th data-sort="order_id">Order ID</th>
                                                <th data-sort="order_status">Delivery Status</th>
                                                <th data-sort="order_size">Size (litre)</th>
                                                <th data-sort="order_quality">Quality</th>
                                                <th data-sort="order_quantity">Quantity</th>
                                                <th data-sort="order_order_date">Order Date</th>
                                                <th data-sort="order_dispatch_time">Dispatch DateTime</th>
                                                <th data-sort="order_delivery_date">Delivery Date</th>
                                                <th data-sort="oil_name">Oil Name</th>
                                                <th data-sort="party_name">Party Name</th>
                                                <th data-sort="party_address">Party Address</th>
                                                <th data-sort="manager_name">Manager Name</th>
                                                <th data-sort="driver_name">Driver Name</th>
                                                <th data-sort="added_by_name">Order Added By</th>

                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">

                                        </tbody>
                                    </table>
                                    <div class="noresult" style="display: none">
                                        <div class="text-center">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#121331,secondary:#08a88a"
                                                style="width:75px;height:75px"></lord-icon>
                                            <h5 class="mt-2">Sorry! No Result Found</h5>
                                            <p class="text-muted mb-0">No Order found.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class="pagination-wrap hstack gap-2">

                                        <ul class="pagination listjs-pagination mb-0"></ul>


                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <div class="modal fade" id="orderReportModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalLabel">Choose Report Date</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                id="close-modal"></button>
                        </div>
                        <form class="tablelist-form" method="POST">
                            <div class="modal-body">



                                <div class="mb-3">
                                    <label for="start-date" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="start-date">
                                </div>
                                <div class="mb-3">
                                    <label for="start-date" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="end-date">
                                </div>


                            </div>
                            <div class="modal-footer">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success" id="print-order-report" data-bs-dismiss="modal">Print</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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

    <script>
        
        // Add an event listener to the "Print" button
        document.getElementById('printButton').addEventListener('click', function() {
            // Show the table
            document.getElementById('myTable').style.display = 'block';

            // Trigger the print dialog
            window.print();

            // Hide the table again after printing
            document.getElementById('myTable').style.display = 'none';
        });

        // Add an event listener for the Ctrl + P key combination
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey && event.key === 'p') {
                // Show the table
                
                document.getElementById('report-section').style.display = 'none';
                // Trigger the print dialog
                window.print();

                // // Hide the table again after printing
                // document.getElementById('report-section').style.display = 'block';

                // Prevent the default print dialog from showing
                event.preventDefault();
            }
        });
    </script>
</body>



</html>