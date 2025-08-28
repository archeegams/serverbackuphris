<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['internalaccountinghead'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }else if ($_SESSION['bmh_id'] == "") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: budget_monthly.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Proposal : <?php echo $_SESSION['bmh_monthName'].' '.$_SESSION['bmh_year'] ?> - hris</title>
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

                    <!-- <div class="row">

                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Budget : <?php echo $_SESSION['bmh_monthName'].' '.$_SESSION['bmh_year'] ?> Overview</h4>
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

                    </div> -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card card-secondary">
                                <div class="card-body">
                                    <a href="javascript:void(0);" class="link-success float-end" id="totalallocation">0.00</a>
                                    <p class="text-white mb-0" id="budgetcutoff">_</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">

                                <div class="card-header card-secondary text-white">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="card-text mb-3 text-center">Budget Category</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" id="idbudgetcategorylist">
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
                                    </div>
                                    
                                </div>

                                <!-- <div class="card-body bg-secondary">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <h3 class="card-title mb-0 text-white">Budget Category</h3>
                                        </div>
                                    </div>
                                </div> -->

                                
                                <div class="card-footer">
                                    <div class="row" style="margin-top: -5px;">
                                        <div class="col-lg-6 col">
                                            <button class="btn btn-success w-100 mb-0" id="btnpublish">
                                                <i class="ri-funds-line align-bottom"></i> Publish Budget
                                            </button>
                                        </div>
                                        <div class="col-lg-6 col">
                                            <button class="btn btn-primary w-100 mb-0" id="idBudgetPrint">
                                                <i class="ri-printer-line align-bottom"></i> Preview Budget
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-9" id="newbudgetDivision">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body align-items-center d-flex">
                                            <div class="search-box flex-grow-1">
                                                <p class="card-text mb-1" id="mbc_particular">Budget Category Allocation</p>
                                                <p id="mbc_particularName" style="display: none;">0</p>
                                                <p id="mbc_id" style="display: none;">0</p>
                                                <p id="mbc_status" style="display: none;">0</p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="idNewAllocation"><i class="bi bi-plus-circle align-middle"></i><span class="ms-1 d-none d-sm-inline-block"> New Allocation</span></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-top: -10px;">

                                <div class="card-body" style="margin-top: -5px;">
                                    <div class="col-lg-12">
                                        <div class="text-center">
                                            <ul class="list-inline mb-2">
                                                <!-- <li class="list-inline-item">
                                                    <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 text-dark me-2"></i>Pending
                                                    </a>
                                                </li> -->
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
                                    <div class="list-group nested-list nested-sortable" id="idbudgetallocationlist" style="margin-top: -2px;">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">Data-Relation : to view budget allocation, simply select budget category</p>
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

                        <div class="col-lg-3" id="oldbudgetDivision" style="display: none;">
                            <div class="card">

                                <div class="card-header card-dark text-white">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="card-text mb-3 text-center">Previous Budget Allocations, <b class="text-success">10 Items</b> Quick Access</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="card-body bg-primary">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1 text-center">
                                            <h3 class="card-title mb-0 text-white">Previous Budget Allocations</h3>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="card-body" style="margin-top: -10px;">
                                    <div class="list-group nested-list nested-sortable" id="idpreviousbudgetcategorylist" style="margin-top: -2px;">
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
                                    </div>
                                </div>
                                <!-- <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <ul class="list-unstyled chat-list" id="idpreviousbudgetcategorylist">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-top border-dashed">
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
                                </div> -->

                            </div>
                        </div>

                    </div>
                    
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="modalbudgetallocation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalbudgetallocationTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            <p id="bma_id" style="display: none;">0</p>
                            <p id="bmaregstatus" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Mode of Transaction</label>
                                            <select class="form-select" id="bma_mbyID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" id="bma_description" style="height:140px;" placeholder="Enter Description or Details"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-3 col">
                                                <div class="text-center">
                                                    <label class="form-label">QTY</label>
                                                    <input type="text" class="form-control text-center" placeholder="Enter Quantity" id="bma_quantity" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="1">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col">
                                                <div>
                                                    <label class="form-label">Unit Price</label>
                                                    <input type="text" class="form-control text-end" placeholder="Enter Unit Price" id="bma_unitprice" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col">
                                                <div class="text-center">
                                                    <label class="form-label">Total</label>
                                                    <input type="text" class="form-control text-center text-success bg-secondary link-success" placeholder="Enter Total" id="bma_total" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="0.00" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <!-- <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button> -->
                                            <button type="submit" class="btn btn-primary" id="modalbudgetallocationSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbudgetallocationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetallocationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbudgetallocationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetallocationConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalpublishedbudgetallocationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalpublishedbudgetallocationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalpublishedbudgetallocationConfirmationEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_budget_monthlyProposalOverview.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>