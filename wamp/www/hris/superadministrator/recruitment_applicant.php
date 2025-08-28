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
    <title>applicant - hris</title>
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
                                <h4 class="mb-sm-0">Applicant</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Recruitment</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-4">
                            <div class="card">
                                <div class="card-body d-flex flex-column">
                                    <div class="form-icon right">
                                        <input type="text" class="form-control form-control-icon" id="idSearchApplicant" placeholder="Search Applicant">
                                        <a href="#" id="idNewApplicant" data-bs-toggle="offcanvas" data-bs-target="#idNewApplicantForm" aria-controls="idNewApplicantForm">
                                            <i class="bi-plus-circle-fill text-success align-bottom me-1"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar 
                                    style="max-height: 500px;">
                                    <ul class="list-unstyled chat-list" id="getApplicant">
                                        <div class="acitivity-timeline acitivity-main" 
                                            data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                <h5 class="mt-2">Sorry! No Applicant Found</h5>
                                                                <p class="text-muted mb-0">We did not find any Applicant for you.</p>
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

                        <div class="col-xl-8">

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card overflow-hidden">
                                        <div class="card-body pt-3 mt-n0">
                                            <div class="text-center">
                                                <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                                    <img src="http://127.0.0.1/motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle object-fit-cover border-0 img-thumbnail user-profile-image">
                                                </div>
                                                <div class="mt-1">
                                                    <h5 id="idAppID" style="display: none;">0</h5>
                                                    <h5 id="idAppName">Applicant Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                    <p class="text-muted" id="idAppPosition">Position Applied For</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="row align-items-center g-3 mb-3">
                                        <div class="col-md order-1">
                                            <ul class="nav nav-pills arrow-navtabs nav-secondary gap-2 flex-grow-1" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-bs-toggle="tab" href="#informationTab" role="tab">
                                                        Overview
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#appTimeLine" role="tab">
                                                        Timeline
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- <div class="col-md-auto order-lg-2">
                                            <p id="idApplicantInfo" style="display: none;"></p>
                                            <a href="print.php" class="btn btn-primary"><i class="ri-user-line align-bottom"></i> New Applicant</a>
                                        </div> -->

                                    </div>

                                    <div class="tab-content">
                                        <div class="tab-pane active" id="informationTab" role="tabpanel">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-4">
                                                        <h5 class="card-title mb-3">About Me</h5>
                                                        <p class="mb-2" id="idapp_about">...</p>
                                                        <p class="mb-1" id="idapp_mobile">
                                                            <i class="bi bi-telephone-forward align-baseline me-1"></i> Mobile
                                                        </p>
                                                        <p class="mb-1" id="idapp_gender">
                                                            <i class="bi bi-person-check align-baseline me-1"></i> Gender
                                                        </p>
                                                        <p class="mb-1" id="idatype_particular">
                                                            <i class="bi bi-send-check align-baseline me-1"></i>
                                                             Application Type
                                                        </p>
                                                        <p class="mb-1" id="idcomp_name">
                                                            <i class="bi bi-building align-baseline me-1"></i>
                                                             Company Applied
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <h5 class="card-title mb-3">Education Attainment</h5>
                                                        <ul class="acitivity-timeline-2 list-unstyled mb-0">
                                                            <li>
                                                                <h6 class="fs-md" id="idschd_particular">School Details</h6>
                                                                <div class="d-flex align-items-center mb-3 gap-3">
                                                                    <p class="mb-0" id="idapp_schYear">
                                                                        <i class="bi bi-calendar align-baseline me-1"></i> Year
                                                                    </p>
                                                                    <p class="mb-0" id="idapp_schName">
                                                                        <i class="bi bi-buildings align-baseline me-1"></i> School Name
                                                                    </p>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="appTimeLine" role="tabpanel">
                                            <div class="card">
                                                <div class="card-header d-flex align-items-center">
                                                    <div class="flex-grow-1">
                                                        <p id="idApplicantInfo" style="display: none;"></p>
                                                        <h5 class="card-title mb-0">Applicant Activity</h5>
                                                    </div>
                                                    <div class="flex-shrink-0">
                                                        <div class="d-flex flex-wrap align-items-start gap-2">
                                                            <button type="button" class="btn btn-primary add-btn" id="idNewRemark"><i class="bi bi-plus-circle align-baseline me-1"></i> New Remark</button>
                                                            <!-- a href="#" class="btn btn-primary"><i class="ri-user-line align-bottom"></i> New Remark</a> -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="acitivity-timeline acitivity-main" 
                                                        id="applicanttimeline" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                        <div>
                                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                                <div class="card-body">
                                                                    <div class="text-center py-4">
                                                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                        <h5 class="mt-2">" Sorry! No TimeLine Activity Found "</h5>
                                                                        <p class="text-muted mb-0">We did not find any Activities.</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="idNewRemarkModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idActivityTitle">New Remark Posting</h5>
                            <p id="apptl_id" style="display: none;">0</p>
                            <p id="empd_id" style="display: none;">0</p>
                            <p id="tmpPosition" style="display: none;"></p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Applicat Remark</label>
                                            <select class="form-select" id="apptl_aremarkID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">Interview By</label>
                                        <p id="apptl_recommendBy" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchInterviewer" placeholder="Search Interviewer">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getInterviewerDiv">
                                            <ul class="list-unstyled chat-list" id="getInterviewer">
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
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Applicant ID & Date</label>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="apptl_interviewAt" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <input type="text" class="form-control text-center text-success" placeholder="Applicant ID" id="apptl_appIDTemp" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Applicant Notation</label>
                                            <textarea class="form-control" id="apptl_particular" rows="3" placeholder="Enter Description or notation about the applicant"></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="apptl_SaveUpdate">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>          

            <div class="modal fade" id="idConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-6-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationRemoveApplicant" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationRemoveApplicantID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idConfirmationRemoveApplicantName"></h4>
                                <h4 class="mb-3" id="idConfirmationRemoveApplicantTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please Confirm Deleted Forever"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationRemoveApplicantEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationUpdateApplicant" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idConfirmationUpdateApplicantName"></h4>
                                <h4 class="mb-2" id="idConfirmationUpdateApplicantTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationUpdateApplicantEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="idNewWorkStatusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idNewWorkStatusTitle"></h5>
                            <p id="empd_apptlID" style="display: none;">0</p>
                            <p id="empd_appID" style="display: none;">0</p>
                            <p id="empd_remark" style="display: none;">0</p>
                            <p id="HiredEmpID" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Applicant No</label>
                                                <input type="text" class="form-control text-center text-success" placeholder="Applicant ID" id="empd_appIDTemp" disabled>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Date Hired</label>
                                                <input type="text" class="form-control text-center text-success" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empd_effectiveDate" value="<?php echo date('d M, Y'); ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Company list</label>
                                                <select class="form-select" id="empd_companyID">
                                                    <option id="0" selected>Select Your Company</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Branch list</label>
                                                <select class="form-select" id="empd_branchID">
                                                    <option id="0" selected>Select Your Branch</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12" id="collgHiredPosition" style="display: none;">
                                        <label class="form-label">Hired Designation</label>
                                        <p id="empd_mposID" style="display: none;">0</p>
                                        <p id="idUserPrivilege" style="display: none;">employee</p>
                                        <!-- <p id="idPosType" style="display: none;"></p> -->
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchHiredPosition" placeholder="Search Designation">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getHiredPositionDiv">
                                            <ul class="list-unstyled chat-list" id="getHiredPosition">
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

                                    <div class="col-lg-12" id="getDepartmentDiv">
                                        <div>
                                            <label class="form-label">Department</label>
                                            <select class="form-select" id="empd_mdepID">
                                                <option id="0" selected>Select Your Department</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">Reported To (Managing Head 1)</label>
                                        <p id="empd_reportedTo" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchreportedTo" placeholder="Search Employee Reported To">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getreportedToDiv">
                                            <ul class="list-unstyled chat-list" id="getreportedTo">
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

                                    <div class="col-lg-12">
                                        <label class="form-label">Reported To (Managing Head 2)</label>
                                        <p id="empd_reportedTo2" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchreportedTo2" placeholder="Search Employee Reported To">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getreportedTo2Div">
                                            <ul class="list-unstyled chat-list" id="getreportedTo2">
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

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="mdep_SaveUpdate">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idNewConfirmationWorkStatus" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idNewConfirmationWorkStatusName"></h4>
                                <h4 class="mb-2" id="idNewConfirmationWorkStatusTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewConfirmationWorkStatusEvent">Confirm</a>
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

    <div class="offcanvas offcanvas-end border-0" tabindex="-1" data-bs-backdrop="static" id="idNewApplicantForm">
        <div class="d-flex align-items-center bg-primary bg-gradient p-3 offcanvas-header">
            <div class="me-2">
                <h5 class="mb-1 text-white" id="app_id" style="display: none;">0</h5>
                <h5 class="mb-1 text-white" id="idNewApplicantFormTitle">New Applicant Information</h5>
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
                                    <div class="col-lg-12">
                                        <label class="form-label">First Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_fname" placeholder="Enter First Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">Family Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_lname" placeholder="Enter Family Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Gender Identity</label>
                                            <select class="form-select" id="app_gender">
                                                <option value="Male" selected>Male</option>
                                                <option value="Female">Female</option>
                                                <option value="LGBT">LGBT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">School Attaintment</label>
                                            <div class="col-lg-6">
                                                <select class="form-select" id="app_schlID"></select>
                                            </div>
                                            <div class="col-lg-6">
                                                <select class="form-select" id="app_schYear"></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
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

                                    <div class="col-lg-12">
                                        <label class="form-label">School Name</label>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control" id="app_schName" placeholder="Enter School Name">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label for="cleave-phone" class="form-label">Mobile Number</label>
                                            <input type="text" class="form-control" id="cleave-phone" placeholder="(xxx)xxx-xxxx" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Applied Date</label>
                                            <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Applied Date" id="app_appliedDate" value="<?php echo date('d M, Y'); ?>">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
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
                                    
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Application Remark</label>
                                            <select class="form-select" id="app_atypeID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Applicant Notation</label>
                                            <textarea class="form-control" id="app_about" rows="3" placeholder="Enter Description or notation about the applicant"></textarea>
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
                    <a href="#!" class="btn btn-primary w-100" id="idApplicantSaveUpdate">Save & Update</a>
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
    <script src="../assets/hris.js/core_recruitment_applicant.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>