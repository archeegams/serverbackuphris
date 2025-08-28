<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title>sss Ledger - hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- One of the following themes -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/classic.min.css" > <!-- 'classic' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/monolith.min.css" > <!-- 'monolith' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/nano.min.css" > <!-- 'nano' theme -->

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

        <?php include 'header.php'; ?>

        <div class="main-content">

            <section class="auth-page-wrapper py-5 position-relative d-flex align-items-center justify-content-center min-vh-100">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-11">
                            <div class="col-lg-12">
                                <div class="card overflow-hidden" style="border: 2px dashed; min-height: 320px; border-color: #DDE1EE; border-radius: 6px;">
                                    <div>
                                        <img src="../assets/images/small/img-1.jpg" alt="" class="card-img-top profile-wid-img object-fit-cover" style="height: 270px;">
                                    </div>
                                    <div class="card-body pt-0 mt-n5">

                                        <div class="text-center">
                                            <div class="row justify-content-center mt-4">
                                                <div class="col-lg-5">
                                                    <div class="text-center mb-2">
                                                        <i class="display-4 text-success ri-upload-2-line"></i>
                                                    </div>
                                                    
                                                    <form method="POST" action="import_ledgersss.php" enctype="multipart/form-data">
                                                        <div class="row g-3">
                                                            <div class="col-lg-12">
                                                                <div class="input-group">
                                                                    <input type="file" id="excelfile" name="excelfile"  class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                                                    <button class="btn btn-outline-success" type="submit">UPLOAD SSS LEDGER</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-4" style="max-height: 500px;">
                                            <table class="table table-bordered text-center table-nowrap align-middle mb-0">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th scope="col" style="width: 16.66%" class="text-center">SALARY FROM</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">SALARY TO</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">TOTAL SALARY CREDIT</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">EMPLOYER TOTAL</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">EMPLOYEE TOTAL</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">OVERALL TOTAL</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th class="text-center">18250</th>
                                                        <td class="text-center">18749.99</td>
                                                        <td class="text-center">18500</td>
                                                        <td class="text-center">1880</td>
                                                        <td class="text-center">925</td>
                                                        <td class="text-center">2805</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
        </div>

    </div>


    <!-- JAVASCRIPT -->
    <script src="../assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="../assets/libs/prismjs/prism.js"></script>

    <script src="../assets/libs/@simonwep/pickr/pickr.min.js"></script>
    <script src="../assets/js/pages/form-pickers.init.js"></script>
    <script src="../assets/libs/cleave.js/cleave.min.js"></script>
    <script src="../assets/js/pages/form-masks.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/app.js"></script>
    <script src="../assets/hris.js/core_upload_ledgersss.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>