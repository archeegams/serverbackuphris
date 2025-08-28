<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])== "") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Allocation <?php echo date('F, Y') ?> - hris</title>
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

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include 'header.php'; ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">

                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <p id="datetodayformat" style="display: none;"><?php echo date('d M, Y') ?></p>
                                <p id="latestDate" style="display: none;"><?php echo date('m-d-Y') ?></p>
                                <p id="threedaysDate" style="display: none;"><?php 
                                    $curDate    = date('Y-m-d');
                                    $threeDays  = date('Y-m-d', strtotime("+3 days", strtotime($curDate)));
                                    $lastdmonth = date("Y-m-t", strtotime($curDate));
                                    if($threeDays >= $lastdmonth){
                                        echo date('d M, Y', strtotime($lastdmonth));
                                    }else{
                                        echo date('d M, Y', strtotime($threeDays));
                                    }
                                    
                                ?></p>

                                <p id="ldayofthemonth" style="display: none;"><?php 
                                    $curDate    = date('Y-m-d');
                                    $lastdmonth = date("t M, Y", strtotime($curDate));
                                    echo $lastdmonth;
                                ?></p>
                                <h4 class="mb-sm-0">Budget : <?php echo date('F, Y') ?> Overview</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Approved Budget</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-lg-12" id="approvedBudgetdivision">

                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="text-dark-75 mb-0"><?php echo $_SESSION['hris_department'].' • '.
                                                strtoupper($_SESSION['hris_companyName']).', '.strtoupper($_SESSION['hris_branchName']); ?>
                                            </p>
                                        </div>
                                        <label id="requestformaction" style="display: none;">oneistoone</label>
                                        <div class="flex-shrink-0">
                                            <h4 class="text-dark-75 mb-0" id="totalallocation">0.00</h4>
                                            <label id="bmh_id" style="display: none;"><?php echo $_SESSION['approvalbmh_id']; ?></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body" style="margin-top: -5px;">
                                    <div class="table-responsive table-card mt-0" style="max-height: 550px;">
                                        <table class="table mb-0" id="listofmasterfileapprovedbudget">
                                            <thead style="vertical-align: middle;" class="table-dark">
                                                <tr>
                                                    <td>DESCRIPTION</th>
                                                    <td class="text-center" width="20%">TRANSACTION</td>
                                                    <td width="12%"></td>
                                                    <td class="text-center" width="5%">QTY</td>
                                                    <td class="text-end" width="8%">AMOUNT</td>
                                                    <td class="text-end" width="8%">TOTAL</td>
                                                    <td class="text-end" width="12%">BALANCE</td>
                                                    <!-- <th class="text-end" width="5%">ACTION</th> -->
                                                    <!-- <th style="text-align:center">SUBTOTAL</th> -->
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <span class="fw-semibold">Guidelines:</span>
                                    <span id="note">All request forms must be submitted until 4:00 PM only to be processed on the same day. Requests received after the 4:00 PM cut-off will be processed the next business day. All budget for purchase order (PO) request forms must clearly specify the date, time, and purpose for which the items or services are required. Requests lacking any of these details may be delayed or returned for completion before processing. 
                                    </span>
                                    <!-- <div class="hstack gap-2 justify-content-end">
                                        <a href="#allowAlteration" class="btn btn-secondary btn-md" id="cancelrequestForm">Allow Alteration</a>
                                        <a href="#approvedAll" class="btn btn-primary btn-md" id="approvedAll">Approve All</a>
                                        <a href="#publishedBudget" class="btn btn-success btn-md" id="publishrequestForm">Publish Budget</a>
                                    </div> -->
                                </div>
                                
                            </div>

                        </div>

                        <div class="col-lg-5" id="requestFormdivision" style="display: none;">

                            <div class="col-lg-12" style="display: none;">
                                <label id="tremainingBalance">0</label>
                                <label id="totalrfallocation">0</label>
                                <label id="rfcategory">0</label>
                            </div>

                            <div class="card overflow-hidden">
                                <div class="card-header card-dark text-white">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="card-text mb-3" id="trfheaderdecription">Request Form Details</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <label class="text-white-75 mb-3" id="remainingBalance">0</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body z-1 position-relative">
                                    <div class="">
                                        <div class="row g-3"> 
                                            <div class="col-lg-4 col">
                                                <!-- <p class="text-muted mb-2 text-uppercase">RF DATE</p> -->
                                                <p class="mb-0"><span id="requestFDate"><?php echo strtoupper(date('F d, Y')); ?></span></p>
                                                <p class="mb-0">RF<span id="requestFNumber">24301901</span></p>
                                            </div>
                                            <div class="col-lg-8 col">
                                                <p class="mb-0"><span id="supplierName">Supplier Name</span></p>
                                                <p class="text-muted mb-0">
                                                    <span class="text-dark" id="billingpayment"></span>, <b class="text-dark" id="supplierAddress"></b>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12" style="display: none;">
                                <label id="brfibmaID">0</label>
                                <label id="oaremaingcontingency">0</label>
                                <label id="totalrfcontingency">0</label>
                                <label id="tremainingcontingency">0</label>
                                <label id="countrfcontingency">0</label>
                            </div>

                            <div class="col-lg-12" style="margin-top: -10px;">
                                <div class="card">

                                    <div class="card-header d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="flex-grow-1 mb-0">REQUEST ITEM INFORMATION</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <button type="button" class="btn btn-primary" id="idNewRFitem"><i class="ri-add-line align-bottom align-bottom"></i> <span class="ms-1 d-none d-sm-inline-block">New Item</span></button>
                                            <button type="button" class="btn btn-dark" id="idNewRFContigency"><i class="bi bi-plus-circle align-baseline"></i> <span class="ms-1 d-none d-sm-inline-block">Contingency</span></button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive" style="margin-top: -5px;">
                                            <table class="table table-striped" id="listofrequestiteminformation">
                                                <thead>
                                                    <tr class="table-dark">
                                                        <td class="text-center" scope="col" style="width: 8%;">QTY</td>
                                                        <td class="text-center" scope="col" style="width: 8%;">UNIT</td>
                                                        <td class="text-start">PARTICULAR</td>
                                                        <td scope="col" class="text-end">PRICE</td>
                                                        <td scope="col" class="text-end">AMOUNT</td>
                                                        <td scope="col" class="text-end" style="width: 10%;"></td>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <div class="" style="margin-top: -18px;">
                                            <table class="table table-borderless table-nowrap align-middle mb-0 ms-auto" id="listofrequestiteminformationtotal" style="width:250px">
                                                <tbody>
                                                    <tr class="fs-15">
                                                        <td scope="row">GRAND TOTAL</td>
                                                        <td class="text-end">0.00</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-lg-12" style="display: none;">
                                            <label id="tgrandtotal">0</label>
                                            <label id="dgrandtotal">0</label>
                                            <label id="rfitemcounter">0</label>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                            <label class="form-label">Attach Image Quotation, if Any.<span class="text-primary">*</span></label>
                                            <div class="input-group">
                                                <input type="file" id="fileImage" name="fileImage"  class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                                <button class="btn btn-success" type="button" id="upload_fileImage">Upload Image</button>
                                            </div>
                                            <!-- <ul class="list-unstyled mb-0" id="listofrequestformattachment"></ul> -->
                                            <!-- <div class="avatar-group" id="listofrequestformattachment"></div> -->
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="col-lg-12"  style="margin-top: -30px;">
                                            <div class="mt-0">
                                                <div class="avatar-group" id="listofrequestformattachment"></div>
                                            </div>
                                        </div>
                                    </div>

                                    

                                    <div class="card-footer">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="#allowAlteration" class="btn btn-danger btn-sm" id="cancelrequestForm"><i class="ri-close-line align-bottom"></i> Close RF</a>
                                            <a href="#publishedBudget" class="btn btn-success btn-sm" id="publishrequestForm"><i class="ri-funds-line align-bottom me-1"></i>Publish RF</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="modalindirequestformdetails" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">
                        <label id="modalindirequestformdetailsID" style="display: none;"></label>
                        <div class="modal-header bg-secondary text-center">
                            <p class="text-white text-center" id="modalindirequestformdetailsTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                        </div>
            
                        <div class="modal-body">

                            <div class="list-group nested-list nested-sortable" id="listofrequestformdetails" style="margin-top: -10px;">
                                <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <div>
                                        <div class="card rounded-0 border-top border-dashed">
                                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                                <div class="card-body text-center p-5">
                                                    <div class="spinner-border text-success" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <div class="mt-4">
                                                        <h5 class="mt-2">" Please Wait "</h5>
                                                        <p class="text-muted mb-0">Djavascript:void(0);ata-Relation : Retrieving Data from Server!.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12" style="margin-top: 10px;">
                                <div class="text-center">
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-info me-2"></i>Approval
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>Approved
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Dispproved
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void(0);" class="lh-1 align-middle link-secondary">
                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>Cancelled
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalindirequestform" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalindirequestformTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>

                            <p id="tmodalindirequestformTitle" style="display: none;">0</p>
                            <p id="brfh_bmaID" style="display: none;">0</p>
                            <p id="brfh_id" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Payment Category</label>
                                                <select class="form-select" id="brfh_mbyID"></select>
                                            </div>
                                            <div class="col-lg-6 col">
                                                <label class="form-label">Date Needed</label>
                                                <input type="text" class="form-control" data-provider="flatpickr" data-week-number data-date-format="d M, Y" placeholder="Select Start Deduction" id="ta_periodStart" value="<?php date_default_timezone_set("Asia/Manila"); echo date('d M, Y'); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">RF Purpose/Notation</label>
                                        <textarea type="text" class="form-control" rows="5" maxlength="3000" placeholder="Enter Request Purpose/Notation" id="brfh_purpose"></textarea>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Supplier Name</label>
                                            <input type="text" class="form-control" placeholder="Enter Supplier Name" id="brfh_supplier">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label">Supplier Address</label>
                                        <textarea type="text" class="form-control" rows="5" maxlength="3000" placeholder="Enter Supplier Address" id="brfh_supplieraddress"></textarea>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-center text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <!-- <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a> -->
                                            <button type="submit" class="btn btn-primary" id="modalindirequestformSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="modal fade" id="modalindirequestformConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalindirequestformConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalindirequestformConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modalindirequestnewItemContingency" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary text-center">
                            <p class="text-white text-center" id="modalindirequestnewItemContingencyTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            <p id="conbrfi_id" style="display: none;">0</p>
                            <p id="conbrfi_oldtotal" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Contingency Description</label>
                                            <textarea class="form-control" id="conbrfi_particular" rows="5" placeholder="Enter Particular or Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Quantity</label>
                                                    <input type="text" class="form-control" placeholder="Enter Quantity" id="conbrfi_quantity" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="1">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Units</label>
                                                    <input type="text" class="form-control" placeholder="Enter Units" id="conbrfi_units">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Unit Price</label>
                                                    <input type="text" class="form-control" placeholder="Enter Unit Price" id="conbrfi_unitprice" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Total Amount</label>
                                                    <input type="text" class="form-control text-center text-primary" placeholder="Enter Total" id="conbrfi_total" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="0.00" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger text-center">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <!-- <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal" id="modalindirequestnewItemContingencyClose"><i class="ri-close-line me-1 align-middle"></i> Close</a> -->
                                            <button type="submit" class="btn btn-primary" id="modalindirequestnewItemContingencySave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalrequestformnewItemContingencyConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalrequestformnewItemContingencyConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalrequestformnewItemContingencyConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalindirequestnewItem" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary text-center">

                            <p class="text-white text-center" id="modalindirequestnewItemTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            
                            <p id="brfi_id" style="display: none;">0</p>
                            <p id="brfi_oldtotal" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Item Description</label>
                                            <textarea class="form-control" id="brfi_particular" rows="5" placeholder="Enter Particular or Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Quantity</label>
                                                    <input type="text" class="form-control" placeholder="Enter Quantity" id="brfi_quantity" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="1">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Units</label>
                                                    <input type="text" class="form-control" placeholder="Enter Units" id="brfi_units">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Unit Price</label>
                                                    <input type="text" class="form-control" placeholder="Enter Unit Price" id="brfi_unitprice" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Total Amount</label>
                                                    <input type="text" class="form-control text-center text-primary" placeholder="Enter Total" id="brfi_total" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="0.00" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger text-center">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal" id="modalindirequestnewItemClose"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                            <button type="submit" class="btn btn-primary" id="modalindirequestnewItemSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modalrequestformnewItemConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalrequestformnewItemConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalrequestformnewItemConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modalrequestItemforDeletionConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalrequestItemforDeletionConfirmationID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalrequestItemforDeletionConfirmationTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalrequestItemforDeletionConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalbudgetpublishrequestForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalbudgetpublishrequestFormTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="#cancelpublishrequestForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="#publishrequestForm" class="btn btn-success" id="idmodalbudgetpublishrequestFormEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="modal fade" id="modalerrorhandlerImage" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-error-warning-line text-warning display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-muted"> Data-Relation : Only Images Allowed!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->


            <div class="modal fade" id="modalattachmentpreview" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalattachmentpreviewTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                        </div>
            
                        <div class="modal-body text-center">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12" id="modalattachmentpreviewImage">
                                        <img src="../assets/images/small/img-2.jpg" class="img-fluid" alt="Responsive image">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer" id="modalattachmentpreviewFullsize">
                            <!-- <a href="javascript:void(0);" class="link-success text-center">Full Size<i class="ri-arrow-right-s-line align-middle ms-1 lh-1"></i></a> -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalattachmentpreviewRemoveConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-2-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalattachmentpreviewRemoveConfirmationTitle">Data is Ready</h4>
                                <p class="mb-0" id="modalattachmentpreviewRemoveConfirmationID" style="display: none;">0</p>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalattachmentpreviewRemoveConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalerrorhandler" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-error-warning-line text-warning display-5"></i>
                            <div class="mt-2 pt-2">
                                <h4>Uh oh, something went wrong!</h4>
                                <p class="text-danger" id="modalerrorhandlermessage"></p>
                            </div>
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
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_budget_monthlyApprovedOverview.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>