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
    <title><?php echo $_SESSION['printmet_particular']; ?> Contract - hris</title>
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
            
            <!-- <div class="row justify-content-center" style="font-family: Century Gothic; font-size: 13px; "> -->
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                        <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>
                        <!-- <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button> -->
                    </div>
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="mt-0 mb-4" id="headerLink"></div>

                            <div class="text-center mt-2" style="">
                                <h5 style="font-size: 20px; margin-top: 30px;">REGULARIZATION CONTRACT OF EMPLOYMENT</h5>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane active" id="description" role="tabpanel">

                                    <!-- <p class="text-dark mb-3">
                                        Dear <b id="empLastName"></b>;
                                    </p> -->

                                    <p class="text-dark mb-0">
                                        <b class="text-dark" style="text-align: justify;">THIS AGREEMENT</b> is between <b class="text-dark" id="comp_name"></b> whose Registered Office is at Cor. Quirino Hayes St. Brgy. 37, Cagayan de Oro City (“the Employer”)
                                    </p>
                                    <p class="text-center mb-1">
                                        And
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        <b id="idHiredName">-</b> of <b id="idHiredCity">-</b> (“the Employee”)
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark" style="text-align: justify;">IT IS AGREED</b> that the Employer will employ the Employee and the Employee will work for the Employer on the following terms and conditions:
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">1.  Employment</b>
                                    </p>

                                    <p class="text-dark mb-3">
                                        The Employee agrees that he/she will at all times faithfully, industriously, and to the best of his/her skill, ability, experience and talents, perform all of the duties required of his/her position. In carrying out these duties and responsibilities, the Employee shall comply with all Employer’s policies, procedures, rules and regulations, both written and oral, as are announced by the Employer from time to time. It is also understood and agreed to by the Employee that his assignment, duties and responsibilities and reporting arrangements may be changed by the Employer in its sole discretion without causing termination of this agreement.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">2. Job title</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employee’s position is that of <b class="text-dark" style="text-decoration: underline;" id="empPosition">-</b>.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employee may from time to time be required to carry out such other reasonable duties as the Employer may decide, without additional remuneration, should this be necessary to meet the needs of the business.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">3. Commencement Date</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        This contract shall effectively begin on <b class="text-dark" style="text-decoration: underline;" id="periodDateStarted">-</b>.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">4. Employment Status</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        You will be employed on a <b class="text-dark" style="text-decoration: underline;"><?php echo $_SESSION['printmet_particular']; ?></b> basis.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">5. Hours of work</b>
                                    </p>

                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The company promotes standard working practices.  It is expected that your work is performed as 8 hours duty between the standard hours of 8:00am to 6:00pm Monday to Saturday and Sunday duty maybe required as scheduled unless otherwise there are changes provided that Manager informed the employee prior the commencement of your shift.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        From time to time, you may be required to work outside of these hours to attend to the requirements of your position.  
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employee may be required to work such further hours as may be necessary to fulfill his/her duties or the needs of the business.  Whenever possible, designated Manager will give the Employee reasonable notice of any additional hours. Time off in lieu of overtime may be provided.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">6. Place of work</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employee’s place of work will be at the hiring branch however the Employer reserves the right to change this to any place covered with <b class="text-dark" style="text-decoration: underline;">Motormate Group of Companies</b>. Reassignment and tour of duty maybe practiced from time to time considering that your position could be essential and needed to a certain branch / company.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        Employer may require employee of some travel for business purposes anytime.  You will be compensated for work-related travel expenses in accordance with the applicable and necessary.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">7. Payment</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        You shall be paid a <b class="text-dark" id="empr_period"></b> basis salary of <b class="text-dark" id="empr_basic"></b> payable on the 15th and end of the month. 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        On Salary packaging, the employer may change this policy in its discretion from time to time.  
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">8. Deductions from wages</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employer shall be entitled to suspend the Employee’s employment without pay in the event of the Employee refusing to obey a lawful order including (but not restricted to) those given to comply with the Employer's statutory obligations.  
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employer reserves the right and the Employee irrevocably authorizes the Employer, at any time during the Employee’s employment, or in any event upon termination, to deduct from the Employee’s wages/salary and/or any other monies due to the Employee, an amount equivalent to any of the following: 
                                    </p>
                                    <p class="text-dark mb-0" style="text-align: justify;">
                                        (i)     any overpayment of wages, salary, remuneration or other payment made to the Employee during the course of this employment;
                                    </p>
                                    <p class="text-dark mb-0" style="text-align: justify;">
                                        (ii)    the amount of any expenses claimed by the Employee and paid but subsequently disallowed by the Employer,
                                    </p>
                                    <p class="text-dark mb-0" style="text-align: justify;">
                                        (iii)   the outstanding amount of any loan or advance, debt to the company for e.g. food, gadgets, uniforms, and others made by the Employer to the Employee; and
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        (iv)    any cost of repairing any damage to or loss of property of, any fines or charges imposed upon or any other loss sustained by the Employer or any third party, caused by the Employee’s breach of contract or breach of the Employer’s rules or as a result of the Employee’s negligence or dishonesty.
                                    </p>


                                    <p class="text-dark mb-3">
                                        <b class="text-dark">9. Benefits</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        Employee is entitled of the mandatory statutory benefits e.g.  SSS, PhilHealth, & Pag-ibig. Other benefits may be provided by the employer however it is discretionary in nature.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">10.   Confidentiality</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        You shall undertake not to disclose or divulge to any person outside the company, any confidential knowledge or information regarding the company or the nature of the work of the company which you have obtained or will be obtain in the course of your employment with the company. Confidential information includes (but is not limited to) financial information, commercial information, technical information, sales and marketing information and trade secrets.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">11.    Other employment </b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employee must devote the whole of his/her time, attention and abilities during his/her hours of work to his/her duties for the Employer.  The employee may not, under any circumstance, whether directly or indirectly, undertake any other duties during his/her hours of work under this employment.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        An employee is bound not to engage in any business or employment to other dealer competitors of the same industry of <b class="text-dark" id="comp_nametwo">-</b> for a period of one (1) year from the time they ceased to be connected with the Company.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The company reserves the right to impose necessary liquidated damages maximum of <b class="text-dark">P50,000.00</b> pesos not less than <b class="text-dark">P30,000.00</b> once breach of this contract may be violated and the right to pursue legal litigation or lawsuit.
                                    </p>


                                    <p class="text-dark mb-3">
                                        <b class="text-dark">12.    Company rules</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        All existing as well as future rules and regulations issued by EMPLOYER are hereby deemed incorporated with this Contract. The EMPLOYEE recognizes that by signing this Contract, he/she shall be bound by all such rules and regulations which EMPLOYER may issue from time to time. On signing this Contract, the EMPLOYEE acknowledges his/her duty and responsibility to be aware of the rules and regulations of the EMPLOYER regarding his/her employment and to fully comply with this in good faith.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">13.    Termination of employment</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        Aside from the just and authorized causes for the termination of employment enumerated in Arts. 282 to 284 of the Labor Code, the following acts and/or omissions shall, without limitation, similarly constitute just and authorized grounds for the termination of employment by the EMPLOYER and/or grounds for the EMPLOYER to impose disciplinary measures:
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        a. Intentional or unintentional violation of the EMPLOYER’s policies, rules, and regulations as embodied in the Code of Discipline; 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        b. Commission of an act which affects a loss of confidence on the part of the EMPLOYER with regard to the EMPLOYEE’s ability to satisfactorily perform the duties and requirements of his/her employment 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        c. In the event of the EMPLOYEE being incapacitated by ill health, accident or physical or mental incapacity from fully performing his/her duties with the EMPLOYER for an aggregate period of ninety (90) days in any one calendar year, such incapacity being duly certified as such by the EMPLOYER’s appointed doctor; 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        d. Failure of the EMPLOYEE to pass two (2) consecutive evaluations of his/her work performance; and 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        e. Other similar acts, omissions, and/or event. 
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Contract of employment may be terminated by the EMPLOYER for any of the foregoing grounds and by observing the due process requirements of the law. In the event that the EMPLOYEE wishes to terminate this Contract of Employment for any reason, he/she must give thirty (30) days written notice to EMPLOYER prior to the effective date of termination, otherwise, failure on your part to do so will render you liable for liquidated damages. Upon termination of this employment, the EMPLOYEE shall promptly account for, return, and deliver to the EMPLOYER at the EMPLOYER’s main office, his/her I.D. Cards, Employee Handbook and all the EMPLOYER’s property, which may have been assigned or entrusted to his/her care or custody.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The company may not issue Separation Clearance for failure to follow 30 days’ notice of resignation has been disregarded. However, Certificate of Employment will be issued indicating the remaining accountabilities in the company.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">14.    Right to search</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employer reserves the right to search employees or any of their property held on the Employer’s premises, at any time, if the Employer believes that its Alcohol and Drugs Abuse Policy is being infringed or if it believes that an employee may have committed a criminal offense.
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        If the Employee refuses to comply with the Employer’s Search Procedure, such refusal will normally be treated as amounting to gross misconduct and will entitle the Employer to take disciplinary action including dismissal.
                                    </p>

                                    <p class="text-dark mb-3">
                                        <b class="text-dark">15.    General</b>
                                    </p>
                                    <p class="text-dark mb-3" style="text-align: justify;">
                                        The Employer reserves the right to vary the terms of employment contained in this Agreement.  The Employer will notify the Employee in writing within one month of such variation.
                                    </p>

                                    <p class="text-dark mb-5 mt-5">
                                        Signed By:
                                    </p>

                                    <!-- <h6 class="fs-md" id="empmakerName">-</h6> -->
                                    <hr style="height: 2px; width: 250px; border: solid black 1px;">
                                    <p class="text-muted mb-5">Company Owner / Representative</p>

                                    <!-- <p class="text-dark mb-3">
                                        We are pleased to inform you that we are engaging your services as <b id="empPosition"></b> effective <b id="periodStart"></b> to <b id="periodEnd"></b> with a <b id="empr_period"></b> of <b id="empr_basic"></b>. The following are the conditions of your employment with this Company:
                                    </p> -->

                                    <div class="mt-1 pt-1">
                                        <p class="mb-1" style="text-align: justify;">
                                            &emsp;&emsp;&emsp;&emsp;Wherefore, I HEREBY CERTIFY that I have read and fully understood the terms and conditions of the foregoing Employment and/or the contents thereof having been read and explained to me in my own dialect and hereby accept them accordingly.
                                        </p>
                                    </div>

                                    <div class="mt-1 pt-1">
                                        <p class="mb-5" style="text-align: justify;">
                                            &emsp;&emsp;&emsp;&emsp;Thus, done this 
                                                <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;day of 
                                                <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;
                                                20 
                                                <u><?php 
                                                    for ($i=0; $i < 10; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; at Cor. Quirino Hayes St. Brgy. 37, Cagayan de Oro City.
                                        </p>
                                    </div>

                                    <h6 class="fs-md" id="overPrintName" style="text-decoration: underline;"></h6>
                                    <p class="text-muted mb-5">Employee Name & Signature</p>



                                    <p class="text-dark mb-3 mt-3">
                                        Witnessed:
                                    </p>
                                    <p class="text-dark mb-2">
                                        <u><?php 
                                            for ($i=0; $i < 75; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>
                                    </p>
                                    <p class="text-dark mb-2">
                                        &emsp;&emsp;&emsp;&emsp;<u><?php 
                                            for ($i=0; $i < 75; $i++) { 
                                                echo "&nbsp;";
                                            }
                                        ?></u>
                                    </p>

                                    <div class="text-center mt-0" style="">
                                        <h5 style="font-size: 20px; margin-top: 30px;">A C K N O W L E D G E M E N T</h5>
                                    </div>

                                    <div class="mt-0 text-center pt-1">
                                        <p class="mb-1" style="margin-top: 10px;">(REPUBLIC OF THE PHILIPPINESS)<br>(CAGAYAN DE ORO CITY) s.s.</p>
                                    </div>
                                    <div class="mt-4 pt-1">
                                        <p class="mb-1" style="text-align: justify;">
                                            &emsp;&emsp;&emsp;&emsp;BEFORE ME, this <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; day of <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; in <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, personally appeared <u><?php 
                                                    for ($i=0; $i < 50; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;  with Government issued No. <u><?php 
                                                    for ($i=0; $i < 30; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; at  <u><?php 
                                                    for ($i=0; $i < 30; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; on <u><?php 
                                                    for ($i=0; $i < 20; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;, known to me to be acknowledge to me that the same is his/her free act and deed.
                                        </p>
                                    </div>
                                    <div class="mt-4 pt-1">
                                        <p class="mb-1" style="text-align: justify;">
                                            &emsp;&emsp;&emsp;&emsp;IN WITNESS WHEREOF, I have hereunto set my hand and affixed my notarial seal on the date and place above-mentioned.
                                        </p>
                                    </div>

                                    <div class="mt-4 pt-1">
                                        <p class="mb-1" style="margin-top: 10px; font-size: 1rem;">
                                            Doc. No. <u><?php 
                                                    for ($i=0; $i < 22; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; <br>
                                            Page No. <u><?php 
                                                    for ($i=0; $i < 21; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp; <br>
                                            Book No. <u><?php 
                                                    for ($i=0; $i < 21; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;  <br>
                                            Series of 20<u><?php 
                                                    for ($i=0; $i < 17; $i++) { 
                                                        echo "&nbsp;";
                                                    }
                                                ?></u>&nbsp;
                                        </p>
                                    </div>

                                </div>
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
                                <h4 class="mb-3">Please Wait!</h4>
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
    <!-- <script src="../assets/js/plugins.js"></script> -->
    <script src="../assets/js/hris.plugins.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <script src="../assets/js/pages/invoice-overview.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printemploymentcontract_regular.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
<!--     <script>
        const button = document.getElementById('download-button');

            function generatePDF() {
                // Choose the element that your content will be rendered to.
                const element = document.getElementById('invoice');
                // Choose the element and save the PDF for your user.
                html2pdf().from(element).save();
            }

            button.addEventListener('click', generatePDF);
    </script> -->
</body>

</html>