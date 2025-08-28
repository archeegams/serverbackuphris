<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['hraffiliate'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Dashboard | motormategroup.hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- jsvectormap css -->
    <link href="../assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css">

    <!-- Layout config Js -->
    <script src="../assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css">
    <!-- custom Css-->
    <link href="../assets/css/custom.min.css" rel="stylesheet" type="text/css">

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include 'header.php'; ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Analytics</h4>
                                <label id="config_category" style="display: none;"><?php echo $_SESSION['config_category']; ?></label>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row" id="analytics">
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <p class="fs-md text-muted mb-0">Total Active</p>
                                    <div class="row mt-4 align-items-end">
                                        <div class="col-lg-12">
                                            <h3 class="mb-4"><span class="counter-value" data-target="999">0</span></h3>
                                            <p class="text-warning mb-0">
                                                <i class="bi bi-arrow-up me-1"></i>
                                                <span class="counter-value" data-target="100">0</span>%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress progress-sm rounded-0" role="progressbar" 
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-warning" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <p class="fs-md text-muted mb-0">Regular Employee</p>
                                    <div class="row mt-4 align-items-end">
                                        <div class="col-lg-12">
                                            <h3 class="mb-4"><span class="counter-value" data-target="999">0</span></h3>
                                            <p class="text-danger mb-0">
                                                <i class="bi bi-arrow-up me-1"></i>
                                                <span class="counter-value" data-target="100">0</span>%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress progress-sm rounded-0" role="progressbar" 
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-danger" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <p class="fs-md text-muted mb-0">Sales & Operation</p>
                                    <div class="row mt-4 align-items-end">
                                        <div class="col-lg-12">
                                            <h3 class="mb-4"><span class="counter-value" data-target="999">0</span></h3>
                                            <p class="text-info mb-0">
                                                <i class="bi bi-arrow-up me-1"></i>
                                                <span class="counter-value" data-target="100">0</span>%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress progress-sm rounded-0" role="progressbar" 
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <p class="fs-md text-muted mb-0">Support Group</p>
                                    <div class="row mt-4 align-items-end">
                                        <div class="col-lg-12">
                                            <h3 class="mb-4"><span class="counter-value" data-target="999">0</span></h3>
                                            <p class="text-success mb-0">
                                                <i class="bi bi-arrow-up me-1"></i>
                                                <span class="counter-value" data-target="100">0</span>%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress progress-sm rounded-0" role="progressbar" 
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-success" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row"  id="idEmployeeCategoryList"></div>

                    <div class="row">

                        <div class="col-xxl-6 col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Recent Activity</h4>
                                </div>
                                <div class="card-body">
                                    <div class="mx-n3">
                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 400px;">
                                            <ul class="list-group list-group-flush" id="recentactivities">
                                                <li class="list-group-item border-bottom border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-3">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Please Wait! "</h5>
                                                                    <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xxl-6 col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Recent Event</h4>
                                </div>
                                <div class="card-body">
                                    <div class="mx-n3">
                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 400px;">
                                            <ul class="list-group list-group-flush" id="todaysevent">
                                                <li class="list-group-item border-bottom border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-3">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Please Wait! "</h5>
                                                                    <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-xxl-6 col-lg-6">
                            <!-- card -->
                            <div class="card card-height-100">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Company Tally</h4>
                                    <div class="flex-shrink-0">
                                        <button type="button" class="btn btn-primary">
                                            Export Report
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="mx-n3">
                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 400px;">
                                            <ul class="list-group list-group-flush" id="companyTally">
                                                <li class="list-group-item border-bottom border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-3">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Please Wait! "</h5>
                                                                    <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-xxl-6 col-lg-6">
                            <div class="card card-height-100">
                                <div class="card-header">

                                    <div class="d-flex gap-3 align-items-center mb-0">
                                        <div class="search-box flex-grow-1">
                                            <select class="form-select" id="idCompany">
                                                <option id="0">Select Your Company</option>
                                            </select>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <button type="button" class="btn btn-primary" ><i class="bi bi-printer align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">Export Report</span></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mx-n3">
                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 400px;">
                                            <ul class="list-group list-group-flush" id="branchTally">
                                                <li class="list-group-item border-bottom border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Hooray! No Branch Tally Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Branch Tally.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include 'footer.php'; ?>

            <div class="modal fade" id="idErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="idErrorMessage"> Data-Relation : Please select Employee & Incase of Emergency!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="dataloading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="loadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>



    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->

    <!-- JAVASCRIPT -->
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/hris.plugins.js"></script>
    
    <!-- apexcharts -->
    <script src="../assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Echarts -->
    <script src="../assets/libs/echarts/echarts.min.js"></script>

    <!-- Vector map-->
    <script src="../assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="../assets/libs/jsvectormap/maps/world-merc.js"></script>

    <script src="../assets/libs/list.js/list.min.js"></script>

    <!-- dashboard-analytics init js -->
    <script src="../assets/js/pages/dashboard-analytics.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_dashboard.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>