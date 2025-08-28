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
    <title>Series Number Cartoon Details Accountable Form | motormategroup.hris</title>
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
                                <h4 class="mb-sm-0">Series Number Cartoon Details</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Accountable Form</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <label id="idSeriesNumberCount" style="display: none;"></label>
                    </div>

                    <div class="row">
                        <div class="col-xxl-9">
                            <div class="card">

                                <!-- <div class="card-header text-center">
                                    <h6 class="card-title mb-0" ></h6>
                                </div> -->

                                <div class="card-body">
                                    <div class="p-3 text-center bg-light-subtle mb-3 rounded">
                                        <h4 class="mb-0" id="idSerialNumberHeader"></h4>

                                    </div>
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <input type="text" class="form-control search" placeholder="Search Series Number Cartoon Details or something..." id="idSNSearch" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"><i class="ri-search-line search-icon"></i>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <button type="button" class="btn btn-primary" id="idBtnReturnSeries"><i class="bi bi-plus-lg align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">Return Series</span></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar style="max-height: 520px;">
                                    <ul class="list-unstyled chat-list" id="idSeriesNumberList">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-bottom border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                                                <p class="text-muted mb-0">We did not find any Series Number Cartoon Details.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </ul>
                                </div>

                            </div>
                        </div><!--end col-->

                        <div class="col-xxl-3">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header d-flex align-items-center">
                                            <h4 class="card-title flex-grow-1 mb-0">Accountable Information</h4>
                                        </div>
                                        <div class="card-body">

                                            <form action="javascript:void(0);">
                                                <div class="row g-3">
                                                    <div class="col-lg-12">
                                                        <div>
                                                            <label class="form-label">Accountable Form</label>
                                                            <select class="form-select" id="sn_maID">
                                                                <option id="0">Select Accountable Form</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div>
                                                            <label class="form-label">Series Prefix</label>
                                                            <input type="text" class="form-control" id="sn_seriesPrefix" placeholder="Enter Series Prefix">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12" style="display: none;">
                                                        <div>
                                                            <label class="form-label">Series Prefix</label>
                                                            <input type="text" class="form-control" id="sn_compID" value="<?php echo strtoupper($_SESSION['idDetailsCartoonID']); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div>
                                                            <label class="form-label">Company</label>
                                                            <input type="text" class="form-control" id="sn_compName" placeholder="Enter Company" value="<?php echo strtoupper($_SESSION['idDetailsCTCompN']); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div>
                                                            <label class="form-label">Branch</label>
                                                            <select class="form-select" id="sn_branchID">
                                                                <option selected id="0">Select Your Branch</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    

                                                    <!-- <div class="col-lg-12">
                                                        <div>
                                                            <label class="form-label">Remark</label>
                                                            <select class="form-select" id="sn_remark">
                                                                <option value="all">None</option>
                                                                <option value="no">Not Yet Return</option>
                                                                <option value="yes">Already Return</option>
                                                            </select>
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </form>
                                        </div>
                                    </div><!-- end card -->

                                    <div class="card" id="idmissingCancelDiv">
                                        <div class="card-body">
                                            <div class="mb-4">
                                                <h6 class="text-muted mb-3 fw-medium fs-xs text-uppercase">Missing & Cancellation Details</h6>
                                                <label id="idsn_ID" style="display: none;"></label>
                                                <h3><span id="idsn_Details">Serial Number</span> <small class="text-muted fw-normal fs-sm" id="idsn_IDTemp">History</small></h3>
                                            </div>
                                            <div style="margin-top: -15px;">
                                                <ul class="list-unstyled vstack gap-2" id="listofmissingandcancel">
                                                    <li class="p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-primary align-bottom me-1"></i> United States <span class="float-end">15,364</span>
                                                    </li>
                                                    <li class="bg-light-subtle p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-secondary align-bottom me-1"></i> Greenland <span class="float-end"><a href="#">12,387</a></span>
                                                    </li>
                                                    <li class="p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-info align-bottom me-1"></i> Serbia <span class="float-end">9,123</span>
                                                    </li>
                                                    <li class="bg-light-subtle p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-success align-bottom me-1"></i> Russia <span class="float-end">7,108</span>
                                                    </li>
                                                    <li class="p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-danger align-bottom me-1"></i> Brazil <span class="float-end">6,731</span>
                                                    </li>
                                                    <li class="bg-light-subtle p-2 rounded">
                                                        <i class="ri-checkbox-blank-circle-fill text-warning align-bottom me-1"></i> Sydney <span class="float-end">3,023</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div><!--end row-->
                        </div><!--end col-->
                    </div>

                    
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idModalSeriesNumber" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employeeParticipantModalTitle">No Yet Return Series Number</h5>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-2">

                                    <div class="col-lg-12">
                                        <label class="form-label">Search Series Number</label>
                                        <p id="emped_schdID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idModalSNSearch" placeholder="Search Employee • Participant" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 290px;" id="idSearchEmployeeDiv">
                                            <ul class="list-unstyled chat-list" id="idNoSeriesNumberList">
                                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                    <div>
                                                        <div class="card rounded-0 border-bottom border-top border-dashed">
                                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                                <div class="card-body">
                                                                    <div class="text-center py-5">
                                                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                        <h5 class="mt-2">" Uh oh, No Participants "</h5>
                                                                        <p class="text-muted mb-0">We did not find any Participant for this Training and Seminar Programs.</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-muted">Note : Please select the Exact Series Number, <br><code>Once selected automatically tag as Return!.</code></label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="employeeParticipantModalClose">Close Series Number Form</button>
                                            <!-- <button type="submit" class="btn btn-primary" id="modalemploymenteducationSave">Save & Update Information</button> -->
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>























            <div class="modal fade" id="idNewBookletCartoonModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idNewBookletCartoonTitle"></h5>
                            <p id="mc_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Series Number Cartoon Details YEAR</label>
                                            <select class="form-select" id="mc_year"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Series Number Cartoon Details Description</label>
                                            <input type="text" class="form-control" placeholder="Enter Series Number Cartoon Details" id="mc_particular">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Series Number Cartoon Details Status</label>
                                            <select class="form-select" id="mc_status">
                                                <option value="active" selected>Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="idNewBookletCartoonClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idNewBookletCartoonSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewBookletCartoonModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-buildings-fill display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewBookletCartoonModalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewBookletCartoonModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewBookletCartoonModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewBookletCartoonModalConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idNewBookletCartoonModalConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewBookletCartoonModalConfirmationRemoveEvent">Confirm</a>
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
                            <div class="mt-2 pt-4">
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
    <script src="../assets/hris.js/core_accountablebookletform_SeriesNumberCartoonDetails.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>