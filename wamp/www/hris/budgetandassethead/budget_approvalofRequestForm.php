<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['budgetandassethead'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title><?php echo date('F, Y').' Request Form'; ?> - hris</title>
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
                                <h4 class="mb-sm-0"><?php echo date('F, Y').' Request Form Approval' ?></h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Request Form (RF)</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body bg-dark text-white">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="text-white mb-0" id="requestformcounter">Approval of Request Form</p>
                                            <p id="bma_id" style="display: none;">0</p>
                                            <p id="bma_idTotal" style="display: none;">0</p>
                                            <p id="brfitemallTemp" style="display: none;">0</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <p class="text-white mb-0" id="grandTotalRF">0.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="listofrequestformforapproval">
                        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                            <div>
                                <div class="card rounded-0 border-top border-dashed">
                                    <div class="card rounded-0 border-0 shadow-none mb-0">
                                        <div class="card-body text-center p-5">
                                            <div class="spinner-border text-success" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <div class="mt-4">
                                                <h5 class="mt-2">Please Wait!</h5>
                                                <p class="text-muted mb-0">Data-Relation : Retrieving Data from Server!.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row">
                        <div class="col-lg-12">

                            <div class="card">

                                <div class="card-body bg-dark text-white">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="search-box flex-grow-1">
                                            <p class="text-white mb-0" id="requestformcounter">Approval of Request Form</p>
                                            <p id="bma_id" style="display: none;">0</p>
                                            <p id="bma_idTotal" style="display: none;">0</p>
                                            <p id="brfitemallTemp" style="display: none;">0</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <p class="text-white mb-0" id="grandTotalRF">0.00</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-0" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                                    <ul class="list-group list-group-flush mt-0" id="listofrequestformforapproval">
                                        
                                    </ul>
                                </div>
                                
                            </div>
                        </div>

                    </div> -->

                </div>
            </div>
            

            <?php include 'footer.php' ?>


            <div class="modal fade" id="modalrequestforapproval" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content border-0">
                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalrequestforapprovalTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            <p id="brfi_brfhID" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-4 col">
                                                <div>
                                                    <p class="mb-0"><span id="requestFDate"><?php echo strtoupper(date('F d, Y')); ?></span></p>
                                                    <p class="mb-0">RF<span id="requestFNumber">24301901</span></p>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col">
                                                <div>
                                                    <p class="mb-0"><span id="supplierName">Supplier Name</span></p>
                                                    <p class="text-muted mb-0">
                                                        <span class="text-dark" id="billingpayment"></span>, <b class="text-dark" id="supplierAddress"></b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <div class="table-responsive" style="margin-top: -5px;">
                                                <table class="table table-striped" id="listofrequestiteminformation">
                                                    <thead>
                                                        <tr class="table-dark">
                                                            <td class="text-center" scope="col" style="width: 8%;">QTY</td>
                                                            <td class="text-center" scope="col" style="width: 8%;">UNIT</td>
                                                            <td class="text-start">PARTICULAR</td>
                                                            <td scope="col" class="text-end">PRICE</td>
                                                            <td scope="col" class="text-end">AMOUNT</td>
                                                            <td scope="col" class="text-end" style="width: 6%;"></td>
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

                                            <div class="col-lg-12">
                                                <label id="tgrandtotal">0</label>
                                                <label id="dgrandtotal">0</label>
                                                <label id="rfitemcounter">0</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12" style="margin-top: -30px;">
                                        <div>
                                            <label class="form-label">Requested By:</label>
                                            <p class="form-label" id="employeeName">_</p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Approval Notation</label>
                                            <textarea class="form-control" id="brfh_notation" rows="5" placeholder="Enter Approval Notation" maxlength="4000"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <!-- <label class="form-label text-danger text-cen">Note : Please fillout the form with correct Information to avoid Error!</label> -->
                                        <a href="javascript:void(0);" class="btn btn-success float-end" id="modalrequestforapprovalapproved"><i class="ri-thumb-up-line align-bottom me-1"></i>Posted RF</a>
                                        <a href="javascript:void(0);" class="btn btn-danger float-end me-1" id="modalrequestforapprovaldisapproved"><i class="ri-thumb-down-line align-bottom me-1"></i>Disapprove</a>
                                        <!-- <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-bottom"></i> Close RF Approval</a> -->
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalindirequestnewItemContingency" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary text-center">
                            <p class="text-white text-center" id="modalindirequestnewItemContingencyTitle"></p>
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
                                            <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal" id="modalindirequestnewItemContingencyClose"><i class="ri-close-line me-1 align-middle"></i> Close</a>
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

            <div class="modal fade" id="modalrequestforapprovalapprovedConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalrequestforapprovalapprovedConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalrequestforapprovalapprovedConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalrequestforapprovaldisapprovedConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-article-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalrequestforapprovaldisapprovedConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-danger" id="modalrequestforapprovaldisapprovedConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>






































            <div class="modal fade" id="idmodalApprovedAllocationHeader" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white text-center" id="idmodalApprovedAllocationHeaderTitle"></h5>
                            <p id="brfh_id">0</p>
                            <p id="brfh_status">0</p>
                            
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Approved Allocation</label>
                                            <select class="form-select" id="brfh_bmaID"></select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Purpose</label>
                                            <textarea class="form-control" id="brfh_purpose" style="height:100px;" placeholder="Enter RF Purpose"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Mode of Transaction</label>
                                            <select class="form-select" id="brfh_mbyID"></select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Supplier</label>
                                            <input type="text" class="form-control" placeholder="Enter Supplier" id="brfh_supplier">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="idmodalApprovedAllocationHeaderSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalApprovedAllocationHeaderConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-file-zip-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalApprovedAllocationHeaderConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="idmodalApprovedAllocationHeaderConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="modal fade" id="modalrequestformnewItem" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary p-3 text-center">
                            <h5 class="modal-title text-white text-center" id="modalrequestformnewItemTitle"></h5>
                            <p id="brfi_id">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Particular</label>
                                            <textarea class="form-control" id="brfi_particular" style="height:100px;" placeholder="Enter Particular"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Units</label>
                                                    <input type="text" class="form-control" placeholder="Enter Units" id="brfi_units">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label class="form-label">Item Status</label>
                                                    <select class="form-select" id="brfi_status">
                                                        <option value="active" selected>Active</option>
                                                        <option value="inactive">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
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
                                                    <label class="form-label">Unit Price</label>
                                                    <input type="text" class="form-control" placeholder="Enter Unit Price" id="brfi_unitprice" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="text-center">
                                            <label class="form-label">Total</label>
                                            <input type="text" class="form-control text-center" placeholder="Enter Total" id="brfi_total" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="0.00" disabled>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="modalrequestformnewItemclose">Close Form</button>
                                            <button type="submit" class="btn btn-primary" id="modalrequestformnewItemSave">Save & Update Information</button>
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
                            <i class="ri-bookmark-2-line display-5 text-success"></i>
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

















































            

            

            <div class="modal fade" id="modalbudgetallocationConfirmationRemove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-delete-bin-line display-5 text-danger"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationRemoveID" style="display: none;"></h4>
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationRemoveTitle">Deletion is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetallocationConfirmationRemoveEvent">Confirm</a>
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
    <script src="../assets/js/pages/modal.init.js"></script>

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_budget_approvalofRequestForm.js"></script>
    <script src="../assets/hris.js/check_notification.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>