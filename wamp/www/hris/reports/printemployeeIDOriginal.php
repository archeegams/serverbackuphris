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
    <title><?php echo $_SESSION['idEmpIDPrint']; ?> - hris</title>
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
    <link href="../assets/fonts/centurygothic/font.css" rel="stylesheet" type="text/css">
    <!-- <link href="../assets/css/style.css" rel="stylesheet" type="text/css"> -->
    <style type="text/css">
        
        #barcode{
            width: 120px;
            margin-top: -50px;
            margin-left: 2%;
            font-family: Century Gothic;
        }

    </style>

</head>
 <!-- font-family: Century Gothic; -->
<body style="background-color: white;">

    <div id="idFrontBG"></div>
    <div class="text-center">
                            
        <div class="mb-3" id="me_imageLink" style="margin-top: -275px;">
            <img src="../assets/images/users/avatar-8.jpg" alt="" class="img-fluid rounded-circle" style="border: solid red 1px;">
        </div>
        <h5 class="card-title mb-1" id="FullName" style="font-size: 15px; margin-top: 25px;"></h5>
        <p class="text-danger mb-0" id="positionName" style="font-size: 12px; margin-top: -4px;"></p>


    </div>
    <div class="mb-3" id="idLogo" style="margin-left: 5%; margin-top: 15px;"></div>

    <div id="idBackBG" style="margin-top: 10px;"></div>

    <!-- <div> -->
                            
        <div class="row" style="margin-top: -270px;">
            <div class="col-md-12" style="margin-top: 23px">
                <label for="basiInput" class="form-label" id="idPrintSSS" style="margin-left:9%; font-size: 6px; font-weight: bold;">SSS</label>
            </div>
        </div>

        <div class="row" style="margin-top: -25px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="idPrintTIN" style="font-size: 6px; font-weight: bold;">TIN</label>
            </div>
            
        </div>

        <div class="row" style="margin-top: -24px">
            <div class="col-md-12 text-end">
               <label for="basiInput" class="form-label" id="idPrintPHILHEALTH" style="margin-right:7%; font-size: 6px; font-weight: bold;">PHILHEALTH</label>
            </div>
            
        </div>


        <div class="row">
            <div class="col-md-12" style="margin-top: -9px">
                <label for="basiInput" class="form-label" id="idPrintBIRTHDATE" style="margin-left:11%; font-size: 6px; font-weight: bold;">BIRTHDATE</label>
            </div>
        </div>

         <div class="row" style="margin-top: -25px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="idPrintBLOODTYPE" style="font-size: 6px; font-weight: bold;">BLOODTYPE</label>
            </div>
        </div>

        <div class="row" style="margin-top: -25px">
            <div class="col-md-12 text-end">
                <label for="basiInput" class="form-label" id="idPrintEXPIRYDATE" style="margin-right:11%; font-size: 6px; font-weight: bold;">EXPIRY DATE</label>
            </div>
        </div>

        <div class="row" style="margin-top: -8px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="ice_name" style="font-size: 6px; font-weight: bold;">INCASE OF EMERGENCY</label>
            </div>
        </div>
        <div class="row" style="margin-top: -19px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="ice_address" style="font-size: 5px; font-weight: bold;">INCASE OF EMERGENCY</label>
            </div>
        </div>
        <div class="row" style="margin-top: -18px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="ice_mobile" style="font-size: 5px; font-weight: bold;">INCASE OF EMERGENCY</label>
            </div>
        </div>

        <div class="mb-3 text-center" id="idSignature" style="margin-left: 5%; margin-top: -10px;"></div>
        <div class="row" style="margin-top: -35px">
            <div class="col-md-12 text-center">
                <label for="basiInput" class="form-label" id="idSignatureName" style="font-size: 8px; font-weight: bold;">-</label>
            </div>
        </div>

        <input id="barcodeValue" type="text" placeholder="Enter your barcode value here..." style="display: none;">
        <!-- <div id="barcode"></div> -->
        <svg id="barcode"></svg>
        <!-- <div class="mb-3 text-end" id="idQrCode" style="margin-right: 2%; margin-top: -102px;"></div> -->
        <div class="mb-3 text-end" id="idQrCode" style="margin-right: 5%; margin-top: -95px;"></div>


    <!-- </div> -->

    <div class="modal fade" id="dataloading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center p-5">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-4">
                        <h4 class="mb-3" id="loadingTitle">Please Wait!</h4>
                        <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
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
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- invoice overview -->
    <!-- <script src="../assets/js/pages/invoice-overview.init.js"></script> -->

    <!-- App js -->
    <script src="../assets/js/hris.app.js"></script>
    <script src="../assets/hris.js/core_printemployeeID.js"></script>
    <script src="../assets/hris.js/check_sessionprint.js"></script>
    <script src="../assets/hris.js/check_counter.js"></script>
    
    <!-- <script>
        function generateBarcode() {
            let barcodeValue = document.getElementById('barcodeValue').value;

            document.getElementById('barcode').innerHTML = "";

            let svgElement = document.createElementNS("http://www.w3.org/2000/svg", "svg");
            let downloadButton = document.createElement("button");
            downloadButton.innerHTML = "Download Barcode";
            downloadButton.setAttribute("id", "downloadButton");

            document.getElementById('barcode').appendChild(svgElement);
            document.getElementById('barcode').appendChild(downloadButton);

            JsBarcode(svgElement, barcodeValue, {
                format: "CODE128",
                displayValue: true
            });

            downloadButton.addEventListener("click", function () {
                downloadBarcode(barcodeValue);
            });
        }

        function downloadBarcode(barcodeValue) {
            let svgContent = document.getElementById('barcode').getElementsByTagName('svg')[0].outerHTML;
            let dataUri = 'data:image/svg+xml;base64,' + btoa(svgContent);

            let link = document.createElement('a');
            link.href = dataUri;
            link.download = 'barcode_' + barcodeValue + '.svg';

            document.body.appendChild(link);
            link.click();

            document.body.removeChild(link);
        }
    </script> -->
</body>

</html>