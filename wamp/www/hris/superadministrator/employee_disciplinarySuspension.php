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
    <title><?php echo ucwords(strtolower($_SESSION['suspensionidEmpFullName'])); ?> Suspension - hris</title>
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

                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <div class="card overflow-hidden">
                                <div class="bg-danger pb-0">
                                    <div class="card-body text-center py-3">
                                        <h6 class="fw-medium text-white mb-0">Employee Disciplinary Suspension</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="text-center border-bottom border-dashed pb-0">
                                                <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                                <div class="mt-3">
                                                    <h5><?php echo $_SESSION['suspensionidEmpFullName']; ?> <i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                    <p class="text-muted"><?php echo $_SESSION['suspensionidEmpPosition']; ?></p>
                                                    <p class="text-muted" id="EmpID" style="display: none;"><?php echo $_SESSION['suspensionEmpID']; ?></p>
                                                    <p class="text-muted" id="EmpID" style="display: none;"><?php echo $_SESSION['suspensionEmpID']; ?></p>
                                                </div>
                                            </div>

                                            <div class="py-4">
                                                <h5 class="card-title mb-3">Disciplinary Action</h5>
                                                <ul class="text-muted vstack gap-2 mb-0 list-unstyled">
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> <b class="text-dark"><?php echo $_SESSION['suspensionmdt_particular']; ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> Filed ID : <b class="text-dark"><?php echo strtoupper($_SESSION['suspensiondnc_id']); ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> Filed Date : <b class="text-dark"><?php echo strtoupper($_SESSION['suspensiondnc_periodDate']); ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> Offense: <b class="text-dark"><?php echo $_SESSION['suspensionmdo_particular']; ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> Verdict: <b class="text-dark"><?php echo $_SESSION['suspensionmdv_particular']; ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> Particular: <b class="text-dark"><?php echo $_SESSION['suspensiondnc_particular']; ?></b></li>
                                                    <li><i class="ri-check-line text-danger align-bottom"></i> HR Notation: <b class="text-dark"><?php echo $_SESSION['suspensiondnc_detail']; ?></b></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div><!--end card-->
                                </div><!--end col-->

                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex gap-3 align-items-center">
                                                <div class="search-box flex-grow-1">
                                                    <h5 class="card-title mb-0 flex-grow-1">List of Suspension Date</h5>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <button type="button" class="btn btn-secondary" id="employmentsuspensionNewBtn"><i class="bi bi-plus-circle align-baseline"></i><span class="ms-1 d-none d-sm-inline-block">New Suspension Date</span></button>
                                                    <button type="button" class="btn btn-primary" id="employmentsuspensionPostBtn"><i class="ri-file-zip-line align-bottom"></i><span class="ms-1 d-none d-sm-inline-block">Post Suspension</span></button>
                                                </div>
                                            </div>
                                        </div>

                                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <ul class="list-unstyled chat-list" id="listofemploymentsuspension">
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
                            </div>

                        </div>
                        <!--end col-->
                    </div>

                    

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="employmentsuspensionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employmentsuspensionModalTitle"></h5>
                            <p id="ta_id" style="display: none;">0</p>
                            <p id="ta_tamID" style="display: none;"><?php echo $_SESSION['suspensiondnc_id']; ?></p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Category</label>
                                            <select class="form-select" id="ta_mtkaID">
                                                <option selected id="20">Suspension</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Disciplinary Details</label>
                                            <textarea class="form-control text-danger" rows="5" placeholder="Enter Your Disciplinary Details" id="ta_particular" disabled><?php echo strtoupper($_SESSION['suspensiondnc_particular']); ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-5">
                                                <label class="form-label">Start Suspension Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="ta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-5">
                                                <label class="form-label">End Suspension Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="ta_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-2 text-center">
                                                <label class="form-label text-center">Days</label>
                                                <input type="text" class="form-control text-center text-success" placeholder="Number of Days" id="ta_periodDays" value="1" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="employmentsuspensionModalSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="employmentsuspensionModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-calendar-event-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="employmentsuspensionModalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employmentsuspensionModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="employmentsuspensionModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="employmentsuspensionModalConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="employmentsuspensionModalConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employmentsuspensionModalConfirmationRemoveEvent">Confirm</a>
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
                            <div class="mt-2 pt-4">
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

    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3lg"></i>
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
    <script src="../assets/hris.js/core_employee_disciplinarySuspension.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>