<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['hrdemployment'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Employee Contract - monitoring</title>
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
                                <h4 id="datetoday" style="display: none;"><?php echo date('d-m-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 class="mb-sm-0">Employee Contract Monitoring</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Employment</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-warning">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Evaluation Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">15-17 days</p>
                                </div>
                            </div>

                            <div id="employmentFifthteen"></div>

                        </div>

                        <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-primary">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Evaluation Collection</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">30-33 days</p>
                                </div>
                            </div>

                            <div id="employmentThirty"></div>

                        </div>

                        <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-dark">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Evaluation Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">2nd-Phase, 60-63 days</p>
                                </div>
                            </div>

                            <div id="employmentSixty"></div>

                        </div>

                        <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-info">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Evaluation Collection</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">2nd-Phase, 90-95 days</p>
                                </div>
                            </div>

                            <div id="employmentNinety"></div>

                        </div>

                         <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-success">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Evaluation Regularization</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">120-127 days</p>
                                </div>
                            </div>

                            <div id="employmentRegularization"></div>

                        </div>

                        <div class="col-xl-4 col-sm-6">
                            <div class="card border overflow-hidden card-border-danger">
                                <div class="card-header text-center">
                                    <h6 class="card-title mb-0"><i class="ri-gift-line align-middle me-1 lh-1"></i> Contract Expired</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0 text-center">The contract shall expire after the final services have been rendered.</p>
                                </div>
                            </div>

                            <div id="employmentExpiredContract"></div>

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

    <div class="offcanvas offcanvas-end border-0" tabindex="-1" data-bs-backdrop="static" id="idNewEmployeeForm">
        <div class="d-flex align-items-center bg-primary bg-gradient p-3 offcanvas-header">
            <div class="me-2">
                <h5 class="mb-1 text-white" id="app_id" style="display: none;">0</h5>
                <h5 class="mb-1 text-white" id="idNewEmployeeFormTitle">New Employee Information</h5>
            </div>

            <button type="button" class="btn-close btn-close-white ms-auto" id="customizerclose-btn" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div data-simplebar class="h-100">
                <div class="p-4">
                    <!-- <h6 class="fs-md mb-1">Layout</h6>
                    <p class="text-muted fs-sm">Choose your layout</p> -->

                    <div class="row">

                        <div class="col-md-12">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-xxl-6">
                                        <label class="form-label">First Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_fname" placeholder="Enter First Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <label class="form-label">Family Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_lname" placeholder="Enter Family Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Gender Identity</label>
                                            <select class="form-select" id="app_gender">
                                                <option value="Male" selected>Male</option>
                                                <option value="Female">Female</option>
                                                <option value="LGBT">LGBT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div class="row">
                                            <label class="form-label">School Attaintment</label>
                                            <div class="col-lg-3">
                                                <select class="form-select" id="app_schlID"></select>
                                            </div>
                                            <div class="col-lg-3">
                                                <select class="form-select" id="app_schYear"></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <label class="form-label">School Achievement, <code>Please entry "None"</code></label>
                                        <p id="app_schdID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchAchievement" placeholder="Search School Achievement">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getAchievementDiv">
                                            <ul class="list-unstyled chat-list" id="getAchievement">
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

                                    <div class="col-xxl-6">
                                        <label class="form-label">School Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_schName" placeholder="Enter School Name">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <div>
                                            <label for="cleave-phone" class="form-label">Mobile Number</label>
                                            <input type="text" class="form-control" id="cleave-phone" placeholder="(xxx)xxx-xxxx" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Applied Date</label>
                                            <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Applied Date" id="app_appliedDate" value="<?php echo date('d M, Y'); ?>">
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <label class="form-label">Applied Position</label>
                                        <p id="app_appliedFor" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchPosition" placeholder="Search Applied Position">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getPositionDiv">
                                            <ul class="list-unstyled chat-list" id="getPosition">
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
                                    
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Application Remark</label>
                                            <select class="form-select" id="app_atypeID"></select>
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Employee Notation</label>
                                            <textarea class="form-control" id="app_about" rows="3" placeholder="Enter Description or notation about the Employee"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        
                    </div>
                    
                </div>
            </div>

        </div>
        <div class="offcanvas-footer border-top p-3 text-center">
            <div class="row">
                <div class="col-6">
                    <button type="button" class="btn btn-danger w-100" id="customizerclose-btn" data-bs-dismiss="offcanvas" aria-label="Close">Close Form</button>
                </div>
                <div class="col-6">
                    <a href="#!" class="btn btn-primary w-100" id="idEmployeeSaveUpdate">Save & Update</a>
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
    <script src="../assets/js/app.js"></script>
    <script src="../assets/hris.js/core_employment_contractingMonitoring.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>