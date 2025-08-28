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
    <title>for Posting - hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
                                <h4 class="mb-sm-0">Employee Activity Posting</h4>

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

                    <div class="col-lg-12">
                        <div class="card">

                            <div class="card-body border-bottom border-dashed">
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="search-box flex-grow-1">
                                        <h4 class="card-title mb-0" id="idHeaderActivityCount">Employee Activities</h4>
                                        <h4 id="idActivitiesID" style="display:none;">0</h4>
                                    </div>
                                </div>
                            </div>

                            <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 640px;">
                                <ul class="list-group list-group-flush" id="showlistofmasterfilependingactivities">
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

            <div class="modal fade" id="showpostingactivitymodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">

                        <div class="modal-body p-5">
                            <!-- <div class="text-center">
                                <i class="ri-file-mark-line display-5 text-success text-center"></i>
                            </div> -->
                            <h4 class="mb-3 text-center" id="showpostingTitle">For Posting • <?php echo strtoupper(date('YMd')); ?></h4>
                            <div class="mx-n3">
                                <ul class="list-group list-group-flush" id="showpostingmasterfileactivities"></ul>
                            </div>
                            <div class="mt-2" id="elseDivision">
                                <form action="javascript:void(0);">
                                    <div class="row g-2">
                                        <div class="col-lg-12">
                                            <div class="row gy-1">
                                                <div class="col-lg-6">
                                                    <label class="form-label">Category</label>
                                                    <select class="form-select" id="ta_tarID">
                                                        <option id="0" selected>REMARKS</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label class="form-label">Remark</label>
                                                    <select class="form-select" id="hr_remark">
                                                        <option value="approvedwithpay">Approved with Pay</option>
                                                        <option value="approvedwithoutpay">Approved without Pay</option>
                                                        <option value="outright">Outright</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div>
                                                <label for="hr_particular" class="form-label">HR Notation</label>
                                                <textarea class="form-control" id="hr_particular" rows="5" placeholder="Enter Notation"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="mt-3 text-center">
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="showpostingactivitymodalSave">Post • Submit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="showpostingactivitymodalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-zip-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="showpostingactivitymodalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="showpostingactivitymodalConfirmationSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="showpostingoverundertimemodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">

                        <div class="modal-body p-5">
                            <label id="tou_id" style="display: none;">0</label>
                            <label id="tou_mtkaID" style="display: none;">0</label>
                            <label id="tuo_consumeOrig" style="display: none;">0</label>
                            <label id="tuo_postedRemark" style="display: none;">0</label>
                            <h4 class="mb-3 text-center" id="showpostingoverundertimemodalTitle">For Posting • <?php echo strtoupper(date('YMd')); ?></h4>
                            <div class="mx-n3">
                                <ul class="list-group list-group-flush" id="showpostingoverundertimemodalDetails"></ul>
                            </div>
                            <div class="mt-2" id="elseDivision">
                                <form action="javascript:void(0);">
                                    <div class="row g-2">

                                        <div class="col-lg-12">
                                            <div class="row gy-1">
                                                <div class="col-lg-6">
                                                    <label class="form-label">Deduction</label>
                                                    <select class="form-select" id="tuo_breakDeduction">
                                                        <option value="0">No Deduction</option>
                                                        <option value="0.25">15mins Break Time</option>
                                                        <option value="0.5">30mins Break Time</option>
                                                        <option value="1">Lunch Break</option>
                                                        <option value="1.25">Lunch and 15mins Break Time</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label class="form-label">Time Consume</label>
                                                    <input type="text" class="form-control text-center text-success" placeholder="" id="tuo_consume"  disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div>
                                                <label class="form-label">HR Notation</label>
                                                <textarea class="form-control" id="tuo_postedNotation" rows="5" placeholder="Enter Notation"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="mt-3 text-center">
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="showpostingoverundertimemodalSave">Post • Submit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="showpostingoverundertimemodalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-calendar-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="showpostingoverundertimemodalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="showpostingoverundertimemodalConfirmationSave">Confirm</a>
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
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="idErrorMessage"></p>
                                <!-- <button class="btn btn-warning" data-bs-toggle="modal" data-bs-dismiss="modal">
                                    Continue
                                </button> -->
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
    <script src="../assets/hris.js/core_timesheets_activitiesPosting.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>