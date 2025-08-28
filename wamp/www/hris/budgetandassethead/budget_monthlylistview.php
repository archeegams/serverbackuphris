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
    <title>Approved Budget Overview - hris</title>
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
                                <h4 class="mb-sm-0">Budget Proposal Overview</h4>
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

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row g-1">
                                       <div class="col-lg-5">
                                            <label class="text-dark form-control border-0">TOTAL APPOVED ALLOCATION : 
                                                <b id="totalapprovedallocation" class="text-primary-emphasis">0.00</b>
                                            </label>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileYearsplusone" style="font-size: 12px;">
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
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileMonthsplusone" style="font-size: 12px;">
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
                                        <div class="col-lg-2">
                                            <select class="form-select" id="listofbudgetcategory">
                                                <option value="allbudget">All Budget</option>
                                            </select>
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
                    </div>

                    <div class="card" style="margin-top: -10px;">

                        <div class="card-body" style="margin-top: -10px;">

                            <div class="col-lg-12">
                                <div class="text-center">
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-dark me-2"></i>Pending
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-info me-2"></i>Approval
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>Approved
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Dispproved
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                        </div>

                        <div data-simplebar data-simplebar-auto-hide="true" id="" data-simplebar-track="dark" style="margin-top: -20px; max-height: 560px;"> 
                            <ul class="list-group list-group-flush" id="listofmasterfileapprovedbudgetallocation">
                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <div>
                                        <div class="card rounded-0">
                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                <div class="card-body text-center p-5">
                                                    <div class="spinner-border text-success" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <h5 class="mt-2">Please Wait!</h5>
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

            <div class="modal fade" id="modalbudgetallowateration" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-share-forward-line display-5 text-primary"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetallowaterationTitle">Data is Ready</h4>
                                <h4 class="mb-3" id="modalbudgetallowaterationID" style="display: none;">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetallowaterationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="idErrorMessage"></p>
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
    <script src="../assets/hris.js/core_budget_monthlylistview.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>