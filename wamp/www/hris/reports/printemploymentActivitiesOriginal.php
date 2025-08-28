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
    <title>timekeeping Activities</title>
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

    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row justify-content-center" style="font-family: Century Gothic; font-size: 13px; ">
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
                            <div class="mt-0 mb-4" id="printableHeader"></div>
                            <!-- <div class="d-flex">
                                <div class="flex-grow-1">
                                    <img src="../assets/images/logo-light.png" class="card-logo" alt="logo light" height="75%">
                                </div>
                                <div class="flex-shrink-0 mt-sm-0 mt-3">
                                    <h6><span class="text-muted fw-normal">Period Start:</span> <span id="PeriodCoverStart"></span></h6>
                                    <h6><span class="text-muted fw-normal">Period End:</span> <span id="PeriodCoverEnd"></span></h6>
                                </div>
                            </div> -->
                            <!-- <div class="mt-3">
                                <h6 class="text-muted text-uppercase fw-semibold mb-1">Human Resource Department</h6>
                                <p class="text-muted mb-1">Quirino-Hayes St. Barangay 37</p>
                                <p class="text-muted mb-1">City : Cagayan De Oro, 9000</p>
                                <p class="text-muted mb-1">Phone : (088) 857-1488 • 857-1489 • +63 9177941266</p>
                                <p class="text-muted mb-1">Email : corporatemgchrd@gmail.com</p>
                            </div> -->

                            <div class="col-lg-12">
                                <div class="card overflow-hidden">
                                    <div class="card-body pt-3 mt-n0">
                                        <div class="text-center">
                                            <div class="profile-user position-relative d-inline-block mx-auto" id="idImagesource">
                                                <img src="../../motormate_hrms/dist/img/temp.png" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                            </div>
                                            <div class="mt-1">
                                                <h5 id="idEmpID" style="display: none;">0</h5>
                                                <h5 id="idEmpName">Employee Name<i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                <p class="mb-1 text-muted" id="idEmpPosition">
                                                    Designation
                                                </p>
                                                <p class="mb-1 text-muted" id="idEmpCompanyID" style="display: none;">
                                                    ID Number
                                                </p>
                                                <p class="mb-1 text-muted" id="idEmploymentStatusParticular" style="display: none;"></p>
                                                <p class="mb-1 text-muted">SIL-VL : 
                                                    <b id="total_activities" class="text-primary-emphasis">0</b> • Used Leave : <b id="current_activities" class="text-primary-emphasis">0</b> • Remaining Leave : <b id="remaining_activities" class="text-primary-emphasis">0</b></p>
                                                <p class="mb-1 text-muted" id="idCompanyBranchRate">Company • Branch • Rate Remark</p>
                                                <b id="current_birthday" style="display:none">0</b> 
                                                <b id="current_anniversary" style="display:none">0</b>
                                                <b id="me_gender" style="display: none;">0</b>
                                                <b id="getCivilStatus" style="display: none;">0</b> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="mx-n3">
                                            <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <ul class="list-group list-group-flush" id="getActivitylist">
                                                    <li class="list-group-item border-bottom border-top border-dashed">
                                                        <div>
                                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                                <div class="card-body">
                                                                    <div class="text-center py-5">
                                                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
                                                                        <p class="text-muted mb-0">We did not find any Employee Activities.</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="chat-message-list" data-simplebar>
                                <ul class="list-unstyled chat-list" id="getActivitylist">
                                    <div class="card rounded-0 border-bottom border-top border-dashed">
                                        <div class="card rounded-0 border-0 shadow-none mb-0">
                                            <div class="card-body">
                                                <div class="text-center py-5">
                                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                                    <h5 class="mt-2">" Uh oh, No Anniversary Found "</h5>
                                                    <p class="text-muted mb-0">We did not find any Employee's Anniversary.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </ul>
                            </div> -->

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <p class="text-muted text-uppercase mb-4">Prepared By</p>
                                        <h6 class="fs-md"><?php echo $_SESSION['hris_fullname']; ?></h6>
                                        <p class="text-muted mb-0"><?php echo $_SESSION['hris_position']; ?></p>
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
    <script src="../assets/js/plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printemploymentActivitiesOriginal.js"></script>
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