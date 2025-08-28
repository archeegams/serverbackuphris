<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['auth_secretkey'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title><?php echo $_SESSION['pypsEmployeeName']; ?> - hris</title>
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
    <link href="../assets/fonts/centurygothic/font.css" rel="stylesheet" type="text/css">

</head>

<body style="background-color: white;">

    <div class="container-fluid">
        
        <!-- <div class="row justify-content-center" style="font-family: Century Gothic; font-size: 13px; "> -->
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <!-- <div class="mt-0 mb-4">
                            <img src="../../motormate_hrms/dist/printHeader/header_motormate.png" class="card-logo" alt="logo light" width="100%">
                        </div> -->
                        <div class="mt-0 mb-4" id="printableHeader"></div>
                        <!-- <div class="mt-4">
                            <h6 class="text-dark text-uppercase fw-semibold mb-1"><?php echo strtoupper(date('F d, Y')); ?></h6>
                        </div> -->
                        <div class="mt-3">
                            <p class="text-muted mb-1">Employee : <b class="text-dark"><?php echo strtoupper($_SESSION['pypsEmployeeName']); ?></b></p>
                            <p class="text-muted mb-1">Subject : <b class="text-dark" id="pysubject">PAYSLIP</b></p>
                            <p class="text-muted mb-1">Payout Date : <b class="text-dark" id="payrolldate"><?php echo strtoupper(date('M d, Y')); ?></b></p>
                            <p class="text-muted mb-1">Period Cover : <b class="text-dark"><?php echo strtoupper(date('M d', strtotime($_SESSION['pypspayrollStart']))).' - '.strtoupper(date('M d, Y', strtotime($_SESSION['pypspayrollEnd']))); ?></b></p>
                        </div>

                        <div class="table-responsive mt-4">
                            <table class="table align-middle mb-0" id="showlistofpayrollpayslipdetails">
                                <thead>
                                    <tr class="table-dark">
                                        <td colspan="5" class="">
                                            SALARY & WAGES
                                        </td>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="table-responsive mt-2">
                            <table class="table align-middle mb-0" id="showlistofpayrolladdback">
                                <thead>
                                    <tr class="table-dark">
                                        <td colspan="5" class="">
                                            ADD BACK DEDUCTIONS
                                        </td>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="table-responsive mt-2">
                            <table class="table align-middle mb-0" id="showlistofmasterfilegoverment">
                                <thead>
                                    <tr class="table-dark">
                                        <td colspan="5" class="">
                                            GOVERNMENT CONTRIBUTION
                                        </td>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="table-responsive mt-2">
                            <table class="table align-middle mb-0" id="showlistofmasterfileforinoutdeduction">
                                <thead>
                                    <tr class="table-dark">
                                        <td colspan="5" class="">
                                            DEDUCTIONS
                                        </td>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="table-responsive mt-2">
                            <table class="table align-middle table-bordered mb-0" id="showtotalnetpay">
                                <tbody>
                                    <tr class="table-success">
                                        <td>
                                            TOTAL NET PAY
                                        </td>
                                        <td class="text-end">
                                            0.00
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 pt-2">
                            <div class="row g-3">
                                <div class="col-6">
                                    <p class="text-muted text-uppercase mb-4">Prepared By</p>
                                    <h6 class="fs-md" id="payrollincharge"><?php echo $_SESSION['hris_fullname']; ?></h6>
                                    <p class="text-muted mb-0">Payroll In-charge</p>
                                </div>

                                <div class="col-6">
                                    <p class="text-muted text-uppercase mb-4">Signature</p>
                                    <h6 class="fs-md"><?php echo strtoupper($_SESSION['pypsEmployeeName']); ?></h6>
                                    <p class="text-muted mb-0">Employee</p>
                                </div>

                            </div>
                        </div>

                        <div class="mt-4 pt-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <p class="text-muted mb-0">Note : this is system generated payslip #<b class="text-dark" id="prsserial">0</b></p>
                                    <p class="text-muted mb-0">Printed Date : <b class="text-dark">
                                        <?php
                                            date_default_timezone_set("Asia/Manila");  
                                            echo strtoupper(date('F d, Y h:iA')); 
                                        ?></b>
                                    </p>
                                </div>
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
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="mt-4">
                            <h4 class="mb-3">Please Wait!</h4>
                            <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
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
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printpayrollpayslip.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>