<?php

    if (isset($_SESSION['hrmanager'])=="") {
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
                    <a href="index.php" class="nav-link menu-link">
                        <i class="ri-dashboard-line"></i><span>Dashboards</span>
                        <span class="badge badge-pill bg-success"> </span>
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
                            <!-- <li class="nav-item">
                                <a href="employee_staff.php" class="nav-link">Staff</a>
                            </li> -->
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
                                <a href="#isMFHRAdministrative" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="isMFHRAdministrative" data-key="t-agent"> HR Administrative </a>
                                <div class="collapse menu-dropdown" id="isMFHRAdministrative">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentCompany.php" class="nav-link" data-key="t-list-view"> Company </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentBranch.php" class="nav-link" data-key="t-grid-view"> Branch </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_EmploymentBranchArea.php" class="nav-link" data-key="t-grid-view"> Branch Area </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_HRAdministrativeAllowanceType.php" class="nav-link" data-key="t-list-view"> Allowance Type</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_HRAdministrativeRateType.php" class="nav-link" data-key="t-grid-view"> Rate Type </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#isMFDiscipline" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="isMFDiscipline" data-key="t-agent"> Discipline</a>
                                <div class="collapse menu-dropdown" id="isMFDiscipline">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="masterfile_DisciplineCode.php" class="nav-link" data-key="t-grid-view"> Code</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_DisciplineOffense.php" class="nav-link" data-key="t-list-view"> Offense </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="masterfile_DisciplineVerdict.php" class="nav-link" data-key="t-list-view"> Verdict </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idRecruitment" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idRecruitment">
                        <i class="ri-open-arm-line"></i><span>Recruitment</span> 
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
                        <i class="ri-spy-line"></i><span>Employment</span> 
                   </a>
                    <div class="collapse menu-dropdown" id="idEmployment">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="employment_designation.php" class="nav-link menu-link">Company Designation</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_department.php" class="nav-link menu-link">Company Department</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_division.php" class="nav-link menu-link">Company Division</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_information.php" class="nav-link menu-link">Employee Record</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_employmentstatus.php" class="nav-link">Employee Status</a>
                            </li>
                            <li class="nav-item">
                                <a href="monitoring_tunroverRate.php" class="nav-link">Turnover Rate</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_clearedLastpay.php" class="nav-link">Last Pay <span class="badge badge-pill bg-success">Cleared</span></a>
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
                        <i class="ri-stack-line"></i><span>Monitoring</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idMonitoring">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="employment_contractingMonitoring.php" class="nav-link menu-link">Employee Contract</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesMonitoring.php" class="nav-link menu-link">Staff Activities</a>
                            </li>
                            <li class="nav-item">
                                <a href="timesheets_activitiesAudit.php" class="nav-link menu-link">Employee Activities</a>
                            </li>
                            <li class="nav-item">
                                <a href="employment_reAssignment.php" class="nav-link menu-link">Re-Assignment</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idTrainingDev" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDev">
                        <i class="ri-git-repository-line"></i><span>Professional Devt.</span> 
                   </a>
                    <div class="collapse menu-dropdown" id="idTrainingDev">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#idTrainingDevTrainings" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDevTrainings"> Trainings</a>
                                <div class="collapse menu-dropdown" id="idTrainingDevTrainings">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="professionalDevtUpcoming.php" class="nav-link menu-link">Upcoming</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="trainingdev_programs.php" class="nav-link menu-link">Recent</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#idTrainingDevEmployee" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idTrainingDevEmployee"> Employee</a>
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
                    <a href="employee_disciplinaryAction.php" class="nav-link menu-link"> <i class="ri-article-line"></i> <span data-key="t-disciplinaryAction">Disciplinary Action</span><span class="badge badge-pill bg-danger"> </span></a>
                </li>

                <li class="nav-item">
                    <a href="employee_personnelActionForm.php" class="nav-link menu-link"> <i class="ri-bookmark-3-line"></i><span>Personnel Action Form</span><span class="badge badge-pill bg-primary"> </span></a>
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
                                    <span>Report Monitoring</span> 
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

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idPayroll" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idPayroll">
                        <i class="ri-bubble-chart-line"></i><span>Payroll</span> 
                   </a>
                    <div class="collapse menu-dropdown" id="idPayroll">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="payroll_employeeDTR.php" class="nav-link menu-link">Daily Time Record</a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_deductionlist.php" class="nav-link menu-link">Deductions</a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_artransaction.php" class="nav-link menu-link">AR Payment<span class="badge badge-pill bg-danger"> </span></a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_addbacktransaction.php" class="nav-link menu-link">Add Back<span class="badge badge-pill bg-success"> </span></a>
                            </li>
                            <li class="nav-item">
                                <a href="accounting_debitmemo.php" class="nav-link menu-link">Debit Memo</a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_debitmemotransmittal.php" class="nav-link menu-link">Transmittal Debit</a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_atmnumber.php" class="nav-link menu-link">Salary Payment</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#payrollhonorallowances" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="payrollhonorallowances">
                                    <span>Honorarium and allowances</span> 
                               </a>
                                <div class="collapse menu-dropdown" id="payrollhonorallowances">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="payrollhonorallowances_employee.php" class="nav-link">Employee</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="payrollhonorallowances_attendance.php" class="nav-link">Attendance</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="payrollhonorallowances_payroll.php" class="nav-link">Payroll</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#payrollemployee" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="payrollemployee">
                                    <span>Own Payroll</span> 
                                </a>
                                <div class="collapse menu-dropdown" id="payrollemployee">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="payroll_compensationEmployee.php" class="nav-link">Compensation</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="employee_atmnumber.php" class="nav-link">ATM Number</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="payroll_paySlip.php" class="nav-link">Payslip</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="payroll_Undecember.php" class="nav-link">13th Month</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="employee_deductionlist.php" class="nav-link">Deductions</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link collapsed" href="#reportsPayroll" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="reportsPayroll">
                                    <span>Report Monitoring</span> 
                               </a>
                                <div class="collapse menu-dropdown" id="reportsPayroll">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="reports_payslipSummary.php" class="nav-link menu-link">Corporate Payslip</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#idpayrollreportconverter" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idpayrollreportconverter">Salary Converter</a>
                                            <div class="collapse menu-dropdown" id="idpayrollreportconverter">
                                                <ul class="nav nav-sm flex-column">
                                                    <li class="nav-item">
                                                        <a href="reports_bankcashconvertersummaryOverview.php" class="nav-link">Overview</a>
                                                    </li>
                                                    <!-- <li class="nav-item">
                                                        <a href="reports_bankcashconvertersummary.php" class="nav-link">C-Summary</a>
                                                    </li> -->
                                                    <li class="nav-item">
                                                        <a href="reports_bankcashconverter.php" class="nav-link">Branch Details</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#idpayrollreportforout" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idpayrollreportforout">For Out Deductions</a>
                                            <div class="collapse menu-dropdown" id="idpayrollreportforout">
                                                <ul class="nav nav-sm flex-column">
                                                    <li class="nav-item">
                                                        <a href="payroll_remittanceforoutsummaryOverview.php" class="nav-link">Overview</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="payroll_remittanceforout.php" class="nav-link">Category Details</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a href="payroll_remittanceforinternal.php" class="nav-link">Internal Deductions</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- <li class="nav-item">
                                <a href="payroll_current_all.php" class="nav-link menu-link">Present Period Cover</a>
                            </li>
                            <li class="nav-item">
                                <a href="payroll_current_all.php" class="nav-link menu-link">History Period Cover</a>
                            </li> -->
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
                            <!-- <li class="nav-item">
                                <a href="upload_notepadattlog.php" class="nav-link" data-key="t-horizontal">Attlog</a>
                            </li> -->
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
                                            <a href="reports_employmentgender.php" class="nav-link" data-key="t-detached">Gender</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employeePlantilla.php" class="nav-link" data-key="t-detached">Plantilla</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_employeePlantillaShare.php" class="nav-link" data-key="t-detached">Plantilla Sharing</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="reports_branchAreaTally.php" class="nav-link" data-key="t-detached">Branch Area Tally</a>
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

                <!-- <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="idNotificationBtnPosting" data-bs-toggle="tooltip" data-bs-placement="top" title="Posting Notification">
                        <i class='ri-mail-check-line fs-2xl'></i>
                        <span id="idNotificationCounterPosting"></span>
                        <span id="idNotificationUnreadPosting" style="display:none">0</span>
                    </button>
                </div> -->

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