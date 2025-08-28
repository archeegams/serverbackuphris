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
    <title>Profile | motormategroup.hris</title>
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

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Profile</h4>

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
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <!-- <div class="d-flex mb-3">
                                        <div class="dropdown flex-shrink-0 ms-auto">
                                            <button class="btn btn-light btn-icon btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-share"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="#!"><i class="bi bi-facebook me-1 align-baseline"></i> Facebook</a></li>
                                                <li><a class="dropdown-item" href="#!"><i class="bi bi-whatsapp me-1 align-baseline"></i> Whatsapp</a></li>
                                                <li><a class="dropdown-item" href="#!"><i class="bi bi-instagram me-1 align-baseline"></i> Instagram</a></li>
                                            </ul>
                                        </div>
                                    </div> -->
                                    <div class="text-center border-bottom border-dashed pb-2" id="hris_header">
                                        <img id="hris_image">
                                        <div class="mt-3">
                                            <h5 id="hris_fullname"><i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="text-muted" id="hris_position"></p>
                                        </div>
                                    </div>

                                    <div class="border-bottom border-dashed py-4">
                                        <h5 class="card-title mb-3">About me</h5>
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-sm align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                        <td class="text-muted text-end"><label id=hris_datehired></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-calendar2-date"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_empstatusdesc"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_yearsservice"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-hand-index"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_employee_id"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bx bx-cake"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_birthdate"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_callsign"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-telephone-outbound"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_mobileNum"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_companyName"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_branchName"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                        <td class="text-muted text-end"><label id="hris_department"></label></td>
                                                    </tr>
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div><!--end card-->
                        </div><!--end col-->

                        <div class="col-xl-9">
                            <div class="row align-items-center g-3 mb-3">
                                <div class="col-md order-1">
                                    <ul class="nav nav-pills arrow-navtabs nav-secondary gap-2 flex-grow-1 order-2 order-lg-1" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="true">
                                                Overview
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#employmentStatus" role="tab" aria-selected="false" tabindex="-1">
                                                Employment Status
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#workStatus" role="tab" aria-selected="false" tabindex="-1">
                                                Work Status
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#designationPosition" role="tab" aria-selected="false" tabindex="-1">
                                                Designation • Reassignment
                                            </a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#startingRate" role="tab" aria-selected="false" tabindex="-1">
                                                Rate
                                            </a>
                                        </li> -->
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#familyTree" role="tab" aria-selected="false" tabindex="-1">
                                                Family Tree
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#licenses" role="tab" aria-selected="false" tabindex="-1">
                                                Licenses
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#workExperience" role="tab" aria-selected="false" tabindex="-1">
                                                Experiences
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#organization" role="tab" aria-selected="false" tabindex="-1">
                                                Organization
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#internalDocument" role="tab" aria-selected="false" tabindex="-1">
                                                Documents
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card">
                                <div class="tab-content">

                                    <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                        <!-- <div class="card-header">
                                            <h5 class="card-title mb-0">Personal Details</h5>
                                        </div> -->
                                        <div class="card-body">
                                            <div>
                                                <h5 class="card-title mb-3">Government Contribution</h5>
                                                <ul class="acitivity-timeline-2 list-unstyled mb-3" id="governmentcontributionNumber"></ul>
                                            </div>
                                            <div class="mb-4">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h5 class="card-title mb-3">Present Address</h5>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <p class="text-muted mb-0" id="currentAddress">It is a 3-year post-graduate course. To pursue MCA, you must be a graduate from a well-known university after completing 10+2 with Mathematics as a subject to apply for this course.</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <h5 class="card-title mb-3 mt-4 mt-lg-0">Permanent Address</h5>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <p class="text-muted mb-0" id="permanentAddress">It is a 3-year post-graduate course. To pursue MCA, you must be a graduate from a well-known university after completing 10+2 with Mathematics as a subject to apply for this course.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-4">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <h5 class="card-title mb-3">Other Information</h5>
                                                        <div class="d-flex flex-wrap gap-2" id="otherInformation"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <h5 class="card-title mb-3">Education Qualification</h5>
                                                <ul class="acitivity-timeline-2 list-unstyled mb-0" id="employmenteducation"></ul>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="employmentStatus" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Status</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentstatus" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Employment Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Employee Status.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!--end tab-pane-->
                                    <div class="tab-pane fade" id="workStatus" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Work Status</h5>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentworkstatus" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Work Status Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Employee Work Status.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end tab-pane-->
                                    <div class="tab-pane fade" id="designationPosition" role="tabpanel">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Employment Designation • Reassignment</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentdesignation" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Designation Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Employee Designation.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="tab-pane fade" id="startingRate" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employee Rate</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentrate" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Rate Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Rate.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
 -->
                                    <div class="tab-pane fade" id="familyTree" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Family Tree</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentfamilytree" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Family Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Family Tree.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="licenses" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Licenses</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentlicense" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Licenses Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Licenses.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="workExperience" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Work Experience</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentworkexperience" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Experience Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Employee Experience.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="organization" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Organization</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentorganization" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Organization Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Organization.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="internalDocument" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Internal Document</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmentdocument" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Document Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Internal Document.</p>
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

                        </div><!--end col-->
                    </div><!--end row-->

                </div><!-- container-fluid -->
            </div><!-- End Page-content -->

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

        </div><!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->

    <!-- JAVASCRIPT -->
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/plugins.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_profileDirectory.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>
</html>