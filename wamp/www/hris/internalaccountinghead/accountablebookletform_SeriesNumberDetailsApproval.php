<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['internalaccountinghead'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title>SNTD Approval • AF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- leaflet Css -->
    <link href="../assets/libs/leaflet/leaflet.css" rel="stylesheet" type="text/css">
    
    <!-- leaflet-routing-machine Css -->
    <link href="../assets/libs/leaflet-routing-machine/leaflet-routing-machine.css" rel="stylesheet" type="text/css">
    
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
                                <h4 class="mb-sm-0">SERIES NUMBER TRANSMITTAL DETAILS APPROVAL</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Accountable Form</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card bg-primary">
                                <div class="position-absolute bottom-0" style="opacity: 0.15;">
                                    <img src="../assets/images/effect-pattern/pattern-2.svg" alt="" class="img-fluid">
                                </div>
                                <div class="card-body d-flex align-items-center flex-wrap gap-3">
                                    <p id="shd_shID" style="display: none;">0</p>
                                    <p id="sn_compID" style="display: none;">0</p>
                                    <p id="sn_branchID" style="display: none;">0</p>
                                    <p id="sn_periodDate" style="display: none;">0</p>
                                    <p id="sn_createdBy" style="display: none;">0</p>
                                    <p id="shd_counter" style="display: none;">0</p>
                                    <p id="shd_generated" style="display: none;">0</p>
                                    <p id="shtmnumber" style="display: none;">0</p>
                                    <div class="flex-grow-1">
                                        <p class="text-white mb-2">TM#SERIAL</p>
                                        <h6 class="fs-md mb-0" id="sh_serial"></h6>
                                    </div>
                                    <div class="flex-shrink-0 text-end">
                                        <h6 class="fs-md mb-2" id="sh_periodDate"></h6>
                                        <p class="text-white mb-0">DATE <i class="bi bi-calendar4-event align-baseline ms-1"></i></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <h6 class="card-title mb-0 flex-grow-1" id="shInformationCompany"></h6>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <button type="button" class="btn btn-primary" id="idNewSeriesNumberUnlockBtn"><i class="ri-lock-unlock-line align-bottom"></i> <span class="ms-1 d-none d-sm-inline-block">Unlock</span></button>
                                            <button type="button" class="btn btn-success" id="idNewSeriesNumberPostedBtn"><i class="ri-file-zip-line align-bottom"></i> <span class="ms-1 d-none d-sm-inline-block">Posted</span></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="chat-message-list chat-call-list" data-simplebar style="max-height: 410px;">
                                    <ul class="list-unstyled chat-list" id="idNewSeriesNumberList">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-bottom border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                                                <p class="text-muted mb-0">We did not find any Series Number Transmittal.</p>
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
            
            <?php include 'footer.php' ?>

            <div class="modal fade" id="idNewSeriesNumberPosting" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-zip-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewSeriesNumberPostingTitle">Data is Ready</h4>
                                <p class="text-muted mb-2">Data-Relation : " Please confirm "</p>
                                <p class="text-danger mb-4">Note : If Posting is Successful, you are no longer able to make changes.</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewSeriesNumberPostingSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewSeriesNumberUnlock" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-lock-unlock-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewSeriesNumberUnlockTitle">Data is Ready</h4>
                                <p class="text-muted mb-2">Data-Relation : " Please confirm "</p>
                                <p class="text-danger mb-4">Note : If Unlock is successful, modifications can be applied.</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewSeriesNumberUnlockSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewSeriesNumberGeneration" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-list-3-line display-5 text-success"></i>
                            <div class="mt-4">
                                <p id="sn_shdID" style="display: none;">0</p>
                                <p id="sn_maID" style="display: none;">0</p>
                                <p id="sn_seriesPrefix" style="display: none;">0</p>
                                <p id="sn_seriesStart" style="display: none;">0</p>
                                <p id="sn_seriesEnd" style="display: none;">0</p>
                                <h4 class="mb-2" id="idNewSeriesNumberGenerationTitle"></h4>
                                <h4 class="mb-2" id="idNewSeriesNumberGenerationForm"></h4>
                                <h4 class="mb-2" id="idNewSeriesNumberGenerationSeries"></h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewSeriesNumberGenerationSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="modal fade" id="idNewSeriesNumberRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewSeriesNumberRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idNewSeriesNumberRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewSeriesNumberRemoveSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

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


    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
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
    <script src="../assets/js/plugins.js"></script>

    <!-- leaflet plugin -->
    <script src="../assets/libs/leaflet/leaflet.js"></script>
    <script src="https://themesbrand.com/skote/layouts/assets/js/pages/leaflet-us-states.js"></script>
    <!-- leaflet-routing-machine -->
    <script src="../assets/libs/leaflet-routing-machine/leaflet-routing-machine.min.js"></script>

    <!-- Order Overview init -->
    <script src="../assets/js/pages/ecommerce-order-overview.init.js"></script>
    
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_accountablebookletform_SeriesNumberDetailsApproval.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>