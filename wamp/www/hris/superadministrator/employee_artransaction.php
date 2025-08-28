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
    <title>Acknowledge Receipt - hris</title>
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
                                <h4 class="mb-sm-0">Acknowledge Receipt</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Payroll</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-3">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">

                                        <p id="EmpID" style="display: none;">0</p>
                                        <p id="EmpAppID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee">
                                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                                            </div>
                                        </div>
                                        <div id="listofmasterfilemployee"  style="margin-top: -5px;">
                                            <ul class="list-unstyled chat-list">
                                                <li class="list-group-item border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body text-center p-5">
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
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-xl-3">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card overflow-hidden">
                                        <div class="card-body pt-3 mt-n0">
                                            <div class="text-center">
                                                <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                                    <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                                </div>
                                                <div class="mt-2">
                                                    <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                    <p class="mb-1 text-muted" id="idEmpPosition">Designation</p>
                                                    <p class="mb-1 text-muted" id="idEmpID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="idEmpCompanyID" style="display: none;">ID Number</p>
                                                    <p class="mb-1 text-muted" id="me_emprID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                                    <p class="mb-1 text-muted" id="compName" style="display: none;"></p>
                                                    <p class="mb-1 text-muted" id="compID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="branchID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="idEmploymentWorkStatusParticular" style="display: none;"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0 flex-grow-1">list of Loanable, Penalty Transaction</h6>
                                </div>
                                <div class="card-body d-flex flex-column" style="margin-top: -10px;">
                                    <div class="form-icon right">
                                        <input type="text" class="form-control form-control-icon" id="listofsearchdeductions" placeholder="Search Number for Loanable, Penalty Transaction" maxlength="14">
                                        <i class="ri-search-line"></i>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar style="margin-top: -5px;">
                                    <ul class="list-unstyled chat-list" id="listofmasterfiledeductions">
                                        <li class="list-group-item border-top border-dashed">
                                            <div>
                                                <div class="card rounded-0 border-0 shadow-none mb-0">
                                                    <div class="card-body text-center p-5">
                                                        <div class="spinner-border text-success" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <div class="mt-4">
                                                            <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                            <p class="text-muted mb-0">Data-Relation : To view list of Loanable, Penalty Transaction, simply search for the employee.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>

                        <div class="col-xl-6">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card bg-primary">
                                        
                                        <div class="position-absolute bottom-0" style="opacity: 0.15;">
                                            <img src="../assets/images/effect-pattern/pattern-2.svg" alt="" class="img-fluid">
                                        </div>
                                        <div class="card-body d-flex align-items-center flex-wrap gap-3">
                                            <p id="deductID" style="display: none;">0</p>
                                            <div class="flex-grow-1">
                                                <p class="text-white mb-0" id="deductDescript">Acknowledge Receipt Description</p>
                                            </div>
                                            <div class="flex-shrink-0 text-end">
                                                <h6 class="fs-md mb-0 text-white" id="deductAmount">0.00</h6>
                                                <p class="text-muted" id="tdeductAmount" style="display: none;">0.00</p>
                                                <p class="text-muted" id="pout_todeduct" style="display: none;">0</p>
                                                <p class="text-muted" id="pout_dfoID" style="display: none;">0</p>
                                            </div>  
                                        </div>

                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">

                                        <div class="card-body">
                                            <div class="d-flex gap-3 align-items-center">
                                                <div class="search-box flex-grow-1">
                                                    <h5 class="card-title mb-0 flex-grow-1" id="amountTotalBalance">Balance : 0.00</h5>
                                                    <p class="text-muted" id="tamountTotalBalance" style="display: none;">0</p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <button type="button" class="btn btn-secondary" id="btnNewAR">
                                                        <i class="bi bi-plus-circle align-baseline"></i>
                                                        <span class="ms-1 d-none d-sm-inline-block">New AR</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar style="margin-top: -5px;">
                                            <ul class="list-unstyled chat-list" id="listofmasterfileacknowledgereceipt">
                                                <li class="list-group-item border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body text-center p-5">
                                                                <div class="spinner-border text-success" role="status">
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </div>
                                                                <div class="mt-4">
                                                                    <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                    <p class="text-muted mb-0">Data-Relation : To view gov't AR history, simply click any transactions.</p>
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

            <div class="modal fade" id="modalacknowlegmentreceipt" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white text-center" id="modalacknowlegmentreceiptTitle"></h5>
                            <p id="pout_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">AR Number</label>
                                            <input type="text" class="form-control" placeholder="Enter AR Number" id="pout_arnumber">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Virtual Balance</label>
                                                <input type="text" class="form-control text-danger text-end" placeholder="Enter Balance" id="pout_balance" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" disabled>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Total Deduction</label>
                                                <input type="text" class="form-control text-end" placeholder="Enter Total Deduction" id="pout_deducted" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" id="pout_category">
                                                    <?php 

                                                        if($_SESSION['config_category'] === "superadministrator"){
                                                            echo '

                                                                <option value="deduct" selected>Deduct</option>
                                                                <option value="pass">Pass</option>
                                                                <option value="manual">Manual</option>
                                                                <option value="admin">Admin</option>

                                                            ';

                                                        }else{

                                                            echo '

                                                                <option value="manual" selected>Manual</option>
                                                                <option value="admin">Admin</option>

                                                            ';
                                                        }

                                                     ?>
                                                        
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Remaining Balance</label>
                                                <input type="text" class="form-control text-end" placeholder="Enter Remaining Balance" id="prem_balance" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalacknowlegmentreceiptSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalacknowlegmentreceiptConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-secure-payment-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalacknowlegmentreceiptConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalacknowlegmentreceiptConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalacknowlegmentreceiptConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalacknowlegmentreceiptConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalacknowlegmentreceiptConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalacknowlegmentreceiptConfirmationRemoveEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_employee_artransaction.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>