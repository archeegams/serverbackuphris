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

                            <div class="text-center mt-2" style="">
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
                                        We are pleased to inform you that we are engaging your services as <b id="empPosition"></b> effective <b id="periodStart"></b> to <b id="periodEnd"></b> with a <b id="empr_period"></b> of <b id="empr_basic"></b>. The following are the conditions of your employment with this Company:
                                    </p>

                                    <p class="text-dark mb-3">
                                        1. You shall be on probation for a period of six (6) months commencing on your first day of work with the Company. During your probationary employment, you will be working with us under observation to determine your fitness for regularization. Your conversion to permanent status shall be primarily conditioned and dependent upon your satisfactory service and performance of the work assigned to you and it is within the exclusive discretion of the Company to determine whether or not such service is satisfactorily performed and on your having successfully passed / complied with our company standards for regularization which include, among others, the following criteria: dependability, trustworthiness, efficiency, initiative, attitude towards work/ the public/ the Company, its officers and co-employees, cooperation, client response, judgment, punctuality, quality/ quantity of work, educability, articulateness and professionalism;
                                    </p>
                                    <p class="text-dark mb-3">
                                        2. The Company likewise reserves its rights to terminate your probationary employment, even prior to the expiration of your probationary period, for any of the just and authorized causes provided by existing law or for your having failed to satisfactorily meet and comply with the above-mentioned standards, conditions and requirements. In such event, you will be entitled to collect only your salary up to the end of working hours of the last day of your actual service;
                                    </p>
                                    <p class="text-dark mb-3">
                                        3. You are required to comply with all the existing rules, regulations and policies of the Company as well as those which may hereafter be issued, including but not limited to those governing order and discipline, honesty, safety and security, work assignments and standard operating procedures, use of Company properties and access to matters of confidentiality, and such other rules deemed necessary in the conduct of our business;
                                    </p>
                                    <p class="text-dark mb-3">
                                        4. This probationary employment does not entitle you to the benefits that is or may hereafter be granted only to regular and permanent employees, except those which the Company as a matter of policy and upon its discretion, extends to all employees regardless of status and to those provided by law;
                                    </p>
                                    <p class="text-dark mb-3">
                                        5. You agree that all record and documents of the Company and all information pertaining to its business and/or its affairs and that of its customers are absolutely confidential and unauthorized disclosure or reproduction of the same will not be made by you at any time during or after your employment.
                                    </p>

                                    <p class="text-dark mb-3">
                                        You agree that any breach of confidentiality will constitute sufficient ground for immediate termination of your employment for cause and/or civil and criminal liability;
                                    </p>

                                    <p class="text-dark mb-3">
                                        6. You agree to be assigned to any work or work station or branch of the Company for such periods as may be determined by the Company and whenever the service requires such assignments;
                                    </p>
                                    <p class="text-dark mb-3">
                                        7. In case you intend to resign from the Company, you are required to notify the Company at least thirty (30) days prior to the effectivity of your resignation, otherwise, failure on your part to do so will render you liable for liquidated damages. However, it is within the sole discretion of the Company whether or not to accept such resignation earlier than the expiration of said period.
                                    </p>
                                    <p class="text-dark mb-4">
                                        The company may not issue Separation Clearance for failure to follow 30 days’ notice of resignation. However, Certificate of Employment will be issued indicating the remaining accountabilities in the company.
                                    </p>
                                    <p class="text-dark mb-4">
                                        If you agree with the above terms and conditions, please indicate your conformity by signing on the space provided below for this purpose.
                                    </p>

                                    <p class="text-dark mb-5 mt-5">
                                        Very truly yours,
                                    </p>

                                    <h6 class="fs-md" id="empmakerName">-</h6>
                                    <p class="text-muted mb-5">Human Resource Department</p>
                                    <!-- <h6 class="fs-md"><?php echo $_SESSION['hris_fullname']; ?></h6> -->
                                    <!-- <p class="text-muted mb-5"><?php echo $_SESSION['hris_position']; ?></p> -->
                                    
                                   
                                    <p class="text-dark mb-0">
                                        I HEREBY CERTIFY that I have read and have fully understood the foregoing terms and conditions of my employment with the Company and that I accept the same completely.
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
    <script src="../assets/hris.js/core_printemploymentcontract_probationary.js"></script>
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