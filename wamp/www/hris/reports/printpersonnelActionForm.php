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
    <title>paf - hris</title>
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

                            <div class="mt-0 mb-4" id="printableHeader"></div>
                            <!-- <div class="mt-0 mb-4" id="headerLink"></div> -->
                            <!-- <div class="mt-3">
                                <h6 class="text-dark text-uppercase fw-semibold mb-1">Human Resource Department</h6>
                                <label class="text-dark mb-1">Quirino-Hayes St. Barangay 37</label>
                                <label class="text-dark mb-1">City : Cagayan De Oro, 9000</label>
                                <label class="text-dark mb-1">Phone : (088) 857-1488 • 857-1489 • +63 9177941266</label>
                                <label class="text-dark mb-1">Email : corporatemgchrd@gmail.com</label>
                            </div> -->
                            <div class="table-responsive mt-4">
                                <table class="table table-bordered align-middle table-nowrap mb-0">
                                    <tbody>
                                        <tr>
                                            <td style="background-color: #eef0f7 !important">PERSONNEL ACTION FORM - PAF</td>
                                            <td width="33.333%">
                                                <div class="d-flex align-items-center">
                                                    <label class="mb-0 flex-grow-1 text-dark">DATE : </label>
                                                    <div class="flex-shrink-0" >
                                                        <b class="text-dark"><?php echo strtoupper(date('M d, Y')) ?></b>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>EMPLOYEE NAME : <b class="text-dark" id="empName">_</b></td>
                                            <td width="33.333%">
                                                <div class="d-flex align-items-center">
                                                    <label class="mb-0 flex-grow-1 text-dark">DATE HIRED : </label>
                                                    <div class="flex-shrink-0" >
                                                        <b class="text-dark" id="empHiredDate">_</b>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">DEPARTMENT : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="text-dark" id="empApprovalDept">_</b>
                                                </div>
                                            </td>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">REPORTING TO : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="text-dark" id="empApprovalName">_</b>
                                                </div>
                                            </td>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">POSITION : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="text-dark" id="empApprovalPosition">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="background-color: #eef0f7 !important">
                                                <div class="text-center">
                                                    <b style="font-size: 12px;">HR ACTION</b>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">DATE FROM : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b id="empRatePrevious">_</b>
                                                </div>
                                            </td>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">DATE TO : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b id="empRatePresent">_</b>
                                                </div>
                                            </td>
                                            <td width="33.333%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">PAF STATUS : </label>
                                                <div class="flex-shrink-0 text-center" >
                                                    <b id="empRateCategory">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="background-color: #eef0f7 !important">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">STATUS DETAILS</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>
                                            <!-- <td width="20%"></td> -->
                                            <td width="60%" colspan="2">
                                                <div class="flex-shrink-0 text-center" >
                                                    <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">CURRENT</label>
                                                </div>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">EFFECTIVE DATE</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="20%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">EMPLOYMENT STATUS</label>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="nameWorkStatus">_</b>
                                                </div>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="namewsPeriodDate">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="20%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">POSITION</label>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="namePosition">_</b>
                                                </div>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="reAssignDate">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="20%">
                                                <label class="mb-0 flex-grow-1 text-dark" style="font-size: 12px;">DEPARTMENT</label>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="nameDepartment">_</b>
                                                </div>
                                            </td>
                                            <td width="40%">
                                                <div class="flex-shrink-0 text-center" >
                                                    <b class="mb-0 flex-grow-1" id="nameBranch">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="background-color: #eef0f7 !important">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">COMPENSATION DETAILS</label>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>                                        
                                            <td colspan="2" width="50%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">BASIC PREVIOUS TIP</label>
                                                </div>
                                            </td>
                                            <td colspan="3" width="50%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">NEW SALARY</label>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td width="20%">
                                                <label style="font-size: 12px;" class="text-dark">SALARY</label>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <b class="mb-0 flex-grow-1 text-dark"></b>
                                                    <div class="flex-shrink-0" >
                                                        <b id="empRatePreviousSalary">_</b>
                                                    </div>
                                                </div>
                                            </td>
                                            <td width="15%" class="table-light">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">BASIC</label>
                                                </div>
                                            </td>
                                            <td width="15%" class="table-light">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">COLA</label>
                                                </div>
                                            </td>
                                            <td class="table-light">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">EFFECTIVE DATE</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label style="font-size: 12px;" class="text-dark">ALLOWANCES</label>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <label class="mb-0 flex-grow-1 text-dark"></label>
                                                    <div class="flex-shrink-0" >
                                                        <b id="empHired">-</b>
                                                    </div>
                                                </div>
                                            </td>
                                            <td width="15%">
                                                <div class="text-center">
                                                    <b id="empRatePresentSalary">_</b>
                                                </div>
                                            </td>
                                            <td width="15%">
                                                <div class="text-center">
                                                    <b id="empRatePresentCola">_</b>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <b id="empRatePresentEffective">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr style="background-color: #eef0f7 !important">
                                            <td colspan="2" width="50%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">OTHER PRIVILEGES (ALLOWANCES)</label>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">AMOUNT</label>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">EFFECTIVE DATE</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;" id="listofAllowancesUpdated">
                                    <tbody></tbody>
                                </table>
                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr style="background-color: #eef0f7 !important">
                                            <td colspan="2" width="50%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">SUBJECT FOR LIQUIDATION (ALLOWANCES)</label>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">AMOUNT</label>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;" class="text-dark">EFFECTIVE DATE</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;" id="listofAllowancesUpdatedLiquidation">
                                    <tbody></tbody>
                                </table>

                                <table class="table table-bordered align-middle mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>
                                            <td colspan="2" width="50%">
                                                <div class="text-center">
                                                    <label style="font-size: 12px;">TOTAL INCOME PACKAGES</label>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center">
                                                    <b class="mb-0 text-info" id="totalIncomePackage"></b>
                                                </div>
                                            </td>
                                            <td width="25%">
                                                <div class="text-center"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <label class="mb-0 flex-grow-1" style="font-size: 12px;">NOTE : </label>
                                                <div class="flex-shrink-0 text-center">
                                                    <b class="text-danger">ALL ALLOWANCES AND/OR PRIVILEGES MAY BE TAKEN ANY TIME UPON THE DISCRETION OF THE MANAGEMENT.<br>CRA - a discretionary allowance given in compensation of your current position handled and cannot be transferrable once transferred to other dept. (Shall be released through payroll)</b>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered align-middle table-nowrap mb-0" style="margin-top: -1px;">
                                    <tbody>
                                        <tr>
                                            <td width="50%">
                                                <label class="mb-0 flex-grow-1" style="font-size: 12px;">EMPLOYEE SIGNATURE : </label>
                                                <div class="flex-shrink-0 text-center" style="margin-top:20px;">
                                                    <b id="empNameSignature">_</b>
                                                </div>
                                            </td>
                                            <td width="50%">
                                                <label class="mb-0 flex-grow-1" style="font-size: 12px;">IMMEDIATE SUPERIOR : </label>
                                                <div class="flex-shrink-0 text-center" style="margin-top:20px;">
                                                    <b id="empApprovalSignature">_</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%">
                                                <label class="mb-0 flex-grow-1" style="font-size: 12px;"><?php echo strtoupper($_SESSION['hris_position']); ?> : </label>
                                                <div class="flex-shrink-0 text-center" style="margin-top:20px;">
                                                    <b id=""><?php echo strtoupper($_SESSION['hris_fullname']); ?></b>
                                                </div>
                                            </td>
                                            <td width="50%">
                                                <label class="mb-0 flex-grow-1" style="font-size: 12px;">GENERAL MANAGER / DIRECT MANAGER : </label>
                                                <div class="flex-shrink-0 text-center" style="margin-top:20px;">
                                                    <b id="empdiretManagerSignature">-</b>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <div class="flex-shrink-0 text-center" style="margin-top:40px;">
                                                    <b id="empSignatoryName">CARLOS R. MACASARTE</b>
                                                    <br/>
                                                    <label id="empSignatoryPosition" style="font-size: 12px;">CHIEF EXECUTIVE OFFICER</label>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                            </div>

                            <!-- <div class="mt-4 pt-2">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="text-dark text-uppercase mb-4">Prepared By</label>
                                        <h6 class="fs-md"><?php echo $_SESSION['hris_fullname']; ?></h6>
                                        <label class="text-dark mb-0"><?php echo $_SESSION['hris_position']; ?></label>
                                    </div>
                                </div>
                            </div> -->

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
                                <label class="text-dark mb-4"> Data-Relation : Retrieving Data from Server!.</label>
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
    <script src="../assets/hris.js/core_printpersonnelActionForm.js"></script>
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