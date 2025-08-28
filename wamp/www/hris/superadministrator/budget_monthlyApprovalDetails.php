<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])== "") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }else if ($_SESSION['approvalbmh_id'] == "") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: budget_monthlyApprovallistView.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">


<head>

    <meta charset="utf-8">
    <title>Budget : <?php echo $_SESSION['approvalbmh_monthName'].' '.$_SESSION['approvalbmh_year'] ?> - hris</title>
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
                                <h4 class="mb-sm-0">Budget : <?php echo $_SESSION['approvalbmh_monthName'].' '.$_SESSION['approvalbmh_year'] ?> Overview</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo ucwords(strtolower($_SESSION['config_category'])); ?></a>
                                        </li>
                                        <li class="breadcrumb-item active">Budget Proposal</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="search-box flex-grow-1">
                                    <p class="text-dark-75 mb-0" id="getInformation"><?php echo $_SESSION['approvalbmh_createdBy'].' • '.$_SESSION['approvalbmh_compID'].', '.$_SESSION['approvalbmh_branchID'].', '.$_SESSION['approvalbmh_depID']; ?></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <h3 class="text-dark-75 mb-0" id="totalallocation">0.00</h3>
                                    <label id="bmh_id" style="display: none;"><?php echo $_SESSION['approvalbmh_id']; ?></label>
                                </div>
                            </div>
                        </div>

                        <div class="card-body" style="margin-top: -5px;">
                            <div class="table-responsive table-card mt-0" style="max-height: 550px;">
                                <table class="table mb-0" id="listofbudgetallocationforapproval">
                                    <thead style="vertical-align: middle;" class="table-dark">
                                        <tr>
                                            <td>DESCRIPTION</th>
                                            <td class="text-center" width="15%">TRANSACTION</td>
                                            <td class="text-center" width="8%">STATUS</td>
                                            <td class="text-center" width="5%">QTY</td>
                                            <td class="text-end" width="10%">AMOUNT</td>
                                            <td class="text-end" width="10%">TOTAL</td>
                                            <th class="text-end" width="3%"><span class="badge badge-pill bg-success"> </span></th>
                                            <!-- <th style="text-align:center">SUBTOTAL</th> -->
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="align-items-center mt-4 pt-2 row">
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="search-box flex-grow-1">
                                        <button type="button" class="btn btn-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Close Budget" id="closedbudget"><i class="ri-close-line align-bottom"></i><span class="ms-1 d-none d-sm-inline-block">Close Budget</span></button>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <button type="button" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Allow Alteration" id="openAll"><i class="ri-pencil-line display align-bottom"></i><span class="ms-1 d-none d-sm-inline-block">Allow Alteration</span></button>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Approve All" id="approvedAll"><i class="ri-thumb-up-line display align-bottom"></i><span class="ms-1 d-none d-sm-inline-block">Approve All</span></button>
                                        <button type="button" class="btn btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Posting Budget" id="postedBudget"><i class="ri-lock-2-line display align-bottom"></i><span class="ms-1 d-none d-sm-inline-block">Posting Budget</span></button>
                                    </div>
                                </div>
                                <!-- <div class="hstack gap-2 justify-content-end">
                                    <a href="#allowAlteration" class="btn btn-secondary btn-md" id="openAll">Allow Alteration</a>
                                    <a href="#approvedAll" class="btn btn-primary btn-md" id="approvedAll">Approve All</a>
                                    <a href="#publishedBudget" class="btn btn-success btn-md" id="postedBudget">Posted Budget</a>
                                </div> -->
                            </div>
                        </div>

                        <!-- <div class="card-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <a href="#closePostedBudget" class="btn btn-link link-danger fw-medium" id="closedbudget"><i class="ri-close-line me-1 align-middle"></i> Close Budget</a>
                                <a href="#allowAlteration" class="btn btn-secondary btn-md" id="openAll">Allow Alteration</a>
                                <a href="#approvedAll" class="btn btn-primary btn-md" id="approvedAll">Approve All</a>
                                <a href="#publishedBudget" class="btn btn-success btn-md" id="postedBudget">Posted Budget</a>
                            </div>
                        </div> -->
                        
                    </div>
                    
                </div>
            </div>

            <?php include 'footer.php' ?>

            <div class="modal fade" id="modalbudgetallocation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0">

                        <div class="modal-header bg-secondary">
                            <p class="text-white" id="modalbudgetallocationTitle">0</p>
                            <a href="javascript:void(0);" style="margin-top: -18px;" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i></a>
                            <p id="bma_id" style="display: none;">0</p>
                            <p id="bma_oldamount" style="display: none;">0</p>
                        </div>
            
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">

                                    <!-- <div class="col-lg-12">
                                        <div>
                                            <label class="form-label">Mode of Transaction</label>
                                            <select class="form-select" id="bma_mbyID"></select>
                                        </div>
                                    </div> -->

                                    <div class="col-lg-12">
                                        <div class="row gy-1">
                                            <div class="col-lg-3 col">
                                                <div class="text-center">
                                                    <label class="form-label">QTY</label>
                                                    <input type="text" class="form-control text-center" placeholder="Enter Quantity" id="bma_quantity" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="1">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col">
                                                <div>
                                                    <label class="form-label">Unit Price</label>
                                                    <input type="text" class="form-control text-end" placeholder="Enter Unit Price" id="bma_unitprice" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                </div>
                                            </div>
                                            <div class="col-lg-5 col">
                                                <div class="text-center">
                                                    <label class="form-label">Total</label>
                                                    <input type="text" class="form-control text-center text-success bg-secondary link-success" placeholder="Enter Total" id="bma_total" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="0.00" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class="form-label text-danger">Note : Please fillout the form with correct Information to avoid Error!</label>
                                        <div class="hstack gap-2 justify-content-end">
                                            <!-- <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" id="close-addCourseModal">Close Form</button> -->
                                            <button type="submit" class="btn btn-primary" id="modalbudgetallocationSave">Save & Update Information</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalbudgetallocationConfirmation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="modalbudgetallocationConfirmationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="javascript:void(0);" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="javascript:void(0);" class="btn btn-success" id="modalbudgetallocationConfirmationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>







            <div class="modal fade" id="idmodalbudgetApprovedAll" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-thumb-up-line display-5 text-primary"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalbudgetApprovedAllTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm your Approval"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="#cancelApprovedAll" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="#ApprovedAll" class="btn btn-success" id="idmodalbudgetApprovedAllEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalbudgetPostedBudget" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-lock-2-line display-5 text-success"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalbudgetPostedBudgetTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="#cancelPostedBudget" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="#PostedBudget" class="btn btn-success" id="idmodalbudgetPostedBudgetEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalbudgetAllowAlteration" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-pencil-line display-5 text-secondary"></i>
                            <div class="mt-4">
                                <h4 class="mb-3" id="idmodalbudgetAllowAlterationTitle">Data is Ready</h4>
                                <p class="text-muted mb-4">Data-Relation : " Please confirm "</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="#cancelPostedBudget" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cancel</a>
                                    <a href="#PostedBudget" class="btn btn-success" id="idmodalbudgetAllowAlterationEvent">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="idmodalbudgetstatusApproved" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-check-line display-5 text-success"></i>
                            <div class="mt-2">
                                <h4 class="mb-3" id="idmodalbudgetstatusApprovedTitle">Data is Ready</h4>
                                <h4 class="mb-3" id="idmodalbudgetstatusApprovedID" style="display: none;">0</h4>
                                <p class="text-muted mb-2">Data-Relation : " Please confirm your Approval"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <!-- <a href="#ApprovedHold" class="btn btn-primary" id="idmodalbudgetstatusApprovedHold">
                                        <i class="ri-funds-line me-1 align-middle"></i> Hold
                                    </a> -->
                                    <a href="#ApprovedRejected" class="btn btn-danger" id="idmodalbudgetstatusApprovedRejected">
                                        <i class="ri-close-line me-1 align-middle"></i> Disapprove
                                    </a>
                                    <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalbudgetstatusHold" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-funds-line display-5 text-primary"></i>
                            <div class="mt-2">
                                <h4 class="mb-3" id="idmodalbudgetstatusHoldTitle">Data is Ready</h4>
                                <h4 class="mb-3" id="idmodalbudgetstatusHoldID" style="display: none;">0</h4>

                                <!-- <form action="javascript:void(0);">
                                    <div class="row g-3 mb-4">

                                        <div class="col-lg-12">
                                            <label class="form-label">Proposed Allocation</label>
                                            <input type="text" style="font-size: 30px;" class="form-control text-center" placeholder="Total Amount" id="idmodalbudgetstatusHoldAmount" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        </div>

                                    </div>
                                </form> -->

                                <p class="text-muted mb-4">Data-Relation : " Please confirm your Approval"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="#HoldRejected" class="btn btn-danger" id="idmodalbudgetstatusapprovaldisapproved">
                                        <i class="ri-close-line me-1 align-middle"></i> Disapprove
                                    </a>
                                    <a href="#HoldApproved" class="btn btn-success" id="idmodalbudgetstatusapprovalapproved">
                                        <i class="ri-check-line me-1 align-middle"></i> Approve Allocation
                                    </a>
                                    <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="idmodalbudgetstatusRejected" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <i class="ri-close-line display-5 text-danger"></i>
                            <div class="mt-2">
                                <h4 class="mb-3" id="idmodalbudgetstatusRejectedTitle">Data is Ready</h4>
                                <h4 class="mb-3" id="idmodalbudgetstatusRejectedID" style="display: none;">0</h4>
                                <p class="text-muted mb-2">Data-Relation : " Please confirm your Approval"</p>
                                <div class="hstack gap-2 justify-content-center">
                                    <!-- <a href="#RejectedHold" class="btn btn-primary" id="idmodalbudgetstatusRejectedHold">
                                        <i class="ri-funds-line me-1 align-middle"></i> Hold
                                    </a> -->
                                    <a href="#RejectedApproved" class="btn btn-success" id="idmodalbudgetstatusRejectedApproved">
                                        <i class="ri-check-line me-1 align-middle"></i> Approve Allocation
                                    </a>
                                    <a href="#closeForm" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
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
    <script src="../assets/hris.js/core_budget_monthlyApprovalDetails.js"></script>
    <!-- <script src="../assets/hris.js/check_notification.js"></script> -->
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>