<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title><?php echo ucwords(strtolower($_SESSION['printmroTransName'])).'-'.strtoupper(date('Y-M-d',strtotime($_SESSION['printmroperiodStart']))).'*'.strtoupper(date('Y-M-d',strtotime($_SESSION['printmroperiodStart']))); ?> • Reports</title>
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
    <!-- <link href="../assets/fonts/centurygothic/font.css" rel="stylesheet" type="text/css"> -->

</head>

<body style="background-color: white;">

    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                        <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>
                        <!-- <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button> -->
                    </div>
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="mt-0 mb-4">
                                <img src="../../motormate_hrms/dist/header/header_motormateTSD.png" class="card-logo" alt="logo light" width="100%">
                            </div>
                            
                            <!-- <div class="d-flex">
                                <div class="flex-grow-1">
                                    <img src="../assets/images/logo-light.png" class="card-logo" alt="logo light" height="75%">
                                </div>
                                <div class="flex-shrink-0 mt-sm-0 mt-3">
                                    <h6><span class="text-muted fw-normal">Period Start:</span> <span id="PeriodCoverStart"></span></h6>
                                    <h6><span class="text-muted fw-normal">Period End:</span> <span id="PeriodCoverEnd"></span></h6>
                                </div>
                            </div> -->

                            <div class="table-responsive mt-4">
                                <table class="table table-bordered align-middle mb-0" id="mroTransactionlistInformation">
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="table-responsive mt-0">
                                <table class="table table-bordered align-middle mb-0" id="mroTransactionlistdetails">
                                    <thead style="border: 1px solid #d6d8de">
                                        <tr class="table-light">
                                            <th style="width: 25%;">CUSTOMER'S NAME</th>
                                            <th style="width: 5%;" class="text-center">MRO</th>
                                            <th style="width: 5%;" class="text-center">INVOICE</th>
                                            <th style="width: 8%;" class="text-center">MODEL</th>
                                            <th style="width: 50%;">JOB ORDER DESCRIPTION</th>
                                            <th style="width: 10%;"class="text-end">AMOUNT</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="border-top border-top-dashed mt-1" id="products-list-total">
                                <table class="table table-borderless align-middle mb-0 ms-auto" id="mroTransactionlistdetailsAmount" style="width:250px">
                                    <tbody></tbody>
                                </table>
                            </div>


                            <div class="mt-2 pt-2">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <p class="text-muted text-uppercase mb-5">Prepared By</p>
                                        <h6 class="fs-md"><?php echo $_SESSION['hris_fullname']; ?></h6>
                                        <p class="text-muted mb-0"><?php echo $_SESSION['hris_position']; ?></p>
                                        <p class="text-muted mb-0">Date Printed : 
                                            <?php 
                                                date_default_timezone_set("Asia/Manila"); 
                                                echo strtoupper(date('Y-m-d h:iA')); 
                                            ?>  
                                        </p>
                                    </div>
                                    <div class="col-6" style="display: none;">
                                        <p class="text-muted text-uppercase mb-5">Receptionist</p>
                                        <h6 class="fs-md" id="receptionistName"></h6>
                                        <!-- <p class="text-muted mb-0" id="PostedPosition"></p> -->
                                    </div>
                                </div><!--end row-->
                            </div>

                        </div>
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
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
    <!-- <script src="../assets/js/plugins.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <!-- <script src="../assets/js/hris.app.js"></script> -->
    <script src="../assets/hris.js/core_printtransactionbyDateRangeDetails.js"></script>
    <!-- <script src="../assets/hris.js/check_session.js"></script> -->
    <!-- <script src="../assets/hris.js/check_counter.js"></script> -->

</body>

</html>