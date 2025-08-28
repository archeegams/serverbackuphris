<?php

    if (isset($_SESSION['hrtrainingdevs'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="index.php" class="logo logo-dark">
            <span class="logo-sm">
                <?php 

                    $src = "../../motormate_hrms/dist/hrisCompanyLogo.sm/".$_SESSION['company_id'].".png";
                    if (@getimagesize($src)) {
                        $imagesource = $src;
                    }else{
                        $imagesource = "../../motormate_hrms/dist/hrisCompanyLogo.sm/1.png";
                    }

                    echo '<img src="'.$imagesource.'" alt="" height="40">'; 

                ?>
                <!-- <img src="../assets/images/hris.icon/hris.2.png" alt="" height="40"> -->
            </span>
            <span class="logo-lg">
                <?php 

                    $src = "../../motormate_hrms/dist/hrisCompanyLogo.big/".$_SESSION['company_id'].".png";
                    if (@getimagesize($src)) {
                        $imagesource = $src;
                    }else{
                        $imagesource = "../../motormate_hrms/dist/hrisCompanyLogo.big/1.png";
                    }

                    echo '<img src="'.$imagesource.'" alt="" height="50">'; 

                ?>
            </span>
        </a>
        <a href="index.php" class="logo logo-light">
            <span class="logo-sm">
                <?php 

                    $src = "../../motormate_hrms/dist/hrisCompanyLogo.sm/".$_SESSION['company_id'].".png";
                    if (@getimagesize($src)) {
                        $imagesource = $src;
                    }else{
                        $imagesource = "../../motormate_hrms/dist/hrisCompanyLogo.sm/1.png";
                    }

                    echo '<img src="'.$imagesource.'" alt="" height="40">'; 

                ?>
            </span>
            <span class="logo-lg">
                <?php 

                    $src = "../../motormate_hrms/dist/hrisCompanyLogo.big/".$_SESSION['company_id'].".png";
                    if (@getimagesize($src)) {
                        $imagesource = $src;
                    }else{
                        $imagesource = "../../motormate_hrms/dist/hrisCompanyLogo.big/1.png";
                    }

                    echo '<img src="'.$imagesource.'" alt="" height="50">'; 

                ?>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" 
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">

                <!-- <li class="menu-title"><span data-key="t-menu">Menu</span></li> -->
                <li class="nav-item">
                    <a href="index.php" class="nav-link menu-link"> <i class="ph-gauge"></i> <span data-key="t-dashboards">Dashboards</span> <span class="badge badge-pill bg-success" data-key="t-hot">•</span></a>
                </li>
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a href="#idDirectory" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idDirectory">
                        <i class="ph-user-circle"></i> <span data-key="t-invoices">Directory</span>
                    </a> 
                    <div class="collapse menu-dropdown" id="idDirectory">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="employee_directory.php" class="nav-link" data-key="t-list-view">Employee</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_inactive_directory.php" class="nav-link" data-key="t-create-invoice">Department Head</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_inactive_directory.php" class="nav-link" data-key="t-create-invoice">Branch Head</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="#idMasterfile" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMasterfile">
                        <i class="ph-folder-open"></i> <span data-key="t-real-estate">Masterfile</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idMasterfile">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#isMFTrainingDev" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="isMFTrainingDev" data-key="t-agent"> Training & Dev </a>
                                <div class="collapse menu-dropdown" id="isMFTrainingDev">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="masterfile_TrainingDevSeminar.php" class="nav-link" data-key="t-list-view"> Training Category</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idTimesheets" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTimesheets">
                        <i class="ph-fingerprint-thin"></i> <span data-key="t-layouts">Timesheets</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idTimesheets">
                        <ul class="nav nav-sm flex-column">
                            <!-- <li class="nav-item">
                                <a href="timesheets_soloparentRenewal.php" class="nav-link menu-link">Solo Parent ID</a>
                            </li> -->
                            <li class="nav-item">
                                <a href="timesheets_workfromhomeSchedule.php" class="nav-link menu-link">WFH In • Out</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activities.php" class="nav-link menu-link">Own Filing</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="timesheets_current.php" class="nav-link menu-link">Period Cover<span class="badge badge-pill bg-success" data-key="t-hot">Own</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_current_all.php" class="nav-link menu-link">Period Cover<span class="badge badge-pill bg-success" data-key="t-hot">Present</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_current_history.php" class="nav-link menu-link">Period Cover<span class="badge badge-pill bg-warning" data-key="t-hot">History</span></a>
                            </li> -->
                            <li class="nav-item">
                                <a href="timesheets_employeeInactive.php" class="nav-link menu-link">Inactive Employee</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesEmployee.php" class="nav-link menu-link">Individual Filing</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="timesheets_activitiesEmployee.php" class="nav-link menu-link">Multiple Filing</a>
                            </li> -->
                            <li class="nav-item">
                                <a href="timesheets_activitiesPosting.php" class="nav-link menu-link">Posting</a>
                            </li>
                            <li class="nav-item">
                                <a href="upload_notepadattlog.php" class="nav-link menu-link"> Upload Attlog</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idTrainingDev" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDev">
                        <i class="ph-paperclip"></i> <span data-key="t-layouts">Professional Devt.</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idTrainingDev">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#idTrainingDevTrainings" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDevTrainings" data-key="t-agent"> Trainings</a>
                                <div class="collapse menu-dropdown" id="idTrainingDevTrainings">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="trainingdev_programs.php" class="nav-link menu-link">Upcoming</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="trainingdev_programs.php" class="nav-link menu-link">Recent</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#idTrainingDevEmployee" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDevEmployee" data-key="t-agent"> Employee</a>
                                <div class="collapse menu-dropdown" id="idTrainingDevEmployee">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="trainingdev_programsEmployee.php" class="nav-link menu-link">My Trainings</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="employee_disciplinaryAction.php" class="nav-link menu-link"> <i class="ph-identification-card-thin"></i> <span data-key="t-disciplinaryAction">Disciplinary Action</span> </a>
                </li>

                <li class="nav-item">
                    <a href="timesheetsActivities.php" class="nav-link menu-link"> <i class="ph-file-text"></i> <span data-key="t-calendar">HMO</span> </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idPayroll" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idPayroll">
                        <i class="ph-ticket"></i> <span data-key="t-layouts">Payroll</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idPayroll">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="payroll_compensationEmployee.php" class="nav-link menu-link">Compensation</a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_paySlip.php" class="nav-link menu-link"><span data-key="t-calendar">Payslip</span> </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="employee_pdfDocument.php" class="nav-link menu-link"> <i class="ph-folder-open"></i> <span data-key="t-file-manager">PDF Document</span> </a>
                </li>
                <li class="nav-item">
                    <a href="supporttickets.php" class="nav-link menu-link"> <i class="ph-ticket"></i> <span data-key="t-support-tickets">Support Tickets</span> </a>
                </li>

                <li class="nav-item">
                    <a href="#idReports" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idReports">
                        <i class="ph-files-light"></i> <span data-key="t-ecommerce">Reports</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idReports">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="reports_birthday.php" class="nav-link" data-key="t-detached">Birthday</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_anniversary.php" class="nav-link" data-key="t-detached">Anniversary</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_bloodType.php" class="nav-link" data-key="t-detached">Blood Type</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" data-key="t-detached">Salary & Wages</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_salaryIncreaseMonitoring.php" class="nav-link" data-key="t-detached">Salary Increase Monitoring</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsEmployment" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsEmployment">
                                    <span data-key="t-layouts">Employment</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="reportsEmployment">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="reports_employmentPlantilla.php" class="nav-link" data-key="t-detached">Company Plantilla</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employmentCivilStatus.php" class="nav-link" data-key="t-detached">Civil Status</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_separationStatus.php" class="nav-link" data-key="t-detached">Employment Status</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Employment Type</a>
                                        </li> -->
                                        <li class="nav-item">
                                            <a href="reports_employmentGender.php" class="nav-link" data-key="t-detached">Employment Gender</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employmentWorkplaceGeneration.php" class="nav-link" data-key="t-detached">Workplace Generation</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_spanofService.php" class="nav-link" data-key="t-detached">Span of Service</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Separation Status</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">No Callsign (Regular)</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsTimekeeping" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsTimekeeping">
                                    <span data-key="t-layouts">Timekeeping</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="reportsTimekeeping">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="reports_timekeepingMultiple.php" class="nav-link" data-key="t-detached">Multiple</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_timekeepingIndividual.php" class="nav-link" data-key="t-detached">Individual</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsActivities" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsActivities">
                                    <span data-key="t-layouts">Activities</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="reportsActivities">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Leave Monitoring</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Tardiness Counter</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Unused SIL/VL</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<div class="vertical-overlay"></div>
<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="index.php" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="../assets/images/hris.icon/hris.2.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="../assets/images/logo-dark.png" alt="" height="22">
                        </span>
                    </a>

                    <a href="index.php" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="../assets/images/hris.icon/hris.2.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="../assets/images/logo-light.png" alt="" height="22">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <form class="app-search d-none d-md-inline-flex">
                    <div class="position-relative">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary text-truncate"><i class="bi bi-chat-left-text align-baseline me-1"></i> <?php echo strtoupper($_SESSION['config_category']); ?></button>
                        </div>
                        <!-- <label class="form-control"></label> -->
                    </div>
                </form>

                <!-- <form class="app-search d-none d-md-inline-flex">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Search..." autocomplete="off" id="search-options" value="">
                        <span class="mdi mdi-magnify search-widget-icon"></span>
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none" id="search-close-options"></span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                        <div data-simplebar style="max-height: 320px;">

                            <div class="dropdown-header">
                                <h6 class="text-overflow text-muted mb-0 text-uppercase">Recent Searches</h6>
                            </div>
        
                            <div class="dropdown-item bg-transparent text-wrap">
                                <a href="index.php" class="btn btn-subtle-secondary btn-sm btn-rounded">how to setup <i class="mdi mdi-magnify ms-1"></i></a>
                                <a href="index.php" class="btn btn-subtle-secondary btn-sm btn-rounded">buttons <i class="mdi mdi-magnify ms-1"></i></a>
                            </div>

                            <div class="dropdown-header mt-2">
                                <h6 class="text-overflow text-muted mb-1 text-uppercase">Pages</h6>
                            </div>
        
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                                <span>Analytics Dashboard</span>
                            </a>
        
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                                <span>Help Center</span>
                            </a>
        
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                                <span>My account settings</span>
                            </a>
        
                            <div class="dropdown-header mt-2">
                                <h6 class="text-overflow text-muted mb-2 text-uppercase">Members</h6>
                            </div>
        
                            <div class="notification-list">
                                
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="../assets/images/users/avatar-2.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-1">
                                            <h6 class="m-0">Angela Bernier</h6>
                                            <span class="fs-11 mb-0 text-muted">Manager</span>
                                        </div>
                                    </div>
                                </a>
                                
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="../assets/images/users/avatar-3.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-1">
                                            <h6 class="m-0">David Grasso</h6>
                                            <span class="fs-11 mb-0 text-muted">Web Designer</span>
                                        </div>
                                    </div>
                                </a>
                                
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="../assets/images/users/avatar-5.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-1">
                                            <h6 class="m-0">Mike Bunch</h6>
                                            <span class="fs-11 mb-0 text-muted">React Developer</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
        
                        <div class="text-center pt-3 pb-1">
                            <a href="#" class="btn btn-primary btn-sm">View All Results <i class="ri-arrow-right-line ms-1"></i></a>
                        </div>
                    </div>
                </form> -->
            </div>

            <div class="d-flex align-items-center">

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-toggle="fullscreen">
                        <i class='ri-fullscreen-line fs-lg'></i>
                    </button>
                </div>

                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="idNotificationBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Filing Notification">
                        <i class='ri-notification-2-line fs-2xl'></i>
                        <span id="idNotificationCounter"></span>
                        <span id="idNotificationUnread" style="display:none">0</span>
                    </button>
                </div>

                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user" src="<?php echo $_SESSION['hris_image']; ?>" alt="Header Avatar">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                    <?php echo ucwords(strtolower($_SESSION['hris_fullname'])); ?>
                                </span>
                                <span class="d-none d-xl-block ms-1 fs-sm user-name-sub-text">
                                    <?php echo ucwords(strtolower($_SESSION['hris_position'])); ?>
                                </span>
                            </span>
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">Welcome <?php echo ucwords(strtolower($_SESSION['hris_firstname'])); ?>!</h6>
                        <a class="dropdown-item" href="profile_user.php">
                            <i class="ri-profile-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Profile</span>
                        </a>
                        <a class="dropdown-item" href="changePassword.php">
                            <i class="ri-lock-unlock-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Change Password</span>
                        </a>
                        <a class="dropdown-item" href="aboutus.php">
                            <i class="ri-passport-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">About Us</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="profile_settings.php">
                            <i class="ri-user-settings-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Settings</span>
                        </a>
                        <a class="dropdown-item" href="../auth-logout.php">
                            <i class="ri-logout-circle-r-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span>
                        </a>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
</header>

<div class="modal fade" id="idNotificationModal" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-5">
                <i class="bi bi-bell text-success display-5"></i>
                <div class="mt-2 pt-4">
                    <h4>Uh oh, no notification found!</h4>
                    <p class="text-muted">Data-Relation : No Notification Available</p>
                </div>
            </div>
        </div>
    </div>
</div>