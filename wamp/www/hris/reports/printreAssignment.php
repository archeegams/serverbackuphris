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
    <title>Re-Assignment - hris</title>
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
                            <!-- <div class="mt-0 mb-4">
                                <img src="../../motormate_hrms/dist/printHeader/header_motormate.png" class="card-logo" alt="logo light" width="100%">
                            </div> -->
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <img src="../assets/images/logo-light.png" class="card-logo" alt="logo light" height="75%">
                                </div>
                                <div class="flex-shrink-0 mt-sm-0 mt-3">
                                    <h6><span id="hrisSerial"></span></h6>
                                    <h6><a class="link-primary pull-right" id="hrisHRSerial"></a></h6>
                                    <h6><span class="text-dark fw-normal">Date Issued:</span> <span id="hrisDate"></span></h6>
                                </div>
                            </div>
                            <div class="mt-3">
                                <h6 class="text-dark text-uppercase fw-semibold mb-1">Human Resource Department</h6>
                                <p class="text-dark mb-1">Quirino-Hayes St. Barangay 37</p>
                                <p class="text-dark mb-1">City : Cagayan De Oro, 9000</p>
                                <p class="text-dark mb-1">Phone : (088) 857-1488 • 857-1489 • +63 9177941266</p>
                                <p class="text-dark mb-1">Email : corporatemgchrd@gmail.com</p>
                            </div>
                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <h6 class="fs-md" id="billing-name">To : All Concerned Personnel</h6>
                                        <p class="text-dark mb-1" id="">Subject : Re-Assignment / Tour of Duty</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <p class="text-dark mb-3" id="">This is to formally inform new work assignment of the following Personnel.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" style="width: 100%;">
                                <ul class="list-unstyled mb-0" id="idEmploymentReAssignment"></ul>
                            </div>

                            <div class="mt-0 pt-0">
                                <div class="row g-0">
                                    <div class="col-12">
                                        <p class="text-dark mb-0" id="">Please be guided accordingly. Thank You!</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <p class="text-dark text-uppercase mb-4">Prepared By</p>
                                        <h6 class="fs-md" id="EmpNamePrep"></h6>
                                        <p class="text-dark mb-0" id="mpos_particularPrep"></p>
                                    </div>
                                    <!--end col-->
                                    <div class="col-6">
                                        <p class="text-dark text-uppercase mb-4">Noted By</p>
                                        <h6 class="fs-md" id="EmpNameNoted"></h6>
                                        <p class="text-dark mb-0" id="mpos_particularNoted"></p>
                                    </div>
                                    <!--end col-->
                                </div><!--end row-->
                            </div>

                            <div class="card-header d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1"></h5>
                                <div class="flex-shrink-0">
                                    <p class="text-dark">cc: CRM,MAM,KMAC,CJAM,HR,All Department, All Heads, HR File</p>
                                </div>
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
    <script src="../assets/js/plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/app.js"></script>
    <script src="../assets/hris.js/core_printreAssignment.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>