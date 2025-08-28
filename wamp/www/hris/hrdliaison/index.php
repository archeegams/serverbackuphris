<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['hrdliaison'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>activity Filing - hris</title>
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
                    <div class="row" style="display: none;">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 id="latestDate" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="trapPeriodStart" style="display: none;"></h4>
                                <h4 id="trapPeriodEnd" style="display: none;"></h4>
                                <h4 class="mb-sm-0">Filing of Activities</h4>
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

                    <div class="row" style="display: none;">
                        <div class="col-lg-12">
                            <div class="card overflow-hidden">
                                <div class="card-body pt-3 mt-n0">
                                    <div class="text-center">
                                        <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                            <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                        </div>
                                        <div class="mt-1">
                                            <h5 id="idEmpID" style="display: none;">0</h5>
                                            <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="mb-1 text-muted" id="idEmpPosition">Designation</p>
                                            <p class="mb-1 text-muted" id="idEmpCompanyID" style="display: none;">ID Number</p>
                                            <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                            <p class="mb-1 text-muted" id="idCompanyBranchRate">Company • Branch • Rate Remark</p>
                                            <b class="mb-1 text-muted" id="current_birthday" style="display:none">0</b> 
                                            <b class="mb-1 text-muted" id="current_anniversary" style="display:none">0</b>
                                            <b class="mb-1 text-muted" id="me_gender" style="display: none;">0</b>
                                            <b class="mb-1 text-muted" id="getCivilStatus" style="display: none;">0</b> 
                                            <b class="mb-1 text-muted" id="epos_headmposID" style="display: none;">0</b>
                                            <b class="mb-1 text-muted" id="epos_deputymposID" style="display: none;">0</b> 
                                            <b class="mb-1 text-muted" id="branch_id" style="display: none;">0</b>
                                            <b class="mb-1 text-muted" id="company_id" style="display: none;">0</b>
                                            <b class="mb-1 text-muted" id="remaining_activities" style="display: none;">0</b>
                                            <b class="mb-1 text-muted" id="remaining_soloparent" style="display: none;">0</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-12">
                        <div class="card">

                            <p id="EmpID" style="display: none;">0</p>
                            <p id="EmpAppID" style="display: none;">0</p>

                            <div class="card-header d-flex flex-column">
                                <div class="row align-items-center g-3">
                                    <div class="col-xxl-8 col-lg-12 me-auto">
                                        <p class="mb-1 text-muted text-center">Total Leave : 
                                            <b id="total_activities" class="text-primary-emphasis">0</b> • Used Leave : <b id="current_activities" class="text-primary-emphasis">0</b> • Remaining Leave : <b id="remaining_leaves" class="text-primary-emphasis">0</b>
                                        </p>
                                    </div>
                                    <div class="col-xxl-2 col">
                                        <div class="search-box">
                                            <select class="form-select" id="spanofyears">
                                                <option id="all*+*+*0*+*+*all"><?php echo date('Y'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col">
                                        <label id="idtamtkaID" style="display: none;">0</label>
                                        <div class="search-box">
                                            <select class="form-select" id="idTimekeepingActivities">
                                                <option id="all*+*+*0">ALL CATEGORY</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body d-flex">
                                <div class="search-box flex-grow-1">
                                    <p class="text-dark" style="border: 0px; margin-top:10px;">ACTIVITY PERIOD END : <b id="periodstart" class="text-secondary-emphasis" style="display: none;">_</b><b id="periodend" class="text-secondary-emphasis">_</b>
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="bi bi-plus-circle align-baseline me-1"></i> <span class="ms-1 d-none d-sm-inline-block">Add New Form</span></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="javascript:void(0);" id="newbtncategory">ACTIVITY CATEGORY</a>
                                            <!-- <div class="dropdown-divider"></div> -->
                                            <a class="dropdown-item" href="javascript:void(0);" id="newbtnunderovercategory">UNDERTIME & OVERTIME</a>
                                            <a class="dropdown-item" href="javascript:void(0);" id="newbtntrackingslip">TRACKING SLIP</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 575px; margin-top: -10px;">
                                <ul class="list-group list-group-flush" id="timesheetactivitieslist">
                                    <!-- <li class="list-group-item border-bottom border-top border-dashed">
                                        <div>
                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                <div class="card-body text-center p-5">
                                                    <div class="spinner-border text-success" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <h5 class="mt-2">" Please Wait! "</h5>
                                                        <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li> -->
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <?php include 'footer.php'; ?>

            <div class="modal fade" id="modalactivitycategory" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idActivityTitle">Unknown</h5>
                            <p id="ta_EventName" class="text-white" style="display: none;"></p>
                            <p id="ta_mtkaCode" class="text-white" style="display: none;"></p>
                            <p id="ta_mtkaID" class="text-white" style="display: none;"></p>
                            <p id="ta_remark" class="text-white" style="display: none;"></p>
                            <p id="ta_id" class="text-white" style="display: none;">0</p>
                            <p id="mtka_numdays" class="text-white" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <label class="form-label text-danger text-center">" The final filing and approval of the activities will happen on the 2nd and 17th of every month. Please ensure that the form is filled out accurately to prevent invalid activity! "</label>

                                    <div class="col-lg-12" style="margin-top: -5px;">
                                        <div class="row gy-1">
                                            <div class="col-lg-8">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" id="idActivitiesDropDown"></select>
                                            </div>
                                            <div class="col-lg-4">
                                                <label class="form-label">Days Selection</label>
                                                <select class="form-select" id="ta_periodDaysDropDown">
                                                    <option id="1">Whole Day</option>
                                                    <option id="0.5">Half Day</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Particular/Reason</label>
                                            <textarea class="form-control" id="ta_particular" rows="4" placeholder="Enter Particular/Reason"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-5 col">
                                                <label class="form-label">Start Date<b id="totaldays" class="text-secondary-emphasis" style="display: none;">0</b><b id="tempDaysCount" class="text-secondary-emphasis" style="display: none;">1</b></label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="ta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-5 col">
                                                <label class="form-label">End Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period End" id="ta_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-2 me-auto text-center">
                                                <label class="form-label">#Days</label>
                                                <input type="text" class="form-control text-center text-success" placeholder="Number of Days" id="ta_periodDays" value="1" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Adress of the Activity</label>
                                            <textarea class="form-control" id="ta_address" rows="3" placeholder="Enter Address"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Activity</button>
                                            <button type="submit" class="btn btn-primary" id="idBtnActivitiesSave">Save & Update Activity</button>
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
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationActivitySave">Confirm</a>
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
                            <i class="ri-delete-bin-2-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idCancelConfirmationTitle"></h4>
                                <h4 class="mb-3" id="idtimesheetActivitySer" style="display: none;">#0</h4>
                                <h4 class="mb-3" id="idCancelConfirmationID" style="display: none;">#0</h4>
                                <h4 class="mb-3" id="idCancelConfirmation_mtkaID" style="display: none;">#0</h4>
                                <h4 class="mb-3" id="idCancelConfirmation_Name" style="display: none;">#0</h4>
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

            <!-- Undertime and Overtime Information here -->

            <div class="modal fade" id="modalunderovertime" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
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
                                    <label class="form-label text-danger text-center">" The final filing and approval of the activities will happen on the 2nd and 17th of every month. Please ensure that the form is filled out accurately to prevent invalid activity! "</label>
                                    <div class="col-lg-12" style="margin-top: -5px;">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Category</label>
                                                <div class="col-lg-12">
                                                    <select class="form-select" id="tuo_category"></select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Period Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="tuo_periodStartDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Particular/Reason</label>
                                            <textarea class="form-control" id="tuo_particular" rows="4" placeholder="Enter Particular/Reason"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-5 col text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodStartTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodEndTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 me-auto text-center">
                                                <label class="form-label">Total</label>
                                                <input type="text" class="form-control text-center text-primary" placeholder="Total Consume" value="0" id="tuo_consume"  disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-2 mb-0">
                                        <div class="alert alert-info mb-0 text-center" style="font-size: 12px;">
                                            <span class="fw-semibold text-dark">NOTE:</span>
                                            <span id="note" class="text-dark">Military Time Format Examples: 9:30AM = 09:30, 1PM = 13:00, 2:25PM = 14:25</span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Activity</button>
                                            <button type="submit" class="btn btn-primary" id="idBtnUnderOverTimeSave">Save & Update Activity</button>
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

            <div class="modal fade" id="modaltrackingslip" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idNewTrackingSlipTitle">Unknown</h5>
                            <p id="tktr_id" style="display: none;"></p>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <label class="form-label text-danger text-center">
                                        " The final filing and approval of the activities will happen on the 2nd and 17th of every month. Please ensure that the form is filled out accurately to prevent invalid activity! "
                                    </label>

                                    <div class="col-lg-12" style="margin-top: -5px;">
                                        <div>
                                            <label class="form-label">Category</label>
                                            <select class="form-select" id="tktr_mtkthID"></select>
                                            <label id="tktr_mtkthIDlogs" style="display: none;">0</label>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Period Date</label>
                                            <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="tktr_periodDate" value="<?php echo date('d M, Y'); ?>">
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
                                            <div class="col-lg-4 col text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_startperiodTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_endperiodTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 me-auto text-center">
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
                                            <textarea class="form-control" id="tktr_particular" rows="4" placeholder="Enter Particular/Reason"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Activity</button>
                                            <button type="submit" class="btn btn-primary" id="idNewTrackingSlipSave">Save & Update Activity</button>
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
                            <i class="ri-timer-flash-line display-5 text-success"></i>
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

            <!-- Request for Cancellation Modal -->

            <div class="modal fade" id="modalcancellationrequest" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body p-5">
                            <div class="text-center">
                                <i class="ri-delete-bin-2-line display-5 text-danger text-center"></i>
                            </div>
                            <b class="mb-3 text-center" id="idActivitiesCancelmtkaID" style="display: none;">0</b>
                            <b class="mb-3 text-center" id="idActivitiesCancelmtkaName" style="display: none;">0</b>
                            <b class="mb-3 text-center" id="idActivitiesCancelLinkID" style="display: none;">0</b>
                            <h4 class="mb-3 text-center" id="modalcancellationrequestTitle">For Cancellation</h4>
                            <div class="mx-n3">
                                <ul class="list-group list-group-flush" id="modalcancellationrequestdetails"></ul>
                            </div>
                            <div class="mt-2">
                                <form action="javascript:void(0);">
                                    <div class="row">
                                        <div class="col-xxl-12">
                                            <div>
                                                <label for="DSta_approvedParticular" class="form-label">Reason of Cancellation</label>
                                                <textarea class="form-control" id="modalcancellationrequestReason" rows="5" placeholder="Cancellation Reason"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="mt-3 text-center">
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalcancellationrequestSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalcancellationrequestConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-2-line display-5 text-danger text-center"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="modalcancellationrequestConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-1" id="modalcancellationrequestConfirmationReason">Data-Relation : " Please confirm "</p>
                                <p class="text-muted mb-1">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalcancellationrequestConfirmationSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idActivitiesRequestChange" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <div class="text-center">
                                                <i class="ri-exchange-line display-5 text-info text-center"></i>
                                            </div>
                                            <b class="mb-3 text-center" id="idActivitiesRequestChangemtkaID" style="display: none;">0</b>
                                            <b class="mb-3 text-center" id="idActivitiesRequestChangemtkaName" style="display: none;">0</b>
                                            <b class="mb-3 text-center" id="idActivitiesRequestChangeLinkID" style="display: none;">0</b>
                                            <h4 class="mb-3 text-center" id="idActivitiesRequestChangeTitle">For Cancellation</h4>
                                            <div class="mx-n3">
                                                <ul class="list-group list-group-flush" id="idActivitiesRequestChangeParticular"></ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <label class="form-label">Activity Period Date Range <b id="changetotaldays" class="text-secondary-emphasis" style="display: none;">0</b></label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="changeta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period End" id="changeta_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <label class="form-label">Total Days of Activity</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control text-center text-success" placeholder="Number of Days" id="changeta_periodDays" value="1" disabled>
                                            </div>
                                            <div class="col-lg-6">
                                                <select class="form-select" id="changeta_periodDaysDropDown">
                                                    <option id="1">Whole Day</option>
                                                    <option id="0.5">Half Day</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Change Reason</label>
                                            <textarea class="form-control" id="changeta_particular" rows="5" placeholder="Enter Reason"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="mt-3 text-center mb-3">
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idActivitiesRequestChangeSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idActivitiesRequestChangeConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-2-line display-5 text-danger text-center"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idActivitiesRequestChangeConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-1" id="idActivitiesRequestChangeConfirmationReason">Data-Relation : " Please confirm "</p>
                                <p class="text-muted mb-1">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idActivitiesRequestChangeConfirmationSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <div class="modal fade" id="modalactivitydetails" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body p-5">
                            <div class="text-center">
                                <i class="ri-share-forward-line display-5 text-success text-center"></i>
                            </div>
                            <h4 class="mb-3 text-center" id="idActivityApprovedTitle">For Approval</h4>
                            <div class="mx-n3">
                                <ul class="list-group list-group-flush" id="showactivitydetailsinformation"></ul>
                            </div>
                            <div class="mt-2 text-center">
                                <p class="text-muted mb-3">" The final filing and approval of the activities will happen on the <code>2nd</code> and <code>17th</code> of every month. Please ensure that the form is filled out accurately to prevent invalid activity! "</p>
                                <!-- <p class="text-muted mb-3">" Notation : Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. "</p> -->
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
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
                                <p class="text-danger" id="idErrorMessage"> Data-Relation : Please select Employee & Incase of Emergency!</p>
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

            <div class="modal fade" id="underMaintenance" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-terminal-box-line text-info display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Tracking is Under Maintenance!</h4>
                                <p class="text-danger" id="idErrorMessage">" Please check back in sometime "</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="underMaintenanceChangeDetails" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-exchange-line text-info display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>ChangeDetails is Under Maintenance!</h4>
                                <p class="text-danger" id="idErrorMessage">" Please check back in sometime "</p>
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
    <!-- <script src="../assets/js/hris.app.js"></script> -->
    <script src="../assets/hris.js/core_timesheets_activities.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>