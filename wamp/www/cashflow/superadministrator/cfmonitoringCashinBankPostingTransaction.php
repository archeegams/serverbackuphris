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
    <title>CiB Posting Transaction | Finance</title>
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
                                <h4 class="mb-sm-0">Cash in Bank Posting - Close Monthly Figure</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Transaction</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h4 class="card-title mb-0 flex-grow-1" id="cashinbankName">ENDING BALANCE</h4>
                            <div class="flex-shrink-0">
                                <b class="text-dark" style="font-size: 25px;" id="cashinbankTotal">0.00</b>
                                <b class="text-dark" style="font-size: 25px; display: none;" id="tcashinbankTotal">0</b>
                            </div>
                        </div>

                        <div class="card-header" style="margin-top: -10px;">
                            <div class="d-flex gap-1 align-items-center">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-3 mb-0">
                                            <p class="form-control" style="border: 0px;">BEGINNING BALANCE : 
                                                <b class="text-dark" id="totalbeginningbalance">0.00</b>
                                            </p>
                                            <p id="idtotalbeginningbalance" style="display: none;">0</p>
                                        </div>
                                        <div class="col-lg-1 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="listofYear">
                                                <option id="0" selected>YEAR</option>
                                            </select>
                                            <label id="tlistofYear" style="display: none;">0</label>
                                        </div>
                                        <div class="col-lg-2 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="listofMonth">
                                                <option id="0" selected>MONTH</option>
                                            </select>
                                            <label id="tlistofMonth" style="display: none;">01</label>
                                        </div>
                                        <div class="col-lg-3 mb-0">
                                            <select class="form-select mb-0" aria-label="Default select" id="mpbID">
                                                <option id="0" selected>CASH-in-BANK PASSBOOK</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1">
                                            <button class="btn btn-primary w-100 mb-0" id="idendingbalancegeneratebtn"><i class="ri-file-zip-line align-bottom me-1"></i>Generate</button>
                                        </div>
                                        <div class="col-lg-1">
                                            <button class="btn btn-secondary w-100 mb-0" id="idendingbalancepostingbtn"><i class="ri-file-zip-line align-bottom me-1"></i>T-Close</button>
                                        </div>
                                        <div class="col-lg-1">
                                            <button class="btn btn-success w-100 mb-0" id="idendingbalancenewbtn"><i class="ri-printer-line align-bottom me-1"></i>Print</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div id="listofcashinbankTransaction"></div>
                            <div class="table-responsive table-card" style="max-height: 585px;" id="tllistofcashinbankTransaction">
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:8%">DATE</th>
                                            <th>PARTICULAR</th>
                                            <th style="width:15%" class="text-end">DEPOSIT</th>
                                            <th style="width:15%" class="text-end">WITHDRAW</th>
                                            <th style="width:15%" class="text-end">BALANCE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="5" class="text-center">* please generate data *</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="idmasterfileendingbalancepostingconfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-zip-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmasterfileendingbalancepostingconfirmationTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmasterfileendingbalancepostingconfirmationEvent">Confirm</a>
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
    <script src="../assets/hris.js/core_cfmonitoringCashinBankPostingTransaction.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>