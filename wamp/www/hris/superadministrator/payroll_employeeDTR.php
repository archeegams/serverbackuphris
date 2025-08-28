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
    <title>payroll DTR - hris</title>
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

                    <!-- <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Employee Payroll Sheets</h4>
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
                    </div> -->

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
                                                            <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>Payroll
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                            <i class="mdi mdi-checkbox-blank-circle font-size-11 text-primary me-2"></i>Payslip
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                            <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Timekeeping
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
                                        
                                    </div>
                                </div>
                                <div id="showlistofmasterfileemployeewithdepartmentpayroll"  style="margin-top: -10px;">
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
                            </div>
                        </div>

                        <div class="col-xl-10" style="margin-top: -5px;">

                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="header" hidden>
                                        <span id="pyc_EmpName" style="display: none;">0</span>
                                        <span id="prs_branchID" style="display: none;">0</span>
                                        <span id="prs_compID" style="display: none;">0</span>
                                        <span id="workType" style="display: none;">0</span>
                                        <span id="mmecID" style="display: none;">0</span>
                                        <span id="dtrEmpID" style="display: none;">0</span>
                                        <span id="dtrAppID" style="display: none;">0</span>
                                        <span id="prs_id" style="display: none;">0</span>
                                        <span id="dtr_status" style="display: none;">open</span>
                                        <span id="prs_status" style="display: none;">open</span>

                                        <span id="ratetype" style="display: none;">Daily Rate</span>
                                        <span id="ratebasic" style="display: none;">0</span>
                                        <span id="ratecola">0</span>

                                        <span id="lateallowance" style="display: none;">0</span>
                                        <span id="payrollDate" style="display: none;">0</span>
                                        <span id="lateremaining" style="display: none;">0</span>
                                        <span id="prs_totallate" style="display: none;">0</span>
                                        <span id="prs_payroll" style="display: none;">0</span>
                                        <span id="prs_totalbasic" style="display: none;">0</span>
                                        
                                        <span id="converteratmID" style="display: none;">0</span>
                                        <span id="converteratmNm" style="display: none;">0</span>

                                        <span id="mpositionID" style="display: none;">0</span>

                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <h4 class="card-title mb-0" id="dtremployeeName">
                                                    <i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME
                                                </h4>
                                            </div>
                                            <div class="col-lg-6 text-end">
                                                <p class="text-dark mb-0" id="dtremployeeservice">*</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="margin-top: -10px;">
                                <div class="col-xxl-6 col-lg-6">

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-primary round-shape" id="ratecategory"><i class="ri-stack-line align-middle me-1 lh-1"></i>RATE TYPE</div>
                                            <h5 class="fs-md text-end" id="grosstotal">0.00</h5>
                                            <span class="text-dark dropdown-title" id="prs_grosspay" style="display: none;">0.00</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 500px;">
                                            <table class="table align-middle mb-0" id="showlistofmasterfiledtrsummary">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <span id="forthirteenth" style="display: none;">0</span>
                                    </div>

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-primary round-shape">
                                                <i class="ri-government-line align-middle me-1 lh-1"></i>CONTRIBUTION
                                            </div>
                                            <h5 class="fs-md text-end" id="salarypermonth">0.00</h5>
                                            <span class="text-muted" id="insalarypermonth" style="display: none;">0</span>
                                            <span class="text-muted" id="prs_tcontribution" style="display: none;">0</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 180px;">
                                            <table class="table align-middle mb-0" id="showlistofmasterfilegoverment">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-success round-shape">
                                                <i class="ri-play-list-add-line align-middle me-1 lh-1"></i>ADD BACK
                                            </div>
                                            <h5 class="fs-md text-end" id="addbackpartialremaining">0.00</h5>
                                            <span class="text-muted" id="inaddbackpartialremaining" style="display: none;">0</span>
                                            <span class="text-muted" id="prs_payrolladdback" style="display: none;">0</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 180px;">
                                            <table class="table align-middle mb-0" id="showlistofpayrolladdback">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-xxl-6 col-lg-6">

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-secondary round-shape">
                                                <i class="ri-government-line align-middle me-1 lh-1"></i> HMO & LOAN ASSISTANCE
                                            </div>
                                            <h5 class="fs-md text-end" id="loansalaryremaining">0.00</h5>
                                            <span class="text-muted" id="inloansalaryremaining" style="display: none;">0</span>
                                            <span class="text-muted" id="prs_tgovtloan" style="display: none;">0</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 250px;">
                                            <table class="table align-middle mb-0" id="showlistofmasterfileloanassistance">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-secondary round-shape">
                                                <i class="ri-reply-line text-success align-middle me-1 lh-1"></i> For Internal DEDUCTION
                                            </div>
                                            <h5 class="fs-md text-end" id="forinsalaryremaining">0.00</h5>
                                            <span class="text-muted" id="inforinsalaryremaining" style="display: none;">0</span>
                                            <span class="text-muted" id="prs_indeduction" style="display: none;">0</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 250px;">
                                            <table class="table align-middle mb-0" id="showlistofmasterfileforinternaldeduction">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card ribbon-box border shadow-none mb-lg-2">
                                        <div class="card-body">
                                            <div class="ribbon ribbon-secondary round-shape">
                                                <i class="ri-share-forward-line text-danger align-middle me-1 lh-1"></i> For Out DEDUCTION
                                            </div>
                                            <h5 class="fs-md text-end" id="foroutsalaryremaining">0.00</h5>
                                            <span class="text-muted" id="inforoutsalaryremaining" style="display: none;">0</span>
                                            <span class="text-muted" id="prs_fodeduction" style="display: none;">0</span>
                                        </div>
                                        <div class="table-responsive" style="margin-top:-14px; max-height: 250px;">
                                            <table class="table align-middle mb-0" id="showlistofmasterfileforoutdeduction">
                                                <tbody class="list">
                                                    <tr class="table-dark">
                                                        <td colspan="5" class="text-center">
                                                            * no data found *
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card border card-border-success">
                                        <p class="text-dark dropdown-title" id="prs_netpay" style="display: none;">0</p>
                                        <div class="card-body">
                                            <button type="button" class="btn btn-success btn-sm float-end" id="btnpublish" style="margin-top: -5px;"><i class="ri-stack-line align-bottom"></i> Published</button>
                                            <p class="card-text me-3 float-end"><strong> Net Pay </strong> : <b id="totalnetpay">0.00</b></p>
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

            <div class="modal fade" id="modalcontributionconfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-government-line display-5 text-secondary"></i>
                            <div class="mt-4">
                                <p id="modalcontributionconfirmationID" style="display: none;">0</p>
                                <p id="modalcontributionconfirmationCategory" style="display: none;">0</p>
                                <h4 class="mb-3" id="modalcontributionconfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalcontributionconfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalgovtloanconfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-government-line display-5 text-secondary"></i>
                            <div class="mt-4">
                                <p id="modalgovtloanconfirmationID" style="display: none;">0</p>
                                <p id="modalgovtloanconfirmationAmount" style="display: none;">0</p>
                                <p id="modalgovtloanconfirmationDeduct" style="display: none;">0</p>
                                <p id="modalgovtloanconfirmationCategory" style="display: none;">0</p>
                                <h4 class="mb-3" id="modalgovtloanconfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalgovtloanconfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalinternaldeductionconfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-reply-line text-success display-5"></i>
                            <div class="mt-4">
                                <p id="modalinternaldeductionconfirmationID" style="display: none;">0</p>
                                <p id="modalinternaldeductionconfirmationAmount" style="display: none;">0</p>
                                <p id="modalinternaldeductionconfirmationDeduct" style="display: none;">0</p>
                                <p id="modalinternaldeductionconfirmationCategory" style="display: none;">0</p>
                                <h4 class="mb-3" id="modalinternaldeductionconfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalinternaldeductionconfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalforoutdeductionconfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-share-forward-line text-danger display-5"></i>
                            <div class="mt-4">
                                <p id="modalforoutdeductionconfirmationID" style="display: none;">0</p>
                                <p id="modalforoutdeductionconfirmationAmount" style="display: none;">0</p>
                                <p id="modalforoutdeductionconfirmationDeduct" style="display: none;">0</p>
                                <p id="modalforoutdeductionconfirmationCategory" style="display: none;">0</p>
                                <h4 class="mb-3" id="modalforoutdeductionconfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalforoutdeductionconfirmationEvent">Confirm</a>
                                </div>
                            </div>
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
    <script src="../assets/hris.js/core_payroll_employeeDTR.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>