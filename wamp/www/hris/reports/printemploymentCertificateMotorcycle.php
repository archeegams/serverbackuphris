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
    <title><?php echo $_SESSION['printcertificatemccSerial']; ?> Reports - hris</title>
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
                                <img src="../../motormate_hrms/dist/printHeader/header_certificate.png" class="card-logo" alt="logo light" width="100%">
                            </div>
                            <div class="text-center mt-2" style="">
                                <h5 style="font-size: 30px; margin-top: 30px;">CERTIFICATE OF EMPLOYMENT</h5>
                            </div>

                            <div class="pt-1">
                                <h6 class="card-title" style="margin-top:20px;">To whom it may concern:</h6>
                                <p class="text-muted mb-2" style="text-align: justify; font-size: 1rem; margin-top:20px;">&emsp;&emsp;&emsp;&emsp;This is to certify that <b class="text-dark" id="empnamefirst"> _ </b> is currently employed with <b class="text-dark" id="empcompanyName"> _ </b>, having the position as <b class="text-dark" id="empdesignation"> _ </b>. Thus, his employment herein is in Regular Basis.</p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="text-muted mb-2" style="text-align: justify; font-size: 1rem;">&emsp;&emsp;&emsp;&emsp;The stated name herein has been employed with the company <b class="text-dark" id="periodDate"></b>.</p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="text-muted mb-2" style="text-align: justify; font-size: 1rem;">&emsp;&emsp;&emsp;&emsp;Following record of violation shows below as recorded in our HRIS are as follows:</p>
                            </div>

                            <div class="mt-4 pt-1 text-center">
                                <h6 class="" style="font-size: 1rem;">Violations, Tardiness, Absences & No in & No out</h6>
                                <!-- <p class="" style="font-size: 1rem;">" Due to the system being down, no record can be provided "</p> -->
                            </div>

                            <div class="mt-4 mb-4 text-center">
                                <div class="alert alert-danger mb-0" style="margin-top:-15px;">
                                    <span class="fw-semibold" style="font-size: 1rem;">NOTES:</span>
                                    <span style="font-size: 1rem;">Due to the system being down, no record can be provided.
                                    </span>
                                </div>
                            </div>

                            <!-- <div class="mt-2 pt-1">
                                <p class="text-muted mb-2" style="text-align: justify; font-size: 1rem;" id="secondparagraph"></p>
                            </div> -->

                            <div class="mt-4 pt-1">
                                <p class="text-muted mb-2" style="text-align: justify; font-size: 1rem;">&emsp;&emsp;&emsp;&emsp;This certification is issued upon the request of <b class="text-dark" id="empnamesecond"> _ </b> for <b class="text-dark" id="emppurpose"> _ </b>.</p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="text-muted mb-6" style="text-align: justify; font-size: 1rem; margin-top: 25px;" id="givendate"></p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="text-muted mb-1" style="margin-top: 25px; font-size: 1rem;">Certified True and Correct:</p>
                            </div>

                            <div class="mt-4 pt-2" >
                                <div class="row g-3">
                                    <div class="col-12" style="margin-top: 40px;">
                                        <!-- <p class="" id="empSignatoryName" style="font-size: 1rem;"></p> -->
                                        <b class="text-dark mb-0" style="font-size: 1rem;" id="empSignatoryName">HR Manager</b>
                                        <p class="text-muted mb-0" style="font-size: 1rem;">HR Manager</p>
                                        <p class="text-muted mb-0" style="font-size: 1rem;">SERIAL#<?php echo str_pad($_SESSION['printcertificateID'], 10, "0", STR_PAD_LEFT); ?></p>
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
                                <h4 class="mb-3">Please Wait!</h4>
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
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printemploymentCertificateMotorcycle.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
<!--     <script>
        const button = document.getElementById('download-button');

            function generatePDF() {
                // Choose the element that your content will be rendered to.
                const element = document.getElementById('invoice');
                // Choose the element and save the PDF for your user.
                html2pdf().from(element).save();
            }

            button.addEventListener('click', generatePDF);
    </script> -->
</body>

</html>