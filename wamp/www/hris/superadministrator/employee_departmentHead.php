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
    <title>DepartmentHead | motormategroup.hris</title>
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
                                <h4 class="mb-sm-0">Department Head</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Directory</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex gap-3 align-items-center">
                                        <select class="form-select" aria-label="Default select" id="idCompany">
                                            <option id="0" selected>Select Your Company</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="idEmployeeDepartment">
                        <div class="chat-conversation p-1 p-lg-2" id="chat-conversation" data-simplebar>
                            <div id="elmLoader">
                                <div class="spinner-border text-primary avatar-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <div class="modal fade" id="idReAssignmentNewHeader" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idReAssignmentNewHeaderTitle"></h5>
                            <p id="empra_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-xxl-6">
                                        <div class="row">
                                            <label class="form-label">Memo Date • Portal Serial</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control text-center" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empra_periodDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control text-center" placeholder="Portal Serial" id="empra_serial" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">HRD Serial Memo</label>
                                            <input type="text" class="form-control text-center" placeholder="HRD Serial Memo" id="empra_localhrdSerial">
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <label class="form-label">ReAssignment Maker</label>
                                        <p id="empra_preparedBy" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchPreparedBy" placeholder="Search Employee ReAssignment Maker">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getPreparedByDIV">
                                            <ul class="list-unstyled chat-list" id="getpreparedBy">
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
                                        <label class="form-label">ReAssignment Noted</label>
                                        <p id="empra_notedBy" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchNotedBy" placeholder="Search Employee ReAssignment Noted">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getNotedByDIV">
                                            <ul class="list-unstyled chat-list" id="getnotedBy">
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
                                            <button type="submit" class="btn btn-primary" id="idReAssignmentNewHeaderSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idReAssignmentNewHeaderConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idReAssignmentNewHeaderConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idReAssignmentNewHeaderConfirmationSave">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- remove Reassignment  -->

            <div class="modal fade" id="removeReassignmentModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="removeReassignmentModalTitle">Data is Ready</h4>
                                <p class="text-muted mb-4" id="removeReassignmentModalID" style="display: none;">Data-Relation : " Please confirm "</p>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="removeReassignmentModalConfirmation">Confirm</a>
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










































            <div class="modal fade" id="modalNewEmploymentStatus" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalNewEmploymentStatusTitle">New Remark Posting</h5>
                            <p id="emps_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-xxl-6">
                                        <div class="row">
                                            <label class="form-label">Employee ID & Period Date</label>
                                            <div class="col-lg-6">
                                                <!-- <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Date" id="emps_periodDate" value="<?php echo date('d M, Y'); ?>"> -->
                                                <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="emps_periodDate" value="<?php echo date('m-d-Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control text-center text-success" placeholder="Employee ID" id="emps_appID" disabled>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Employment Status</label>
                                            <select class="form-select" id="emps_mesID"></select>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Notation</label>
                                            <textarea class="form-control" id="emps_particular" rows="3" placeholder="Enter Description or notation about the Employment Status"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalNewEmploymentStatusSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalNewEmploymentStatusConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalNewEmploymentStatusConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalNewEmploymentStatusConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalNewEmploymentStatusConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalNewEmploymentStatusConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalNewEmploymentStatusConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalNewEmploymentStatusConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- employment personal details --------------- -->

            <div class="modal fade" id="masterfileEmployeeSaveConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-6-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="masterfileEmployeeSaveConfirmationTitle">Alteration is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="masterfileEmployeeSaveConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- employment government number --------------- -->

            <div class="modal fade" id="employmentbenefitsSaveConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-government-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="employmentbenefitsSaveConfirmationTitle">Alteration is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="employmentbenefitsSaveConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- Employment Work Status--------------- -->

            <div class="modal fade" id="modalEmpWorkStatus" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalEmpWorkStatusTitle">New Remark Posting</h5>
                            <p id="empws_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-xxl-6">
                                        <div class="row">
                                            <label class="form-label">Period Start & End</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="empws_periodStart" value="<?php echo date('d M, Y'); ?>">


                                                <!-- <input type="text" class="form-control" placeholder="DD-MM-YYYY" id="emps_periodDate" value="<?php echo date('m-d-Y'); ?>"> -->
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empws_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Employment Category</label>
                                            <select class="form-select" id="getEmploymentCategory"></select>
                                        </div>
                                    </div>

                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Employment Type</label>
                                            <select class="form-select" id="empws_metID"></select>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6">
                                        <div>
                                            <label class="form-label">Notation</label>
                                            <textarea class="form-control" id="empws_particular" rows="3" placeholder="Enter Description or notation about the Employment Work Status"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalEmpWorkStatusSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEmpWorkStatusConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalEmpWorkStatusConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalEmpWorkStatusConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEmpWorkStatusConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalEmpWorkStatusConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalEmpWorkStatusConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalEmpWorkStatusConfirmationRemoveEvent">Confirm</a>
                                </div>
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

            <div class="modal fade" id="idConfirmationRemoveEmployee" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idConfirmationRemoveEmployeeID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idConfirmationRemoveEmployeeName"></h4>
                                <h4 class="mb-3" id="idConfirmationRemoveEmployeeTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please Confirm Deleted Forever"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationRemoveEmployeeEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idConfirmationUpdateEmployee" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-user-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idConfirmationUpdateEmployeeName"></h4>
                                <h4 class="mb-2" id="idConfirmationUpdateEmployeeTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idConfirmationUpdateEmployeeEvent">Confirm</a>
                                </div>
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
    <script src="../assets/hris.js/core_employee_departmentHead.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>