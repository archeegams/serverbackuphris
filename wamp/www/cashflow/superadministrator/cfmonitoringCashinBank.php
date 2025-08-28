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
    <title>CiB Transaction | Finance</title>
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
                                <h4 class="mb-sm-0">Cash in Bank</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Masterfile</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h4 class="card-title mb-0 flex-grow-1" id="cashinbankName">Total Amount</h4>
                            <div class="flex-shrink-0">
                                <b class="text-dark" style="font-size: 25px;" id="cashinbankTotal">0.00</b>
                            </div>
                        </div>

                        <div class="card-body" style="margin-top: -10px;">
                            <div class="d-flex gap-1 align-items-center">

                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-3 mb-0">
                                            <div class="search-box flex-grow-1">
                                                <input type="text" class="form-control search" placeholder="Search Sub-category or something..." id="cibtransactionsearch">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-1 mb-0">
                                            <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="cibt_periodDateStart" value="<?php echo date('d M, Y'); ?>">
                                        </div>
                                        <div class="col-lg-1 mb-0">
                                            <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="cibt_periodDateEnd" value="<?php echo date('d M, Y'); ?>">
                                        </div>
                                        <div class="col-lg-2 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="mpbID">
                                                <option id="0" selected>CASH-in-BANK PASSBOOK</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="mpbtID">
                                                <option id="0" selected>ALL TYPE</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="mpbcID">
                                                <option id="0" selected>ALL CATEGORY</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="mpbscID">
                                                <option id="0" selected>ALL SUB-CATEGORY</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-1">
                                            <button class="btn btn-primary w-100 mb-0" id="idmpbscategorygeneratebtn"><i class="ri-file-zip-line align-bottom me-1"></i>Generate</button>
                                        </div>
                                        <div class="col-lg-1">
                                            <button class="btn btn-success w-100 mb-0" id="idmpbscategorynewbtn"><i class="ri-add-fill align-bottom me-1"></i>New</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="listofcashinbankTransaction" style="margin-top:-5px;"></div>

                    </div>
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idmasterfilepassbookModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white" id="idmasterfilepassbookModalTitle"></h5>
                            <p id="cibt_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Cash in Bank Passbook</label>
                                            <select class="form-select mb-0" aria-label="Default select" id="cibt_mpbID"></select>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <!-- <label class="form-label">Type</label> -->
                                                <select class="form-select mb-0" aria-label="Default select" id="cibt_mpbtID"></select>
                                            </div>
                                            <div class="col-lg-6">
                                                <!-- <label class="form-label">Category</label> -->
                                                <select class="form-select mb-0" aria-label="Default select" id="cibt_mpbcID"></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <!-- <label class="form-label">Sub-Category</label> -->
                                            <select class="form-select mb-0" aria-label="Default select" id="cibt_mpbscID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Particular</label>
                                            <textarea rows="5" class="form-control" id="cibt_particular" placeholder="Enter Particular (Deposited Number, Check Voucher)"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <label class="form-label">Date of Transaction</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Select Period Start" id="cibt_periodDate" value="<?php echo date('d M, Y'); ?>">
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label">Enter Amount</label>
                                                <input type="text" class="form-control text-end" id="cibt_amount" placeholder="Enter Amount" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="idmasterfilepassbookModalClose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idmasterfilepassbookModalSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmasterfilepassbookModalConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-bank-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmasterfilepassbookModalConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmasterfilepassbookModalConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmasterfilepassbookModalConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmasterfilepassbookModalConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="idmasterfilepassbookModalConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmasterfilepassbookModalConfirmationRemoveEvent">Confirm</a>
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
                            <!-- <i class="bi bi-check-circle display-5 text-success"></i> -->
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden disable-5">Loading...</span>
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
    <script src="../assets/hris.js/core_cfmonitoringCashinBank.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>