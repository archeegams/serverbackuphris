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
    <title>employee Record - hris</title>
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

                    <p id="config_category" style="display: none;"><?php echo $_SESSION['config_category']; ?></p>
                    <div class="row">
                        <div class="cFemplol-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                                <h4 id="datetoday" style="display: none;"><?php echo date('m-d-Y') ?></h4>
                                <h4 id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></h4>
                                <h4 class="mb-sm-0">Employee Information</h4>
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
                        <div class="col-lg-12">
                            <div class="card">
                                <p id="EmpID" style="display: none;">0</p>
                                <p id="EmpAppID" style="display: none;">0</p>

                                <div class="card-body d-flex flex-column">
                                    <div class="form-icon right">
                                        <input type="text" class="form-control form-control-icon" id="idSearchEmployee" placeholder="Search Employee">
                                        <i class="bi bi-search text-muted align-bottom me-1"></i>
                                    </div>
                                </div>

                                <div class="chat-message-list chat-call-list" data-simplebar 
                                    style="max-height: 235px; display: none;" id="idSearchEmployeeDiv">
                                    <ul class="list-unstyled chat-list" id="getEmployee">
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
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card overflow-hidden">
                                <div>
                                    <img src="../assets/images/small/img-7.jpg" alt="" class="card-img-top profile-wid-img object-fit-cover" style="height: 100px;">
                                </div>
                                <div class="card-body pt-0 mt-n5">
                                    <div class="text-center">
                                        <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                            <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                        </div>
                                        <div class="mt-1">
                                            <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="mb-1 text-muted" id="idEmpPosition">Designation</p>
                                            <p class="mb-1 text-muted" id="idEmpID" style="display: none;">0</p>
                                            <p class="mb-1 text-muted" id="idEmpCompanyID">ID #</p>
                                            <p class="mb-1 text-muted" id="me_emprID" style="display: none;">0</p>
                                            <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">

                            <div class="d-flex align-items-center flex-wrap gap-2 mb-4">
                                <ul class="nav nav-pills arrow-navtabs nav-secondary gap-2 flex-grow-1 order-2 order-lg-1" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="true">
                                            Personal Details
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#governmentControlNumber" role="tab" aria-selected="false" tabindex="-1">
                                            Government Ctrl Number
                                        </a>
                                    </li> -->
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
                                            Designation
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#startingRate" role="tab" aria-selected="false" tabindex="-1">
                                            Rate
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#educationAttainment" role="tab" aria-selected="false" tabindex="-1">
                                            Education
                                        </a>
                                    </li>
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
                                            Work Experience
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#organization" role="tab" aria-selected="false" tabindex="-1">
                                            Organization
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#internalDocument" role="tab" aria-selected="false" tabindex="-1">
                                            Internal Document
                                        </a>
                                    </li> -->
                                </ul>
                                <!-- <div class="flex-shrink-0 ms-auto order-1 order-lg-2">
                                    <a href="pages-profile-settings.html" class="btn btn-secondary"><i class="bi bi-pencil-square align-baseline me-1"></i> Edit Profile</a>
                                </div> -->
                            </div>
                            <div class="card">
                                <div class="tab-content">

                                    <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Personal Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <form action="javascript:void(0);">
                                                <div class="row">

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Salutation</label>
                                                            <select class="form-select" id="getSalutation">
                                                                <option id="0" selected>Select Your Salutation</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">First Name</label>
                                                            <input type="text" class="form-control" id="FName" placeholder="Enter your First Name" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Middle Name</label>
                                                            <input type="text" class="form-control" id="MName" placeholder="Enter your Middle Name" value="">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Last Name</label>
                                                            <input type="text" class="form-control" id="LName" placeholder="Enter your Last Name" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Gender</label>
                                                            <select class="form-select" id="me_gender">
                                                                <option value="" selected>Select Your Gender</option>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                                <option value="LGBT">LGBT</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Height</label>
                                                            <input type="text" class="form-control" id="me_height" placeholder="Enter your Height" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Phone Number</label>
                                                            <input type="text" class="form-control" id="cleave-phone" placeholder="(xxx)xxx-xxxx" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3">
                                                        <div class="mb-3">
                                                            <label for="cleave-date" class="form-label">Birth Date</label>
                                                            <input type="text" class="form-control" placeholder="MM-DD-YYYY" id="me_birthDate">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label for="iconInput" class="form-label">Email Address</label>
                                                            <div class="form-icon">
                                                                <input type="email" class="form-control form-control-icon" id="me_emailaddress" placeholder="example@gmail.com">
                                                                <i class="ri-mail-unread-line"></i>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">CallSign</label>
                                                            <input type="text" class="form-control text-success" id="CallSign" placeholder="Enter your Callsign" value="" disabled>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Birth Place</label>
                                                            <input type="text" class="form-control" id="me_birthPlace" placeholder="Enter your Birth Place" value="">
                                                        </div>
                                                    </div>
                                                    

                                                    <!-- <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Payroll Payment</label>
                                                            <input type="text" class="form-control text-success" id="me_atmNumber" placeholder="Payroll Bank" value="" disabled>
                                                        </div>
                                                    </div> -->

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Employment Category</label>
                                                            <input type="text" class="form-control text-primary" id="me_mecID" placeholder="Employment Category" value="" disabled>
                                                            <!-- <select class="form-select" id="getEmploymentCategory">
                                                            </select> -->
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Religion</label>
                                                            <select class="form-select" id="getReligion">
                                                                <option value="" selected>Select Your Religion</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Marital Status</label>
                                                            <select class="form-select" id="getMaritalStatus">
                                                                <option value="" selected>Select Your Civil Status</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3" id="maindenameDiv" style="display: none;">
                                                        <div class="mb-3">
                                                            <label class="form-label">Maiden Name</label>
                                                            <input type="text" class="form-control" id="MaidenName" placeholder="Enter your Maiden Name" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Blood Type</label>
                                                            <select class="form-select" id="getBloodType">
                                                                <option value="" selected>Select Your Blood Type</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Citizenship</label>
                                                            <select class="form-select" id="me_citizenship">
                                                                <!-- <option value="" selected>Select Your Citizenship</option> -->
                                                                <option id="1" selected>Filipino</option>
                                                                <option id="2">US</option>
                                                                <option id="3">Briton</option>
                                                                <option id="4">Saudi Arabian</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- present address code here  -->

                                                    <div class="mt-1 pb-3 d-flex">
                                                        <h5 class="card-title  mb-0">Present Address</h5>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Lot Street Block</label>
                                                            <input type="text" class="form-control" id="C_AddressBlkSt" placeholder="Enter your Lot Street Block" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Barangay</label>
                                                            <input type="text" class="form-control" id="C_AddressBrgy" placeholder="Enter your Barangay" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                City & Province</label>
                                                            <select class="form-select" id="getCityandProvincePresent">
                                                                <option value="" selected>Select Your City & Province</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">City</label>
                                                            <select class="form-select" id="empd_companyID">
                                                                <option value="" selected>Select Your City</option>
                                                            </select>
                                                        </div>
                                                    </div> -->

                                                    <!-- permanent address code here  -->

                                                    <div class="mt-1 pb-3 d-flex">
                                                        <h5 class="card-title  mb-0">Permanent Address</h5>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Lot Street Block</label>
                                                            <input type="text" class="form-control" id="P_AddressBlkSt" placeholder="Enter your Lot Street Block" value="">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Barangay</label>
                                                            <input type="text" class="form-control" id="P_AddressBrgy" placeholder="Enter your Barangay" value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                City & Province</label>
                                                            <select class="form-select" id="getCityandProvincePermanent">
                                                                <option value="" selected>Select Your City & Province</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="hstack gap-2 justify-content-end">
                                                            <button type="submit" class="btn btn-success" id="masterfileEmployeeSave">Save & Update Information</button>
                                                            <!-- <button type="button" class="btn btn-subtle-danger">Cancel</button> -->
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <!--end row-->
                                            </form>

                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="employmentStatus" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Status</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewEmploymentStatus"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                        <!-- <div class="card-header">
                                            <h5 class="card-title mb-0">Work Status</h5>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary">All Logout</button>
                                            </div>
                                        </div> -->

                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Work Status</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewWorkStatus"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                            <h5 class="card-title mb-0">Employment Designation</h5>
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

                                    <div class="tab-pane fade" id="educationAttainment" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Education Attainment</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewEducationAttainment"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" 
                                                id="employmenteducation" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                    <h5 class="mt-2">" Uh oh, No Education Found "</h5>
                                                                    <p class="text-muted mb-0">We did not find any Education Attainment.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="startingRate" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employee Rate</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewRate"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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

                                    <div class="tab-pane fade" id="familyTree" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Family Tree</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewFamilyTree"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewLicenses"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewWorkExperience"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewOrganization"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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

                                    <!-- <div class="tab-pane fade" id="internalDocument" role="tabpanel">
                                        <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Internal Document</h5>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-secondary" id="btnNewInternalDocument"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">New</span></button>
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
                                    </div> -->

                                    <!-- <div class="tab-pane fade" id="governmentControlNumber" role="tabpanel">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Government Control Number</h5>
                                        </div>
                                        <div class="card-body">
                                            <form action="javascript:void(0);">
                                                <div class="row">

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">TIN Number</label>
                                                            <input type="text" class="form-control" id="eben_tin" placeholder="Enter your TIN #" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Social Security System</label>
                                                            <input type="text" class="form-control" id="eben_sss" placeholder="Enter your SSS #" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Pag-ibig Number</label>
                                                            <input type="text" class="form-control" id="eben_pagibig" placeholder="Enter your Pag-ibig #" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">PhilHealth Number</label>
                                                            <input type="text" class="form-control" id="eben_health" placeholder="Enter your PhilHealth #" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="hstack gap-2 justify-content-end">
                                                            <button type="submit" class="btn btn-success" id="employmentbenefitsSave">Save & Update Information</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div> -->

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
            
            <?php include 'footer.php'; ?>

            <!-- ----------- employment status --------------- -->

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
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Employment Status</label>
                                            <select class="form-select" id="emps_mesID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Period Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="ta_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Employee No</label>
                                                <input type="text" class="form-control text-center text-success" placeholder="Employee ID" id="emps_appID" disabled>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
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
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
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
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Employment Category</label>
                                            <select class="form-select" id="getEmploymentCategory"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Notation</label>
                                            <textarea class="form-control" id="empws_particular" rows="3" placeholder="Enter Description or notation about the Employment Work Status"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Employment Type</label>
                                            <select class="form-select" id="empws_metID"></select>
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
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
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

            <!-- Employment Designation -->

            <div class="modal fade" id="modalemploymentdesignation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalemploymentdesignationTitle"></h5>
                            <p id="empd_id" style="display: none;">0</p>
                            <p id="empd_appID" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            
                                            <div class="col-lg-6">
                                                <label class="form-label">Applicant ID</label>
                                                <input type="text" class="form-control text-center text-success" placeholder="Applicant ID" id="empd_appIDTemp" disabled>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Date Hired</label>
                                                <input type="text" class="form-control text-center text-success" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empd_effectiveDate" value="<?php echo date('d M, Y'); ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">Company & Branch</label>
                                        <p id="empd_branchID" style="display: none;">0</p>
                                        <p id="empd_companyID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchCompanyBranch" placeholder="Search Company and Branch">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>

                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 235px; display:none;" id="getCompanyBranchDiv">
                                            <ul class="list-unstyled chat-list" id="getCompanyBranch">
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
                                        <label class="form-label">Designation</label>
                                        <p id="empd_mposID" style="display: none;">0</p>
                                        <p id="idUserPrivilege" style="display: none;">employee</p>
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
                                            <button type="submit" class="btn btn-primary" id="modalemploymentdesignationSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentdesignationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentdesignationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentdesignationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentdesignationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentdesignationConfirmationRemoveID" style="display: none;">0</h4>
                                <h4 class="mb-3" id="modalemploymentdesignationConfirmationRemoveEmpID" style="display: none;">0</h4>
                                <h4 class="mb-3" id="modalemploymentdesignationConfirmationRemoveEmpraID" style="display: none;">0</h4>
                                <h4 class="mb-3" id="modalemploymentdesignationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentdesignationConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- Employment Rate --------------- -->

            <div class="modal fade" id="modalEmploymentRate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalEmploymentRateTitle">New Remark Posting</h5>
                            <p id="empr_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Salary Type</label>
                                            <select class="form-select" id="empr_mrtID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Effective Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-week-number placeholder="Select Period Start" id="empr_periodDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Period</label>
                                                <select class="form-select" id="empr_period">
                                                    <option>Daily Rate</option>
                                                    <option>Hourly Rate</option>
                                                    <option>Package Rate</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Basic Cola</label>
                                                <input type="text" class="form-control" id="empr_cola" placeholder="Basic Cola" value="0" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Basic Salary</label>
                                                <input type="text" class="form-control" id="empr_basic" placeholder="Basic Salary" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalEmploymentRateSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEmploymentRateConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalEmploymentRateConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalEmploymentRateConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- Employment Experience--------------- -->

            <div class="modal fade" id="modelEmploymentworkExperience" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modelEmploymentworkExperienceTitle">New Remark Posting</h5>
                            <p id="empwe_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Recent Company</label>
                                            <input type="text" class="form-control" id="empwe_company" placeholder="Recent Company">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Recent Designation</label>
                                            <input type="text" class="form-control" id="empwe_position" placeholder="Recent Designation">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <label class="form-label">Period Start & End</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="empwe_periodStart" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period End" id="empwe_periodEnd" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Recent Status</label>
                                            <input type="text" class="form-control" id="empwe_status" placeholder="Recent Status like(Awol/Resign&Etc)">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Work Scope</label>
                                            <textarea class="form-control" id="empwe_scope" rows="3" placeholder="Enter Description or notation about your work scope"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modelEmploymentworkExperienceSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modelEmploymentworkExperienceConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modelEmploymentworkExperienceConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modelEmploymentworkExperienceConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modelEmploymentworkExperienceConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modelEmploymentworkExperienceConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modelEmploymentworkExperienceConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modelEmploymentworkExperienceConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- Employment Family Tree--------------- -->

            <div class="modal fade" id="modalemploymentfamilytree" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="employmentfamilytreeTitle">New Remark Posting</h5>
                            <p id="empft_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Family Relation</label>
                                            <select class="form-select" id="empft_mfrID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Full Name</label>
                                            <input type="text" class="form-control" placeholder="Full Name" id="empft_Name" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Birth Date</label>
                                                <input type="text" class="form-control" placeholder="MM-DD-YYYY" id="empft_dateBirth">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">School Level</label>
                                                <select class="form-select" id="empft_schlID"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Occupation</label>
                                            <textarea class="form-control" id="empft_occupation" rows="2" placeholder="Enter Description or notation about the Employment Work Status"></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="employmentfamilytreeSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentfamilytreeConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentfamilytreeConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentfamilytreeConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentfamilytreeConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentfamilytreeConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalemploymentfamilytreeConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentfamilytreeConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ----------- Employment License --------------- -->

            <div class="modal fade" id="modalemploymentlicense" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalemploymentlicenseTitle">New Remark Posting</h5>
                            <p id="empl_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Issued Date</label>
                                            <input type="text" class="form-control" placeholder="MM-DD-YYYY" id="empl_periodDate">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Licenses Type</label>
                                            <textarea class="form-control" id="empl_type" rows="2" placeholder="Enter License Type"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Description of Your License</label>
                                            <textarea class="form-control" id="empl_detail" rows="3" placeholder="Enter Ratings of Your License"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Ratings of Your License</label>
                                            <input type="text" class="form-control" placeholder="Ratings of Your License" id="empl_rating" value="">
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalemploymentlicenseSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentlicenseConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentlicenseConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentlicenseConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentlicenseConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentlicenseConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalemploymentlicenseConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentlicenseConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ----------- Employment New Organization --------------- -->

            <div class="modal fade" id="modalemploymentorganization" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalemploymentorganizationTitle">New Remark Posting</h5>
                            <p id="empo_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Date Member</label>
                                            <input type="text" class="form-control" placeholder="MM-DD-YYYY" id="empo_periodDate">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Organization Name</label>
                                            <textarea class="form-control" id="empo_particular" rows="2" placeholder="Enter Organization Name"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Rank of Organization</label>
                                            <input type="text" class="form-control" placeholder="Enter Rank of Organization" id="empo_rank" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalemploymentorganizationSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentorganizationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentorganizationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentorganizationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentorganizationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentorganizationConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalemploymentorganizationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentorganizationConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ----------- Employment Education --------------- -->

            <div class="modal fade" id="modalemploymenteducation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="modalemploymenteducationTitle">New Remark Posting</h5>
                            <p id="emped_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">School Level</label>
                                            <select class="form-select" id="emped_schlID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">Education Attaintment</label>
                                        <p id="emped_schdID" style="display: none;">0</p>
                                        <div class="card-body d-flex flex-column">
                                            <div class="form-icon right">
                                                <input type="text" class="form-control form-control-icon" id="idSearchAttaintment" placeholder="Search School Achievement">
                                                <i class="ri-search-line"></i>
                                            </div>
                                        </div>
                                        <div class="chat-message-list chat-call-list" data-simplebar 
                                            style="max-height: 202px; display:none;" id="getEducatuionAttaintmentDiv">
                                            <ul class="list-unstyled chat-list" id="getEducatuionAttaintment">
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
                                                <input type="text" class="form-control" id="emped_name" placeholder="Enter School Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">School Address</label>
                                            <textarea class="form-control" id="emped_address" rows="2" placeholder="Enter School Address"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Achievements</label>
                                            <textarea class="form-control" id="emped_achievement" rows="2" placeholder="Enter Achievements"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Period Date Start</label>
                                                <input type="text" class="form-control" placeholder="MM-YYYY" id="emped_periodStart">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Period Date End</label>
                                                <input type="text" class="form-control" placeholder="MM-YYYY" id="emped_periodEnd">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalEmpWorkStatusClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalemploymenteducationSave">Save & Update Information</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymenteducationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymenteducationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymenteducationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymenteducationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymenteducationConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalemploymenteducationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymenteducationConfirmationRemoveEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idDesignationSetDefault" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-bug-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idDesignationSetDefaultID" style="display: none;"></h4>
                                <h4 class="mb-2" id="idDesignationSetDefaultUserPrivilege" style="display: none;"></h4>
                                <h4 class="mb-2" id="idDesignationSetDefaultTitle">Are you sure you want to Set as Default?!</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idDesignationSetDefaultEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idWorkStatusSetDefault" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-bug-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idWorkStatusSetDefaultID" style="display: none;"></h4>
                                <h4 class="mb-2" id="idWorkStatusSetDefaultTitle">Are you sure you want to Set as Default?!</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idWorkStatusSetDefaultEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idEmploymentStatusSetDefault" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-bug-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-2" id="idEmploymentStatusSetDefaultID" style="display: none;"></h4>
                                <h4 class="mb-2" id="idEmploymentStatusSetDefaultTitle">Are you sure you want to Set as Default?!</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm to Continue..."</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idEmploymentStatusSetDefaultEvent">Confirm</a>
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
                            <i class="ri-checkbox-circle-line display-5 text-success"></i>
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
    <script src="../assets/hris.js/core_employment_information.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>