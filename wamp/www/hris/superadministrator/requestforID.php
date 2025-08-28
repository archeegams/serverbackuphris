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
    <title>Image Upload | ID Maker</title>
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
                        <div class="cFemplol-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Request ID</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Upload</li>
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
                                <div id="idSearchEmployeeDiv">
                                    <div id="getEmployee"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- <div class="card-header">
                                    <h5 class="card-title mb-0">Center Profile</h5>
                                </div> -->
                                <div class="card-body">
                                    <div class="card border-0 shadow-none mb-0">
                                        <div class="card-body rounded profile-basic" style="background-image: url('../assets/images/small/img-4.jpg');background-size: cover;"></div>
                                        <div class="card-body">
                                            <div class="mt-n5 text-center gap-2">
                                                <img src="../assets/images/users/avatar-1.jpg" id="" class="avatar-lg rounded-circle p-1 mt-n3 mx-auto">
                                            </div>
                                        </div>
                                        <div class="card-body pt-0">
                                            <div class="row justify-content-center gy-4">
                                                <div class="col-lg-5 text-center">
                                                    <h5 class="fs-xl">Edward Diana</h5>
                                                    <div class="mb-3 text-muted">
                                                        <i class="bi bi-geo-alt"></i> Phoenix, USA
                                                    </div>
                                                    <p>Product visual designer, expert in UI design</p>
                    
                                                    <div class="hstack gap-2 justify-content-center">
                                                        <button type="button" class="btn btn-success"><i class="ri-article-line align-bottom"></i> Print ID</button>
                                                        <button type="button" class="btn btn-info"><i class="ri-upload-2-line align-bottom"></i> Picture</button>
                                                        <button type="button" class="btn btn-danger"><i class="ri-upload-2-line align-bottom"></i> Signature</button>
                                                        <button type="button" class="btn btn-primary"><i class="ri-pencil-line align-bottom"></i> IofE</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </div><!--end col-->
                    </div>

                    <div class="row">

                        <div class="col-xl-9">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card overflow-hidden">

                                        <div class="row g-0">
                                            <div class="col-xl-3 col-md-4">
                                                <!-- <div id="idImageDiv"></div> -->
                                                <div class="card-body bg-info-subtle text-center learning-widgets d-flex align-items-center justify-content-center profile-user position-relative d-inline-block mx-auto" id="idImageDiv">
                                                    <img src="../assets/images/learning/react.png" alt="" class="avatar-lg" id="idEmployeeImageLarge">
                                                    <img src="../assets/images/learning/react.png" alt="" class="effect" id="idEmployeeImageEffect">
                                                </div>

                                                <div class="card-body bg-info-subtle text-center learning-widgets d-flex align-items-center justify-content-center profile-user position-relative d-inline-block mx-auto" id="idSignatureDiv">
                                                    <img src="../assets/images/learning/react.png" alt="" class="avatar-lg" id="idEmployeeImageLarge">
                                                    <img src="../assets/images/learning/react.png" alt="" class="effect" id="idEmployeeImageEffect">
                                                </div>

                                            </div>
                                            <div class="col-xl-9 col-md-8">
                                                <div class="card-body">
                                                    <h5 id="idEmployeeInfo" style="display: none;"></h5>
                                                    <div class="d-flex mb-3 align-items-center">
                                                        <div class="flex-grow-1">
                                                            <span class="badge bg-success-subtle text-success" id="idWorkStatus">Employee Status</span>
                                                        </div>
                                                        <div class="flex-shrink-0 fs-lg fw-medium">
                                                            <!-- $425.36 -->
                                                            <a href="javascript:void(0);" class="btn btn-primary" id="idPrint"><i class="ri ri-camera-lens-line align-bottom me-1"></i>Print ID</a>
                                                        </div>
                                                    </div>
                                                    <h5 class="text-truncate text-capitalize"><a href="apps-learning-overview.html" class="text-reset" id="idFullname">Employee Name</a></h5> 
                                                    <a class="text-reset" id="idEmpID" hidden>0</a>
                                                    <p class="text-muted">Incase of Emergency Information</p>
                                                    <ul class="d-flex align-items-center gap-2 flex-wrap list-unstyled mb-0">
                                                        <li>
                                                            <p class="text-muted mb-0" id="idIncaseName"><i class="bi bi-person-circle align-baseline text-primary me-1"></i> Fullname</p>
                                                        </li>
                                                        <li>
                                                            <p class="text-muted mb-0" id="idIncaseNumber"><i class="bi bi-telephone-inbound align-middle text-primary me-1"></i> Mobile</p>
                                                        </li>
                                                        <li>
                                                            <p class="text-muted mb-0" id="idIncaseAddress"><i class="bi bi-pin-angle align-middle text-primary me-1"></i> Address</p>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idNewICE" data-bs-toggle="tooltip" data-bs-title="Edit Incase of Emergency">
                                                                <i class="ri ri-pencil-line align-middle text-danger"></i>
                                                            </button>
                                                        </li>

                                                        
                                                    </ul>
                                                </div>
                                                <div class="card-body border-top border-dashed hstack align-items-center">
                                                    <div class="col-lg-12">
                                                        <div class="input-group">
                                                            <input type="file" id="fileImage" name="fileImage"  class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                                            <button class="btn btn-success" type="button" id="upload_fileImage">Upload Image</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body border-top border-bottom border-dashed hstack align-items-center">
                                                    <div class="col-lg-12">
                                                        <div class="input-group">
                                                            <input type="file" id="fileSignature" name="fileSignature"  class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                                            <button class="btn btn-primary" type="button" id="upload_fileSignature">Upload Signature</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="progress bg-primary-subtle progress-sm rounded-0" data-bs-toggle="tooltip">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="74" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div> -->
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

            <div class="modal fade fadeInRight" id="idIncaseofEmergencyForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-primary p-3">
                            <h5 class="modal-title text-white">Add Employee Incase of Emergency</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal"></button>
                            <p id="idIncaseID" hidden>0</p>
                        </div>
            
                       <!--  <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalgridLabel">Employee Incase of Emergency</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            
                        </div> -->

                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label for="iceFullName" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="iceFullName" placeholder="Enter Fullname">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label for="cleave-phone" class="form-label">Mobile Number</label>
                                            <input type="text" class="form-control" id="cleave-phone" placeholder="(xxx)xxx-xxxx" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label for="iceAddress" class="form-label">Location</label>
                                        <textarea class="form-control" id="iceAddress" rows="5" placeholder="Enter Address"></textarea>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-primary" id="idICESaveUpdate">Save & Update Information</button>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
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

            <div class="modal fade" id="idErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-muted"> Data-Relation : Please select Employee & Incase of Emergency!</p>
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
                            <i class="bi bi-check-circle display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : Please confirm to confirm Incase of Emergency?!</p>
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
                                <p class="text-muted"> Data-Relation : Only Images Allowed!</p>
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
    <script src="../assets/hris.js/core_requestforID.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>

</body>

</html>