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
    <title>Open*Daily Time Record - hris</title>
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

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Employee Open Current Attendance Sheets</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Timesheets</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row g-1">
                                        <div class="col-lg-2 col-sm-6">
                                            <div class="search-box" style="margin-top:6px;">
                                                <div class="text-center">
                                                    <ul class="list-inline mb-2">
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">Indicator</a>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                                                                Already Published
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-sm-6">
                                            <label id="pcperiodYear" style="display: none;"><?php echo date('Y') ?></label>
                                            <select class="form-select mb-1" aria-label="Default select" id="showlistofmasterfileyearhistoryclosed">
                                                <option selected value="0"><?php echo date('Y'); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <select class="form-select mb-1" aria-label="Default select" id="showtimekeepingperiodcoverHistoryopen">
                                                <option selected value="0"><?php echo strtoupper(date('M d, Y')).' • '.strtoupper(date('M d, Y')); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3 col-sm-6">
                                            <label id="comp_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilecompanyonly">
                                                <option selected value="0">SELECT YOUR COMPANY</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <label id="branch_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilebranch">
                                                <option selected value="0">BRANCH</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <div>
                                                <select class="form-select" aria-label="Default select" id="selectlistofmasterfiledepartment">
                                                    <option selected value="0">DEPARTMENT</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div><!--end row-->
                                </div><!--end card-body-->
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">
                            <div class="card">
                                <div id="showlistofmasterfileemployeewithdepartmenthistory">
                                    <div class="modal-dialog modal-dialog-centered rounded-0" role="document">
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

                    </div>
                </div>
            </div>
            
            <?php include 'footer.php'; ?>


            <div class="modal fade" id="modalopenemployeedtrsummary" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-calendar-todo-line display-5 text-success"></i>
                            <p class="text-muted" id="modalopenemployeedtrsummaryEmpID" style="display: none;">0</p>
                            <p class="text-muted" id="modalopenemployeedtrsummaryStart" style="display: none;">0</p>
                            <p class="text-muted" id="modalopenemployeedtrsummaryEnd" style="display: none;">0</p>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalopenemployeedtrsummaryTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalopenemployeedtrsummaryconfirmation">Confirm</a>
                                </div>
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
                                <span class="visually-hidden disable-5">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3" id="dataloadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
    <script src="../assets/hris.js/core_timesheets_employeeDTRCurrentAlteration.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>