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
    <title>Proposal | motormategroup.hris</title>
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
                    <!-- <hr class="border dashe"> -->

                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="mt-0 mb-4">
                                <img src="../../motormate_hrms/dist/header/header_motormateICT.png" class="card-logo" alt="logo light" width="100%">
                                <h6 class="text-uppercase fw-semibold mb-0" style="margin-top:30px;"></h6>

                                <p class="fs-md mb-0" ><?php echo strtoupper(date('F d, Y')); ?></p>
                                <p class="fs-md mb-0" style="margin-top:30px;"><b>CARLOS R. MACASARTE</b></p>
                                <p class="fs-md mb-0" >Chief Executive Officer</p>
                                <p class="fs-md mb-0" >Motormate Group of Companies</p>
                                <!-- <h5 class="fs-md mb-0">MOTORMATE MERCHANDISING CO., INC.</h5> -->
                                <p class="fs-md mb-0" style="margin-top:30px;">Dear Sir:</p>

                                <p class="fs-md mb-0" style="margin-top:30px;">I respectfully request your permission to approve the ICT Department Standard Rate that I proposed, which is indicated below.</p>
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
                                            <th style="width: 50px;" colspan="2" class="text-center">Software Developer & Programmer Team</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th class="fw-medium">Starting Rate, Probationary</th>
                                            <td class="text-end" width="30%">12,000.00 or (Minimum Rate + 5%)</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Regularization Rate</th>
                                            <td class="text-end" width="30%">14, 000.00</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Full Stack Developer, Junior Level 3+ Years of Exp.</th>
                                            <td class="text-end" width="30%">15, 000.00 - 18, 000.00</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Full Stack Developer, Senior Level 6+ Years of Exp.</th>
                                            <td class="text-end" width="30%">20, 000.00 - 30, 000.00</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Lead Developer or Team Lead, 8.5+ Years of Exp.</th>
                                            <td class="text-end" width="30%">35, 000.00 - 55, 000.00</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Chief Technical Officer (CTO), 15+ Years of Exp.</th>
                                            <td class="text-end" width="30%">60, 000.00 - 100, 000.00</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="table-responsive mt-4">
                                <table class="table table-bordered table-nowrap mb-0 align-middle" id="seriesheaderdetailslist">
                                    <thead>
                                        <tr class="table-light">
                                            <th style="width: 50px;" colspan="2" class="text-center">Network Administrator and Technical Team</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th class="fw-medium">Starting Rate, Probationary</th>
                                            <td class="text-end" width="30%">Minimum Rate</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">Regularization Rate</th>
                                            <td class="text-end" width="30%">Minimum Rate + 8%</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">System Administrator, Junior Level 2+ Years of Exp.)</th>
                                            <td class="text-end" width="30%">14,000.00 - 18, 000.00</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">System Administrator, Senior Level 5+ Years of Exp.)</th>
                                            <td class="text-end" width="30%">18, 500.00 on wards</td>
                                        </tr>
                                        <tr>
                                            <th class="fw-medium">System Architect (Certified in AZ-300, AZ-301 & AWS CSA, 8-10Years Exp.)</th>
                                            <td class="text-end" width="30%">35, 000.00 on wards</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            
                            <div>
                                <p class="mt-2 mb-0">If you have any further questions, please do not hesitate to contact me.</p>
                                <p class="fs-md mb-0" style="margin-top:30px;">Sincerely,</p>
                            </div>

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <h6 class="fs-md" id="createdName1">Archee B. Galamgam</h6>
                                        <p class="text-muted mb-0" id="createdPosition1">Senior Programmer</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <p class="text-muted text-uppercase mb-4">Noted By</p>
                                        <h6 class="fs-md" id="PostedName1">Marawell L. Caingin</h6>
                                        <p class="text-muted mb-0" id="PostedPosition1">Executive Operations Manager</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <p class="text-muted text-uppercase mb-4">Approved By</p>
                                        <h6 class="fs-md" id="createdName1">Carlos R Macasarte</h6>
                                        <p class="text-muted mb-0" id="createdPosition1">Chief Executive Officer</p>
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
    <!-- <script src="../assets/hris.js/core_printaccountableformTransmittal.js"></script> -->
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