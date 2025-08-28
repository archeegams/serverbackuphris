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
    <title>Performance • Reports</title>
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
            <section class="auth-page-wrapper py-5 position-relative d-flex align-items-center justify-content-center min-vh-100">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            
                            <div class="card mb-0 border-0 shadow-none mb-0">
                                <div class="card-body p-sm-5 m-lg-4">
                                    <div class="text-center mt-2">
                                        <h5 class="fs-3xl">Service Performance Report</h5>
                                        <!-- <p class="text-muted">Get your free Steex account now</p> -->
                                    </div>
                                    <div class="p-2 mt-3">

                                        <form action="javascript:void(0);">
                                            <div class="row g-4">

                                                <div class="col-lg-12">
                                                    <div>
                                                        <label class="form-label">Header</label>
                                                        <select class="form-select" id="idSelectCategory">
                                                            <option value="1" selected>Performance Report</option>
                                                            <option value="2">Service Category Report</option>
                                                            <option value="3">Service Employee Report</option>
                                                        </select>
                                                    </div>
                                                </div> 

                                                <div class="col-lg-12">
                                                    <div>
                                                        <label class="form-label">Year</label>
                                                        <select class="form-select" id="idSelectYear">
                                                            <option id="0" selected>Select Year</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-12">
                                                    <div>
                                                        <label class="form-label">Month</label>
                                                        <select class="form-select" id="idSelectMonth">
                                                            <option value="0" selected>NO MONTH</option>
                                                        </select>
                                                    </div>
                                                </div> 

                                                 <!-- style="display: none;" -->

                                                 <div class="col-lg-12" id="idNewEmployeeDiv">
                                                    <label class="form-label">Submitted To</label>
                                                    <p id="idSubmittedTo" style="display: none;">0</p>
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idEmpSubToSearch" placeholder="Search Employee Name">
                                                        <i class="ri-search-line"></i>
                                                    </div>

                                                    <div class="chat-message-list chat-call-list" data-simplebar 
                                                        style="max-height: 235px; display:none;" id="idEmpSubToSearchDiv">
                                                        <ul class="list-unstyled chat-list" id="idEmpSubToSearchList">
                                                            <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                                <div id="elmLoader">
                                                                    <div class="spinner-border text-primary avatar-sm" role="status">
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12" id="idNewEmployeeDiv">
                                                    <label class="form-label">Noted By</label>
                                                    <p id="idNotedBy" style="display: none;">0</p>
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="idEmpSearch" placeholder="Search Employee Name">
                                                        <i class="ri-search-line"></i>
                                                    </div>

                                                    <div class="chat-message-list chat-call-list" data-simplebar 
                                                        style="max-height: 235px; display:none;" id="idEmpSearchDiv">
                                                        <ul class="list-unstyled chat-list" id="idEmpSearchList">
                                                            <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                                <div id="elmLoader">
                                                                    <div class="spinner-border text-primary avatar-sm" role="status">
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <!-- <div class="col-lg-12">
                                                    <div>
                                                        <label class="form-label">Noted By</label>
                                                        <input type="text" name="" class="form-control" placeholder="Target" id="me_target" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                    </div>
                                                </div> -->

                                                <div class="col-lg-12">
                                                    <div class="mb-4">
                                                        <p class="mb-0 fs-xs text-muted fst-italic">
                                                            Note : Please fillout the form with correct Information to avoid Error!
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <button class="btn btn-primary w-100" id="idOverallGenarate">Generate to Printable</button>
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
            </section>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="idErrorMessage"></p>
                            </div>
                        </div>
                    </div>
                </div>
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
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_tsdreports_overall.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>