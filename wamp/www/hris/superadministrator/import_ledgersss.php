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
    <title>sss Ledger - hris</title>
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
                                    <div class="row justify-content-center mt-0" style="max-height: 500px;">
                                        <form method="POST" action="upload_ledgersss.php" enctype="multipart/form-data" >
                                            <table class="table table-bordered border-secondary text-center table-nowrap align-middle mb-0" >
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th scope="col" style="width: 16.66%" class="text-center">SALARY FROM</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">SALARY TO</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">TOTAL SALARY CREDIT</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">EMPLOYER TOTAL</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">EMPLOYEE TOTAL</th>
                                                        <th scope="col" style="width: 16.66%" class="text-center">OVERALL TOTAL</th>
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
                                                                            $pmsss_amountStart = 0;
                                                                        }else{ 
                                                                            $pmsss_amountStart = (double)str_replace(",","",trim(round($n[0], 2)));
                                                                        }

                                                                        if(empty($n[1])){ 
                                                                            $pmsss_amountTo = 0;
                                                                        }else{ 
                                                                            $pmsss_amountTo = (double)str_replace(",","",trim(round($n[1], 2)));
                                                                        }

                                                                        if(empty($n[2])){ 
                                                                            $pmsss_salarycreditTotal = 0;
                                                                        }else{
                                                                            $pmsss_salarycreditTotal = (double)str_replace(",","",trim(round($n[2], 2)));
                                                                        }

                                                                        if(empty($n[3])){ 
                                                                            $pmsss_employerTotal = 0;
                                                                        }else{ 
                                                                            $pmsss_employerTotal = (double)str_replace(",","",trim(round($n[3], 2)));
                                                                        }

                                                                        if(empty($n[4])){ 
                                                                            $pmsss_employeeTotal = 0;
                                                                        }else{ 
                                                                            $pmsss_employeeTotal = (double)str_replace(",","",trim(round($n[4], 2)));
                                                                        }

                                                                        if(empty($n[5])){ 
                                                                            $pmsss_overallTotal = 0;
                                                                        }else{ 
                                                                            $pmsss_overallTotal = (double)str_replace(",","",trim(round($n[5], 2)));
                                                                        }

                                                                        // echo $n[0].' '.$n[1].' '.$n[2].' '.$n[3].' '.$n[4];

                                                            $q_pmledgerssscnt   = "SELECT COUNT(*) FROM masterfile_ledgersss WHERE 
                                                                                pmsss_amountStart='$pmsss_amountStart' and pmsss_amountTo='$pmsss_amountTo'"; 
                                                            $r_pmledgerssscnt   = mysqli_query($conhris,$q_pmledgerssscnt) or die(mysql_error());
                                                            $d_pmledgerssscnt   = mysqli_fetch_row($r_pmledgerssscnt);
                                                            if($d_pmledgerssscnt[0] == 0){
                                                                $pmsss_serial   = 'lss'.substr(uniqid(), 5, 8);
                                                                $q_inpmsss  = "INSERT INTO masterfile_ledgersss VALUES(null,'$pmsss_serial',
                                                                            '$pmsss_amountStart','$pmsss_amountTo','$pmsss_salarycreditTotal',
                                                                            '$pmsss_employerTotal','$pmsss_employeeTotal','$pmsss_overallTotal',
                                                                            '$createdBy','$createdAt','$createdBy','$createdAt')";
                                                                $r_inpmsss   = mysqli_query($conhris,$q_inpmsss) or die(mysql_error());

                                                            }else{
                                                                $q_uppmsss  = "UPDATE masterfile_ledgersss SET 
                                                                            pmsss_salarycreditTotal='$pmsss_salarycreditTotal', 
                                                                            pmsss_employerTotal='$pmsss_employerTotal', 
                                                                            pmsss_employeeTotal='$pmsss_employeeTotal', 
                                                                            pmsss_overallTotal='$pmsss_overallTotal', pmsss_modifiedBy='$createdBy', 
                                                                            pmsss_modifiedAt='$createdAt' WHERE pmsss_amountStart='$pmsss_amountStart' 
                                                                            and pmsss_amountTo='$pmsss_amountTo'";
                                                                $r_uppmsss  = mysqli_query($conhris,$q_uppmsss) or die(mysql_error());
                                                            }

                                                            echo '
                                                                <tr class="table-success">
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_amountStart.'</td>
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_amountTo.'</td>
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_salarycreditTotal.'</td>
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_employerTotal.'</td>
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_employeeTotal.'</td>
                                                                    <td class="text-center" style="vertical-align: middle">'.$pmsss_overallTotal.'</td>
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