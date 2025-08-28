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
    <title>RA Employee - hris</title>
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
                                <h4 id="datetoday" style="display: none;"><?php echo date('d-m-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 class="mb-sm-0">Employee Re-Assignment</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Employment</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-3">
                            <div class="card">
                                <div class="card-header d-flex align-items-center">
                                    <h5 class="card-title mb-0 flex-grow-1 text-center"><?php echo $_SESSION['idReLocalSerial']; ?></h5>
                                    <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Publish" data-bs-original-title="Publish to take effect ReAssignment">
                                        <!-- <button type="button" class="btn btn-info btn-sm" id="forposting"><i class="bi bi-file-earmark-text me-1 align-baseline"></i>Publish</button> -->
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column" style="margin-top:-10px;">
                                    <div class="form-icon right">
                                        <input type="text" class="form-control form-control-icon" id="searchmasterfilemployee" placeholder="Search Employee">
                                        <i class="bi bi-search text-muted align-bottom me-1"></i>
                                    </div>
                                </div>

                                <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="margin-top:-10px;">
                                    <ul class="list-unstyled chat-list" id="showlistofmasterfilereemployee">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-bottom border-top border-dashed">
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

                        <div class="col-xl-9">
                            <div class="chat-message-list chat-call-list" data-simplebar style="max-height: 685px;">
                                <div id="showlistofmasterfilereassignment">
                                    <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                        <div>
                                            <div class="card rounded-0 border-bottom border-top border-dashed">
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

                        </div>

                    </div>

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="modalAlreadyReassignTracker" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <div class="profile-user position-relative d-inline-block mx-auto" id="modalAlreadyReassignTrackerImage">
                                <img src="http://127.0.0.1/motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-2" id="modalAlreadyReassignTrackerName"></h4>
                                <p class="text-danger mb-4">" Sorry, already in the list of Reassignment Employee "</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewReassignmentDesignation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idNewReassignmentDesignationTitle">New Remark Posting</h5>
                            <p id="empd_id" style="display: none;">0</p>
                            <p id="empd_appID" style="display: none;">0</p>
                            <p id="empd_Empid">0</p>
                            <p id="empd_empraID" style="display: none;"><?php echo $_SESSION['reAssignmentempra_id']; ?></p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">From Destination</label>
                                            <input type="text" class="form-control text-danger text-center" id="empd_branchFrom" placeholder="Enter Your New Designation" disabled>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">To Destination</label>
                                        <p id="empd_branchID" style="display: none;">0</p>
                                        <p id="empd_companyID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchCompanyBranch" placeholder="Search Company and Branch">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getCompanyBranchDiv">
                                            <ul class="list-unstyled chat-list" id="getCompanyBranch">
                                                <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                    <div id="elmLoader">
                                                        <div class="spinner-border text-primary avatar-sm" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Date Effective</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-week-number data-date-format="d M, Y" placeholder="Select Period Start" id="empws_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" id="empd_remark">
                                                    <!-- <option selected>Select Your ReAssign Remark</option> -->
                                                    <option value="Reassigned" selected>Reassigned</option>
                                                    <option value="Retained">Retained</option>
                                                    <option value="Assigned">Assigned</option>
                                                    <option value="Promoted">Promoted</option>
                                                    <option value="Transferred">Transferred</option>
                                                    <!-- <option value="Temporarily Transferred">Temporarily Transferred</option>
                                                    <option value="Temporarily Assigned">Temporarily Assigned</option> -->
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">New Designation</label>
                                                <p id="empd_mposID" style="display: none;">0</p>
                                                <p id="idUserPrivilege" style="display: none;">employee</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idSearchHiredPosition" placeholder="Search Designation">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">New Department</label>
                                                <select class="form-select" id="empd_mdepID">
                                                    <option id="0" selected>Select Your Department</option>
                                                </select>
                                            </div>
                                            <div class="chat-message-list chat-call-list" data-simplebar 
                                                style="max-height: 202px; display:none;" id="getHiredPositionDiv">
                                                <ul class="list-unstyled chat-list" id="getHiredPosition">
                                                    <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                        <div id="elmLoader">
                                                            <div class="spinner-border text-primary avatar-sm" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Notation • Details</label>
                                            <textarea class="form-control" placeholder="Notation • Details" rows="5" id="empd_dparticular"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Immediate Superior</label>
                                                <p id="empd_reportedTo" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idSearchreportedTo" placeholder="Search Employee Reported To">
                                                        <!-- <i class="ri-search-line"></i> -->
                                                    </div>
                                                </div>

                                                <div id="getreportedToDiv">
                                                    <div id="getreportedTo"></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Direct Manager</label>
                                                <p id="empd_reportedTo2" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idSearchreportedTo2" placeholder="Search Employee Reported To">
                                                        <!-- <i class="ri-search-line"></i> -->
                                                    </div>
                                                </div>
                                                <div id="getreportedTo2Div">
                                                    <div id="getreportedTo2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idNewReassignmentDesignationSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>  

            <div class="modal fade" id="idNewReassignmentDesignationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-shared-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewReassignmentDesignationConfirmationName" style="display: none;">data is ready</h4>
                                <h4 class="mb-3" id="idNewReassignmentDesignationConfirmationTitle">data is ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewReassignmentDesignationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="idReAssignmentRemoveEmployeeConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idReAssignmentRemoveEmployeeConfirmationID" style="display: none;"></h4>
                                <h4 class="mb-1" id="idReAssignmentRemoveEmployeeConfirmationName"></h4>
                                <h4 class="mb-3" id="idReAssignmentRemoveEmployeeConfirmationTitle">deletion is ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idReAssignmentRemoveEmployeeConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="modal fade" id="showlistofmasterfileBranch" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title text-center" id="showlistofmasterfileBranchEmpName"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="closesubmitmasterfilebranch">
                            </button>
                        </div>
                        <div class="modal-body">

                            <label id="comp_id" style="display: none;">0</label>
                            <label id="emprb_EmpID" style="display: none;">0</label>
                            <label id="emprb_effectiveDate" style="display: none;">0</label>
                            <!-- <h6 class="fs-base" id="comp_name">Note : Please set your Branch Configuration </h6> -->

                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="row gy-0">
                                            <div class="col-lg-12">
                                                <select class="form-select mb-1" aria-label="Default select" 
                                                    id="selectlistofmasterfilecompany"><option id="0" selected>SELECT YOUR COMPANY</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-8">
                                                <select class="form-select mb-1" aria-label="Default select" 
                                                    id="selectlistofmasterfilebranch"><option id="0" selected>SELECT YOUR BRANCH</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-4">
                                                <button class="btn btn-primary w-100" id="newsubmitmasterfilebranch"><i class="mdi mdi-plus"></i> SUBMIT</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div data-simplebar class="card-body py-0" style="max-height: 380px;">
                                        <!-- <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 260px;"> -->
                                            <ul class="list-group list-group-flush" id="listofmasterfilebranchrequest">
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
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="modallistofmasterfileBranchRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-store-3-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modallistofmasterfileBranchRemoveTitle">Unknown</h4>
                                <p class="text-muted mb-4">Data-Relation : " Deletion is ready, Please confirm "</p>
                                <p class="text-muted mb-4" id="modallistofmasterfileBranchRemoveID" style="display: none;">0</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modallistofmasterfileBranchRemoveEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_employment_reAssignmentEmployee.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>