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
    <title>Document Upload | motormategroup.hris</title>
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

                        <div class="col-xl-9">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card overflow-hidden">

                                        <div class="row g-0">
                                            <div class="col-xl-3 col-md-4">
                                                <!-- <div id="idImageDiv"></div> -->
                                                <div class="card-body bg-info-subtle text-center learning-widgets d-flex align-items-center justify-content-center profile-user position-relative d-inline-block mx-auto h-100" id="idImageDiv">
                                                    <img src="../assets/images/learning/react.png" alt="" class="avatar-lg" id="idEmployeeImageLarge">
                                                    <img src="../assets/images/learning/react.png" alt="" class="effect" id="idEmployeeImageEffect">
                                                </div>
                                            </div>
                                            <div class="col-xl-9 col-md-8">
                                                <div class="card-body border-bottom border-dashed">
                                                    <h5 id="idEmployeeInfo" hidden></h5>
                                                    <div class="d-flex mb-3 align-items-center">
                                                        <div class="flex-grow-1">
                                                            <span class="badge bg-success-subtle text-success" id="idWorkStatus">Employee Status</span>
                                                        </div>
                                                        <!-- <div class="flex-shrink-0 fs-lg fw-medium">
                                                            $425.36
                                                            <a href="javascript:void(0);" class="btn btn-primary" id="idPrint"><i class="ri ri-camera-lens-line align-bottom me-1"></i>Print ID</a>
                                                        </div> -->
                                                    </div>
                                                    <h5 class="text-truncate text-capitalize"><a href="apps-learning-overview.html" class="text-reset" id="idFullname">Employee Name</a></h5> 
                                                    <a class="text-reset" id="idEmpID" hidden>0</a>
                                                    <!-- <p class="text-muted">Incase of Emergency Information</p> -->
                                                    <div class="input-group">
                                                        <input type="file" id="filePdf" name="filePdf"  class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                                        <button class="btn btn-success" type="button" id="upload_filePdf">Upload Document</button>
                                                    </div>
                                                </div>
                                                <div class="chat-message-list chat-call-list" data-simplebar style="height: 280px;">
                                                    <ul class="list-unstyled chat-list" id="getDocumentlist"></ul>
                                                </div>
                                                <div class="progress bg-primary-subtle progress-sm rounded-0" data-bs-toggle="tooltip">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="74" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div><!--end col-->
                                        </div><!--end row-->
                                    </div><!--end card-->
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3">
                            <div class="card">
                                <div class="card-body d-flex flex-column">
                                    <div class="form-icon right">
                                        <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee">
                                        <i class="ri-search-line"></i>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar style="height: 350px;">
                                    <ul class="list-unstyled chat-list" id="getEmployee"></ul>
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
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="dataloadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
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
                                <h4 id="idErrorMessage">Uh oh, something went wrong!</h4>
                                <p class="text-muted"> Data-Relation : Please select Employee before to Upload!</p>
                                <!-- <button class="btn btn-warning" data-bs-toggle="modal" data-bs-dismiss="modal">
                                    Continue
                                </button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idICEErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-muted"> Data-Relation : Empty Field aren't Allowed!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-database-fill display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : Please select Employee before to Upload!</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationIncase">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idImageErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-muted"> Data-Relation : Only PDF Files Allowed!</p>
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
    <script src="../assets/hris.js/core_upload_pdfdocument.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>

</body>

</html>