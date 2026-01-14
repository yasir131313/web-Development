<?php 
include_once 'server/validate_user.php';

if (isset($_SESSION['user_id'])) {
    if($_SESSION['user_type']!='admin'){
        header('Location: logout.php');
        exit; // Important: Terminate the current script to prevent further execution
    }               
} 
?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="enable"
    data-theme="default" data-topbar="light" data-bs-theme="light">



<head>

    <meta charset="utf-8">
    <title>Orders | MGL Factory</title>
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
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Manage Orders</h4>

                        </div>
                        <div class="card-body">
                            <div id="orderList">
                                <div class="row g-4 mb-3">

                                    <div class="col-sm-auto">
                                        <div>
                                            <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal"
                                                id="add-order-btn" data-bs-target="#showModal"><i
                                                    class="ri-add-line align-bottom me-1"></i> Add</button>
                                            <button class="btn btn-subtle-danger" id="delete-multiple-order-btn"><i
                                                    class="ri-delete-bin-2-line"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="search-box ms-2">
                                                <input type="text" class="form-control search" placeholder="Search...">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap" id="orderTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" style="width: 50px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="checkAll"
                                                            value="option">
                                                    </div>
                                                </th>
                                                <th class="sort" data-sort="action">Action</th>
                                                <th class="sort" data-sort="order_id">Order ID</th>
                                                <th class="sort" data-sort="order_status">Delivery Status</th>
                                                <th class="sort" data-sort="order_size">Size (litre)</th>
                                                <th class="sort" data-sort="order_quality">Quality</th>
                                                <th class="sort" data-sort="order_cost">Cost (₹)</th>
                                                <th class="sort" data-sort="order_quantity">Quantity</th>
                                                <th class="sort" data-sort="order_order_date">Order Date</th>
                                                <th class="sort" data-sort="order_delivery_date">Delivery Date</th>
                                                <th class="sort" data-sort="oil_name">Oil Name</th>
                                                <th class="sort" data-sort="party_name">Party Name</th>
                                                <th class="sort" data-sort="manager_name">Manager Name</th>
                                                <th class="sort" data-sort="driver_name">Driver Name</th>
                                                <th class="sort" data-sort="added_by_name">Order Added By</th>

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
            <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalLabel">Add Order</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                id="close-modal"></button>
                        </div>
                        <form class="tablelist-form" method="POST">
                            <div class="modal-body">

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="order-size" class="form-label">Size (litre)</label>
                                        <input type="number" id="order-size" class="form-control"
                                            placeholder="Enter Order Size" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="order-quality" class="form-label">Quality</label>
                                        <input type="text" id="order-quality" class="form-control"
                                            placeholder="Enter Order Quality" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="order-cost" class="form-label">Cost (₹)</label>
                                        <input type="number" id="order-cost" class="form-control"
                                            placeholder="Enter Order Cost" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="order-quantity" class="form-label">Quantity</label>
                                        <input type="text" id="order-quantity" class="form-control"
                                            placeholder="Enter Order Quantity" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="order-date" class="form-label">Order Date</label>
                                        <input type="date" id="order-date" class="form-control"
                                            placeholder="Enter Order Cost" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="order-delivery-date" class="form-label">Delivery Date</label>
                                        <input type="date" id="order-delivery-date" class="form-control"
                                            placeholder="Enter Order Quantity" required>
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="oil-name" class="form-label">Oil Name</label>
                                        <select class="form-select mb-3" id="oil-name"
                                            aria-label="Default select example">
                                            <option value="" selected disabled>Select Oil</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="party-name" class="form-label">Party Name</label>
                                        <select class="form-select mb-3" id="party-name"
                                            aria-label="Default select example">
                                            <option value="" selected disabled>Select Party</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="manager-name" class="form-label">Manager Name</label>
                                        <select class="form-select mb-3" id="manager-name"
                                            aria-label="Default select example">
                                            <option value="" selected disabled>Select Manager</option>
                                        </select>
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <input type="hidden" id="added-by" class="form-control"
                                            value="<?php echo $_SESSION['user_id']; ?>" required>
                                    </div>
                                
                                </div>

                            </div>
                            <div class="modal-footer">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" id="insert-order">Add</button>
                                    <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="showPassword" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalLabel">Update Order Status</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                id="close-modal"></button>
                        </div>
                        <form class="tablelist-form" method="POST">
                            <div class="modal-body">



                                <div class="mb-3">
                                    <label for="manager-show-password" class="form-label">Select Status</label>
                                    <select class="form-select mb-3" id="new-status" aria-label="Default select example">
                                        <option value="new" selected>New</option>
                                        <option value="pending">Pending</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="returns">Returns</option>
                                        <option value="dispatched">Dispatched</option>
                                        <option value="delivered">Delivered</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>


                            </div>
                            <div class="modal-footer">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success" id="update-status">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                id="btn-close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mt-2 text-center">
                                <i class="bi bi-trash3 display-5 text-danger"></i>
                                <div class="mt-4 pt-2 fs-base mx-4 mx-sm-5">
                                    <h4>Are you Sure ?</h4>
                                    <p class="text-muted mx-4 mb-0">Are you Sure You want to Remove this Order ?</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn w-sm btn-danger " id="delete-order">Yes, Delete
                                    It!</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end modal -->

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


    <!-- prismjs plugin -->
    <script src="assets/libs/prismjs/prism.js"></script>
    <script src="assets/libs/list.js/list.min.js"></script>
    <script src="assets/libs/list.pagination.js/list.pagination.min.js"></script>



    <!-- Dashboard init -->
    <script src="assets/js/pages/dashboard-ecommerce.init.js"></script>

    <!-- App js -->
    <script src="assets/js/app.js"></script>

    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

    <script src="assets/js/pages/form-validation.init.js"></script>



    <script src="scripts/main.js"></script>

    <script src="scripts/preferences.js"></script>

    <script>
        fetchOrdersData();

        $("#add-order-btn").click(function (e) {
            fetchOilNames();
            fetchPartyNames();
            fetchManagerNames();
        });
    </script>











</body>



</html>