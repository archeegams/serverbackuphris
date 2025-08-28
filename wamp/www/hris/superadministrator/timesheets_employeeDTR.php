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
    <title>employee DTR - hris</title>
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
                                <h4 class="mb-sm-0">Employee Attendance Sheets</h4>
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

                        <div class="col-lg-2" style="margin-top: -5px;">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12" style="margin-top: -5px;">
                                            <div class="text-center">
                                                <ul class="list-inline mb-2">
                                                    <li class="list-inline-item">
                                                        <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                            <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Reading
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                            <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>Published
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <select class="form-select mb-1" aria-label="Default select" id="showtimekeepingperiodcoverDTR">
                                                <option selected value="0">PERIOD COVER</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <label id="comp_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilecompanyonly">
                                                <option selected value="0">SELECT YOUR COMPANY</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <label id="branch_id" style="display: none;">0</label>
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilebranch">
                                                <option selected value="0">BRANCH</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfiledepartment">
                                                <option selected value="0">DEPARTMENT</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <div id="payrollprogress"></div>
                                            <!-- <div class="progress progress-sm">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 15%;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <div class="d-flex mt-2">
                                                <p class="flex-grow-1 mb-0">15</p>
                                                <div class="fw-semibold flex-shrink-0">15%</div>
                                            </div> -->
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary w-100 mb-0" id="btngenerateattendance"><i class="ri-printer-line align-bottom"></i> Generate Branch DTR</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="showlistofmasterfileemployeewithdepartment"  style="margin-top: -10px;">
                                    <div class="modal-dialog modal-dialog-centered rounded-0 border-top border-dashed" role="document">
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

                        <div class="col-xl-10" style="margin-top: -5px;">
                            <div class="card">
                                <div class="header" style="display: none;">
                                    <p id="dtrEmpID" style="display: none;">0</p>
                                    <p id="dtrAppID" style="display: none;">0</p>
                                    <p id="dtrReadingID" style="display: none;">0</p>
                                    <p id="dtrReadingStatus" style="display: none;">open</p>
                                    <p id="dtrdutyHours" style="display: none;">0</p>
                                    <p id="dtrdutyDetails" style="display: none;">0</p>
                                    <p id="dtrrateperiod" style="display: none;">0</p>
                                    <p id="dtrrateamount" style="display: none;">0</p>
                                    <p id="dtrlallowance" style="display: none;">0</p>
                                    <p id="payrollDate" style="display: none;"></p>
                                    <p id="dtrfullname" style="display: none;"></p>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4 class="card-title mb-1" id="dtremployeeName">
                                                <i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME
                                            </h4>
                                        </div>
                                        <div class="col-lg-6 text-end">
                                            <p class="text-dark mb-0" id="dtremployeeservice">Hired</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive border-top border-dashed" style="margin-top:-10px; max-height: 595px;">
                                    <table class="table table-bordered align-middle table-nowrap mb-0" id="showlistofmasterfilebiometric">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="text-center" width="9%">DATE</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">IN</th>
                                                <th class="" width="8%">OUT</th>
                                                <th class="" width="8%">DETAILS</th>
                                                <th class="text-center" width="9%">HRs</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-success btn-sm float-end" id="btnpublish" style="margin-top: -5px;"><i class="ri-stack-line align-bottom"></i> Published</button>
                                    <p class="text-muted mb-0" id="dtrsummary">DTR summary : </p>
                                    <p id="dtr_dutyhours" style="display: none;"></p>
                                    <p id="dtr_dutyamount" style="display: none;"></p>
                                    <p id="dtr_sunday" style="display: none;"></p>
                                    <p id="dtr_holiday" style="display: none;"></p>
                                    <p id="dtr_absent" style="display: none;"></p>
                                    <p id="dtr_tardiness" style="display: none;"></p>
                                    <p id="dtr_overtime" style="display: none;"></p>
                                    <p id="dtr_undertime" style="display: none;"></p>
                                    <p id="dtr_suspension" style="display: none;"></p>
                                    <p id="dtr_prorate" style="display: none;"></p>
                                    <p id="tamortization" style="display: none;"></p>
                                    <p id="dtr_workingdays" style="display: none;"></p>
                                    <p id="dtr_blankdays" style="display: none;"></p>
                                    <p id="dtr_cola" style="display: none;"></p>
                                    <p id="dtr_word" style="display: none;"></p>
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
                        <table class="table table-bordered table-striped" id="showlistofmasterfileattlogtable" style="margin-top:15px;">
                            <thead class="border-top border-bottom border-dashed">
                                <tr class="table-dark">
                                    <td width="40%">OUTLET</td>
                                    <td class="text-center" width="15%">TYPE</td>
                                    <td class="text-center" width="20%">TIME</td>
                                    <td scope="col" width="25%">EVENT</td>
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
                        <label id="wageperday" style="display: none;">0</label>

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
                                    <div class="col-lg-6 col">
                                        <label class="form-label">Date No/Out</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="tnoinoutDate" disabled>
                                            <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col">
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
                                            <div class="col-lg-6 col text-center">
                                                <label class="form-label">Undertime Date</label>
                                                <input type="text" class="form-control text-center text-danger" data-provider="flatpickr" data-date-format="d M, Y" id="tuo_periodStartDate" disabled value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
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
                                            <div class="col-lg-4 col text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodStartTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col text-center">
                                                <label class="form-label">Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="tuo_periodEndTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 text-center me-auto">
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
                                            <div class="col-lg-6 col text-center">
                                                <label class="form-label">Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center text-danger" placeholder="hh:mm" id="two_startperiodTime" disabled>
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col text-center">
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
                                            <div class="col-lg-6 col text-center">
                                                <label class="form-label">Date</label>
                                                <input type="text" class="form-control text-center text-danger" id="late_periodDate" disabled>
                                            </div>
                                            <div class="col-lg-6 col text-center">
                                                <label class="form-label">Total Late</label>
                                                <input type="text" class="form-control text-center text-danger" placeholder="Total Consume" id="late_minutes"  disabled>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="btnenabledlate">Enable Alteration</button>
                            <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                            <button type="button" class="btn btn-success" id="btnupdatelate">Confirm</button>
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

            <div class="modal fade" id="modalprintindividualattlog" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-stack-line text-success display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, already published!</h4>
                                <p class="text-muted" id="modalprintindividualattlogmessage"></p>
                                <p class="text-muted mb-4">Would you like a summary to be generated?</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-success fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalprintindividualattlogconfirmation">Confirm</a>
                                </div>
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

            <div class="modal fade" id="modaltrackingremove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <p id="modaltrackingremoveID" style="display: none;">0</p>
                                <h4 class="mb-3" id="modaltrackingremoveTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modaltrackingremoveconfirmation">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modaltrackingslip" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modaltrackingslipTitle">Unknown</h5>
                            <p id="modaltrackingslipID" style="display: none;"></p>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <!-- <label class="form-label">Category</label> -->
                                                <select class="form-select" id="tktr_mtkthID"></select>
                                                <label id="tktr_mtkthIDlogs" style="display: none;">0</label>
                                            </div>
                                            <div class="col-lg-6">
                                                <!-- <label class="form-label">Period Date</label> -->
                                                <input type="text" class="form-control" data-provider="flatpickr" data-week-number data-date-format="d M, Y" placeholder="Select Period Start" id="tktr_periodDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12" id="onetimedivision" style="display: none;">
                                        <div>
                                            <label class="form-label">Period Time</label>
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" placeholder="hh:mm" id="one_trackTime">
                                                <i class="ri-time-line"></i>
                                            </div>
                                            <div class="mt-2 mb-0">
                                                <div class="alert alert-info mb-0 text-center" style="font-size: 12px;">
                                                    <span class="fw-semibold text-dark">NOTE:</span>
                                                    <span id="note" class="text-dark">Military Time Format Examples : <br/>9:30AM = 09:30, 1PM = 13:00, 2:25PM = 14:25</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12" id="twotimedivision" style="display: none;">
                                        <div class="row gy-1">
                                            <div class="col-lg-5 text-center">
                                                <label class="form-label">Period Time Start</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_starttrackTime">
                                                    <i class="ri-time-line"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-5 text-center">
                                                <label class="form-label">Period Time End</label>
                                                <div class="form-icon right">
                                                    <input type="text" class="form-control text-center" placeholder="hh:mm" id="two_endtrackTime">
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
                                                    <span id="note" class="text-dark">
                                                        Military Time Format Examples : <br/>9:30AM = 09:30, 1PM = 13:00, 2:25PM = 14:25
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Reason</label>
                                            <textarea class="form-control text-primary" id="tktr_particular" rows="4" placeholder="Enter Particular/Reason" disabled></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                            <button type="submit" class="btn btn-primary" id="modaltrackingslipSave">Save & Update Tracking</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
    <script src="../assets/hris.js/core_timesheets_employeeDTR.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>