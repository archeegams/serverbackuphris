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
    <title>company Designation - hris</title>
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

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include 'header.php'; ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">

                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">company Designation</h4>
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

                    <div class="card">

                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-7">
                                    <div class="search-box flex-grow-1">
                                        <input type="text" class="form-control search mb-1" placeholder="Search Designation or something..." id="searchdesignation">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <label id="comp_id" style="display: none;">0</label>
                                    <select class="form-select mb-1" aria-label="Default select" id="selectlistofmasterfilecompanyonly">
                                        <option id="0" selected>COMPANY</option>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <button class="btn btn-primary w-100 mb-1" id="newbtnDesignation">
                                        <i class="bi bi-plus-lg align-baseline"></i> New Designation
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="margin-top: -10px;">
                            <ul class="list-unstyled chat-list" id="showlistofmasterfiledesignation">
                                <!-- <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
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
                                </div> -->
                            </ul>
                        </div>
                        
                    </div>

                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="modallistofmasterfiledesignation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modallistofmasterfiledesignationTitle"></h5>
                            <p id="epos_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-7">
                                                <label class="form-label">Designation</label>
                                                <p id="epos_mposID" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control text-primary form-control-icon" id="searchmaindesignation" placeholder="Search New Designation">
                                                        <i class="ri-search-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <label class="form-label">Privileges</label>
                                                <select class="form-select" id="epos_confCategory">
                                                    <!-- <option value="superadministrator">Super Administrator</option> -->
                                                    <option value="employee">Employee Staff</option>
                                                    <option value="boardofdirector">Board of Director</option>
                                                    <option value="hrmanager">Human Resources Manager</option>
                                                    <option value="hrmanagerpmo">Personnel Management Manager</option>
                                                    <option value="hrdiscipline">Human Resources Discipline</option>
                                                    <option value="hrpayroll">Human Resources Payroll</option>
                                                    <option value="hrtimekeeping">Human Resources Timekeeping</option>
                                                    <option value="hrdliaison">Human Resources Liaison</option>
                                                    <option value="hrdemployment">HR Recruitment & Employment</option>
                                                    <option value="hrhealthbenefits">HR Health & Benefits</option>
                                                    <option value="hrtrainingdevs">HR Training & Development</option>
                                                    <option value="corporatemanager">Corporate Head/Manager</option>
                                                    <option value="branchhead">Branch Head/Manager</option>
                                                    <option value="budgetandassethead">Budget And Asset Manager</option>
                                                    <option value="departmenthead">Department Head/Manager</option>
                                                    <option value="rohdivisionmanager">ROH/Area/Divison Manager</option>
                                                    <option value="internalaudit">Audit Employee Staff</option>
                                                    <option value="internalaudithead">Audit Head/Manager</option>
                                                    <option value="internalaccounting">Accounting Employee Staff</option>
                                                    <option value="internalaccountinghead">Accounting Head/Manager</option>
                                                </select>
                                            </div>
                                            <div class="chat-message-list chat-call-list" data-simplebar 
                                                style="max-height: 202px; display:none;" id="showlistofmainmasterfiledesignationDiv">
                                                <ul class="list-unstyled chat-list" id="showlistofmainmasterfiledesignation">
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
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <label class="form-label">Department</label>
                                                <select class="form-select" aria-label="Default select" id="selectlistofmasterfiledepartmentwithcompany">
                                                    <option selected>Select Your Profiling</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Profiling</label>
                                                <select class="form-select" aria-label="Default select" id="selectlistofmasterfileprofiling">
                                                    <option selected>Select Your Profiling</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <label class="form-label">Designation Type</label>
                                                <select class="form-select" aria-label="Default select" id="selectlistofmasterfilepositiontype">
                                                    <option selected>Select Your Designation Type</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Designation Status</label>
                                                <select class="form-select" id="epos_status">
                                                    <option value="active" selected>Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <label class="form-label">Immediate Approval Designation</label>
                                                <p id="epos_headmposID" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="immediatedesignation" placeholder="Search company Designation">
                                                        <i class="ri-search-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Direct/General Manager Approval Designation</label>
                                                <p id="epos_deputymposID" style="display: none;">0</p>
                                                <div class="card-body d-flex flex-column">
                                                    <div class="form-icon right">
                                                        <input type="text" class="form-control form-control-icon" id="directgeneraldesignation" placeholder="Search Designation Deputy">
                                                        <i class="ri-search-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="showimmediatedesignationDiv">
                                                <ul class="list-unstyled chat-list" id="showimmediatedesignation">
                                                    <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                                                        <div id="elmLoader">
                                                            <div class="spinner-border text-primary avatar-sm" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </ul>
                                            </div>
                                            <div class="chat-message-list chat-call-list" data-simplebar 
                                                style="max-height: 202px; display:none;" id="showdirectgeneraldesignationDiv">
                                                <ul class="list-unstyled chat-list" id="showdirectgeneraldesignation">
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
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modallistofmasterfiledesignationClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modallistofmasterfiledesignationSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modallistofmasterfiledesignationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ph ph-buildings-fill display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modallistofmasterfiledesignationConfirmationName"></h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modallistofmasterfiledesignationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modallistofmasterfiledesignationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modallistofmasterfiledesignationConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modallistofmasterfiledesignationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modallistofmasterfiledesignationConfirmationRemoveEvent">Confirm</a>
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
                            <div class="mt-2 pt-2">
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
    <script src="../assets/hris.js/core_employment_designation.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>