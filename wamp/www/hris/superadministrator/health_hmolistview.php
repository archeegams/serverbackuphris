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
    <title>HMO Overview - hris</title>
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
                                <h4 class="mb-sm-0">HMO Overview</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Benefits</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row g-4">
                                        <div class="col-lg-3 col-sm-6">
                                            <div class="border-end-sm">
                                                <div class="d-flex align-items-center gap-2 mb-4">
                                                    <div class="avatar-xs flex-shrink-0">
                                                        <div class="avatar-title bg-body-secondary text-primary border border-primary-subtle rounded-circle">
                                                            <i class="bi bi-file-earmark-text"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted mb-0">Total Member</p>
                                                    </div>
                                                </div>
                                                <h3 class="mb-0"><span class="counter-value" data-target="8956">0</span> <small class="text-success fs-xs fw-normal ms-1"><i class="bi bi-arrow-up align-baseline"></i> 12.09%</small></h3>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6">
                                            <div class="border-end-lg">
                                                <div class="d-flex align-items-center gap-2 mb-4">
                                                    <div class="avatar-xs flex-shrink-0">
                                                        <div class="avatar-title bg-body-secondary text-success border border-success-subtle rounded-circle">
                                                            <i class="bi bi-patch-check-fill"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted mb-0">Active Employee</p>
                                                    </div>
                                                </div>
                                                <h3 class="mb-0"><span class="counter-value" data-target="4519">0</span> <small class="text-success fs-xs fw-normal ms-1"><i class="bi bi-arrow-up align-baseline"></i> 6.57%</small></h3>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6">
                                            <div class="border-end-sm">
                                                <div class="d-flex align-items-center gap-2 mb-4">
                                                    <div class="avatar-xs flex-shrink-0">
                                                        <div class="avatar-title bg-body-secondary text-warning border border-warning-subtle rounded-circle">
                                                            <i class="bi bi-clock-history"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted mb-0">Active Dependents</p>
                                                    </div>
                                                </div>
                                                <h3 class="mb-0"><span class="counter-value" data-target="2648">0</span> <small class="text-success fs-xs fw-normal ms-1"><i class="bi bi-arrow-up align-baseline"></i> 4.07%</small></h3>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-4">
                                                    <div class="avatar-xs flex-shrink-0">
                                                        <div class="avatar-title bg-body-secondary text-danger border border-danger-subtle rounded-circle">
                                                            <i class="bi bi-file-earmark-text"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted mb-0">Retired Employee</p>
                                                    </div>
                                                </div>
                                                <h3 class="mb-0"><span class="counter-value" data-target="871">0</span> <small class="text-danger fs-xs fw-normal ms-1"><i class="bi bi-arrow-down align-baseline"></i> 3.49%</small></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>      
                            </div>
                        </div>
                    </div>

                    <div class="row" id="invoiceList">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex flex-column">
                                    <div class="row align-items-center g-3">
                                        <div class="col-xxl-10 col-lg-12 me-auto">
                                            <div class="search-box">
                                                <input type="text" class="form-control search" placeholder="Search for invoice, date, client or something...">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <select class="form-select" id="listofmasterfileYears" style="font-size: 12px;">
                                                <option value="<?php echo date('Y'); ?>"><?php echo date('Y'); ?></option>
                                            </select>
                                            <label id="idTodayYear" style="display: none"><?php echo date('Y'); ?></label>
                                        </div>
                                        <div class="col-lg-1 col">
                                            <button class="btn btn-success w-100 mb-0" id="idbtnprint"><i class="ri-printer-line align-bottom me-1"></i>Print</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body mt-3">
                                    <div class="table-responsive table-card">
                                        <table class="table table-nowrap mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="tableCheck">
                                                            <label class="form-check-label" for="tableCheck"></label>
                                                        </div>
                                                    </th>
                                                    <th scope="col">Id</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Total</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="tableCheck01">
                                                            <label class="form-check-label" for="tableCheck01"></label>
                                                        </div>
                                                    </td>
                                                    <td><a href="#" class="fw-semibold">#VL2110</a></td>
                                                    <td>William Elmore</td>
                                                    <td>07 Oct, 2021</td>
                                                    <td>$24.05</td>
                                                    <td><span class="badge bg-success">Paid</span></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-light">Details</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="tableCheck02">
                                                            <label class="form-check-label" for="tableCheck02"></label>
                                                        </div>
                                                    </td>
                                                    <td><a href="#" class="fw-semibold">#VL2109</a></td>
                                                    <td>Georgie Winters</td>
                                                    <td>07 Oct, 2021</td>
                                                    <td>$26.15</td>
                                                    <td><span class="badge bg-success">Paid</span></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-light">Details</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="tableCheck03">
                                                            <label class="form-check-label" for="tableCheck03"></label>
                                                        </div>
                                                    </td>
                                                    <td><a href="#" class="fw-semibold">#VL2108</a></td>
                                                    <td>Whitney Meier</td>
                                                    <td>06 Oct, 2021</td>
                                                    <td>$21.25</td>
                                                    <td><span class="badge bg-danger">Refund</span></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-light">Details</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="tableCheck04">
                                                            <label class="form-check-label" for="tableCheck04"></label>
                                                        </div>
                                                    </td>
                                                    <td><a href="#" class="fw-semibold">#VL2107</a></td>
                                                    <td>Justin Maier</td>
                                                    <td>05 Oct, 2021</td>
                                                    <td>$25.03</td>
                                                    <td><span class="badge bg-success">Paid</span></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-light">Details</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row align-items-center mt-4 pt-3" id="pagination-element">
                                        <div class="col-sm">
                                            <div class="text-muted text-center text-sm-start">
                                                Showing <span class="fw-semibold">10</span> of <span class="fw-semibold">15</span> Results
                                            </div>
                                        </div>
                                        <div class="col-sm-auto mt-3 mt-sm-0">
                                            <div class="pagination-wrap hstack justify-content-center gap-2">
                                                <a class="page-item pagination-prev disabled" href="#">
                                                    Previous
                                                </a>
                                                <ul class="pagination listjs-pagination mb-0"></ul>
                                                <a class="page-item pagination-next" href="#">
                                                    Next
                                                </a>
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

            <div class="modal fade" id="modalemploymentHMO" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white text-center" id="modalemploymentHMOTitle"></h5>
                            <p id="ehmo_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">HMO Category</label>
                                            <select class="form-select" id="ehmo_mbhID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">HMO Name</label>
                                            <input type="text" class="form-control" placeholder="Enter HMO Name" id="ehmo_EmpName">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">HMO Number</label>
                                                <input type="text" class="form-control" placeholder="Enter HMO Number" id="ehmo_particular">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" id="ehmo_category">
                                                    <option value="employee" selected>Employee</option>
                                                    <option value="dependents">Dependents</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Membership Date</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-week-number data-date-format="d M, Y" placeholder="Select Membership Date" id="dfo_periodDate" value="<?php date_default_timezone_set("Asia/Manila"); echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" id="ehmo_status">
                                                    <option value="active" selected>Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                            <button type="submit" class="btn btn-primary" id="modalemploymentHMOSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentHMOConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-text-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentHMOConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentHMOConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalemploymentHMOConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalemploymentHMOConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalemploymentHMOConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalemploymentHMOConfirmationRemoveEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_health_hmolistview.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>