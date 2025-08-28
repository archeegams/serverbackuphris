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
    <title>EI Reports | motormategroup.hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.ico">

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

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">
        
        <?php include '../'.$_SESSION['config_category'].'/header.php'; ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Employee Information <?php echo $_SESSION['repEmployeeInformation_Empid']; ?></h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Reports</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                                <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>
                                <!-- <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button> -->
                            </div>
                            <div class="card overflow-hidden">
                                <div class="card-body z-1 position-relative">
                                    <div class="mt-2">
                                        <div class="row g-3">
                                            
                                            <div class="col-5">
                                                <!-- <div class="card"> -->
                                                    <!-- <div class="card-body"> -->
                                                        <div class="text-center border-bottom border-dashed pb-2">
                                                            <img src="<?php echo $_SESSION['hris_image']; ?>" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                                                            <div class="mt-3">
                                                                <h5><?php echo$_SESSION['hris_fullname']; ?> <i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                                                                <p class="text-muted"><?php echo$_SESSION['hris_position']; ?></p>
                                                            </div>
                                                        </div>

                                                        <div class="border-bottom border-dashed py-4">
                                                            <h5 class="card-title mb-3">About me</h5>
                                                            <div class="table-responsive">
                                                                <table class="table table-borderless table-sm align-middle mb-0">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_datehired']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-calendar2-date"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_empstatusdesc']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-check-circle-fill text-success"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_yearsservice']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-hand-index"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_employee_id']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_callsign']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-telephone-outbound"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_mobileNum']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_companyName']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_branchName']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="ps-0" scope="row"><i class="bi bi-pin-angle"></i></th>
                                                                            <td class="text-muted text-end"><?php echo $_SESSION['hris_department']; ?></td>
                                                                        </tr>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    <!-- </div> -->
                                                <!-- </div> -->
                                            </div>

                                            <!--end col-->
                                            <div class="col-7">
                                                <p class="text-muted text-uppercase">Shipping Address</p>
                                                <h6 class="fs-md" id="shipping-name">Jennifer Mayert</h6>
                                                <p class="text-muted mb-1" id="shipping-address-line-1">505 W Cordova Rd, Santa Fe, New York, US</p>
                                                <p class="text-muted mb-1"><span>Phone: +</span><span id="shipping-phone-no">(505) 989 1378</span></p>
                                            </div>
                                            <!--end col-->
                                        </div><!--end row-->
                                    </div>
                                </div>
                            </div>
                            <!--end card-->
                        </div>
                        <!--end col-->
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include '../'.$_SESSION['config_category'].'/footer.php'; ?>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->

    
    <!-- JAVASCRIPT -->
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>
    <script src="../assets/hris.js/core_repEmployeeInformation.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>

    <!-- App js -->
    <script src="../assets/js/app.js"></script>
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