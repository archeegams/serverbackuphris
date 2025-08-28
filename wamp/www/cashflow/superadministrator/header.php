<?php

    if (isset($_SESSION['superadministrator'])=="") {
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
                    <a href="index.php" class="nav-link menu-link"> <i class="ri-dashboard-line"></i> <span data-key="t-dashboards">Dashboards</span></a>
                </li>
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>


                <li class="nav-item">
                    <a href="#idMasterfile" class="nav-link menu-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMasterfile">
                        <i class="ri-folder-5-line"></i> <span data-key="t-real-estate">Masterfile</span>
                    </a>
                    <div class="collapse menu-dropdown" id="idMasterfile">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="masterfile_company.php" class="nav-link" data-key="t-grid-view">Company</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankName.php" class="nav-link" data-key="t-grid-view">Bank</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_Branch.php" class="nav-link" data-key="t-list-view">Branch</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankBranch.php" class="nav-link" data-key="t-list-view">Branch Bank</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_cashFlowHeader.php" class="nav-link" data-key="t-grid-view">Cash Flow</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankPassbook.php" class="nav-link" data-key="t-grid-view">Cash-in-Bank</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankPassbookcategory.php" class="nav-link" data-key="t-grid-view">CiB Category</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankPassbooksubcategory.php" class="nav-link" data-key="t-grid-view">CiB Sub-category</a>
                            </li>
                            <li class="nav-item">
                                <a href="masterfile_bankPassbooktype.php" class="nav-link" data-key="t-grid-view">CiB Type</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="employee_configuration.php" class="nav-link menu-link"> <i class="ri-group-line"></i> <span data-key="t-Privileges">User's Privileges</span> </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idMonitoring" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idMonitoring">
                        <i class="ri-stack-line"></i> <span data-key="t-CashFlowMonitoring">Cash Flow Monitoring</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idMonitoring">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="cfmonitoringSalevsDeposit.php" class="nav-link menu-link">Sales • Deposit<span class="badge badge-pill bg-success" data-key="t-hot">Cashier</span></a> 
                            </li>
                            <li class="nav-item">
                                <a href="cfmonitoringSalevsDepositFinance.php" class="nav-link menu-link">Sales • Deposit<span class="badge badge-pill bg-primary" data-key="t-hot">Finance</span></a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="cfmonitoringFixer.php" class="nav-link menu-link"> <i class="ri-stack-line"></i> <span data-key="t-CashFlowFixer">Cash Flow Fixer</span> </a>
                </li>
                
                <li class="nav-item">
                    <a href="cfmonitoringCashinBank.php" class="nav-link menu-link"> <i class="ri-bank-line"></i> <span data-key="t-CashFlowFixer">CiB Transaction</span> </a>
                </li>

                <li class="nav-item">
                    <a href="cfmonitoringCashinBankPostingTransaction.php" class="nav-link menu-link"> <i class="ri-bank-line"></i> <span data-key="t-CashFlowFixer">CiB Posting Transaction</span> </a>
                </li>

                <li class="nav-item">
                    <a href="cfmonitoringCashinBankConsolidate.php" class="nav-link menu-link"> <i class="ri-bank-line"></i> <span data-key="t-CashFlowFixer">CiB Consolidate</span> </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#idReports" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="idReports">
                        <i class="ri-article-line"></i> <span data-key="t-CashFlowMonitoring">Reports</span> 
                    </a>
                    <div class="collapse menu-dropdown" id="idReports">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="reports_cashflowSalesvsDeposit.php" class="nav-link" data-key="t-detached">Sales vs Deposit (Month)</a>
                            </li>
                            <li class="nav-item">
                                <a href="reports_cashflowSalesvsDepositRange.php" class="nav-link" data-key="t-detached">Sales vs Deposit (Range)</a>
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

                <!-- <div class="dropdown topbar-head-dropdown ms-1 header-item">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class='bi bi-grid fs-2xl'></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg p-0 dropdown-menu-end">
                        <div class="p-3 border-top-0 border-start-0 border-end-0 border-dashed border">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 fw-semibold fs-base"> Browse by Apps </h6>
                                </div>
                                <div class="col-auto">
                                    <a href="#!" class="btn btn-sm btn-subtle-info"> View All Apps
                                        <i class="ri-arrow-right-s-line align-middle"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="p-2">
                            <div class="row g-0">
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/github.png" alt="Github">
                                        <span>HandBook</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/bitbucket.png" alt="bitbucket">
                                        <span>Bitbucket</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/dribbble.png" alt="dribbble">
                                        <span>Dribbble</span>
                                    </a>
                                </div>
                            </div>

                            <div class="row g-0">
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/dropbox.png" alt="dropbox">
                                        <span>Dropbox</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/mail_chimp.png" alt="mail_chimp">
                                        <span>Mail Chimp</span>
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="dropdown-icon-item" href="#!">
                                        <img src="../assets/images/brands/slack.png" alt="slack">
                                        <span>Slack</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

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
                        <!-- <a class="dropdown-item" href="profile_user.php"><i class="mdi mdi-account-circle text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Profile</span></a> -->
                        <!-- <a class="dropdown-item" href="employee_configuration.php"><i class="ri-group-line text-muted fs-lg align-middle me-1"></i> <span class="align-middle">User's Configuration</span></a> -->
                        <a class="dropdown-item" href="changePassword.php"><i class="mdi mdi-form-textbox-password text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Change Password</span></a>
                        <a class="dropdown-item" href="aboutus.php"><i class="mdi mdi-lifebuoy text-muted fs-lg align-middle me-1"></i> <span class="align-middle">About Us</span></a>
                        <!-- <a class="dropdown-item" href="apps-chat.html"><i class="mdi mdi-message-text-outline text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Messages</span></a>
                        <a class="dropdown-item" href="apps-tickets-overview.html"><i class="mdi mdi-calendar-check-outline text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Taskboard</span></a>
                        <a class="dropdown-item" href="pages-faqs.html"><i class="mdi mdi-lifebuoy text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Help</span></a> -->
                        <div class="dropdown-divider"></div>
                        <!-- <a class="dropdown-item" href="pages-profile.html"><i class="mdi mdi-wallet text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Balance : <b>$8451.36</b></span></a> -->
                        <!-- <a class="dropdown-item" href="profile_settings.php"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-lg align-middle me-1"></i> <span class="align-middle">Settings</span></a> -->
                        <a class="dropdown-item" href="../auth-logout.php"><i class="mdi mdi-logout text-muted fs-lg align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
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