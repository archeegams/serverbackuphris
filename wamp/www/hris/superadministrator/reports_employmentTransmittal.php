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
    <title>Transmittal • Employment Reports</title>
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
                                <h4 class="mb-sm-0">Employment Transmittal</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Reports</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-body">

                            <div class="d-flex gap-3 align-items-center">
                                <div class="search-box flex-grow-1">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <select class="form-select mb-0" aria-label="Default select" id="idMonthStart"></select>
                                        </div>
                                        <div class="col-lg-2">
                                            <select class="form-select mb-0" aria-label="Default select" id="idMonthEnd"></select>
                                        </div>
                                        <div class="col-lg-2">
                                            <select class="form-select mb-0" aria-label="Default select" id="idYear"></select>
                                        </div>
                                        <div class="col-lg-2">
                                            <button class="btn btn-success w-100 mb-0" id="generateEmpStatus"><i class="mdi mdi-tooltip-text-outline align-baseline me-1"></i>Generate </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-primary" id="idnewtransmittal"><i class="bi bi-plus-lg align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New Transmittal</span></button>
                                </div>
                            </div>
                            
                        </div>

                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" id="idlistofBudgetSignatory">
                            <div>
                                <div class="card rounded-0 border-bottom border-top border-dashed">
                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                        <div class="card-body">
                                            <div class="text-center py-5">
                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                <h5 class="mt-2">" Uh oh, No Employment Transmittal Found "</h5>
                                                <p class="text-muted mb-0">We did not find any Employment Transmittal</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="search-box flex-grow-1">
                                    <!-- <input type="text" class="form-control search" placeholder="Search Company Name or something..." id="idSearchCompany">
                                    <i class="ri-search-line search-icon"></i> -->
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-primary" id="idnewtransmittal"><i class="bi bi-plus-lg align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New Company</span></button>
                                </div>
                            </div>
                        </div>

                        <div id="idlistofBudgetSignatory">
                            <div class="modal-dialog modal-dialog-centered rounded-0 border-bottom border-top border-dashed" role="document">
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

                        <!-- <div class="chat-message-list chat-call-list" data-simplebar style="max-height: 410px;">
                            <ul class="list-unstyled chat-list" id="idlistofBudgetSignatory">
                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <div>
                                        <div class="card rounded-0 border-bottom border-top border-dashed">
                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                <div class="card-body">
                                                    <div class="text-center py-5">
                                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                                        <p class="text-muted mb-0">We did not find any Company.</p>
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

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idnewTransmittalModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idnewTransmittalModalTitle"></h5>
                            <p id="bsign_id">0</p>
                            <p id="bsign_compID">0</p>
                            <p id="bsign_compName">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Budget Day Cut-off</label>
                                            <select class="form-select" id="executiveCutoffDays"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Budget Signatory</label>
                                            <select class="form-select" id="executiveSignatory"></select>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="bsign_status">
                                                <option value="active" selected>Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="idnewTransmittalModalClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idnewTransmittalModalSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idnewTransmittalModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-buildings-fill display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idnewTransmittalModalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idnewTransmittalModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idnewTransmittalModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idnewTransmittalModalConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idnewTransmittalModalConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idnewTransmittalModalConfirmationRemoveEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_reports_employmentTransmittal.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>