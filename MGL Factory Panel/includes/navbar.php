
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="assets/images/logo-sm.png" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="assets/images/logo-dark.png" alt="" height="50">
            </span>
        </a>
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="assets/images/logo-sm.png" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="assets/images/logo-light.png" alt="" height="50">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link menu-link"> <i class="ph-gauge"></i> <span
                            data-key="t-dashboards">Dashboard</span> </a>
                </li>



                <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-apps">Manage</span></li>

                <?php if($_SESSION['user_type']=='admin'){  ?>
                 


                <li class="nav-item">
                    <a href="oils.php" class="nav-link menu-link">
                        <i class="mdi mdi-oil"></i><span data-key="t-oil">Oil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="parties.php" class="nav-link menu-link">
                        <i class="mdi mdi-account-group-outline"></i> <span data-key="t-party">Party</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="managers.php" class="nav-link menu-link">
                        <i class="mdi mdi-account-star-outline"></i> <span data-key="t-manager">Manager</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders.php" class="nav-link menu-link">
                        <i class="mdi mdi-truck-delivery-outline"></i> <span data-key="t-orders">Orders</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reports.php" class="nav-link menu-link">
                        <i class="mdi mdi-form-select"></i> <span data-key="t-reports">Reports</span>
                    </a>
                </li>

                <?php } else {?>
                <li class="nav-item">
                    <a href="drivers.php" class="nav-link menu-link">
                        <i class="mdi mdi-truck-delivery-outline"></i> <span data-key="t-driver">Drivers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="m_orders.php" class="nav-link menu-link">
                        <i class="mdi mdi-truck-delivery-outline"></i> <span data-key="t-m-orders">Orders</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reports.php" class="nav-link menu-link">
                        <i class="mdi mdi-form-select"></i> <span data-key="t-reports">Reports</span>
                    </a>
                </li>
                
                <?php } ?>

                <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-apps">Settings</span></li>
                <li class="nav-item">
                    <a href="change_password.php" class="nav-link menu-link"> <i class="ph-wrench"></i> <span
                            data-key="t-se">Change Password</span> </a>
                </li>







            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>