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
    <title><?php echo $_SESSION['lpelp_EmpID']; ?>_Authority & Consent - hris</title>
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
                            <!-- <div class="mt-0 mb-4">
                                <img src="../../motormate_hrms/dist/printHeader/header_certificate.png" class="card-logo" alt="logo light" width="100%">
                            </div> -->
                            <div class="mt-0 mb-4">
                                <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">Republic of the Philippines}<br>City of Cagayan de Oro City}</p>
                            </div>
                            <div class="text-center mt-2" style="">
                                <h5 style="font-size: 30px; margin-top: 30px;">AUTHORITY AND CONSENT</h5>
                            </div>

                            <div class="pt-1">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem; margin-top:20px;">
                                    &emsp;&emsp;&emsp;&emsp;I, <b class="text-dark"><?php echo $_SESSION['lpidEmpFullName']; ?></b> of legal age, single/married, Filipino, and a resident of <b class="text-dark"><?php echo $_SESSION['lpcurrentAddress']; ?></b> after having been sworn in accordance to law hereby depose and say:
                                </p>
                            </div>

                            <?php 

                                if($_SESSION['lpelp_totalDeduction'] == 0){

                                    echo '

                                        <div class="mt-4 pt-1" style="margin-left: 63px;">
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">1.</b>  That I am currently employed with <b class="text-dark">'.$_SESSION['lpcompName'].'</b> and have expressed my intention to resign/retire from employment effective <b class="text-dark">'.$_SESSION['lpelp_periodDateExt'].'</b>.
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">2.</b>  That I acknowledge that my rightful net separations pay is <b class="text-dark" style="text-decoration: underline">'.$_SESSION['lpelp_totalAmountWrd'].' (₱'.number_format($_SESSION['lpelp_totalAmount'],2).')</b>
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">3.</b>  That I hereby give full consent to, and in fact authorize, the company to deduct from my gross separation the above stated obligation and that the said deduction shall constitute as full payment for my indebtedness;
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">4.</b>   That I am executing this affidavit to attest to the veracity of the foregoing facts; and for whatever legitimate purpose this may serve.
                                            </p>
                                        </div>

                                    ';


                                }else{

                                    echo'

                                        <div class="mt-4 pt-1" style="margin-left: 63px;">
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">1.</b>  That I am currently employed with <b class="text-dark">'.$_SESSION['lpcompName'].'</b> and have expressed my intention to resign/retire from employment effective <b class="text-dark">'.$_SESSION['lpelp_periodDateExt'].'</b>.
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">2.</b>  That I acknowledge that my rightful net separations pay is <b class="text-dark" style="text-decoration: underline">'.$_SESSION['lpelp_totalAmountWrd'].' (₱'.number_format($_SESSION['lpelp_totalAmount'],2).')</b>
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">3.</b>  That I also acknowledge that I have an existing deduction direct to my salary in the amount of <b class="text-dark" style="text-decoration: underline">'.$_SESSION['lpelp_totalDeductionWrd'].' (₱'.number_format($_SESSION['lpelp_totalDeduction'],2).')</b>
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">4.</b>  That I hereby give full consent to, and in fact authorize, the company to deduct from my gross separation the above stated obligation and that the said deduction shall constitute as full payment for my indebtedness;
                                            </p>
                                            <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                                <b class="text-dark">5.</b>   That I am executing this affidavit to attest to the veracity of the foregoing facts; and for whatever legitimate purpose this may serve.
                                            </p>
                                        </div>

                                    ';

                                }


                             ?>

                                

                            <div class="mt-4 pt-1" style="margin-left: 80px;">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                    IN WITNESS WHEREOF, I have hereunto set my hand this <u><?php 
                                                    for ($i=0; $i < 60; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, at Cagayan de Oro City.
                                </p>
                            </div>

                            <div class="mt-4 pt-2" >
                                <div class="row g-3">
                                    <div class="col-6" style="margin-top: 40px;"></div>
                                    <div class="col-6 text-center" style="margin-top: 40px;">
                                        <b class="text-dark mb-0" style="font-size: 1rem;"><?php echo $_SESSION['lpidEmpFullName']; ?></b>
                                        <p class="mb-0" style="font-size: 1rem;">Affiant</p>
                                        <p class="mb-0" style="font-size: 1rem;">SSS No. <?php echo $_SESSION['lpelp_sssNumber']; ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-2" style="">
                                <h5 style="font-size: 20px; margin-top: 30px;">A C K N O W L E D G E M E N T</h5>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">REPUBLIC OF THE PHILIPPINESS)<br>City of Cagayan de Oro) S.S.</p>
                            </div>
                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;At the City of Cagayan de Oro, on the 
                                                <u><?php 
                                                    for ($i=0; $i < 40; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, personally appeared <u><?php 
                                                    for ($i=0; $i < 40; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, who established to me by satisfactory evidence to be the same person who executed the foregoing instrument, and acknowledged to me that the same is her free act and deed.
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">
                                    Doc. No. <u><?php 
                                            for ($i=0; $i < 22; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>&nbsp; <br>
                                    Page No. <u><?php 
                                            for ($i=0; $i < 21; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>&nbsp; <br>
                                    Book No. <u><?php 
                                            for ($i=0; $i < 21; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>&nbsp;  <br>
                                    Series of 20<u><?php 
                                            for ($i=0; $i < 17; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>&nbsp;
                                </p>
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
    <!-- <script src="../assets/js/plugins.js"></script> -->
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printemploymentInactiveWaiver.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
</body>

</html>