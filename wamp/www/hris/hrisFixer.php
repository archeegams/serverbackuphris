<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>error Fixer - hris</title>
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


    <div class="page-content">
        <div class="container-fluid">

            <div class="row justify-content-center"  style="margin-top: -50px;">
                <div class="col-lg-5">
                    <div class="text-center mb-5">
                        <h4 class="fw-semibold fs-4xl">HRIS Error Fixer</h4>
                        <p class="text-muted mb-1 fs-base">
                            <?php 
                                date_default_timezone_set("Asia/Manila");
                                $datenow = date('Y-m-d H:i:sA');
                                echo $datenow;
                            ?>
                        </p>
                        <p class="text-muted mb-3 fs-base">Error Fixer and Bugs. Advanced features for you business.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xxl-9">
                    <div class="row">

                        <div class="col-lg-12">

                            <div id="TechnicalTeamTarget"></div>

                        </div>

                        <div class="col-lg-6">

                            <div id="EmploymentRate"></div>

                        </div>

                        <div class="col-lg-6">

                            <div id="TimekeepingPeriodCover"></div>

                        </div>

                        <div class="col-lg-4">

                            <div id="EmploymentWorkStatus"></div>

                        </div>

                        <div class="col-lg-4">

                            <div id="EmploymentStatus"></div>

                        </div>
                        
                        <div class="col-lg-4">

                            <div id="EmploymentDesignation"></div>

                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="modal fade" id="dataloading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3" id="dataloadingTitle">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

    </div>


    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>

    <!-- JAVASCRIPT -->
    <script src="assets/hris.plugins/jQuery/jquery-3.7.0.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/js/plugins.js"></script>

    <!-- App js -->
    <script src="assets/js/hris.app.js"></script>
    <script src="assets/hris.js/core_hrisFixer.js"></script>
</body>

</html>