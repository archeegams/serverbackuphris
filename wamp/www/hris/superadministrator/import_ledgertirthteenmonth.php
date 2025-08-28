<?php

    session_start();
    include("../assets/hris.php/conn_master.php");

    if (isset($_SESSION['superadministrator'])=="") {
        date_default_timezone_set("Asia/Manila"); 
        $hehe = hash('sha512', date('YHmids'));
        header("Location: ../index.php#$hehe");
    }

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title>13th month Ledger - hris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/hris.icon/hris.1.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- One of the following themes -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/classic.min.css" > <!-- 'classic' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/monolith.min.css" > <!-- 'monolith' theme -->
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/nano.min.css" > <!-- 'nano' theme -->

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

            <section class="auth-page-wrapper py-5 position-relative d-flex align-items-center justify-content-center min-vh-100">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-11">
                            <div class="col-lg-12">
                                <div class="card overflow-hidden" style="min-height: 320px;">

                                    <div>
                                        <img src="../assets/images/small/img-1.jpg" alt="" class="card-img-top profile-wid-img object-fit-cover" style="height: 270px;">
                                    </div>
                                    <!-- <div class="row justify-content-center mt-0" style="max-height: 500px;"> -->
                                    <div class="table-responsive mt-4" style="max-height: 500px;">
                                        <form method="POST" action="upload_ledgertirthteenmonth.php" enctype="multipart/form-data" >
                                            <!-- <table class="table table-bordered border-secondary text-center align-middle mb-0" > -->
                                            <table class="table table-bordered text-center table-nowrap align-middle mb-0">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th scope="col" style="" class="text-center">EmpID</th>
                                                        <th scope="col" style="" class="text-center">Name</th>
                                                        <th scope="col" style="" class="text-center">January 31, 2025</th>
                                                        <th scope="col" style="" class="text-center">February 15, 2025</th>
                                                        <th scope="col" style="" class="text-center">February 28, 2025</th>
                                                        <th scope="col" style="" class="text-center">March 15, 2025</th>
                                                        <th scope="col" style="" class="text-center">March 31, 2025</th>
                                                        <th scope="col" style="" class="text-center">April 15, 2025</th>
                                                        <th scope="col" style="" class="text-center">April 30, 2025</th>
                                                        <th scope="col" style="" class="text-center">May 15, 2025</th>
                                                        <th scope="col" style="" class="text-center">May 31, 2025</th>
                                                        <th scope="col" style="" class="text-center">June 15, 2025</th>
                                                        <th scope="col" style="" class="text-center">June 30, 2025</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php

                                                        /**
                                                         * Credit to PhpStorm.
                                                         * Date: 10-09-2017
                                                         * Time: 12:30 PM
                                                         */

                                                        // $ramdomserial   = 'abcdefghijklmnopqrstuvwxyz0123456789';
                                                        // $cp_serial    = strtoupper(substr(str_shuffle($ramdomserial), 0, 12));
                                                        
                                                        date_default_timezone_set("Asia/Manila");
                                                        $createdBy  = $_SESSION['hris_EmpID'];
                                                        $createdAt  = date('Y-m-d H:i:s');
                                                        $prs_payrollYear = date('Y');

                                                        use Box\Spout\Reader\ReaderFactory;
                                                        use Box\Spout\Common\Type;

                                                        require_once ('../assets/hris.php/conn_master.php');
                                                        require_once ('Spout/Autoloader/autoload.php');
                                                        if(!empty($_FILES['excelfile']['name'])){
                                                            // Get File extension eg. 'xlsx' to check file is excel sheet
                                                            $pathinfo = pathinfo($_FILES['excelfile']['name']);

                                                            // check file has extension xlsx, xls and also check
                                                            // file is not empty
                                                            if (($pathinfo['extension'] == 'xlsx' || $pathinfo['extension'] == 'xls' || 
                                                                $pathinfo['extension'] == 'csv' || $pathinfo['extension'] == 'ods') 
                                                                && $_FILES['excelfile']['size'] > 0 ){
                                                                $file = $_FILES['excelfile']['tmp_name'];

                                                                // Read excel file by using ReadFactory object.
                                                                if($pathinfo['extension'] === 'csv'){
                                                                    $reader = ReaderFactory::create(Type::CSV);
                                                                }else if($pathinfo['extension'] === 'ods'){
                                                                    $reader = ReaderFactory::create(Type::ODS);
                                                                }else if($pathinfo['extension'] === 'xlsx' || $pathinfo['extension'] === 'xls'){
                                                                    $reader = ReaderFactory::create(Type::XLSX);
                                                                }
                                                                
                                                                // Open file
                                                                $reader->open($file);
                                                                $count      = 0;
                                                                $getidtemp  = 0;
                                                                $getntemp   = "tempname";
                                                                // Number of sheet in excel file
                                                                foreach ($reader->getSheetIterator() as $sheet){
                                                                  // Number of Rows in Excel sheet
                                                                    foreach ($sheet->getRowIterator() as $n){
                                                                        // It reads data after header. In the my excel sheet,

                                                                        // header is in the first row.
                                                                        if ($count > 0) {


                                                                            if(empty($n[0])){ 
                                                                                $pmbs_EmpID = 0;
                                                                            }else{ 
                                                                                $pmbs_EmpID = $n[0];
                                                                            }


                                                                            // if(empty($n[0])){ 
                                                                            //     $pmphl_amountStart = 0;
                                                                            // }else{ 
                                                                            //     $pmphl_amountStart = (double)str_replace(",","",trim(round($n[0], 2)));
                                                                            // }
 
                                                                            if(empty($n[1])){ 
                                                                                $pmbs_EmpName = "Unknown";
                                                                            }else{ 
                                                                                $pmbs_EmpName = ucwords(strtolower($n[1]));
                                                                            }

                                                                            

                                                                            // for ($i = 1; $i <= 11; $i++) {

                                                                            //     $month      = date('F', mktime(0, 0, 0, $i, 10)); 
                                                                            //     $monthID    = str_pad($i, 2, '0', STR_PAD_LEFT); 

                                                                            //     echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
                                                                            // }

                                                                            if(empty($n[2])){ 
                                                                                $jan31 = "";
                                                                            }else{
                                                                                $jan31 = (double)str_replace(",","",trim(round($n[2], 2)));

                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-01-31' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-01-31',
                                                                                                    '1','$prs_payrollYear','$jan31','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$jan31', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-01-31' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                                    
                                                                            }

                                                                            if(empty($n[3])){ 
                                                                                $feb15 = "";
                                                                            }else{
                                                                                $feb15 = (double)str_replace(",","",trim(round($n[3], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-02-15' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-02-15',
                                                                                                    '1','$prs_payrollYear','$feb15','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$feb15', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-02-15' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                                    
                                                                            }

                                                                            if(empty($n[4])){ 
                                                                                $feb28 = "";
                                                                            }else{
                                                                                $feb28 = (double)str_replace(",","",trim(round($n[4], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-02-28' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-02-28',
                                                                                                    '2','$prs_payrollYear','$feb28','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$feb28', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-02-28' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                                    
                                                                            }

                                                                            if(empty($n[5])){ 
                                                                                $march15 = "";
                                                                            }else{
                                                                                $march15 = (double)str_replace(",","",trim(round($n[5], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-03-15' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-03-15',
                                                                                                    '2','$prs_payrollYear','$march15','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$march15', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-03-15' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                                    
                                                                            }

                                                                            if(empty($n[6])){ 
                                                                                $march31 = "";
                                                                            }else{
                                                                                $march31 = (double)str_replace(",","",trim(round($n[6], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-03-31' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-03-31',
                                                                                                    '3','$prs_payrollYear','$march31','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$march31', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-03-31' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[7])){ 
                                                                                $april15 = "";
                                                                            }else{
                                                                                $april15 = (double)str_replace(",","",trim(round($n[7], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-04-15' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-04-15',
                                                                                                    '3','$prs_payrollYear','$april15','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$april15', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-04-15' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[8])){ 
                                                                                $april30 = "";
                                                                            }else{
                                                                                $april30 = (double)str_replace(",","",trim(round($n[8], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-04-30' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-04-30',
                                                                                                    '4','$prs_payrollYear','$april30','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$april30', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-04-30' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[9])){ 
                                                                                $may15 = "";
                                                                            }else{
                                                                                $may15 = (double)str_replace(",","",trim(round($n[9], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-05-15' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-05-15',
                                                                                                    '4','$prs_payrollYear','$may15','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$may15', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-05-15' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[10])){ 
                                                                                $may30 = "";
                                                                            }else{
                                                                                $may30 = (double)str_replace(",","",trim(round($n[10], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-05-31' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-05-31',
                                                                                                    '5','$prs_payrollYear','$may30','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$may30', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-05-31' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[11])){ 
                                                                                $june15 = "";
                                                                            }else{
                                                                                $june15 = (double)str_replace(",","",trim(round($n[11], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-06-15' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-06-15',
                                                                                                    '5','$prs_payrollYear','$june15','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$june15', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-06-15' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }

                                                                            if(empty($n[12])){ 
                                                                                $june30 = "";
                                                                            }else{
                                                                                $june30 = (double)str_replace(",","",trim(round($n[12], 2)));
                                                                                $pmbs_serial = '13'.substr(uniqid(), 5, 8);
                                                                                $q_rcount   = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE 
                                                                                            pmbs_payrollDate='2025-06-30' and pmbs_EmpID='$pmbs_EmpID'"; 
                                                                                $r_rcount   = mysqli_query($conhris,$q_rcount) or die(mysql_error());
                                                                                $d_rcount   = mysqli_fetch_row($r_rcount);

                                                                                if($d_rcount[0] == 0){
                                                                                    $q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,
                                                                                                    '$pmbs_serial','$pmbs_EmpID','0','2025-06-30',
                                                                                                    '6','$prs_payrollYear','$june30','manual',
                                                                                                    '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                                    $r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());

                                                                                }else{
                                                                                    $q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET 
                                                                                                    pmbs_amount='$june30', pmbs_modifiedBy='$createdBy', 
                                                                                                    pmbs_modifiedAt='$createdAt' WHERE 
                                                                                                    pmbs_payrollDate='2025-06-30' and 
                                                                                                    pmbs_EmpID='$pmbs_EmpID'";
                                                                                    $r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
                                                                                }
                                                                            }





                                                                            // echo $pmbs_EmpID.' '.$pmbs_EmpName.' '.$jan31.' '.$feb15.' '.$feb28.' '.$march15.' '.$march31.' '.$april15.' '.$april30.' '.$may15.' '.$may30.' '.$june15.' '.$june30.'</br>';

                                                                // $q_pmledgerssscnt   = "SELECT COUNT(*) FROM masterfile_ledgerphilhealth WHERE 
                                                                //                     pmphl_amountStart='$pmphl_amountStart' and pmphl_amountTo='$pmphl_amountTo'"; 
                                                                // $r_pmledgerssscnt   = mysqli_query($conhris,$q_pmledgerssscnt) or die(mysql_error());
                                                                // $d_pmledgerssscnt   = mysqli_fetch_row($r_pmledgerssscnt);
                                                                // if($d_pmledgerssscnt[0] == 0){
                                                                //     $pmphl_serial   = 'lss'.substr(uniqid(), 5, 8);
                                                                //     $q_inpmphl  = "INSERT INTO masterfile_ledgerphilhealth VALUES(null,'$pmphl_serial',
                                                                //                 '$pmphl_amountStart','$pmphl_amountTo','$pmphl_salarycreditTotal',
                                                                //                 '$pmphl_employerTotal','$pmphl_employeeTotal','$createdBy','$createdAt',
                                                                //                 '$createdBy','$createdAt')";
                                                                //     $r_inpmphl   = mysqli_query($conhris,$q_inpmphl) or die(mysql_error());

                                                                // }else{
                                                                //     $q_uppmphl  = "UPDATE masterfile_ledgerphilhealth SET 
                                                                //                 pmphl_salarycreditTotal='$pmphl_salarycreditTotal', 
                                                                //                 pmphl_employerTotal='$pmphl_employerTotal', 
                                                                //                 pmphl_employeeTotal='$pmphl_employeeTotal', 
                                                                //                 pmphl_modifiedBy='$createdBy', pmphl_modifiedAt='$createdAt' 
                                                                //                 WHERE pmphl_amountStart='$pmphl_amountStart' 
                                                                //                 and pmphl_amountTo='$pmphl_amountTo'";
                                                                //     $r_uppmphl  = mysqli_query($conhris,$q_uppmphl) or die(mysql_error());
                                                                // }

                                                                echo '
                                                                    <tr class="table-success">
                                                                        <td class="text-center" style="vertical-align: middle">'.$pmbs_EmpID.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$pmbs_EmpName.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$jan31.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$feb15.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$feb28.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$march15.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$march31.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$april15.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$april30.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$may15.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$may30.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$june15.'</td>
                                                                        <td class="text-center" style="vertical-align: middle">'.$june30.'</td>
                                                                    </tr>
                                                                ';

                                                                        }

                                                                        $count++;
                                                                        $jobDuration = "";
                                                                    }
                                                                }
                                                                echo '
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                ';

                                                                echo '

                                                                    <div class="mt-2 mb-2">
                                                                        <div class="alert alert-success mb-0 text-center">
                                                                            <span class="fw-semibold">NOTES:</span>
                                                                            <span id="note">Server Response : Successfully Import Data-Relation
                                                                            </span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="hstack gap-2 flex-wrap justify-content-end d-print-none my-3">
                                                                        <button type="submit" class="btn btn-success">
                                                                            <i class="ri-upload-2-line align-bottom me-1"></i> Back to Uploading Page
                                                                        </button>
                                                                    </div>

                                                                ';


                                                                $reader->close();

                                                            }else{

                                                                echo '
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                ';

                                                                echo '

                                                                    <div class="mt-2 mb-2">
                                                                        <div class="alert alert-danger mb-0 text-center">
                                                                            <span class="fw-semibold">NOTES:</span>
                                                                            <span id="note">Server Response : Please Choose only Excel file
                                                                            </span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="hstack gap-2 flex-wrap justify-content-end d-print-none my-3">
                                                                        <button type="submit" class="btn btn-success">
                                                                            <i class="ri-upload-2-line align-bottom me-1"></i> Back to Uploading Page
                                                                        </button>
                                                                    </div>

                                                                ';

                                                            }

                                                        }else{

                                                            echo '
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            ';

                                                            echo '

                                                                <div class="mt-2 mb-2">
                                                                    <div class="alert alert-danger mb-0 text-center">
                                                                        <span class="fw-semibold">NOTES:</span>
                                                                        <span id="note">Server Response : File is Empty, Please Choose only Excel file
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                                <div class="hstack gap-2 flex-wrap justify-content-end d-print-none my-3">
                                                                    <button type="submit" class="btn btn-success">
                                                                        <i class="ri-upload-2-line align-bottom me-1"></i> Back to Uploading Page
                                                                    </button>
                                                                </div>

                                                            ';
                                                            
                                                        }

                                                    ?>

                                                <!-- </tbody>
                                            </table> -->
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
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
    <script src="../assets/js/app.js"></script>
    <script src="../assets/hris.js/check_session.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
</body>

</html>