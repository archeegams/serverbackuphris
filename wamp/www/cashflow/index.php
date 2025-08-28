<?php 
    
    session_start();
    include("assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: superadministrator/index.php#$hehe");

    }else if(isset($_SESSION['branchcashier'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: branchcashier/index.php#$hehe");

    }else if(isset($_SESSION['finance'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: finance/index.php#$hehe");

    }else if(isset($_SESSION['boardofdirector'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: boardofdirector/index.php#$hehe");

    }else if(isset($_SESSION['financesupervisor'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: financesupervisor/index.php#$hehe");

    }else if(isset($_SESSION['auditor'])!="") {

        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: auditor/index.php#$hehe");

    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


    <head>

        <meta charset="utf-8">
        <title>Sign In | Finance</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Minimal Admin & Dashboard Template" name="description">
        <meta content="Themesbrand" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/hris.icon/hris.1.png">

        <!-- Fonts css load -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Layout config Js -->
        <script src="assets/js/layout.js"></script>
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css">
        <!-- custom Css-->
        <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css">

    </head>

    <body>

    <!-- <div class="app-menu navbar-menu"></div> -->

        <section class="auth-page-wrapper py-4 position-relative d-flex align-items-center justify-content-center min-vh-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card mb-0">
                            <div class="row g-0 align-items-center">
                                <div class="col-xxl-12 mx-auto">
                                    <div class="card mb-0 border-0 shadow-none mb-0">
                                        <div class="card-body p-sm-5 m-lg-8">
                                            <div class="text-center mt-2">
                                                <h5 class="fs-3xl">motormategroup • finance</h5>
                                                <p class="text-muted">Sign in to start your Session</p>
                                            </div>
                                            <div class="p-2 mt-4">
                                                <form action="javascript:void(0);">
                                                    <div class="mb-2">
                                                        <label for="auth_username" class="form-label">Username <span class="text-danger">*</span></label>
                                                        <div class="position-relative ">
                                                            <input id="auth_username" type="text" class="form-control  password-input" id="username" placeholder="Enter username" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-2">
                                                        <label class="form-label" for="auth_password">Password <span class="text-danger">*</span></label>
                                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                                            <input id="auth_password" type="password" class="form-control pe-5 password-input " placeholder="Enter password" required>
                                                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                                        </div>
                                                    </div>
                        
                                                    <div class="mt-2">
                                                        <button class="btn btn-primary w-100" type="submit" id="login_auth">Sign In</button>
                                                    </div>
                            
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="authErrorModal" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
                            <div class="mt-4 pt-4">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="idErrorMessage"> Data-Relation : Please select Employee & Incase of Emergency!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        
        <script src="assets/hris.plugins/jQuery/jQuery-2.2.0.min.js"></script>
        <!-- <script src="assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script> -->
        <!-- JAVASCRIPT -->
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/js/plugins.js"></script>
        <script src="assets/js/pages/password-addon.init.js"></script>
        
        <!-- prismjs plugin -->
        <script src="assets/libs/prismjs/prism.js"></script>

        <!-- Lord Icon -->
        <script src="https://cdn.lordicon.com/libs/mssddfmo/lord-icon-2.1.0.js"></script>

        <!--Swiper slider js-->
        <script src="assets/libs/swiper/swiper-bundle.min.js"></script>
        
        <!-- swiper.init js -->
        <script src="assets/js/pages/swiper.init.js"></script>
        <script src="assets/hris.js/core_login.js"></script>

    </body>

</html>