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
    <title>Request Form - Monitoring</title>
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
                                <h4 class="mb-sm-0">Request Form Monitoring</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);">Budget Proposal</a>
                                        </li>
                                        <li class="breadcrumb-item active">Request Monitoring</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-body d-flex flex-column">
                            <div class="form-icon right">
                                <input type="text" class="form-control form-control-icon" id="searchRequestFormNumber" placeholder="Search Request Form Number">
                                <i class="bi bi-search text-muted align-bottom me-1"></i>
                            </div>
                        </div>

                        <div class="card-body" style="margin-top: -30px;">

                            <div class="col-lg-12">
                                <div class="text-center">
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-dark me-2"></i>Pending
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-info me-2"></i>Approval
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>Approved
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Dispproved
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="list-group nested-list nested-sortable" id="listofrequestformforapproval" style="margin-top: -1px;">
                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <div>
                                        <div class="card rounded-0 border-top border-dashed">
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
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="modalrequestforapproval" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content border-0">
                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalrequestforapprovalTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            <p id="brfi_brfhID" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-4 col">
                                                <div>
                                                    <p class="mb-0"><span id="requestFDate"><?php echo strtoupper(date('F d, Y')); ?></span></p>
                                                    <p class="mb-0">RF<span id="requestFNumber">24301901</span></p>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col">
                                                <div>
                                                    <p class="mb-0"><span id="supplierName">Supplier Name</span></p>
                                                    <p class="text-muted mb-0">
                                                        <span class="text-dark" id="billingpayment"></span>, <b class="text-dark" id="supplierAddress"></b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <div class="table-responsive" style="margin-top: -5px;">
                                                <table class="table table-striped" id="listofrequestiteminformation">
                                                    <thead>
                                                        <tr class="table-dark">
                                                            <td class="text-center" scope="col" style="width: 8%;">QTY</td>
                                                            <td class="text-center" scope="col" style="width: 8%;">UNIT</td>
                                                            <td class="text-start">PARTICULAR</td>
                                                            <td scope="col" class="text-end">PRICE</td>
                                                            <td scope="col" class="text-end">AMOUNT</td>
                                                            <td scope="col" class="text-end" style="width: 6%;"></td>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                            <div class="" style="margin-top: -18px;">
                                                <table class="table table-borderless table-nowrap align-middle mb-0 ms-auto" id="listofrequestiteminformationtotal" style="width:250px">
                                                    <tbody>
                                                        <tr class="fs-15">
                                                            <td scope="row">GRAND TOTAL</td>
                                                            <td class="text-end">0.00</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="col-lg-12" style="display: none;">
                                                <label id="tgrandtotal">0</label>
                                                <label id="dgrandtotal">0</label>
                                                <label id="rfitemcounter">0</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12" style="margin-top: -30px;">
                                        <div>
                                            <label class="form-label">Requested By:</label>
                                            <p class="form-label" id="employeeName">_</p>
                                        </div>
                                    </div>

                                </div>
                            </form>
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
    <script src="../assets/hris.js/core_budget_monthlyownRequestFormmonitoring.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>