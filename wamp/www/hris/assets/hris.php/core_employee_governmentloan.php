<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$dfo_createdBy 	= $_SESSION['hris_EmpID'];
	$dfo_createdAt	= date('Y/m/d H:i:s');
	$dfo_modifiedBy = $_SESSION['hris_EmpID'];
	$dfo_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'idDeductionforOutlist'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$idTodayYear 	= $_POST["idTodayYear"];

		$q_ddforout = "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE 
					('$idTodayYear' BETWEEN DATE_FORMAT(dfo.dfo_startedDate,'%Y') and DATE_FORMAT(dfo.dfo_endedDate,'%Y')) and 
					dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID=mdfo.mdfo_id and mdfo.mdfo_privilege='hrhealthbenefits' and mdfo_id IN (7,11)
					order by dfo.dfo_periodDate desc";
        $r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
        $d_ddforout = mysqli_num_rows($r_ddforout);
        if($d_ddforout > 0 ){
            while($d_ddforout = mysqli_fetch_assoc($r_ddforout)) {

                $dfo_id 			= $d_ddforout['dfo_id'];
                $dfo_serial 		= strtoupper($d_ddforout['dfo_serial']);
                $dfo_EmpID 			= $d_ddforout['dfo_EmpID'];
                $dfo_mdfoID 		= $d_ddforout['dfo_mdfoID'];
                $dfo_periodDate 	= date('d M, Y', strtotime($d_ddforout['dfo_periodDate']));
                $dfo_startedDate 	= date('d M, Y', strtotime($d_ddforout['dfo_startedDate']));
                $dfo_endedDate 		= date('d M, Y', strtotime($d_ddforout['dfo_endedDate']));

                $showperiodDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_periodDate'])));
                $showstartedDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_startedDate'])));
                $showendedDate 		= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_endedDate'])));

                $dfo_particular 	= htmlspecialchars_decode($d_ddforout['dfo_particular'], ENT_QUOTES);
                $dfo_totalTerm 		= $d_ddforout['dfo_totalTerm'];
                $dfo_totalAmount 	= $d_ddforout['dfo_totalAmount'];
                $dfo_totalDeduct 	= $d_ddforout['dfo_totalDeduct'];
                $dfo_balance 		= $d_ddforout['dfo_balance'];
                $dfo_status 		= $d_ddforout['dfo_status'];
                $dfo_createdBy 		= $d_ddforout['dfo_createdBy'];
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $q_mdeductionOUT = "SELECT * FROM masterfile_deductionout WHERE mdfo_id='$dfo_mdfoID'";
				$r_mdeductionOUT = mysqli_query($conhris,$q_mdeductionOUT) or die(mysql_error());
				$d_mdeductionOUT = mysqli_num_rows($r_mdeductionOUT);
				if($d_mdeductionOUT > 0 ){
					while($d_mdeductionOUT = mysqli_fetch_assoc($r_mdeductionOUT)) {
						$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionOUT['mdfo_particular'], ENT_QUOTES));
					}
				}else{
					$mdfo_particular = "UNKNOWN";
				}

                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$dfo_createdBy'";
				$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				$d_memployee = mysqli_num_rows($r_memployee);
				if($d_memployee > 0 ){
					while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						if($d_memployee['MName'] === ""){
							$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
						}else{
							$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						}
						$memployeeName 	= str_replace("-", " - ", $memployeeName);
					    $memployeeName 	= ucwords(strtolower($memployeeName));
					    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

						if($d_memployee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
						}

						$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				$gettransac = 0;

				$q_pydinouttotal = "SELECT SUM(pout_deducted), COUNT(pout_deducted) FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id'"; 
				$r_pydinouttotal = mysqli_query($conhris,$q_pydinouttotal) or die(mysql_error());
				$d_pydinouttotal = mysqli_fetch_row($r_pydinouttotal);
				if($d_pydinouttotal[0] === ""){
					$getbalance = round($dfo_totalAmount, 2);
					$gettransac = $d_pydinouttotal[1];
				}else{
					$getbalance = round($dfo_totalAmount, 2) - round($d_pydinouttotal[0], 2);
					$gettransac = $d_pydinouttotal[1];
				}

				echo '

					<div class="card ribbon-box border shadow-none overflow-hidden mb-lg-2">
                        <div class="card-body">
                            <div class="ribbon ribbon-danger ribbon-shape trending-ribbon">
                                <span class="trending-ribbon-text">'.$dfo_serial.'</span> <i class="ri-flashlight-fill text-white align-bottom float-end ms-1"></i>
                            </div>
                            <h5 class="fs-md text-end mb-3">'.$mdfo_particular.'</h5>
                            <p class="card-text mb-0">Particular : '.$dfo_particular.', Period Cover : <b class="text-dark">'.$showstartedDate.' - '.$showendedDate.'</b></h5>
                                    <p class="mb-0">Loanable Amount: <b class="text-dark">'.number_format($dfo_totalAmount,2).'</b> • Deduction per QUINCENA: <b class="text-dark">'.number_format($dfo_totalDeduct,2).'</b></p>
                        </div>
                        <div class="card-footer">
                            <a href="javascript:void(0);" class="link-danger float-end"
                            	id="print*+*+*'.
		                    	$dfo_id.'*+*+*'.
		                    	$mdfo_particular.'*+*+*'.
		                    	$dfo_periodDate.'*+*+*'.
		                    	$dfo_startedDate.'*+*+*'.
		                    	$dfo_endedDate.'*+*+*'.
		                    	$dfo_particular.'*+*+*'.
		                    	$dfo_totalTerm.'*+*+*'.
		                    	$dfo_totalAmount.'*+*+*'.
		                    	$dfo_totalDeduct.'*+*+*'.
		                    	$gettransac.'">
					            '.number_format($getbalance,2).' <i class="ri-arrow-right-s-line align-middle ms-1 lh-1"></i>
					        </a>
                            <p class="text-muted mb-0">Transmittal Date: <b class="text-dark">'.strtoupper($showperiodDate).'</b></p>
                        </div>
                    </div>

				';

            }
        }else{

        	echo '

        		<div class="col-lg-12">
                    <div class="card rounded-0">
                        <div class="card rounded-0 border-0 shadow-none mb-0">
                            <div class="card-body">
                            	<div class="text-center p-5">
		                            <div class="ri-search-eye-line text-primary display-5" role="status">
		                                <span class="visually-hidden disable-5">Loading...</span>
		                            </div>
		                            <div class="mt-2">
		                                <h5 class="mt-2" id="searchresultName">" Hooray, Well done ! "</h5>
                                    	<p class="text-muted mb-0">we were unable to locate any government loans in year <b class="text-dark">'.$idTodayYear.'</b>.</p>
		                            </div>
		                        </div>
                            </div>
                        </div>
                    </div>
                </div>

	    	';

        }

	}

	if($master_key === 'idDeductionforOutlistprint'){

		$_SESSION['lpdfo_id'] 				=  $_POST["dfo_id"];
		$_SESSION['lpdfo_periodDate'] 		=  strtoupper(date('d M, Y', strtotime($_POST["dfo_periodDate"])));
		$_SESSION['lpdfo_totalAmount'] 		=  $_POST["dfo_totalAmount"];
		$_SESSION['lpdfo_particular'] 		=  $_POST["dfo_particular"];
		$_SESSION['lpdfo_EmpIDFirst'] 		=  $_POST["dfo_EmpIDFirst"];
		$_SESSION['lpmemployeeNameFirst'] 	=  $_POST["memployeeNameFirst"];
		$_SESSION['lpdfo_EmpIDSecond'] 		=  $_POST["dfo_EmpIDSecond"];
		$_SESSION['lpmemployeeNameSecond'] 	=  $_POST["memployeeNameSecond"];
		$_SESSION['lpdfo_memoNumber'] 		=  $_POST["dfo_memoNumber"];
		$_SESSION['lpdfo_EmpID'] 			=  $_POST["dfo_EmpID"];
		$_SESSION['lpcompName'] 			=  $_POST["compName"];
		$_SESSION['lpidEmpFullName'] 		=  $_POST["idEmpFullName"];
		$_SESSION['lpdfo_totalAmountWrd'] 	=  $_POST["dfo_totalAmountWrd"];
		$_SESSION['lpdfo_particularWrd'] 	=  $_POST["dfo_particularWrd"];
		$_SESSION['lpdfo_periodDateExt'] 	=  strtoupper($_POST["dfo_periodDateExt"]);
		$_SESSION['lpcurrentAddress'] 		=  strtoupper($_POST["currentAddress"]);
		
		echo "Successfully Printable!";

	}

	include("conn_close.php");
	
 ?>