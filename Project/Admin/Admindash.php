<?php
include("../Assets/Connections/Connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MechGo Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/vendors/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/vendors/owl-carousel-2/owl.carousel.min.css">
    <link rel="stylesheet"
        href="../Assets/Templates/Admin/template/assets/vendors/owl-carousel-2/owl.theme.default.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/template/assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../Assets/Templates/Admin/template/assets/images/favicon.png" />
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
                <a class="sidebar-brand brand-logo" href="Admindash.php"><img
                        src="..\Assets\Templates\Admin\template\assets\images\go.jpg" alt="logo" /></a>
                <a class="sidebar-brand brand-logo-mini" href="Admindash.php"><img
                        src="../Assets/Templates/Admin/template/assets/images/minigo.jpg" alt="logo" /></a>
            </div>
            <ul class="nav">

                <li class="nav-item menu-items">
                    <a class="nav-link" href="Admindash.php">
                        <span class="menu-icon">
                            <i class="mdi mdi-speedometer"></i>
                        </span>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false"
                        aria-controls="ui-basic">
                        <span class="menu-icon">
                            <i class="mdi mdi-laptop"></i>
                        </span>
                        <span class="menu-title">Location</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse" id="ui-basic">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item"> <a class="nav-link" href="District.php">District</a>
                            </li>
                            <li class="nav-item"> <a class="nav-link" href="Place.php">Place</a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="Mechaniclist.php">
                        <span class="menu-icon">
                            <i class="mdi mdi-playlist-play"></i>
                        </span>
                        <span class="menu-title">MechanicShops</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="UserList.php">
                        <span class="menu-icon">
                            <i class="mdi mdi-table-large"></i>
                        </span>
                        <span class="menu-title">Users</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="VehicleType.php">
                        <span class="menu-icon">
                            <i class="mdi mdi-chart-bar"></i>
                        </span>
                        <span class="menu-title">Vehicle Type</span>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_navbar.html -->
            <nav class="navbar p-0 fixed-top d-flex flex-row">
                <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
                    <a class="navbar-brand brand-logo-mini" href="index.html"><img
                            src="../Assets/Templates/Admin/template/assets/images/logo-mini.svg" alt="logo" /></a>
                </div>
                <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                    <button class="navbar-toggler navbar-toggler align-self-center" type="button"
                        data-toggle="minimize">
                        <span class="mdi mdi-menu"></span>
                    </button>

                    <ul class="navbar-nav navbar-nav-right">



                        <li class="nav-item dropdown">
                            <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                                <div class="navbar-profile">
                                    <img class="img-xs rounded-circle"
                                        src= "../Assets/Templates/Admin/template/assets/images/minigo.jpg" alt="logo">
                                    <p class="mb-0 d-none d-sm-block navbar-profile-name">Settings</p>
                                    <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                                aria-labelledby="profileDropdown">



                                
                                <a href="../index.php" class="dropdown-item preview-item">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-dark rounded-circle">
                                            <i class="mdi mdi-logout text-danger"></i>
                                        </div>
                                        
                                    
                                </a>

                            </div>
                        </li>
                    </ul>
                    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                        data-toggle="offcanvas">
                        <span class="mdi mdi-format-line-spacing"></span>
                    </button>
                </div>
            </nav>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <?php
                    $selectmch = "SELECT * FROM tbl_mechanicshop";
                    $resmch = $conn->query($selectmch);

                    if ($resmch) {
                       $i = $resmch->num_rows; // Get number of rows
                       
                    } 
                    $selectusr = "SELECT * FROM tbl_user";
                    $resusr = $conn->query($selectusr);

                    if ($resusr) {
                       $p = $resusr->num_rows; // Get number of rows
                       
                    } 
                    $selectamt = "SELECT SUM(req_amount) AS total_amount FROM tbl_request where req_status=6";
                    $resamt = $conn->query($selectamt);                 

                    if ($resamt) {
                       $row = $resamt->fetch_assoc(); 
                       $q = $row['total_amount'];
                       
                    } 
                    $selectbamt = "SELECT SUM(req_amount) AS total_amountbamt FROM tbl_request where req_status<6";
                    $resbamt = $conn->query($selectbamt);                 

                    if ($resbamt) {
                       $rowb = $resbamt->fetch_assoc(); 
                       $r = $rowb['total_amountbamt'];
                       
                    } 
                    ?>
     
                    <div class="row">
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">                                   
                                        <h6 class="text-muted font-weight-normal">Number of MechanicShops</h6>
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                
                                                <h3 class="mb-0"><?php echo $i?></h3>
                                                
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <h6 class="text-muted font-weight-normal">Number of Users</h6>
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                
                                                <h3 class="mb-0"><?php echo $p?></h3>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <h6 class="text-muted font-weight-normal">Total Income</h6>
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h3 class="mb-0">₹<?php echo $q?></h3>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <h6 class="text-muted font-weight-normal">Pending Amount to receive</h6>
                                        <div class="col-9">
                                            <div class="d-flex align-items-center align-self-start">
                                                <h3 class="mb-0">₹<?php echo $r?></h3>
                                                
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Transaction History</h4>
                                    <?php
                                    $selecttr="SELECT req_amount,req_date,user_name,mechshop_name from tbl_request r 
                                    inner join tbl_mechanicshop m on m.mechshop_id=r.mechanicshop_id 
                                    inner join tbl_user u on u.user_id=r.user_id  where req_status=6";
                                    $restr=$conn->query($selecttr);
                                    while($datatr=$restr->fetch_assoc())
                                    {
                                    ?>
                                    
                                    <div
                                        class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                        <div class="text-md-center text-xl-left">
                                            <h6 class="mb-1">Transfer to Gpay</h6>
                                            <p class="text-muted mb-0"><?php echo $datatr["user_name"] . '  ->  ' . $datatr["mechshop_name"]?></p>
                                            <p class="text-muted mb-0"><?php echo $datatr["req_date"]?></p>
                                        </div>
                                        <div
                                            class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                            <h6 class="font-weight-bold mb-0">₹<?php echo $datatr["req_amount"]?></h6>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-4 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">To do list</h4>
                                    <div class="add-items d-flex">
                                        <input type="text" class="form-control todo-list-input"
                                            placeholder="enter task..">
                                        <button class="add btn btn-primary todo-list-add-btn">Add</button>
                                    </div>
                                    <div class="list-wrapper">
                                        <ul class="d-flex flex-column-reverse text-white todo-list todo-list-custom">
                                            <li>
                                                <div class="form-check form-check-primary">
                                                    <label class="form-check-label">
                                                        <input class="checkbox" type="checkbox"> Create invoice </label>
                                                </div>
                                                <i class="remove mdi mdi-close-box"></i>
                                            </li>
                                            <li>
                                                <div class="form-check form-check-primary">
                                                    <label class="form-check-label">
                                                        <input class="checkbox" type="checkbox"> Meeting with Alita
                                                    </label>
                                                </div>
                                                <i class="remove mdi mdi-close-box"></i>
                                            </li>
                                            <li class="completed">
                                                <div class="form-check form-check-primary">
                                                    <label class="form-check-label">
                                                        <input class="checkbox" type="checkbox" checked> Prepare for
                                                        presentation </label>
                                                </div>
                                                <i class="remove mdi mdi-close-box"></i>
                                            </li>
                                            <li>
                                                <div class="form-check form-check-primary">
                                                    <label class="form-check-label">
                                                        <input class="checkbox" type="checkbox"> Plan weekend outing
                                                    </label>
                                                </div>
                                                <i class="remove mdi mdi-close-box"></i>
                                            </li>
                                            <li>
                                                <div class="form-check form-check-primary">
                                                    <label class="form-check-label">
                                                        <input class="checkbox" type="checkbox"> Pick up kids from
                                                        school </label>
                                                </div>
                                                <i class="remove mdi mdi-close-box"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="../Assets/Templates/Admin/template/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="../Assets/Templates/Admin/template/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/vendors/progressbar.js/progressbar.min.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
    <script
        src="../Assets/Templates/Admin/template/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="../Assets/Templates/Admin/template/assets/js/off-canvas.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/js/hoverable-collapse.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/js/misc.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/js/settings.js"></script>
    <script src="../Assets/Templates/Admin/template/assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="../Assets/Templates/Admin/template/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->
</body>

</html>