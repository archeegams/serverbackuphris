
<?php

    if (isset($_SESSION['internalaccountinghead'])=="") {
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

                <li class="nav-item">
                    <a href="index.php" class="nav-link menu-link">
                        <i class="ri-dashboard-line"></i><span>Dashboards</span>
                        <span class="badge badge-pill bg-success">•</span>
                   </a>
                </li>
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a href="#idDirectory" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idDirectory">
                        <i class="ri-team-line"></i><span>Directory</span>
                   </a> 
                    <div class="collapse menu-dropdown" id="idDirectory">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="empDirectory.php" class="nav-link">Employee</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_staff.php" class="nav-link">Staff</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="employee_inactive_directory.php" class="nav-link" data-key="t-create-invoice">Inactive</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_departmentHead.php" class="nav-link" data-key="t-create-invoice">Department</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_branchHead.php" class="nav-link" data-key="t-create-invoice">Branch</a>
                            </li> -->
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idTimesheets" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTimesheets">
                        <i class="ri-fingerprint-line"></i> <span data-key="t-layouts">Timesheets</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idTimesheets">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="timesheets_workfromhomeSchedule.php" class="nav-link menu-link">WFH In • Out</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activities.php" class="nav-link menu-link">Own Filing</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_dailytimerecord.php" class="nav-link menu-link">Daily Time Record</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idMonitoring" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMonitoring">
                        <i class="ri-stack-line"></i> <span data-key="t-layouts">Monitoring</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idMonitoring">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="timesheets_activitiesMonitoring.php" class="nav-link menu-link">Staff Activities</a>
                            </li>
                            <li class="nav-item">
                                <a href="budget_monthlyRequestFormmonitoring.php" class="nav-link menu-link">Request Form</a>
                            </li>
                            <li class="nav-item">
                                <a href="accounting_debitmemo.php" class="nav-link menu-link">Debit Memo</a>
                            </li>
                            <li class="nav-item">
                                <a href="#siderAccountableform" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="siderAccountableform" data-key="t-government">Accountable Form</a>
                                <div class="collapse menu-dropdown" id="siderAccountableform">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="accountablebookletform_SeriesNumberMonitoring.php" class="nav-link">Series Monitoring</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="accountablebookletform_SeriesReturn.php" class="nav-link">Series Return</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="accountablebookletform_SeriesNumber.php" class="nav-link">Series Transmittal</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="accountablebookletform_SeriesNumberApproval.php" class="nav-link">Transmittal Approval</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            
                            <!-- <li class="nav-item">
                                <a href="#siderTechnicalService" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="siderTechnicalService" data-key="t-government">Technical Service</a>
                                <div class="collapse menu-dropdown" id="siderTechnicalService">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="tsdmonitoring_transaction.php" class="nav-link">Paid Transaction</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="tsdmonitoring_transactionDateRange.php" class="nav-link">Details by Date Range</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="tsdmonitoring_salesDateRange.php" class="nav-link">Sales by Date Range</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="tsdmonitoring_employeesalesDateRange.php" class="nav-link">Mechanic by Date Range</a>
                                        </li>
                                    </ul>
                                </div>
                            </li> -->
                            
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idAssetandBudget" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idAssetandBudget">
                        <i class="ri-funds-line"></i> <span data-key="">Budget Proposal</span> 
                   </a>
                    <div class="collapse menu-dropdown" id="idAssetandBudget">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="budget_monthlyProposalOverview.php" class="nav-link">
                                    <?php 
                                        echo date('F', strtotime("+1 months"));
                                    ?> Overview
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#siderallocation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="siderallocation">Allocation</a>
                                <div class="collapse menu-dropdown" id="siderallocation">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="budget_monthly.php" class="nav-link">Monthly Budget</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript: void(0);" class="nav-link">Special Budget</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="budget_monthlyApprovedOverview.php" class="nav-link">
                                    <?php 
                                        echo date('F');
                                    ?> Overview
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="budget_monthlyownRequestFormmonitoring.php" class="nav-link">Request Monitoring</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="employee_disciplinaryActionEmployee.php" class="nav-link menu-link"> <i class="ri-article-line"></i> <span data-key="t-disciplinaryAction">Disciplinary Action</span></a>
                </li>

                <li class="nav-item">
                    <a href="trainingdev_programsEmployee.php" class="nav-link menu-link"> <i class="ph-stack-thin"></i> <span>Training & Dev</span> </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idBenefits" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idBenefits">
                        <i class="ri-bookmark-2-line"></i><span>Benefits</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idBenefits">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                <a href="#siderGovernment" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="siderGovernment"> Goverment</a>
                                <div class="collapse menu-dropdown" id="siderGovernment">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="employee_governmentNumber.php" class="nav-link">Employee Number</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="employee_governmentloan.php" class="nav-link">Employee Loan</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="employee_hmorenewal.php" class="nav-link menu-link">HMO</a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idPayroll" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idPayroll">
                        <i class="ri-bubble-chart-line"></i> <span data-key="t-layouts">Payroll</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idPayroll">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="payroll_compensationEmployee.php" class="nav-link menu-link">Compensation</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_atmnumber.php" class="nav-link menu-link"><span data-key="t-calendar">ATM Number</span> </a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_paySlip.php" class="nav-link menu-link"><span data-key="t-calendar">Payslip</span> </a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_Undecember.php" class="nav-link menu-link"><span data-key="t-calendar">13th Month</span> </a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_deductionlist.php" class="nav-link menu-link"><span data-key="t-calendar">Deductions</span> </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- <li class="nav-item">
                    <a href="#idReports" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idReports">
                        <i class="ph-files-light"></i> <span data-key="t-ecommerce">Reports</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idReports">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsTechnicalService" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsTechnicalService">
                                    <span data-key="t-layouts">Technical Service</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="reportsTechnicalService">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="tsdreports_overall.php" class="nav-link" data-key="t-reports_overAll">Performance</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li> -->
                
                <li class="nav-item">
                    <a href="supporttickets.php" class="nav-link menu-link"> <i class="ph-ticket"></i> <span data-key="t-support-tickets">Support Tickets</span> </a>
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
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-toggle="fullscreen">
                        <i class='ri-fullscreen-line fs-lg'></i>
                    </button>
                </div>

                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="idNotificationBtnRcancel" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancellation Request">
                        <i class='ri-close-line fs-2xl'></i>
                        <span id="idNotificationCounterRcancel"></span>
                        <span id="idNotificationUnreadRcancel" style="display:none">0</span>
                    </button>
                </div>

                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="idNotificationBtnApproval" data-bs-toggle="tooltip" data-bs-placement="top" title="Approval Notification">
                        <i class='ri-thumb-up-line fs-2xl'></i>
                        <span id="idNotificationCounterApproval"></span>
                        <span id="idNotificationUnreadApproval" style="display:none">0</span>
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