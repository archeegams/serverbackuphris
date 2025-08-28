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
		$EmpAppID 		= $_SESSION['applicant_id'];
		$idTodayYear 	= $_POST["idTodayYear"];

		$q_ddforout = "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE 
					('$idTodayYear' BETWEEN DATE_FORMAT(dfo.dfo_startedDate,'%Y') and DATE_FORMAT(dfo.dfo_endedDate,'%Y')) and 
					dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID=mdfo.mdfo_id order by dfo.dfo_periodDate desc";
        $r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
        $d_ddforout = mysqli_num_rows($r_ddforout);
        if($d_ddforout > 0 ){
            while($d_ddforout = mysqli_fetch_assoc($r_ddforout)) {

                $dfo_id 			= $d_ddforout['dfo_id'];
                $mdfo_id 			= $d_ddforout['mdfo_id'];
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
                $mdfo_category 		= $d_ddforout['mdfo_category'];
                $dfo_totalTerm 		= $d_ddforout['dfo_totalTerm'];
                $dfo_totalAmount 	= $d_ddforout['dfo_totalAmount'];
                $dfo_totalDeduct 	= $d_ddforout['dfo_totalDeduct'];
                $dfo_balance 		= $d_ddforout['dfo_balance'];
                $dfo_status 		= $d_ddforout['dfo_status'];
                $dfo_createdBy 		= $d_ddforout['dfo_createdBy'];
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $mdfo_particular 	= strtoupper(htmlspecialchars_decode($d_ddforout['mdfo_particular'], ENT_QUOTES));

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

				// $q_pydinouttotal = "SELECT SUM(pout_deducted), COUNT(pout_deducted) FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id'"; 
				// $r_pydinouttotal = mysqli_query($conhris,$q_pydinouttotal) or die(mysql_error());
				// $d_pydinouttotal = mysqli_fetch_row($r_pydinouttotal);
				
				$gettransac 	= 0;
				$q_pydinouttotal = "SELECT SUM(pout_deducted), COUNT(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and 
								pout_dfoID='$dfo_id' and pout_category NOT IN ('pass') and pout_status='active'";
				$r_pydinouttotal = mysqli_query($conhris,$q_pydinouttotal) or die(mysql_error());
				$d_pydinouttotal = mysqli_fetch_row($r_pydinouttotal);


				if($d_pydinouttotal[0] === ""){
					$getbalance = round($dfo_totalAmount, 2);
					$gettransac = $d_pydinouttotal[1];
				}else{
					$getbalance = round($dfo_totalAmount, 2) - round($d_pydinouttotal[0], 2);
					$gettransac = $d_pydinouttotal[1];
				}


				if($getbalance > 0){
					$bgcolor = "danger";
				}else{
					$bgcolor = "success";
				}

				// if($mdfo_category === "forout"){
				// 	$bgcolor = "secondary";
				// }else{
				// 	$bgcolor = "success";
				// }

				if($mdfo_id == 14){
					$periodCover = $showperiodDate;
				}else{
					$periodCover = $showstartedDate.' - '.$showendedDate;
				}

				echo '

					<div class="col-xxl-4 col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="ri-gift-fill float-end text-'.$bgcolor.' fs-xl" style="margin-top :-5px;"></i>
                                <h6 class="card-title mb-0">'.ucwords(strtolower($mdfo_particular)).'</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text text-muted mb-0" style="margin-top : -5px;">Particular : <b class="text-dark">'.
                                	$dfo_particular.', '.$periodCover.'</b>.</p>
                                <p class="text-muted mb-0">Total Amount: <b class="text-dark">'.number_format($dfo_totalAmount,2).'</b></p>
                                <p class="text-muted mb-0">Per QUINCENA: <b class="text-dark">'.number_format($dfo_totalDeduct,2).'</b></p>
                            </div>
                            <div class="card-footer">
                                <a href="javascript:void(0);" class="link-success float-end"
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
			                    	$gettransac.'" >
			                    	view Ledger <i class="ri-arrow-right-s-line align-middle ms-1 lh-1"></i>
			                    </a>
                                <p class="text-muted mb-0">BAL : <b class="text-dark me-2">'.number_format($getbalance,2).'</b></p>
                            </div>
                        </div>
                    </div>

				';

            }
        }else{

        	echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Hooray ! "</h5>
                                        	<p class="text-muted mb-0">We did not find any loans or deductions in Year <b class="text-dark">'.$idTodayYear.'</b></p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

	    	';

        }

	}


	if($master_key === 'printForout'){

		$_SESSION['printfoID'] 		=  $_POST["dfo_id"];
		$_SESSION['printEmpName'] 	=  $_SESSION["hris_fullname"];
		$_SESSION['headercompID'] 	=  $_SESSION["company_id"];
		echo "success";

	}

	include("conn_close.php");
	
 ?>