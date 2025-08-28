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
    <title><?php echo $_SESSION['sheetactivitiesEmpID'].'_'.$_SESSION['sheetactivitiesmtkaNm']; ?> - hris</title>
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
    <!-- <style type="text/css">
        hr {
            width: 20%;
            height: 2px;
            background-color: black;
        }
    </style> -->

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
                                <img src="../../motormate_hrms/dist/printHeader/header_certificate.png" class="card-logo" alt="logo light" width="100%">
                            </div>
                            <div class="text-center mt-2" style="">
                                <h5 style="font-size: 20px; margin-top: 30px;"><?php echo strtoupper($_SESSION['sheetactivitiesmtkaNm']); ?> SLIP</h5>
                            </div>

                            <div class="pt-1 text-end">
                                <b class="card-title" id="createdAt" style="text-align: justify; font-size: 14px;">Filed:</b>
                            </div>
                            <div class="pt-1 text-end">
                                Date Hired: <b class="card-title" id="iddateHired" style="text-align: justify; font-size: 14px;">Date Hired:</b>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="text-align: justify; font-size: 14px;">
                                    Employee: <b class="text-dark" id="idEmpName"><?php echo $_SESSION['hris_fullname']; ?></b>
                                </p>
                                <p class="mb-1" style="text-align: justify; font-size: 14px;">
                                    Company: <b class="text-dark" id="idCompName">-</b>
                                </p>
                                <p class="mb-1" style="text-align: justify; font-size: 14px;">
                                    Remaining Leave: <b class="text-dark" id="idDepartName"><?php echo $_SESSION['sheetactivitiesremleav']; ?> day(s)</b>
                                </p>
                            </div>

                            <div class="mt-0 pt-1">
                                <p class="mb-1" style="text-align: justify; font-size: 14px;">
                                    Date Range: <b class="text-dark" id="idDateRange">-</b>
                                </p>
                                <p class="mb-1"style="text-align: justify; font-size: 14px;">
                                    Reason: <b class="text-dark" id="idparticular">-</b>.
                                </p>
                            </div>

                            <div class="mt-4 pt-2" style="text-align: justify; font-size: 14px;">
                                <div class="row g-3">
                                    <div class="col-6" style="margin-top: 40px;"></div>
                                    <div class="col-6 text-center" style="margin-top: 30px;">
                                        <b class="text-dark mb-0" style="font-size: 14px; text-decoration: underline;"><?php echo $_SESSION['hris_fullname']; ?></b>
                                        <p class="mb-0" style="font-size: 14px;">Employee’s Signature over printed name</p>
                                    </div>
                                </div>
                            </div>

                            <p class="text-dark mb-5 mt-5" style="text-align: justify; font-size: 14px;">
                                Approved By:
                            </p>

                            <b class="fs-md" id="memployeeName" style="text-decoration: underline;">-</b>
                            <!-- <hr style="height: 2px; width: 250px; border: solid black 1px;" id="memployeeName"> -->
                            <p class="text-dark mb-5" style="text-align: justify; font-size: 14px;">Immediate Approval Manager</p>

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
                                <h4 class="mb-3">Please Wait!</h4>
                                <p class="mb-4"> Data-Relation : Retrieving Data from Server!.</p>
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
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printindividualtimesheetactivities.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
</body>

</html>