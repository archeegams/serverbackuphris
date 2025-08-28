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
    <title>Transmittal | AF</title>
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
                    </div>
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="mt-3 mb-4">
                                <h5 class="fs-md text-center mb-0">MOTORMATE MERCHANDISING CO., INC.</h5>
                                <h6 class="text-center text-uppercase fw-semibold mb-1">TRANSMITTAL FORM <b id="tmNumber"></b></h6>
                                <!-- <img src="../../motormate_hrms/dist/header/header_motormateAcctg.png" class="card-logo" alt="logo light" width="100%"> -->
                            </div>
                            <div class="mt-3">
                                <p class="text-muted mb-1" id="sh_serial"></p>
                                <p class="text-muted mb-1" id="sh_periodDate"></p>
                                <p class="text-muted mb-1" id="sh_compbranchIDFrom"></p>
                                <p class="text-muted mb-1" id="sh_compbranchIDTo"></p>
                            </div>

                            <div class="table-responsive mt-4">
                                <table class="table table-bordered table-nowrap mb-0 align-middle" id="seriesheaderdetailslist">
                                    <thead>
                                        <tr class="table-light">
                                            <th style="width: 50px;">#</th>
                                            <th >Accountable Form</th>
                                            <th class="text-center">Series Number</th>
                                            <th class="text-end">Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div>
                                <p class="mt-2 mb-0"> Notation : <b class="text-muted" id="sh_notation"></b></p>
                            </div>

                            <div class="mt-2 pt-2">
                                <div class="row g-3">
                                    <div class="col-4">
                                        <p class="text-muted text-uppercase mb-4">Prepared By</p>
                                        <h6 class="fs-md" id="createdName"></h6>
                                        <p class="text-muted mb-0" id="createdPosition"></p>
                                    </div>
                                    <div class="col-4">
                                        <p class="text-muted text-uppercase mb-4">Checked By</p>
                                        <h6 class="fs-md" id="PostedName"></h6>
                                        <p class="text-muted mb-0" id="PostedPosition"></p>
                                    </div>
                                    <div class="col-4 text-center">
                                        <p class="text-muted text-uppercase mb-4">Received By</p>
                                        <h6 class="fs-md" id=""></h6>
                                        <p class="text-muted mb-0" id=""></p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    <hr style="background-color: black">

                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="mt-0 mb-4">
                                <h5 class="fs-md text-center mb-0">MOTORMATE MERCHANDISING CO., INC.</h5>
                                <h6 class="text-center text-uppercase fw-semibold mb-1">TRANSMITTAL FORM <b id="tmNumber1"></b></h6>
                                <!-- <img src="../../motormate_hrms/dist/header/header_motormateAcctg.png" class="card-logo" alt="logo light" width="100%"> -->
                            </div>
                            <div class="mt-3">
                                <p class="text-muted mb-1" id="sh_serial1"></p>
                                <p class="text-muted mb-1" id="sh_periodDate1"></p>
                                <p class="text-muted mb-1" id="sh_compbranchIDFrom1"></p>
                                <p class="text-muted mb-1" id="sh_compbranchIDTo1"></p>
                            </div>

                            <div class="table-responsive mt-4">
                                <table class="table table-bordered table-nowrap mb-0 align-middle" id="seriesheaderdetailslist">
                                    <thead>
                                        <tr class="table-light">
                                            <th style="width: 50px;">#</th>
                                            <th >Accountable Form</th>
                                            <th class="text-center">Series Number</th>
                                            <th class="text-end">Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div>
                                <p class="mt-2 mb-0"> Notation : <b class="text-muted" id="sh_notation1"></b></p>
                            </div>

                            <div class="mt-2 pt-2">
                                <div class="row g-3">
                                    <div class="col-4">
                                        <p class="text-muted text-uppercase mb-4">Prepared By</p>
                                        <h6 class="fs-md" id="createdName1"></h6>
                                        <p class="text-muted mb-0" id="createdPosition1"></p>
                                    </div>
                                    <div class="col-4">
                                        <p class="text-muted text-uppercase mb-4">Checked By</p>
                                        <h6 class="fs-md" id="PostedName1"></h6>
                                        <p class="text-muted mb-0" id="PostedPosition1"></p>
                                    </div>

                                    <div class="col-4 text-center">
                                        <p class="text-muted text-uppercase mb-4">Received By</p>
                                        <h6 class="fs-md" id=""></h6>
                                        <p class="text-muted mb-0" id=""></p>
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
                                <h4 class="mb-3" id="loadingTitle">Please Wait!</h4>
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
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printaccountableformTransmittal.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
    <script>
        
        const button = document.getElementById('download-button');

        function generatePDF() {
            // Choose the element that your content will be rendered to.
            const element = document.getElementById('invoice');
            // Choose the element and save the PDF for your user.
            html2pdf().from(element).save();
        }

        button.addEventListener('click', generatePDF);

    </script>
</body>

</html>