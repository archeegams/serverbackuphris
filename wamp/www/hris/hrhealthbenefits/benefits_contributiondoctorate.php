<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['hrhealthbenefits'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>contribution Doctorate - hris</title>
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

                    <p id="config_category" style="display: none;"><?php echo $_SESSION['config_category']; ?></p>
                    <div class="row">
                        <div class="cFemplol-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 id="datetoday" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 class="mb-sm-0">Government Contribution Doctorate</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Benefits</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>




                    <div class="row">
                        <div class="col-lg-9">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <p id="EmpID" style="display: none;">0</p>
                                        <p id="EmpAppID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee">
                                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                                            </div>
                                        </div>
                                        <div id="idSearchEmployeeDiv">
                                            <div id="getEmployee"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card overflow-hidden">
                                        <div>
                                            <img src="../assets/images/small/img-7.jpg" alt="" class="card-img-top profile-wid-img object-fit-cover" style="height: 100px;">
                                        </div>
                                        <div class="card-body pt-0 mt-n5">
                                            <div class="text-center">
                                                <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                                    <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                                </div>
                                                <div class="mt-1">
                                                    <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                    <p class="mb-1 text-muted" id="idEmpPosition">Designation</p>
                                                    <p class="mb-1 text-muted"id="idEmpID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="idEmpCompanyID" style="display: none;">ID Number</p>
                                                    <p class="mb-1 text-muted" id="me_emprID" style="display: none;">0</p>
                                                    <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                                    <p class="mb-1 text-muted" id="compName" style="display: none;"></p>
                                                    <p class="mb-1 text-muted" id="idEmploymentWorkStatusParticular" style="display: none;"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="row">
                                <div class="col-lg-12">
                                    <div class="card overflow-hidden">
                                        <div class="card-body pt-3 mt-n0">
                                            <div class="text-center">
                                                <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                                    <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-body">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="search-box flex-grow-1">
                                                <h5 class="card-title mb-0 flex-grow-1" style="font-size: 14px;">List of Government Contribution Doctorate</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="employmentGovtNumberNewBtn"><i class="bi bi-plus-circle align-baseline"></i><span class="ms-1 d-none d-sm-inline-block">New Doctorate</span></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark"  style="max-height: 320px;">
                                        <ul class="list-group list-group-flush" id="listofmasterfilecontributiondoctorate">
                                            <li class="list-group-item border-top border-dashed">
                                                <div>
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">Data-Relation : To view gov't contribution, simply search for the employee.</p>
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

                        <div class="col-lg-3">
                            <div class="card">

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="search-box flex-grow-1">
                                                <input type="text" class="form-control search mb-1" placeholder="Search Company Name or something..." id="idSearchCompany">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label id="tbcd_mgovID" style="display: none;">0</label>
                                            <select class="form-select" id="listofmasterfilegovt"></select>
                                        </div>
                                    </div>
                                </div>

                                <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="margin-top: -10px;">
                                    <ul class="list-unstyled chat-list" id="listofmasterfilecompany">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-top border-dashed">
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
                    </div>



                            

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="modalbenefitscontribution" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white text-center" id="modalbenefitscontributionTitle"></h5>
                            <p id="bcd_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Government Agency</label>
                                            <select class="form-select" id="bcd_mgovID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <label class="form-label">Period Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period End" id="ta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Share Amount</label>
                                                <input type="text" class="form-control" placeholder="Share Amount" id="bcd_amount" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="bcd_status">
                                                <option value="active" selected>Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalbenefitscontributionSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbenefitscontributionConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-government-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbenefitscontributionConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbenefitscontributionConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbenefitscontributionConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbenefitscontributionConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalbenefitscontributionConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbenefitscontributionConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalcompany" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-buildings-fill display-5 text-success"></i>
                            <div class="mt-3">
                                <h4 class="mb-1" id="modalcompanyID" style="display: none;">0</h4>
                                <h4 class="mb-1" id="modalcompanyName">Unknown</h4>
                                <p class="text-muted mb-0"> Note : Please set your Company Configuration 
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal">
                                        <i class="ri-close-line me-1 align-middle"></i> Close</a>
                                </p>
                                <div class="card-body">
                                    <form action="javascript:void(0);">
                                        <div class="row gy-3">
                                            <div class="col-lg-8">
                                                <select class="form-select mb-2" aria-label="Default select" 
                                                    id="modalcompanylist"><option id="0" selected>Select Your Company</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-4">
                                                <button class="btn btn-primary w-100" id="modalcompanySubmit"><i class="mdi mdi-plus"></i> Submit</button>
                                            </div>
                                        </div>
                                    </form>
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
    <script src="../assets/hris.js/core_benefits_contributiondoctorate.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>