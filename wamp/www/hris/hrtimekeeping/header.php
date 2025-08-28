<?php

    if (isset($_SESSION['hrtimekeeping'])=="") {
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
                                <a href="employee_directory.php" class="nav-link">Employee</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="#idMasterfile" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMasterfile">
                        <i class="ri-folder-5-line"></i> <span data-key="t-real-estate">Masterfile</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idMasterfile">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="masterfile_TimekeepingYears.php" class="nav-link" data-key="t-list-view"> Year End</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_TimekeepingActivities.php" class="nav-link" data-key="t-overview"> Activities</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_TimekeepingRemarks.php" class="nav-link" data-key="t-overview"> Remarks</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_TimekeepingHolidays.php" class="nav-link" data-key="t-overview"> Holiday's</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_TimekeepingTrackingHeader.php" class="nav-link" data-key="t-overview"> Tracking</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_BenefitsHMO.php" class="nav-link" data-key="t-list-view"> Health Maintenance Organization</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_PayrollGovernment.php" class="nav-link" data-key="t-grid-view">Government Agency</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idTimesheets" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTimesheets">
                        <i class="ri-fingerprint-line"></i><span>Timesheets</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idTimesheets">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#timesheetsattendance" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="timesheetsattendance">
                                    <span>Attendance</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="timesheetsattendance">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="timesheets_employeeDTR.php" class="nav-link">Current<span class="badge badge-pill bg-success"> </span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_employeeDTRCurrentAlteration.php" class="nav-link">Unpublish<span class="badge badge-pill bg-primary"> </span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_employeeDTRHistory.php" class="nav-link">History<span class="badge badge-pill bg-light"> </span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_employeeInactive.php" class="nav-link">Inactive<span class="badge badge-pill bg-danger"> </span></a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#timesheetsemployee" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="timesheetsemployee">
                                    <span>Own Timesheets</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="timesheetsemployee">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="timesheets_activities.php" class="nav-link">Own Filing</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_workfromhomeSchedule.php" class="nav-link">WFH In • Out</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_dailytimerecord.php" class="nav-link">Daily Time Record</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesManual.php" class="nav-link menu-link">Manual Filing</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_employeescheduler.php" class="nav-link menu-link">Scheduler</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_holidays.php" class="nav-link menu-link">Holiday's</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_biometricbranchNumber.php" class="nav-link menu-link">Bio Device #</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_soloparentRenewal.php" class="nav-link menu-link">Solo Parent ID</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesPosting.php" class="nav-link menu-link">Posting</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesApproval.php" class="nav-link menu-link">Approval</a>
                            </li>
                            <li class="nav-item">
                                <a href="upload_notepadattlog.php" class="nav-link menu-link"> Upload Attlog</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesGeneration.php" class="nav-link menu-link">Activity Generation</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsTimekeeping" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsTimekeeping">
                                    <span>Report Generated</span> 
                               </a>
                                <div class="collapse menu-dropdown" id="reportsTimekeeping">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="reports_timekeepingtardiness.php" class="nav-link">Tardiness</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_timekeepingIndividual.php" class="nav-link">No In & Out</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a href="reports_timekeepingMultiple.php" class="nav-link">Branch<span class="badge badge-pill bg-success">Active</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_timekeepingIndividual.php" class="nav-link">Employee<span class="badge badge-pill bg-success">Active</span></a>
                                        </li> -->
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idUploader" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idUploader">
                        <i class="ph-layout"></i> <span data-key="t-layouts">Upload</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idUploader">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="upload_pdfdocument.php" class="nav-link" data-key="t-detached">
                                    PDF Document
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> -->

                <li class="nav-item">
                    <a href="employee_disciplinaryActionEmployee.php" class="nav-link menu-link"> <i class="ri-article-line"></i> <span data-key="t-disciplinaryAction">Disciplinary Action</span></a>
                </li>
                
                <li class="nav-item">
                    <a href="trainingdev_programsEmployee.php" class="nav-link menu-link"> <i class="ri-git-repository-line"></i> <span data-key="t-calendar">Training & Dev</span> </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idBenefits" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idBenefits">
                        <i class="ri-bookmark-2-line"></i><span>Benefits</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idBenefits">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="benefits_remittanceoverview.php" class="nav-link menu-link">HMO & Loan Overview</a>
                            </li>
                            <li class="nav-item">
                                <a href="#siderGovernment" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="siderGovernment"> Goverment</a>
                                <div class="collapse menu-dropdown" id="siderGovernment">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="benefits_governmentNumber.php" class="nav-link">Employee Number</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="benefits_governmentloan.php" class="nav-link">Employee Loan</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a href="#idgovtLoanAssistance" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idgovtLoanAssistance">Loan Assistance Program</a>
                                            <div class="collapse menu-dropdown" id="idgovtLoanAssistance">
                                                <ul class="nav nav-sm flex-column">
                                                    <li class="nav-item">
                                                        <a href="benefits_governmentloan.php" class="nav-link menu-link">Employee Loan</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li> -->
                                        <li class="nav-item">
                                            <a href="#idgovtContribution" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idgovtContribution">Contribution</a>
                                            <div class="collapse menu-dropdown" id="idgovtContribution">
                                                <ul class="nav nav-sm flex-column">
                                                    <li class="nav-item">
                                                        <a href="benefits_contributionoverview.php" class="nav-link menu-link">Overview Share</a>
                                                    </li>
                                                    <!-- <li class="nav-item">
                                                        <a href="benefits_contributionoverview.php" class="nav-link menu-link">Employee Share</a>
                                                    </li> -->
                                                    <li class="nav-item">
                                                        <a href="benefits_contributiondoctorate.php" class="nav-link menu-link">Doctor * Company</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#tagbenefitsHMO" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tagbenefitsHMO"> HMO</a>
                                <div class="collapse menu-dropdown" id="tagbenefitsHMO">
                                    <ul class="nav nav-sm flex-column">
                                        <!-- <li class="nav-item">
                                            <a href="health_hmolistview.php" class="nav-link">List View</a>
                                        </li> -->
                                        <li class="nav-item">
                                            <a href="health_hmoOverview.php" class="nav-link">Employee</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="health_hmoRenewal.php" class="nav-link">Renewal</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="health_hmoInsurance.php" class="nav-link">Insurance</a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#tagbenefitsUpload" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tagbenefitsUpload">Upload</a>
                                <div class="collapse menu-dropdown" id="tagbenefitsUpload">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="upload_ledgersss.php" class="nav-link menu-link">SSS Ledger</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="upload_ledgerphilhealth.php" class="nav-link menu-link">PhilHealth Ledger</a>
                                        </li>
                                    </ul>
                                </div>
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
                            
                            <!-- <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsTimekeeping" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsTimekeeping">
                                    <span data-key="t-layouts">Timekeeping</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="reportsTimekeeping">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="reports_timekeepingMultiple.php" class="nav-link">Branch<span class="badge badge-pill bg-success">Active</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_timekeepingIndividual.php" class="nav-link">Employee<span class="badge badge-pill bg-success">Active</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="timesheets_employeeInactive.php" class="nav-link">Employee<span class="badge badge-pill bg-danger">Inactive</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </li> -->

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
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="idNotificationBtnPosting" data-bs-toggle="tooltip" data-bs-placement="top" title="Posting Notification">
                        <i class='ri-mail-check-line fs-2xl'></i>
                        <span id="idNotificationCounterPosting"></span>
                        <span id="idNotificationUnreadPosting" style="display:none">0</span>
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