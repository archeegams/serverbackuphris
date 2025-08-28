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
    <title>manual Filing - hris</title>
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

    <div id="layout-wrapper">

        <?php include 'header.php'; ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 id="empsperiodDate" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 id="latestDate" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="trapPeriodStart" style="display: none;"></h4>
                                <h4 id="trapPeriodEnd" style="display: none;"></h4>
                                <h4 id="idtimesheetFilingID" style="display: none;">0</h4>
                                <h4 class="mb-sm-0">EMployee Activities</h4>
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
                                <p id="EmpID" style="display: none;">0</p>
                                <p id="EmpAppID" style="display: none;">0</p>
                                <div class="card-body d-flex flex-column">
                                    
                                    <div class="row align-items-center g-3">
                                        <div class="col-xxl-8 col-lg-12 me-auto">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee">
                                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                                            </div>
                                        </div>
                                        <div class="col-xxl-1 col">
                                            <div class="search-box">
                                                <select class="form-select" id="spanofyears">
                                                    <option id="0">YEAR</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-2 col">
                                            <label id="idtamtkaID" style="display: none;">0</label>
                                            <div class="search-box">
                                                <select class="form-select" id="listofmasterfileactivitycategory">
                                                    <option id="all*+*+*0">All Activities</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <button class="btn btn-success w-100 mb-0" id="listofmasterfileactivitycategoryPrint"><i class="mdi mdi-printer align-baseline me-1"></i>Print</button>
                                        </div>
                                        <!-- <div class="col-xxl-auto col-auto">
                                            <a href="javascript:void(0);" class="btn btn-secondary" id="idNewActivitiesBtn"><i class="bi bi-plus-circle align-baseline me-1"></i> Add New</a>
                                        </div> -->
                                    </div>
                                </div>

                                <div id="listofmasterfileemployeeDivision">
                                    <div id="listofmasterfileemployee"></div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row" style="display: none;">
                        <div class="col-lg-12">
                            <div class="card overflow-hidden">
                                <div class="card-body pt-3 mt-n0">
                                    <div class="text-center">
                                        <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                            <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                        </div>
                                        <div class="mt-1">
                                            <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="mb-1 text-muted" id="idEmpPosition">Designation</p>
                                            <p class="mb-1 text-muted" id="idEmpNameOnly"></p>
                                            <p class="mb-1 text-muted" id="idEmpCompanyID" style="display: none;">ID Number</p>
                                            <p class="mb-1 text-muted" id="idEmpID" style="display: none;">0</p>
                                            <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                            <p class="mb-1 text-muted" id="idCompanyBranchRate">Company • Branch • Rate Remark</p>
                                            <p class="mb-1 text-muted" id="current_birthday" style="display:none">0</p> 
                                            <p class="mb-1 text-muted" id="current_anniversary" style="display:none">0</p>
                                            <p class="mb-1 text-muted" id="me_gender" style="display: none;">0</p>
                                            <p class="mb-1 text-muted" id="getCivilStatus" style="display: none;">0</p> 
                                            <p class="mb-1 text-muted" id="epos_mposID" style="display: none;">0</p>
                                            <p class="mb-1 text-muted" id="comp_id">0</p>
                                            <p class="mb-1 text-muted" id="branch_id">0</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-12 col-lg-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <div class="search-box flex-grow-1">
                                        <p class="mb-1 text-muted">Leave Credit : 
                                                <b id="total_activities" class="text-primary-emphasis">0</b> • Used Leave : <b id="current_activities" class="text-primary-emphasis">0</b> • Remaining Leave : <b id="remaining_activities" class="text-primary-emphasis">0</b></p>
                                        <p class="mb-1 text-muted" style="display: none;">PERIOD END : 
                                            <b id="periodstart" class="text-secondary-emphasis" style="display: none;">*</b><b id="periodend" class="text-secondary-emphasis">*</b>
                                        </p>
                                    </div>
                                    <!-- <h4 class="card-title mb-0 flex-grow-1">Period Cover : <code id="periodstart"></code> • <code id="periodend"></code></h4> -->
                                    <div class="flex-shrink-0">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="bi bi-plus-circle align-baseline me-1"></i> <span class="ms-1 d-none d-sm-inline-block">Add New Form</span></button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="javascript:void(0);" id="idNewActivitiesBtn">Activities</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="javascript:void(0);" id="idNewOverUnderTimeBtn">Undertime & Overtime</a>
                                                <a class="dropdown-item" href="javascript:void(0);" id="idNewTrackingSlipBtn">Tracking Slip</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body" style="margin-top: -5px;">
                                    <div class="mx-n3">
                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 510px;">
                                            <ul class="list-group list-group-flush" id="timesheetactivitieslist">
                                                <li class="list-group-item border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body text-center p-5">
                                                                <div class="spinner-border text-success" role="status">
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </div>
                                                                <div class="mt-4">
                                                                    <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                    <p class="text-muted mb-0">Data-Relation : To view employee activities, simply search for the employee.</p>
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

            <div class="modal fade" id="idNewActivities" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idActivityTitle">Unknown</h5>
                            <p id="ta_EventName" style="display: none;"></p>
                            <p id="ta_mtkaCode" style="display: none;"></p>
                            <p id="ta_mtkaID" style="display: none;"></p>
                            <p id="ta_remark" style="display: none;"></p>
                            <p id="ta_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Timekeeping Activities</label>
                                            <select class="form-select" id="idActivitiesDropDown"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Activity Reason</label>
                                            <textarea class="form-control" id="ta_particular" rows="3" placeholder="Enter Reason"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Activity Period Date Range</label>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="ta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period End" id="ta_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Total Days of Activity</label>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control text-center text-success" placeholder="Number of Days" id="ta_periodDays" value="1" disabled>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="ta_periodDaysDropDown">
                                                    <option id="1">Whole Day</option>
                                                    <option id="0.5">Half Day</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Activity Address</label>
                                            <textarea class="form-control" id="ta_address" rows="3" placeholder="Enter Address"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">Approved By</label>
                                        <p id="ta_approvedBy" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchapprovedby" placeholder="Search Approval • Superior">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div id="getapprovedbyDiv">
                                            <div id="getapprovedby"></div>
                                        </div>

                                        <!-- <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getapprovedbyDiv">
                                            <ul class="list-unstyled chat-list" id="getapprovedby">
                                                <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                    <div id="elmLoader">
                                                        <div class="spinner-border text-primary avatar-sm" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </ul>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Timekeeping Remaks</label>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="ta_mtkrID"></select>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="hr_remark">
                                                    <option val="approvedwithpay">approvedwithpay</option>
                                                    <option val="approvedwithoutpay">approvedwithoutpay</option>
                                                    <option val="outright">outright</option>
                                                    <option val="cancelled">cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">HR Notation</label>
                                            <textarea class="form-control" id="hr_particular" rows="3" placeholder="Enter Notation"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid invalid Activity!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idBtnActivitiesSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal fade" id="idConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-archive-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmEventTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idCancelConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmEventTitle">Cancellation is Ready</h4>
                                <h4 class="mb-3" id="idtimesheetActivitySer">#0</h4>
                                <h4 class="mb-3" id="idCancelActivityID" style="display:none;">#0</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idCancelConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalactivitychangeofdesignation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idmodalactivitychangeofdesignationTitle">Unknown</h5>
                            <p id="idmodalactivitychangeofdesignationID" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofdesignationmtkaID" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofdesignationntkaID" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofdesignationtally" style="display: none;">0</p>
                            <p id="idmodalactivitychangeofdesignationold" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <label class="form-label" id="idmodalactivitychangeofdesignationName">Search Approver Name</label>
                                        <p id="idmodalactivitychangeofdesignationPositionID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idmodalactivitychangeofdesignationsearch" placeholder="Search Approver Name">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div id="idmodalactivitychangeofdesignationsearchdivision">
                                            <div id="listofmasterfileactivitychangeofdesignation"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid invalid Designation!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-bottom"></i> Close</a>
                                            <button type="button" class="btn btn-danger" id="idmodalactivitychangeofdesignationRemove" style="display: none;"><i class="ri-delete-bin-line me-1 align-bottom"></i>Remove</button>
                                            <button type="submit" class="btn btn-primary" id="idmodalactivitychangeofdesignationSave">Save Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalactivitychangeofdesignationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-6-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalactivitychangeofdesignationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmodalactivitychangeofdesignationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalactivitychangeofdesignationRemoveConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-2-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalactivitychangeofdesignationRemoveConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-danger" id="idmodalactivitychangeofdesignationRemoveConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Undertime and Overtime Information here -->

            <div class="modal fade" id="idNewUnderOvertime" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idUnderOvertimeTitle">Unknown</h5>
                            <p id="tuo_categoryEventName" style="display: none;"></p>
                            <p id="tuo_categoryID" style="display: none;"></p>
                            <p id="tuo_categoryCode" style="display: none;"></p>
                            <p id="tuo_remark" style="display: none;"></p>
                            <p id="tou_id" style="display: none;"></p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Activity Category</label>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="tuo_category"></select>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="tuo_postedRemark">
                                                    <option val="cancelled">cancelled</option>
                                                    <option val="approvedwithpay">approvedwithpay</option>
                                                    <option val="withdeduction">withdeduction</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Activity Reason</label>
                                            <textarea class="form-control" id="tuo_particular" rows="3" placeholder="Enter Reason"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Activity Period Start (24hrs Military Time)</label>
                                            <div class="col-lg-6 col">
                                                 <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="tuo_periodStartDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                 <div class="form-icon right">
                                                    <input type="text" class="form-control" placeholder="hh:mm (Military Format)" id="tuo_periodStartTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                                 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Activity Period End (24hrs Military Time)</label>
                                            <div class="col-lg-6 col">
                                                <!-- <input type="time" class="form-control" id="tuo_periodStartTime"> -->
                                                <!-- <input type="text" class="form-control" data-provider="timepickr" data-time-basic="true" data-default-time="08:00" id="tuo_periodStartTime"> -->
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="tuo_periodEndDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <!-- <input type="text" class="form-control" data-provider="timepickr" data-time-basic="true" data-default-time="08:00" id="tuo_periodEndTime"> -->
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control" placeholder="hh:mm (Military Format)" id="tuo_periodEndTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                                
                                                <!-- <input type="time" class="form-control" id="tuo_periodEndTime"> -->
                                            </div>


                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Total Consume • Break Deduction</label>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control text-center text-success" placeholder="Total Consume" id="tuo_consume"  disabled>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <select class="form-select" id="tuo_breakDeduction">
                                                    <option value="0">No Deduction</option>
                                                    <option value="0.25">15mins Break Time</option>
                                                    <option value="0.5">30mins Break Time</option>
                                                    <option value="1">Lunch Break</option>
                                                    <option value="1.25">Lunch and 15mins Break Time</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label">Approved By</label>
                                        <p id="tuo_approvedBy" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchapprovedbyTUO" placeholder="Search Approval • Superior">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getapprovedbyTUODiv">
                                            <ul class="list-unstyled chat-list" id="getapprovedbyTUO">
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
                                        <div>
                                            <label class="form-label">HR Notation</label>
                                            <textarea class="form-control" id="tuo_postedNotation" rows="3" placeholder="Enter Notation"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid invalid Activity!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idBtnUnderOverTimeSave">Save & Update Information</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationUTO" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-calendar-event-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationUTOTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationUTOEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Tracking Slip Information here -->

            <div class="modal fade" id="idNewTrackingSlipForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idNewTrackingSlipTitle">Unknown</h5>
                            <p id="tktr_id" style="display: none;"></p>
                        </div>

                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <label class="form-label text-danger text-center">" The final filing and approval of the activities will happen on the 2nd and 17th of every month. Please ensure that the form is filled out accurately to prevent invalid activity! "</label>
                                    <div class="col-lg-12" style="margin-top: -5px;">
                                        <div class="row gy-1">
                                            <div class="col-lg-12">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" id="tktr_mtkthID"></select>
                                                <label id="tktr_mtkthIDlogs" style="display: none;">0</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Period Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="tktr_periodDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">HR Remark</label>
                                                <select class="form-select" id="tktr_hrRemarks">
                                                    <option val="approvedwithpay">approvedwithpay</option>
                                                    <option val="disapproved">disapproved</option>
                                                    <option val="cancelled">cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12" id="onetimedivision" style="display: none;">
                                        <div>
                                            <label class="form-label">Period Time</label>
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" placeholder="hh:mm" id="one_periodTime">
                                                <i class="ri-time-line"></i>
                                            </div>
                                            <div class="mt-2 mb-0">
                                                <div class="alert alert-info mb-0 text-center" style="font-size: 12px;">
                                                    <span class="fw-semibold text-dark">NOTE:</span>
                                                    <span id="note" class="text-dark">Military Time Format Examples : 9:30AM = 09:30, 1PM = 13:00, 2:25PM = 14:25</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12" id="twotimedivision" style="display: none;">
                                        <div class="row gy-1">
                                            <div class="col-lg-5 text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_startperiodTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-5 text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_endperiodTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 text-center">
                                                <label class="form-label">Total</label>
                                                <input type="text" class="form-control text-center text-primary" placeholder="Total Consume" value="0" id="two_periodTotal"  disabled>
                                            </div>
                                            <div class="mt-2 mb-0">
                                                <div class="alert alert-info mb-0 text-center" style="font-size: 12px;">
                                                    <span class="fw-semibold text-dark">NOTE:</span>
                                                    <span id="note" class="text-dark">Military Time Format Examples : 9:30AM = 09:30, 1PM = 13:00, 2:25PM = 14:25</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Particular/Reason</label>
                                            <textarea class="form-control" id="tktr_particular" rows="3" placeholder="Enter Particular/Reason"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <label class="form-label">Aproved By</label>
                                                <p id="tktr_approvedBy" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idSearchapprovedbyTracking" placeholder="Search Approval • Superior">
                                                        <i class="ri-search-line"></i>
                                                    </div>
                                                </div>
                                                <div class="chat-message-list chat-call-list" data-simplebar 
                                                    style="max-height: 235px; display:none;" id="getapprovedbyTrackingDiv">
                                                    <ul class="list-unstyled chat-list" id="getapprovedbyTracking">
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
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">HR Notation</label>
                                            <textarea class="form-control" id="tktr_hrNotation" rows="3" placeholder="Enter Notation"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid invalid Activity!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idNewTrackingSlipSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationTracking" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-pushpin-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationTrackingTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationTrackingEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_timesheets_activitiesmanual.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>