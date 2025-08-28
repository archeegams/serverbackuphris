<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['hrtimekeeping'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>H*Daily Time Record - hris</title>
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
                                <h4 class="mb-sm-0">Employee History Attendance Sheets</h4>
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

                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <label id="comp_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilecompanyonly">
                                                <option selected value="0">SELECT YOUR COMPANY</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <label id="branch_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilebranch">
                                                <option selected value="0">BRANCH</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfiledepartment">
                                                <option selected value="0">DEPARTMENT</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <select class="form-select mb-1" aria-label="Default select" id="showtimekeepingperiodcoverHistoryclosed">
                                                <option selected value="0">PERIOD COVER</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row g-1">
                                        <div class="col-lg-2 col-sm-6">
                                            <div class="search-box" style="margin-top:6px;">
                                                <div class="text-center">
                                                    <ul class="list-inline mb-2">
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">Indicator</a>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                                                                Already Published
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-sm-6">
                                            <label id="pcperiodYear" style="display: none;"><?php echo date('Y') ?></label>
                                            <select class="form-select mb-1" aria-label="Default select" id="showlistofmasterfileyearhistoryclosed">
                                                <option selected value="0">YEAR</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <select class="form-select mb-1" aria-label="Default select" id="showtimekeepingperiodcoverHistoryclosed">
                                                <option selected value="0"><?php echo strtoupper(date('M d, Y')).' • '.strtoupper(date('M d, Y')); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-lg-3 col-sm-6">
                                            <label id="comp_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilecompanyonly">
                                                <option selected value="0">SELECT YOUR COMPANY</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <label id="branch_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilebranch">
                                                <option selected value="0">BRANCH</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-sm-6">
                                            <div>
                                                <select class="form-select" aria-label="Default select" id="selectlistofmasterfiledepartment">
                                                    <option selected value="0">DEPARTMENT</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div><!--end row-->
                                </div><!--end card-body-->
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">
                            <div class="card">
                                <div id="showlistofmasterfileemployeewithdepartmenthistory">
                                    <div class="modal-dialog modal-dialog-centered rounded-0" role="document">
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

            <div class="modal fade" id="modalistofmasterfileattlog" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="attlogEmployeeName">Employee</h5>
                            <button type="button" class="btn-close text-danger" data-bs-dismiss="modal" aria-label="Close" id="modalistofmasterfileattlogClose"></button>
                            <label id="attlogcount" style="display: none;">0</label>
                            <label id="attlogcountgenerated" style="display: none;">0</label>
                            <label id="attlogDate" style="display: none;">0</label>
                        </div>
                        <table class="table table-nowrap" id="showlistofmasterfileattlogtable" style="margin-top:15px;">
                            <thead class="border-top border-bottom border-dashed">
                                <tr class="table-primary">
                                    <th class="text-center" width="30%">Category</th>
                                    <th class="text-center" width="40%">Time</th>
                                    <th scope="col" width="30%">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalnologinandout" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <label id="noinoutDate" style="display: none;"></label>
                        <label id="tnio_id" style="display: none;">0</label>
                        <label id="mtnio_id" style="display: none;"></label>
                        <label id="mtnio_penalty" style="display: none;"></label>
                        <label id="mtnio_category" style="display: none;">new</label>

                        <div class="modal-header">
                            <h5 class="modal-title" id="noinoutEmployeeName">Employee</h5>
                            <button type="button" class="text-danger btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <table class="table table-nowrap" id="showlistofmasterfileattlognoinout" style="margin-top:15px;">
                            <tbody></tbody>
                        </table>
                        <div class="modal-body">
                            <form action="javascript:void(0);" >
                                <div class="row g-3" style="margin-top:-40px;">
                                    <div class="col-lg-12">
                                        <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilenoinout"></select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label">Date No/Out</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="tnoinoutDate" disabled>
                                            <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label">Time, military format</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="hh:mm" id="one_periodTime" value="08:00">
                                            <span class="input-group-text"><i class="ri-time-line"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-success" id="modalnologinandoutconfirm">Confirm</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalnologinandoutdeletion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-2-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <p class="mb-1" id="modalnologinandoutdeletionattlogID" style="display: none;"></p>
                                <p class="mb-1" id="modalnologinandoutdeletionlinkID" style="display: none;"></p>
                                <p class="mb-1" id="modalnologinandoutdeletionDate" style="display: none;"></p>
                                <p class="mb-1" id="modalnologinandoutdeletionTime" style="display: none;"></p>
                                <h4 class="mb-3" id="modalnologinandoutdeletionTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalnologinandoutdeletionconfirm">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalundertimealteration" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white">Undertime Alteration</h5>
                            <p id="tou_id" style="display: none;"></p>
                        </div>
                        <table class="table table-nowrap" id="showlistofmasterfileattlogundertime" style="margin-top:-5px;">
                            <tbody></tbody>
                        </table>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12" style="margin-top: -10px;">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 text-center">
                                                <label class="form-label">Undertime Date</label>
                                                <input type="text" class="form-control text-center text-danger" data-provider="flatpickr" data-date-format="d M, Y" id="tuo_periodStartDate" disabled value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Break Deduction</label>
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
                                        <div>
                                            <textarea class="form-control text-center text-danger" id="tuo_particular" rows="3" disabled></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-4 text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodStartTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodEndTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 text-center">
                                                <label class="form-label">Total</label>
                                                <input type="text" class="form-control text-center text-danger" placeholder="Total Consume" id="tuo_consume"  disabled>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-center text-danger">Note : Please fillout the form with correct Information to avoid invalid Activity!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-primary" id="btnupdateundertime">update Undertime</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">close Undertime</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modallatepenalty" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white">New Late Penalty</h5>
                            <p id="tou_id" style="display: none;"></p>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center text-danger" placeholder="hh:mm" id="two_startperiodTime" disabled>
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center text-danger" placeholder="hh:mm" id="two_endperiodTime" disabled>
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 text-center">
                                                <label class="form-label">Date</label>
                                                <input type="text" class="form-control text-center text-danger" id="late_periodDate" disabled>
                                            </div>
                                            <div class="col-lg-6 text-center">
                                                <label class="form-label">Total Late</label>
                                                <input type="text" class="form-control text-center text-danger" placeholder="Total Consume" id="late_minutes"  disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-success" id="btnupdatelate">confirm Late</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">close Late</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modaldtrposting" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-fingerprint-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modaldtrpostingTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modaldtrpostingconfirmation">Confirm</a>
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

            <div class="modal fade" id="modalremovelate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-timer-flash-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <p id="modalremovelateID" style="display: none;">0</p>
                                <h4 class="mb-3" id="modalremovelateTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalremovelateconfirmation">Confirm</a>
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
                                <h4 class="mb-1" id="idEmpID" hidden></h4>
                                <h4 class="mb-1" id="idPeriodDate" hidden></h4>
                                <h4 class="mb-1" id="idPeriodTime" hidden></h4>
                                <h4 class="mb-1" id="idPeriodTimein" hidden></h4>
                                <h4 class="mb-1" id="idPeriodMinutes" hidden></h4>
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
                            <div class="mt-1">
                                <h4 class="mb-3" id="bidAttloglist_tardinessdate"></h4>
                                <h4 class="mb-1" id="bidEmpID" hidden></h4>
                                <h4 class="mb-1" id="bidPeriodDate" hidden></h4>
                                <h4 class="mb-1" id="bidPeriodTime" hidden></h4>
                                <h4 class="mb-1" id="bidPeriodTimein" hidden></h4>
                                <h4 class="mb-1" id="bidPeriodMinutes" hidden></h4>
                                <h4 class="mb-1" id="bidMinDeduction" hidden></h4>
                                <h4 class="mb-1" id="bidMinTotal" hidden></h4>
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
                                    <div class="d-flex mb-1">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-lg"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="idEventDate"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-time-line text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="idEventTStart"></span> - <span id="idEventTEnd"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-1">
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
                                    <div class="d-flex mb-1">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-lg"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="idEventDateActivities"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-link-m text-muted fs-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="idEventSerialActivities"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-1">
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
    <script src="../assets/hris.js/core_timesheets_employeeDTRHistory.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>