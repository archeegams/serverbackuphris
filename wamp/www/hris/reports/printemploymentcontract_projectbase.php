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
    <title><?php echo $_SESSION['printmet_particular']; ?> Contract - hris</title>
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
            
            <!-- <div class="row justify-content-center" style="font-family: Century Gothic; font-size: 13px; "> -->
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                        <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>
                        <!-- <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button> -->
                    </div>
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            
                            <div class="mt-0 mb-4" id="headerLink"></div>

                            <div class="text-center mt-2 mb-4" style="">
                                <h5 style="font-size: 20px; margin-top: 30px;" id="contractDescription">CONTRACT OF EMPLOYMENT</h5>
                            </div>

                            <p class="text-dark mb-3">
                                DATE : <b id="periodDateStarted">-</b>
                            </p>

                            <div class="tab-content">
                                <div class="tab-pane active" id="description" role="tabpanel">
                                    <div class="mt-3">
                                        <p class="text-dark mb-1">
                                            EMPLOYEE : <b id="idHiredName">-</b>
                                        </p>
                                        <p class="text-dark mb-4">
                                            ADDRESS : <b id="idHiredCity">-</b>
                                        </p>
                                    </div>

                                    <p class="text-dark mb-3">
                                        Dear <b id="empLastName"></b>;
                                    </p>


                                    <p class="text-dark mb-3">
                                        This is to inform you that effective <b id="periodStart"></b> to <b id="periodEnd"></b> your service engaged by <b id="companyName"></b> to work on following projects:
                                    </p>

                                    <p class="text-dark mb-3">
                                        Your <b id="empr_period"></b> of compensation for eight-hour work-day, from 8:00 AM to 5:00 PM (15 mins. morning rest, 15 mins. afternoon rest included), is (P <b id="empr_basic"></b>), Monday through Saturday.
                                    </p>

                                    <p class="text-dark mb-3">
                                        It is understood that the Management has the authority to terminate you if your performance is not satisfactory or if you will commit violations to the company policy. The employer will issue a 15 days’ notice to the employee stating the reasons of termination.
                                    </p>

                                    <p class="text-dark mb-3">
                                        Earlier completion of the project, task or undertaking, your services shall be automatically be considered terminated upon expiration of the period above specified without need of further notice.
                                    </p>

                                    <p class="text-dark mb-3">
                                        For duration of your project employment, you agree to render overtime service or work on specified holidays and rest days if necessary to the completion of the project heretofore mentioned to meet urgent needs of <b id="companyName1"></b>
                                    </p>

                                    <p class="text-dark mb-3">
                                        During the entire period of your employment, you shall abide by all the existing Company Policy of <b id="companyName2"></b>. If you agree to the foregoing terms and conditions of your project employment, please sign on the space above your printed name.
                                    </p>

                                    <p class="text-dark mb-5 mt-5">
                                        Truly yours,
                                    </p>

                                    <h6 class="fs-md" id="empmakerName">-</h6>
                                    <p class="text-muted mb-2" id="empmakerPosition">Human Resource Department</p>
                                    <!-- <h6 class="fs-md"><?php echo $_SESSION['hris_fullname']; ?></h6> -->
                                    <!-- <p class="text-muted mb-5"><?php echo $_SESSION['hris_position']; ?></p> -->
                                    <hr>
                                   
                                    <p class="text-dark mb-0">
                                        I HEREBY CERTIFY that I have read and fully understood the terms and conditions of the foregoing Project Employment Contract and/or the contents thereof having been read and explained to me in my own dialect and hereby accept them accordingly.
                                    </p>

                                    <p class="text-dark mb-5 mt-5">
                                        EMPLOYEE:
                                    </p>
                                    <h6 class="fs-md" id="overPrintName" style="text-decoration: underline;"></h6>
                                    <p class="text-muted mb-0">Print name and Signature</p>
                                    <p class="text-muted mb-0">Date:</p>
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
    <script src="../assets/hris.js/core_printemploymentcontract_projectbase.js"></script>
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