<?php

    if (isset($_SESSION['hrdemployment'])=="") {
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
                        <i class="ri-team-line"></i> <span data-key="t-invoices">Directory</span>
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
                        <i class="ri-folder-5-line"></i> <span data-key="t-real-estate">Masterfile</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idMasterfile">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#isMFRecruitment" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="isMFRecruitment" data-key="t-agent"> Recruitment </a>
                                <div class="collapse menu-dropdown" id="isMFRecruitment">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="masterfile_RecruitmentAppRemark.php" class="nav-link" data-key="t-grid-view"> Application Remark </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_RecruitmentAppType.php" class="nav-link" data-key="t-list-view"> Application Type</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#isMFEmployment" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="isMFEmployment" data-key="t-agent"> Employment </a>
                                <div class="collapse menu-dropdown" id="isMFEmployment">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentDepartment.php" class="nav-link" data-key="t-overview"> Department </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentDivision.php" class="nav-link" data-key="t-overview"> Division </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentDesignation.php" class="nav-link" data-key="t-overview"> Designation </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentDesignationType.php" class="nav-link" data-key="t-overview"> Designation Type</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentProfiling.php" class="nav-link" data-key="t-overview"> Profiling </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentStatus.php" class="nav-link" data-key="t-overview"> Status </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentType.php" class="nav-link" data-key="t-overview"> Type </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentCategory.php" class="nav-link" data-key="t-overview"> Category </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentMaritalStatus.php" class="nav-link" data-key="t-overview"> Marital Status </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentAgeGeneration.php" class="nav-link" data-key="t-overview"> Age Generation </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentFamilyRelation.php" class="nav-link" data-key="t-overview"> Family Relation </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentReligion.php" class="nav-link" data-key="t-overview"> Religion </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentSalutation.php" class="nav-link" data-key="t-overview"> Salutation </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentCertificateCategory.php" class="nav-link" data-key="t-overview"> Certificate Category</a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idRecruitment" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idRecruitment">
                        <i class="ri-open-arm-line"></i> <span data-key="t-layouts">Recruitment</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idRecruitment">
                        <ul class="nav nav-sm flex-column">
                            
                            <!-- <li class="nav-item">
                                <a href="recruitment_applicant.php" class="nav-link menu-link">For Interview</a>
                            </li> -->
                            <li class="nav-item">
                                <a href="recruitment_applicant.php" class="nav-link menu-link">Applicant</a>
                            </li>
                            <li class="nav-item">
                                <a href="recruitment_applicantStatus.php" class="nav-link menu-link">Applicant  List</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idEmployment" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idEmployment">
                        <i class="ri-spy-line"></i> <span data-key="t-layouts">Employment</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idEmployment">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="employment_designation.php" class="nav-link menu-link">Designation • Approval</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_department.php" class="nav-link menu-link">Department • Approval</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_division.php" class="nav-link menu-link">Division • Approval</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_information.php" class="nav-link menu-link">Employee Record</a>
                            </li>
                            <li class="nav-item">
                                <a href="benefits_governmentNumber.php" class="nav-link menu-link">Employee Gov't Number</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_employmentstatus.php" class="nav-link">Employee Status</a>
                            </li>
                            <li class="nav-item">
                                <a href="monitoring_tunroverRate.php" class="nav-link">Turnover Rate</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_clearedLastpay.php" class="nav-link">Last Pay <span class="badge badge-pill bg-success" data-key="t-hot">Cleared</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_certificate.php" class="nav-link">Certificate (COE)</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_documents.php" class="nav-link">Documents</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idMonitoring" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMonitoring">
                        <i class="ph-stack-simple"></i> <span data-key="t-layouts">Monitoring</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idMonitoring">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="employment_contractingMonitoring.php" class="nav-link menu-link">Employee Contract</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_reAssignment.php" class="nav-link menu-link">Re-Assignment</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_alterationRequest.php" class="nav-link menu-link">Alteration Request</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="employee_disciplinaryActionEmployee.php" class="nav-link menu-link"> <i class="ri-article-line"></i> <span data-key="t-disciplinaryAction">Disciplinary Action</span> </a>
                </li>
                
                <li class="nav-item">
                    <a href="trainingdev_programsEmployee.php" class="nav-link menu-link"> <i class="ri-git-repository-line"></i> <span data-key="t-calendar">Training & Dev</span> </a>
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

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idUploader" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idUploader">
                        <i class="ri-upload-2-line"></i> <span data-key="t-layouts">Upload</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idUploader">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="upload_imagefile.php" class="nav-link" data-key="t-detached">Image</a>
                            </li>
                            <li class="nav-item">
                                <a href="upload_pdfdocument.php" class="nav-link" data-key="t-detached">
                                    PDF Document
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- <li class="nav-item">
                    <a href="employee_pdfDocument.php" class="nav-link menu-link"> <i class="ph-folder-open"></i> <span data-key="t-file-manager">PDF Document</span> </a>
                </li> -->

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
                                            <a href="reports_employmentgender.php" class="nav-link" data-key="t-detached">Gender</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employeePlantilla.php" class="nav-link" data-key="t-detached">Plantilla</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employeePlantillaShare.php" class="nav-link" data-key="t-detached">Plantilla Sharing</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employmentCivilStatus.php" class="nav-link" data-key="t-detached">Marital Status</a>
                                        </li>
                                        
                                        
                                        <!-- <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Employment Type</a>
                                        </li> -->
                                        
                                        <li class="nav-item">
                                            <a href="reports_employeeWorkplaceGeneration.php" class="nav-link" data-key="t-detached">Work Generation</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_spanofService.php" class="nav-link" data-key="t-detached">Span of Service</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Separation Status</a>
                                        </li> -->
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
                        <a class="dropdown-item" href="employee_configuration.php">
                            <i class="ri-team-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">User's Configuration</span>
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