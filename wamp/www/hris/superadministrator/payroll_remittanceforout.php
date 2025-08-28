<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>remittance Overview - hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- One of the following themes -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/classic.min.css" > <!-- 'classic' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/monolith.min.css" > <!-- 'monolith' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/nano.min.css" > <!-- 'nano' theme -->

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

                    <p id="config_category" style="display: none;"><?php echo $_SESSION['config_category']; ?></p>
                    <div class="row">
                        <div class="cFemplol-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 id="datetoday" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 class="mb-sm-0">Payroll For Out Remittance Overview</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Benefits</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="invoiceList">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body d-flex flex-column">
                                    <div class="row align-items-center g-3">
                                        <div class="col-xxl-7 col-lg-12 me-auto">
                                            <select class="form-select" id="selectlistofmasterfilepayrollforout" style="font-size: 12px;">
                                                <option id="0">list of Deductions Category</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileYears" style="font-size: 12px;">
                                                <option value="<?php echo date('Y'); ?>"><?php echo date('Y'); ?></option>
                                            </select>
                                            <label id="idTodayYear" style="display: none"><?php echo date('Y'); ?></label>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileMonths" style="font-size: 12px;">
                                                <option value="0">JANUARY</option>
                                            </select>
                                            <!-- <label id="idTodayMonth" style="display: none"><?php echo date('m'); ?></label> -->
                                            <label id="idTodayMonth" style="display: none" value="01">01</label>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfilePeriodPayroll" style="font-size: 12px;">
                                                <option value="0">PAYROLL</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <button class="btn btn-primary w-100 mb-0" id="idbtngenerate"><i class="ri-printer-line align-bottom me-1"></i>Generate</button>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <button class="btn btn-success w-100 mb-0" id="idbtngenerateall"><i class="ri-printer-line align-bottom me-1"></i>OverAll</button>
                                        </div>
                                    </div>
                                </div>

                                <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <ul class="list-unstyled chat-list" id="listofmasterfilecompany">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">please select govt agency, year and month to generated!</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </ul>
                                </div>

                                <div class="card-footer">
                                    <a href="javascript:void(0);" class="link-dark float-end" id="grandtotal">0.00</a>
                                    <p class="text-dark mb-0">Over-All Total</p>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="modalerrorhandler" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-error-warning-line text-warning display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="modalerrorhandlermessage"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="dataloading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3" id="dataloadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>

    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="../assets/libs/prismjs/prism.js"></script>

    <script src="../assets/libs/@simonwep/pickr/pickr.min.js"></script>
    <script src="../assets/js/pages/form-pickers.init.js"></script>
    <script src="../assets/libs/cleave.js/cleave.min.js"></script>
    <script src="../assets/js/pages/form-masks.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/app.js"></script>
    <script src="../assets/hris.js/core_payroll_remittanceforout.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>