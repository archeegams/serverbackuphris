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
    <title><?php echo $_SESSION['lpelp_EmpID']; ?>_Waiver & Quitclaim - hris</title>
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
                                <h5 style="font-size: 30px; margin-top: 30px;">WAIVER and QUITCLAIM</h5>
                            </div>

                            <div class="pt-1">
                                <h6 class="card-title" style="margin-top:20px;">KNOW ALL MEN BY THESE PRESENTS:</h6>
                                <p class="mb-2" style="text-align: justify; font-size: 1rem; margin-top:20px;">
                                    &emsp;&emsp;&emsp;&emsp;That I, <b class="text-dark"><?php echo $_SESSION['lpidEmpFullName']; ?></b> legal age, Filipino and with address at on my own free will, and for valuable consideration, hereby declare and manifest:
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;That I have ceased to be employed at <b class="text-dark"><?php echo $_SESSION['lpcompName']; ?></b> effective at the close of business hours of <b class="text-dark"><?php echo $_SESSION['lpelp_periodDateExt']; ?></b>.
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;That in connection with my former employment with <?php echo $_SESSION['lpcompName']; ?>, for valuable consideration <b class="text-dark"><?php echo $_SESSION['lpelp_totalAmountWrd']; ?></b> <b style="text-decoration: underline;">(₱<?php echo number_format($_SESSION['lpelp_totalAmount'],2) ?>)</b> these presents, I hereby release, waive and forever discharge <?php echo $_SESSION['lpcompName']; ?>, its officers, directors, representatives or employees from any actions for sums of money or other obligations arising from my previous employment with <?php echo $_SESSION['lpcompName']; ?> I acknowledge that I have received all amounts that are now or in the future maybe due me from <?php echo $_SESSION['lpcompName']; ?> I therefore undertake not to do any act prejudicial to the interest of <?php echo $_SESSION['lpcompName']; ?>, its branches, or its projects in the Philippines arising from my previous employment.
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;That I acknowledge that I have no cause of actions whatsoever, criminal, civil or otherwise against <?php echo $_SESSION['lpcompName']; ?>, its officers, its agents or representatives or project employees with respect to any matter arising from or cessation of my employment with <?php echo $_SESSION['lpcompName']; ?> I further warrant that I will institute no action and will not continue to prosecute, pending actions, if any against <?php echo $_SESSION['lpcompName']; ?>, its officers, agents or representatives or project employees.
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-2" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;In WITNESS WHEREOF, I have hereunto set my hand this 
                                                <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; day of <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, <u><?php 
                                                    for ($i=0; $i < 15; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; at <?php echo $_SESSION['lpcompName']; ?>, Quirino-Hayes St., Brgy 37, Cagayan de Oro City.
                                </p>
                            </div>

                            <div class="mt-4 pt-2" >
                                <div class="row g-3">
                                    <div class="col-6" style="margin-top: 40px;"></div>
                                    <div class="col-6 text-center" style="margin-top: 40px;">
                                        <b class="text-dark mb-0" style="font-size: 1rem;"><?php echo $_SESSION['lpidEmpFullName']; ?></b>
                                        <p class="mb-0" style="font-size: 1rem;">Employee’s Signature over printed name</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">Signed in the presence:</p>
                            </div>

                            <div class="mt-4 pt-2" >
                                <div class="row g-3">
                                    <div class="col-6 text-center" style="margin-top: 20px;">
                                        <b class="text-dark mb-0" style="font-size: 1rem;"><?php echo $_SESSION['lpmemployeeNameFirst']; ?></b>
                                    </div>
                                    <div class="col-6 text-center" style="margin-top: 20px;">
                                        <b class="text-dark mb-0" style="font-size: 1rem;"><?php echo $_SESSION['lpmemployeeNameSecond']; ?></b>
                                    </div>
                                </div><!--end row-->
                            </div>
                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">REPUBLIC OF THE PHILIPPINESS)<br><u><?php 
                                                    for ($i=0; $i < 52; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;) S.S.</p>
                            </div>
                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;BEFORE ME, this <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; day of <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; in <u><?php 
                                                    for ($i=0; $i < 30; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, personally appeared <b class="text-dark"><?php echo $_SESSION['lpidEmpFullName']; ?></b> Government Issued No. <u><?php 
                                                    for ($i=0; $i < 25; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;issued at <u><?php 
                                                    for ($i=0; $i < 40; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;on <u><?php 
                                                    for ($i=0; $i < 30; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, known to me to be acknowledge to me that the same is his/her free act and deed.
                                </p>
                            </div>

                            <div class="mt-4 pt-1">
                                <p class="mb-1" style="text-align: justify; font-size: 1rem;">
                                    &emsp;&emsp;&emsp;&emsp;IN WITNESS WHEREOF, I have hereunto set my hand and affixed my notarial seal on the date and place above-mentioned.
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