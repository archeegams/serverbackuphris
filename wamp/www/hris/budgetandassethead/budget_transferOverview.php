<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['budgetandassethead'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Transfer Budget Overview - hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
                                <h4 class="mb-sm-0">Budget Transfer Overview</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Budget Proposal</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row g-1">
                                        <div class="col-lg-6">
                                            <p class="text-dark" style="border: 0px; margin-top:10px;">TOTAL APPOVED ALLOCATION : 
                                                <b id="totalapprovedallocation" class="text-primary-emphasis">0.00</b>
                                            </p>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileYearsplusonetransfer" style="font-size: 12px;">
                                                <?php 
                                                    echo date('Y'); 
                                                    $getMonth   = date('m');
                                                    $getYear    = date('Y');
                                                    if($getMonth == 12){
                                                        $getYear = $getYear + 1;
                                                    }
                                                    echo '<option value="'.$getYear.'">'.$getYear.'</option>';
                                                ?>
                                            </select>
                                            
                                            <?php
                                                $getMonth   = date('m');
                                                $getYear    = date('Y');
                                                if($getMonth == 12){
                                                    $getYear = $getYear + 1;
                                                }
                                                echo '<label id="idTodayYear" style="display: none">'.trim($getYear).'</label>';
                                            ?> 
                                            
                                        </div>
                                        <div class="col-lg-2 col">
                                            <select class="form-select" id="listofmasterfileMonthsplusonetransfer" style="font-size: 12px;">
                                                <option value="0">MONTH</option>
                                            </select>
                                            <?php 

                                                $getYear    = date('Y');
                                                $getMonth   = date('m');

                                                if($getMonth != 12){
                                                    $getMonth = $getMonth + 1;
                                                }else{
                                                    $getMonth = 1;
                                                }
                                                $monthID = str_pad($getMonth, 2, '0', STR_PAD_LEFT); 
                                                echo '<label id="idTodayMonth" style="display: none">'.$monthID.'</label>';

                                             ?>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-0" aria-label="Default select" id="bmh_compID">
                                                <option id="0*+*+*0*+*+*Unknown">COMPANY LIST</option>
                                            </select>
                                            <label id="bmhcompID" style="display: none;">0</label>
                                            <label id="bmhcompIDCutoff" style="display: none;">0</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="margin-top:-10px;">
                            <ul class="list-unstyled chat-list" id="listofmasterfileapprovedbudgetallocation">
                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <div>
                                        <div class="card rounded-0 border-top border-dashed">
                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                <div class="card-body text-center p-5">
                                                    <div class="spinner-border text-success" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <h5 class="mt-2">" Please Wait "</h5>
                                                        <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idmodalactivitychangeofmaker" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idmodalactivitychangeofmakerTitle">Unknown</h5>
                            <p id="idmodalactivitychangeofmakerID" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofmakeroldName" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofmakeroldID" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label" id="idmodalactivitychangeofmakerName">New Maker Custodian</label>
                                        <p id="idmodalactivitychangeofmakerEmpID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idmodalactivitychangeofmakersearch" placeholder="Search New Maker Custodian">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div id="idmodalactivitychangeofmakersearchdivision">
                                            <div id="listofmasterfileactivitychangeofmaker"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid invalid Designation!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idmodalactivitychangeofmakerSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalactivitychangeofmakerConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-6-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalactivitychangeofmakerConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmodalactivitychangeofmakerConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbudgetunposted" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-share-forward-line display-5 text-primary"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetunpostedTitle">Data is Ready</h4>
                                <h4 class="mb-3" id="modalbudgetunpostedID" style="display: none;">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetunpostedEvent">Confirm</a>
                                </div>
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
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_budget_transferOverview.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>