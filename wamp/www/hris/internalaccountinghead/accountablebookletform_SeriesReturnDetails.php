<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['internalaccountinghead'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Series Return Details • AF</title>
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

                                <div class="chat-message-list chat-call-list" data-simplebar style="max-height: 526px;">
                                    <ul class="list-unstyled chat-list" id="idSeriesNumberList">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-bottom border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <div class="spinner-border text-success" role="status">
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </div>
                                                                <div class="mt-4">
                                                                    <h5 class="mt-2">" Please Wait "</h5>
                                                                    <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                                                                </div>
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
                                                            <input type="text" class="form-control" id="sn_compName" placeholder="Enter Company" value="<?php echo strtoupper($_SESSION['idDetailsBoxCompN']); ?>" disabled>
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
                                            <label id="idsn_ID" style="display: none;"></label>
                                            <h5 class="mb-3" >
                                                <span id="idsn_Details">Series Number</span>
                                                <small class="text-muted fw-normal fs-sm" id="idsn_IDTemp">History</small>
                                            </h5>
                                            <div class="px-3 mx-n3 mb-3" data-simplebar >
                                                <div class="acitivity-timeline acitivity-main" 
                                                    id="listofseriesremark" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="height: 200px">
                                                    <div>
                                                        <div class="card rounded-0 border-0 border-top border-dashed shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-4">
                                                                    <div class="spinner-border text-success" role="status">
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </div>
                                                                    <div class="mt-4">
                                                                        <h4 class="mb-3">Please Wait!</h4>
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
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idModalSeriesNumber" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employeeParticipantModalTitle">Not Yet Return Series Number</h5>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-2">

                                    <div class="col-lg-12">
                                        <!-- <label class="form-label">Search Series Number</label> -->
                                        <p id="emped_schdID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idModalSNSearch" placeholder="Search Series Number to Return" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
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
                                        <label class="form-label text-center">Note : Please select the Exact Series Number, <code>Once selected automatically tag as Return!.</code></label>
                                        <!-- <div class="hstack gap-2 justify-content-end"> -->

                                            <button type="button" class="btn btn-danger w-100" data-bs-dismiss="modal" aria-label="Close" id="employeeParticipantModalClose">Close Series Number Form</button>
                                            <!-- <button type="submit" class="btn btn-primary" id="modalemploymenteducationSave">Save & Update Information</button> -->
                                        <!-- </div> -->
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="idModalUnreturn" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-reply-line display-5 text-info"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idModalUnreturnID" style="display: none;"></h4>
                                <h4 class="mb-2" id="idModalUnreturnTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idModalUnreturnConfirmed">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idModalMissingCancelled" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idModalMissingCancelledTitle"></h5>
                            <p id="snrm_seriesNumber"></p>
                            <p id="snrm_snID">0</p>
                            <p id="snrm_id">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Remarks</label>
                                            <select class="form-select" id="snrm_remark">
                                                <option value="cancelled" selected>Cancel</option>
                                                <option value="missing">Missing</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Number</label>
                                            <input type="text" class="form-control" placeholder="Enter Missing or Cancelled Number" id="snrm_number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Notation • Reasons</label>
                                            <textarea class="form-control" placeholder="Enter Notation • Reasons" id="snrm_notation"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="idNewSeriesBoxesClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idModalMissingCancelledSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idModalMissingCancelledConfirm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph-twitch-logo-thin display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idModalMissingCancelledConfirmTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idModalMissingCancelledConfirmSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="idModalMissingCancelledRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idModalMissingCancelledRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idModalMissingCancelledRemoveNumber" style="display: none;"></h4>
                                <h4 class="mb-3" id="idModalMissingCancelledRemoveSNID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idModalMissingCancelledRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idModalMissingCancelledRemoveSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




















            

            <div class="modal fade" id="idModalMissingCancelledConfirm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-buildings-fill display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idModalMissingCancelledConfirmTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idModalMissingCancelledConfirmEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_accountablebookletform_SeriesReturnDetails.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>