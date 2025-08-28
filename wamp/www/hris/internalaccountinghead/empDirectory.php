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
    <title>Employee Directory - hris</title>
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
                                        <div id="listofmasterfilemployee"  style="margin-top: -5px;">
                                            <ul class="list-unstyled chat-list">
                                                <li class="list-group-item border-top border-dashed">
                                                    <div>
                                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                                            <div class="card-body text-center p-5">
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
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-xl-3">
                            <div class="card overflow-hidden">
                                <div>
                                    <img src="../assets/images/small/img-7.jpg" alt="" class="card-img-top profile-wid-img object-fit-cover" style="height: 100px;">
                                </div>
                                <div class="card-body pt-0 mt-n5">
                                    <div class="text-center" id="hris_header">
                                        <img id="hris_image" src="../../motormate_hrms/dist/img/temp.png" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                        <div class="mt-1">
                                            <h5 id="hris_fullname">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                            <p class="text-muted" id="hris_position" style="margin-top: -5px;">Designation</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body border-top">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-grow-1">
                                            <h5 class="card-title mb-0">Overview</h5>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-sm align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                    <td class="text-dark text-end"><label id=hris_datehired>•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-calendar2-date"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_empstatusdesc">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_yearsservice">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-hand-index"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_employee_id">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bx bx-cake"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_birthdate">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_callsign">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-telephone-outbound"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_mobileNum">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_companyName">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_branchName">•</label></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                    <td class="text-dark text-end"><label id="hris_department">•</label></td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="row align-items-center g-3 mb-3">
                                <div class="col-md order-1">


                                    <ul class="nav nav-pills arrow-navtabs nav-secondary gap-2 flex-grow-1 order-2 order-lg-1" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#tabemployeestatus" role="tab" aria-selected="false" tabindex="-1">
                                                Employment Status
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#tabemployeeworkstatus" role="tab" aria-selected="false" tabindex="-1">
                                                Work Status
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#tabemployeedesignation" role="tab" aria-selected="false" tabindex="-1">
                                                Reassignment
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card">
                                <div class="tab-content">

                                    <div class="tab-pane fade" id="tabemployeestatus" role="tabpanel">
                                        <!-- <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Status</h5>
                                            </div>
                                        </div> -->
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" id="showlistofemployeestatus" 
                                                data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">Data-Relation : To view Employee Status, simply search and click for the employee.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!--end tab-pane-->
                                    <div class="tab-pane fade" id="tabemployeeworkstatus" role="tabpanel">
                                        <!-- <div class="card-header d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-0">Employment Work Status</h5>
                                            </div>
                                        </div> -->

                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" id="showlistofemployeeworkstatus" 
                                                data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">Data-Relation : To view Employee Work Status, simply search and click for the employee.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end tab-pane-->
                                    <div class="tab-pane active" id="tabemployeedesignation" role="tabpanel">
                                        <!-- <div class="card-header">
                                            <h5 class="card-title mb-0">Employment Designation • Reassignment</h5>
                                        </div> -->
                                        <div class="card-body">
                                            <div class="acitivity-timeline acitivity-main" id="showlistofemployeedesignation" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <div>
                                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                                        <div class="card-body text-center p-5">
                                                            <div class="spinner-border text-success" role="status">
                                                                <span class="visually-hidden">Loading...</span>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                                                <p class="text-muted mb-0">Data-Relation : To view Employee Designation, simply search and click for the employee.</p>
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

    <!-- JAVASCRIPT -->
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/plugins.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_empDirectory.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>
</html>