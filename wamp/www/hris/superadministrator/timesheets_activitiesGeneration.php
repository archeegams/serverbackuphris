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
    <title>Activity Generation - hris</title>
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
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <select class="form-select mb-2" aria-label="Default select" id="idCompany">
                                                <option selected value="0">Select Your Company</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-2" aria-label="Default select" id="idBranch">
                                                <option selected value="0">Select Your Branch</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-2" aria-label="Default select" id="idDeparment">
                                                <option selected value="0">Select Your Department</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-2" aria-label="Default select" id="idPeriodYear">
                                                <option selected value="0">Period Cover</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- <div class="card-body">
                                    <div class="mb-4">
                                        <div id="external-events">
                                            <h5 class="mb-3 text-success text-center" id="totalnumDays">Total Days</h5>
                                            <p class="fs-md text-muted mb-2 text-center" >Attlog Summary</p>
                                            <div class="external-event fc-event text-center" id="attlogSummary">
                                                <div class="external-event fc-event text-center" 
                                                    data-class="bg-success-subtle">
                                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>WD • Sunday • W-PAY • Absent • Undertime
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->

                                <div id="idEmployeelist">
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

                                <!-- original code here -->

                                <!-- <div class="card-body">
                                    <div class="mb-4">
                                        <div id="external-events">
                                            <p class="text-muted text-center">Recent Activity</p>
                                            <h5 class="mb-2 text-center">Recent Activity List</h5>
                                            <div class="external-event fc-event" id="recentactivities"></div>
                                        </div>
                                    </div>
                                </div> -->

                            </div>
                        </div>
                    </div>

                        
                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="dataloading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden disable-5">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3" id="dataloadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idAttloglist_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri ri-timer-flash-line text-warning display-5"></i>
                            <div class="mt-0">
                                <h4 class="mb-2" id="idAttloglist_date"></h4>
                                <h4 class="mb-2" id="idAttloglist_count" hidden></h4>
                                <p class="text-muted mb-2"> Note : Remove Duplicate Time In & Out 
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal" id="idAttloglist_modalClose">
                                        <i class="ri-close-line me-1 align-middle"></i> Close</a>
                                </p>
                                <div class="card-body text-muted mb-2">
                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle table-nowrap mb-0" id="idAttloglist_table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" width="30%">STATUS</th>
                                                    <th class="text-center" width="40%">TIME</th>
                                                    <th class="text-center" width="30%">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idAttloglist_noinout" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri ri-timer-flash-line display-5 text-danger"></i>
                            <div class="mt-2">
                                <h4 class="mb-2" id="idAttloglist_noinoutDate"></h4>
                                <h4 class="mb-2" id="idAttloglist_count" hidden></h4>
                                <h4 class="mb-2" id="idAttloglist_noinouttime"></h4>
                                <h4 class="mb-2" id="idmtnio_id" hidden></h4>
                                <h4 class="mb-2" id="idmtnio_remark" hidden></h4>
                                <h4 class="mb-2" id="idmtnio_time" hidden></h4>
                                <h4 class="mb-2" id="idmtnio_penalty" hidden></h4>
                                <h4 class="mb-2" id="idmtnio_date" hidden></h4>
                                <p class="text-muted mb-2"> Note : Please select No In Out Remarks
                                </p>
                                <!-- <div class="card-body text-muted mb-2">
                                    
                                </div> -->
                                <div class="card-body">
                                    <form action="#">
                                        <div class="row gy-3">
                                            <div class="col-lg-7">
                                                <select class="form-select mb-2" aria-label="Default select" 
                                                    id="idNoinout"><option selected>Select No In & Out</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" placeholder="Select Noinout time" id="timepicker-example" maxlength="5">
                                                    <span class="input-group-text"><i class="ri-time-line"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idAttloglist_noinoutConfirm">Confirm</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idAttloglist_tardinessFirstIn" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri ri-timer-flash-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idAttloglist_tardinessdate"></h4>
                                <h4 class="mb-2" id="idEmpID" hidden></h4>
                                <h4 class="mb-2" id="idPeriodDate" hidden></h4>
                                <h4 class="mb-2" id="idPeriodTime" hidden></h4>
                                <h4 class="mb-2" id="idPeriodTimein" hidden></h4>
                                <h4 class="mb-2" id="idPeriodMinutes" hidden></h4>
                                <h4 class="mb-3" id="idAttloglist_tardinesstime">Late Time</h4>
                                <h4 class="mb-3" id="idAttloglist_remark">Late Time</h4>

                                <p class="text-muted mb-4" id="idAttloglist_tardinessdminutes">
                                    Note : Please Double check before to confirm Tardiness! 
                                </p>

                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idAttloglist_tardinessFirstInConfirm">Confirm</a>
                                </div>
                                <!-- <div class="hstack gap-2 justify-content-center">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <a href="javascript:void(0);" class="btn btn-danger">Try Again</a>
                                </div> -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idAttloglist_tardinessBreakTime" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri ri-timer-flash-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="bidAttloglist_tardinessdate"></h4>
                                <h4 class="mb-2" id="bidEmpID" hidden></h4>
                                <h4 class="mb-2" id="bidPeriodDate" hidden></h4>
                                <h4 class="mb-2" id="bidPeriodTime" hidden></h4>
                                <h4 class="mb-2" id="bidPeriodTimein" hidden></h4>
                                <h4 class="mb-2" id="bidPeriodMinutes" hidden></h4>
                                <h4 class="mb-2" id="bidMinDeduction" hidden></h4>
                                <h4 class="mb-2" id="bidMinTotal" hidden></h4>
                                <h4 class="mb-3" id="bidAttloglist_tardinesstime">Late Time</h4>
                                <h4 class="mb-3" id="bidAttloglist_remark"></h4>

                                <p class="text-muted mb-4" id="bidAttloglist_tardinessdminutes">
                                    Note : Please Double check before to confirm Tardiness! 
                                </p>

                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idAttloglist_tardinessBreakTimeConfirm">Confirm</a>
                                </div>
                                <!-- <div class="hstack gap-2 justify-content-center">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <a href="javascript:void(0);" class="btn btn-danger">Try Again</a>
                                </div> -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idAttloglist_Posting" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-hand-pointing display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="EmployeeName">Employee Name</h4>
                                <h4 class="mb-3">is ready for Posting!</h4>
                                <h4 class="mb-3" id="tks_id" hidden>Summary ID</h4>
                                <h4 class="mb-3" id="tks_empID" hidden>Biometric ID</h4>
                                <h4 class="mb-3" id="tks_periodStart" hidden>Period Start</h4>
                                <h4 class="mb-3" id="tks_periodEnd" hidden>Period End</h4>
                                <p class="text-muted mb-4"> Date-Relation : Are you sure you want to Confirm?</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idAttloglist_PostingConfirm">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="iderrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-muted" id="error_msg"> The transfer was not successfully received by us. the email of the recipient wasn't correct.</p>
                                <button class="btn btn-warning" data-bs-target="#secondmodal" data-bs-toggle="modal" data-bs-dismiss="modal">
                                    Continue
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idEventViewer" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0">
                        <div class="modal-header p-3 bg-info-subtle">
                            <h5 class="modal-title" id="idEventTitle">Event</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                <div class="text-end" id="EventButton"></div>
                                <div class="event-details">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-lg"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="idEventDate"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-time-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="idEventTStart"></span> - <span id="idEventTEnd"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-map-pin-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"> <span id="idEventSerial"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-discuss-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="d-block text-muted mb-0" id="idEventParticular"></p>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                                <!-- <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-subtle-danger" id="btn-delete-event"><i class="ri-close-line align-bottom"></i> Delete</button>
                                    <button type="submit" class="btn btn-success" id="btn-save-event">Add Event</button>
                                </div> -->
                            </form>
                        </div>
                    </div> <!-- end modal-content-->
                </div> <!-- end modal dialog-->
            </div>

            <div class="modal fade" id="idEventViewerActivities" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0">
                        <div id="idEventHeaderDiv"></div>
                        <!-- <div class="modal-header p-3 bg-info-subtle">
                            <h5 class="modal-title" id="idEventTitleActivities">Event</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div> -->
                        <div class="modal-body p-4">
                            <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                <div class="text-end" id="EventButtonActivities"></div>
                                <div class="event-details">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-lg"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="idEventDateActivities"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-link-m text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="idEventSerialActivities"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-map-pin-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"> <span id="idEventDays"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-discuss-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="d-block text-muted mb-0" id="idEventParticularActivities"></p>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                                <!-- <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-subtle-danger" id="btn-delete-event"><i class="ri-close-line align-bottom"></i> Delete</button>
                                    <button type="submit" class="btn btn-success" id="btn-save-event">Add Event</button>
                                </div> -->
                            </form>
                        </div>
                    </div> <!-- end modal-content-->
                </div> <!-- end modal dialog-->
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
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script> -->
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
    <script src="../assets/hris.js/core_timesheets_activitiesGeneration.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>