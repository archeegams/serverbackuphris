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
    <title><?php echo $_SESSION['idtkaEmpName'].' '.ucwords(strtolower($_SESSION['actCategoryName'])).', '.$_SESSION['idtkaYear'];; ?> Activity</title>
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
                    <div class="hstack gap-2 justify-content-end d-print-none mb-0">
                        <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>
                        <!-- <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button> -->
                    </div>
                    <div class="card overflow-hidden">
                        <div class="card-body">

                            <div class="mt-0 mb-0" id="printableHeader"></div>

                            <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <p class="text-dark"><b class="text-dark-emphasis"><?php echo ucwords(strtolower($_SESSION['actCategoryName'])).', '.$_SESSION['idtkaYear']; ?></b></p>
                                        <h6 class="fs-md" id="idEmpName">Employee Name</h6>
                                        <p class="text-muted mb-1" id="idEmpPosition">Employee Designation</p>
                                        <p class="text-muted mb-1">Total Leave : 
                                            <b id="total_activities" class="text-dark-emphasis">0</b> • Used Leave : <b id="current_activities" class="text-dark-emphasis">0</b> • Remaining Leave : <b id="remaining_activities" class="text-dark-emphasis">0</b>
                                        </p>
                                        <p class="text-muted mb-0" id="idCompanyBranchRate">Company with Branch</p>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive mt-3">
                                <table class="table table-striped align-middle mb-0" id="listofmasterfiletimekeepingactivity">
                                    <thead>
                                        <tr class="table-dark fw-medium">
                                            <td scope="col" style="width: 3%;" class="text-center">DAYS</td>
                                            <td scope="col">PARTICULAR</td>
                                            <td scope="col" style="width: 15%;">CATEGORY</td>
                                            <td scope="col" style="width: 10%;" class="text-end">STATUS</td>
                                        </tr>
                                    </thead>
                                    <tbody id="products-list"></tbody>
                                </table>
                            </div>

                            <!-- <div class="col-lg-12">
                                <div class="card overflow-hidden">
                                    <div class="card-body">
                                        <div class="mx-n3">
                                            <div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                                <ul class="list-group list-group-flush" id="listofmasterfiletimekeepingactivity">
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
                            </div> -->
                            <!-- <div class="chat-message-list" data-simplebar>
                                <ul class="list-unstyled chat-list" id="listofmasterfiletimekeepingactivity">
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
    <script src="../assets/hris.js/core_printemploymentActivities.js"></script>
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