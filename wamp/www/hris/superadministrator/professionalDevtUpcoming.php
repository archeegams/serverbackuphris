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
    <title>Upcoming • Professional Devt.</title>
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
                                <h4 class="mb-sm-0">Upcoming Professional Development</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Training & Dev</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center flex-wrap gap-3">
                                        <div class="flex-grow-1">
                                            <h3 class="card-title mb-0">LIST OF EVENTS</h3>
                                        </div>
                                        <div>
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" class="btn btn-success" id="employmenttrainingdetailsBtn"><i class="ph-plus-circle align-middle me-1"></i> New</button>
                                                <!-- <button type="button" class="btn btn-primary" id=""><i class="ph-plus-circle align-middle me-1"></i> View All</button> -->
                                                <!-- <button type="button" data-toast data-toast-text="Welcome Back! This is a Toast Notification" data-toast-gravity="bottom" data-toast-position="right" data-toast-className="primary" data-toast-duration="3000" data-toast-close="close" data-toast-style="style" class="btn btn-light w-xs ">Default</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar 
                                    style="max-height: 300px;">
                                    <ul class="list-unstyled chat-list" id="employmenttrainingdetails">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                <h5 class="mt-2">" Uh oh, No Upcoming Events "</h5>
                                                                <p class="text-muted mb-0">We did not find any Training and Seminar Programs.</p>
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

                            <div class="card">
                                <div class="card-body bg-primary">
                                    <div class="d-flex align-items-center flex-wrap gap-3">
                                        <div class="flex-grow-1">
                                            <h3 class="card-title mb-0 text-white" id="mtd_particular">Particular Development</h3>
                                            <h3 id="emptp_emptdID" style="display: none;">0</h3>
                                        </div>
                                        <div>
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" class="btn btn-secondary" id="employmenttrainingdetailsParticipant"><i class="ph-plus-circle align-middle me-1"></i> New Participant</button>
                                                <button type="button" class="btn btn-success" id="employmenttrainingdetailsParticipant"><i class="ph-printer align-middle me-1"></i> Print</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar 
                                    style="max-height: 350px;">
                                    <ul class="list-unstyled chat-list" id="employmenttrainingparticipants">
                                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                            <div>
                                                <div class="card rounded-0 border-bottom border-top border-dashed">
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body">
                                                            <div class="text-center py-5">
                                                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                <h5 class="mt-2">" Uh oh, No Participant Found "</h5>
                                                                <p class="text-muted mb-0">We did not find any Participant for this Training and Seminar Programs.</p>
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

            <div class="modal fade" id="employmenttrainingdetailsModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employmenttrainingdetailsTitle"></h5>
                            <p id="emptd_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Program Title</label>
                                            <select class="form-select" id="emptd_mtdID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Period Start & End</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="empws_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empws_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Scope • About</label>
                                            <textarea class="form-control" id="emptd_scope" rows="3" placeholder="Enter Scope or About this Program"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Lecturer • Guest Speaker</label>
                                            <textarea class="form-control" id="emptd_speaker" rows="2" placeholder="Enter Lecturer • Guest Speaker"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Program Venue</label>
                                            <textarea class="form-control" id="emptd_address" rows="2" placeholder="Enter Program Venue or Location"></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Program Remarks</label>
                                            <select class="form-select" id="emptd_status">
                                                <option value="active">Active</option>
                                                <option value="cancelled">Cancelled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="employmenttrainingdetailsClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="employmenttrainingdetailsSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 

            <div class="modal fade" id="employmenttrainingdetailsModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-calendar-event-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="employmenttrainingdetailsModalConfirmationTitle">Ready to Submit</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employmenttrainingdetailsModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="employmenttrainingdetailsModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="employmenttrainingdetailsModalConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="employmenttrainingdetailsModalConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employmenttrainingdetailsModalConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="employeeParticipantModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employeeParticipantModalTitle"></h5>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <label class="form-label">Search Participant</label>
                                        <p id="emped_schdID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee • Participant">
                                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 290px;" id="idSearchEmployeeDiv">
                                            <ul class="list-unstyled chat-list" id="getEmployee">
                                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                    <div>
                                                        <div class="card rounded-0 border-bottom border-top border-dashed">
                                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                                <div class="card-body">
                                                                    <div class="text-center py-5">
                                                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                        <h5 class="mt-2">" Uh oh, No Participants "</h5>
                                                                        <p class="text-muted mb-0">We did not find any Participant for this Training and Seminar Programs.</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-muted">Note : Please select the Exact Name of Participants, <br><code>Once selected automatically send notification to the Participants.</code></label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="employeeParticipantModalClose">Close Participant Form</button>
                                            <!-- <button type="submit" class="btn btn-primary" id="modalemploymenteducationSave">Save & Update Information</button> -->
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="employeeParticipantModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <!-- <i class="ri-user-3-line display-5 text-success"></i> -->
                            <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                <img src="http://127.0.0.1/motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationID" style="display: none;">Deletion is Ready</h4>
                                <h4 class="mb-3">Participant</h4>
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employeeParticipantModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="employeeParticipantModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="text-white text-center" style="margin: auto;" id="employeeParticipantModalConfirmationRemoveTraining">New Remark Posting</h5>
                        </div>
                        <div class="modal-body text-center p-4">
                            <!-- <i class="ri-delete-bin-2-line display-5 text-danger"></i> -->
                            <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesourceRemove">
                                <img src="http://127.0.0.1/motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                            </div>
                            <div class="mt-4">
                                <!-- <h4 class="mb-3" id="employeeParticipantModalConfirmationRemoveTraining"></h4> -->
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationRemoveID" style="display: none;">0</h4>
                                <h4 class="mb-3">Delete Participant</h4>
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationRemoveName">Deletion is Ready</h4>
                                <!-- <h4 class="mb-3" id="employeeParticipantModalConfirmationRemoveTitle">is Ready for Deletion</h4> -->
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employeeParticipantModalConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="employeeParticipantModalConfirmationEdit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="text-white text-center" style="margin: auto;" id="employeeParticipantModalConfirmationEditTraining">New Remark Posting</h5>
                        </div>
                        <div class="modal-body text-center p-4">
                            <!-- <i class="ri-delete-bin-2-line display-5 text-danger"></i> -->
                            <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesourceEdit">
                                <img src="http://127.0.0.1/motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                            </div>
                            <div class="mt-4">
                                <!-- <h4 class="mb-3" id="employeeParticipantModalConfirmationRemoveTraining"></h4> -->
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationEditID" style="display: none;">0</h4>
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationEditTitle">Change to Remark</h4>
                                <h4 class="mb-3" id="employeeParticipantModalConfirmationEditName">Deletion is Ready</h4>
                                <div class="col-lg-12 mb-3">
                                    <select class="form-select" id="emptp_remarks">
                                        <option>Participant</option>
                                        <option>Guest Speaker</option>
                                    </select>
                                </div>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employeeParticipantModalConfirmationEditEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>









            

                     

            

            <div class="modal fade" id="idNewMasterfilePositionModalSaveModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-save-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idNewMasterfilePositionModalSaveModalTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idNewMasterfilePositionModalSaveModalEvent">Confirm</a>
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
                            <i class="ph ph-users display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="loadingTitle">Please Wait!</h4>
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

    <div class="offcanvas offcanvas-end border-0" tabindex="-1" data-bs-backdrop="static" id="idNewDesignation">
        <div class="d-flex align-items-center bg-primary bg-gradient p-3 offcanvas-header">
            <div class="me-2">
                <h5 class="mb-1 text-white" id="epos_id" style="display: none;">0</h5>
                <h5 class="mb-1 text-white" id="epos_mposID" style="display: none;">0</h5>
                <h5 class="mb-1 text-white" id="idNewDesignationTitle">New Designation Approval</h5>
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
                                        <div>
                                            <label class="form-label">Company</label>
                                            <select class="form-select" id="epos_compID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Profiling</label>
                                            <select class="form-select" id="epos_profID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="epos_status">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">Approval Position</label>
                                        <p id="epos_headmposID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchApprovalPosition" placeholder="Search Approval Position">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getApprovalPositionDiv">
                                            <ul class="list-unstyled chat-list" id="getApprovalPosition">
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
                                        <label class="form-label">Deputy Position</label>
                                        <p id="epos_deputymposID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchDeputyPosition" placeholder="Search Deputy Position">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getDeputyPositionDiv">
                                            <ul class="list-unstyled chat-list" id="getDeputyPosition">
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
                    <a href="#!" class="btn btn-primary w-100" id="idNewDesignationSave">Save & Update</a>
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
    <script src="../assets/hris.js/core_professionalDevtUpcoming.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>