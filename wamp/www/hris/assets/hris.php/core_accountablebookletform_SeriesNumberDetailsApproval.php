<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$shd_createdBy 	= $_SESSION['hris_EmpID'];
	$shd_createdAt 	= date('Y/m/d H:i:s');
	$shd_modifiedBy = $_SESSION['hris_EmpID'];
	$shd_modifiedAt	= date('Y/m/d H:i:s');
	$shID 			= $_SESSION['shIDConfirmation'];

	if($master_key === 'shInformation'){

		$q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_id='$shID'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$sh_id 			= $d_seriesHeader['sh_id'];
				$sh_serial 		= strtoupper($d_seriesHeader['sh_serial']);
				$sh_periodDate 	= strtoupper(date('YMd', strtotime($d_seriesHeader['sh_periodDate'])));
				$sn_periodDate 	= date('Y-m-d', strtotime($d_seriesHeader['sh_periodDate']));
				$sh_compID 		= $d_seriesHeader['sh_compID'];
				$sh_branchID 	= $d_seriesHeader['sh_branchID'];
				$sh_remarks 	= $d_seriesHeader['sh_remarks'];
				$sh_createdBy 	= $d_seriesHeader['sh_createdBy'];

				$q_company 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id='$sh_compID' 
							and br.branch_id='$sh_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$comp_name 		= strtoupper($d_company['comp_name']).', '.strtoupper($d_company['branch_name']);
						$sn_compID 		= $d_company['comp_id'];
						$sn_branchID 	= $d_company['branch_id'];
					}
				}else{
					$comp_name 		= "Error, Please Refresh";
					$sn_compID 		= 0;
					$sn_branchID 	= 0;
				}

				$q_rcount = "SELECT COUNT(*) FROM seriesheaderdetails WHERE shd_shID='$sh_id'"; 
				$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				echo 'TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).' • '.
					$sh_serial.'*+*+*'.
					$sh_periodDate.'*+*+*'.
					$comp_name.'*+*+*'.
					$sh_id.'*+*+*'.
					$sn_compID.'*+*+*'.
					$sn_branchID.'*+*+*'.
					$sn_periodDate.'*+*+*'.
					$d_rcount[0].'*+*+*TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).'*+*+*'.
					$sh_createdBy;

			}
		}

	}

	if($master_key === 'idNewSeriesNumberList'){

		$counter 		= 0;
		$q_seriesHeader = "SELECT * FROM seriesheaderdetails WHERE shd_shID='$shID'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$shd_id 			= $d_seriesHeader['shd_id'];
				$shd_shID 			= $d_seriesHeader['shd_shID'];
				$shd_serial 		= strtoupper($d_seriesHeader['shd_serial']);
				$shd_seriesPrefix 	= $d_seriesHeader['shd_seriesPrefix'];
				$shd_seriesStart 	= $d_seriesHeader['shd_seriesStart'];
				$shd_seriesEnd 		= $d_seriesHeader['shd_seriesEnd'];
				$shd_maID 			= $d_seriesHeader['shd_maID'];
				$shd_remarks 		= $d_seriesHeader['shd_remarks'];
				$shd_modifiedBy 	= $d_seriesHeader['shd_modifiedBy'];
				$imagesource 		= "../../motormate_hrms/dist/img/temp.png";

				$shd_quantityTemp 	= ($shd_seriesEnd - $shd_seriesStart) + 1;
				$shd_quantity 		= $shd_quantityTemp / 50;

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$shd_modifiedBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName 		= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_accountableForm = "SELECT * FROM masterfile_accountableform WHERE ma_id='$shd_maID'";
				$r_accountableForm = mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
				$d_accountableForm = mysqli_num_rows($r_accountableForm);
				if($d_accountableForm > 0 ){
					while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
						$ma_particular 	= strtoupper($d_accountableForm['ma_particular']).' • '.strtoupper($d_accountableForm['ma_code']);
						$accountForm 	= $d_accountableForm['ma_id'];
					}
				}else{
					$ma_particular 	= "ERROR";
					$accountForm 	= 0;
				}
				if($shd_seriesPrefix === ""){
					$shd_seriesPrefixTemp = "";
				}else{
					$shd_seriesPrefixTemp = " ( ".$shd_seriesPrefix." )";
				}

				

				echo '
				
					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$shd_id.'" 
                                	id="idEmployee*+*+*" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$ma_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.$shd_seriesStart.' • '.$shd_seriesEnd.''.$shd_seriesPrefixTemp.' • '.$shd_quantity.' STAB</div>
                            </div>';

                            if($shd_remarks === "pending"){

                            	echo '

                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Confirmation to Generate Series">
			                            <button class="btn btn-sm btn-danger" 
			                            	id="confirmation*+*+*'.
				                            $shd_id.'*+*+*'.
				                            $shd_shID.'*+*+*'.
				                            $accountForm.'*+*+*'.
				                            $shd_seriesPrefix.'*+*+*'.
				                            $shd_seriesStart.'*+*+*'.
				                            $shd_seriesEnd.'*+*+*'.
				                            $ma_particular.'">
				                    		<i class="ri-user-smile-line align-bottom me-1"></i>CONFIRMATION
				                    	</button>
			                        </div>

                            	';

                            }else if($shd_remarks === "generated"){
                            	$counter = $counter + 1;
                            	echo '

                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Already Generate Series Number">
			                            <button class="btn btn-sm btn-success" 
			                            	id="generated*+*+*'.
				                            $shd_id.'*+*+*'.
				                            $shd_shID.'*+*+*'.
				                            $accountForm.'*+*+*'.
				                            $shd_seriesPrefix.'*+*+*'.
				                            $shd_seriesStart.'*+*+*'.
				                            $shd_seriesEnd.'*+*+*'.
				                            $ma_particular.'">
				                    		<i class="ri-user-smile-line align-bottom me-1"></i>GENERATED
				                    	</button>
			                        </div>

                            	';

                            }

                        echo'</div>
                    </li>

				';
				
			}

		}else{
			
			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Series Number Transmittal.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

		echo '#*#*#'.$counter;

	}


	if($master_key === 'idNewSeriesNumberUnlockSave'){

		$sh_id 		= $_POST["shd_shID"];
		$q_unlock  	= "UPDATE seriesheader SET sh_remarks='pending', sh_modifiedBy='$shd_modifiedBy', 
					sh_modifiedAt='$shd_modifiedAt', sh_publishBy='0', sh_publishAt='0000-00-00 00:00:00' 
					WHERE sh_id='$sh_id'";
		$r_unlock 	= mysqli_query($conaccountform,$q_unlock) or die(mysql_error());
		echo "Successfully Unlock!";
		
	}

	if($master_key === 'idNewSeriesNumberPostingSave'){

		$sh_id 		= $_POST["shd_shID"];
		$q_posting  = "UPDATE seriesheader SET sh_remarks='posted', sh_postedBy='$shd_modifiedBy', 
					sh_postedAt='$shd_modifiedAt' WHERE sh_id='$sh_id'";
		$r_posting 	= mysqli_query($conaccountform,$q_posting) or die(mysql_error());
		echo "Successfully Posted!";
		
	}


	if($master_key === 'idNewSeriesNumberGenerationSave'){

		$shd_shID 			= $_POST["shd_shID"];
		$sn_compID 			= $_POST["sn_compID"];
		$sn_branchID 		= $_POST["sn_branchID"];
		$sn_periodDate 		= date('Y-m-d', strtotime($_POST["sn_periodDate"]));
		$sn_createdBy 		= $_POST["sn_createdBy"];
		$sn_shdID 			= $_POST["sn_shdID"];
		$sn_maID 			= $_POST["sn_maID"];
		$sn_seriesPrefix 	= $_POST["sn_seriesPrefix"];
		$sn_seriesStart 	= $_POST["sn_seriesStart"];
		$sn_seriesEnd 		= $_POST["sn_seriesEnd"];

		$shd_quantityTemp 	= ($sn_seriesEnd - $sn_seriesStart) + 1;
		$shd_quantity 		= $shd_quantityTemp / 50;
		$snseriesSecond 	= $sn_seriesStart - 1;
		$counter 			= 0;
		for ($i=1; $i <= $shd_quantity; $i++) {

			$counter = $counter + 1;
			if($counter == 1){

				$snseriesSecond 	= $snseriesSecond + 50;
				$snseriesFirst 		= $snseriesSecond - 49;

			}else if($counter == 2){

				$snseriesSecond 	= $snseriesSecond + 50;
				$snseriesFirst 		= $snseriesSecond - 49;
				$counter = 0;
			}
			

			$q_seriesNumber = "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and 
							sn_seriesStart='$snseriesFirst' and sn_seriesEnd='$snseriesSecond' and sn_compID='$sn_compID' 
							and sn_branchID='$sn_branchID' and sn_maID='$sn_maID'"; 
			$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
			$d_seriesNumber = mysqli_fetch_row($r_seriesNumber);

			if($d_seriesNumber[0] == 0){

				date_default_timezone_set("Asia/Manila");
				$shd_createdAt 			= date('Y/m/d H:i:s');
				$sn_serial 				= 'sn'.substr(uniqid(), 5, 8);
				$q_seriesNumberDetails 	= "INSERT INTO seriesnumber VALUES(null,'$sn_serial','$sn_shdID','$sn_periodDate',
										'$sn_seriesPrefix','$snseriesFirst','$snseriesSecond','$sn_compID','$sn_branchID',
										'$sn_maID','no','','$sn_createdBy','$shd_createdAt')";
				$r_seriesNumberDetails 	= mysqli_query($conaccountform,$q_seriesNumberDetails) or die(mysql_error());

			}else{

				$counter = $counter +  1;

			}

			// echo $i.'. '.$snseriesFirst.' '.$snseriesSecond.' '.$d_seriesNumber[0].'<br/>';

		}

		$q_seriesHeaderUpd  = "UPDATE seriesheaderdetails SET shd_remarks='generated', shd_confirmedBy='$shd_modifiedBy', 
							shd_confirmedAt='$shd_modifiedAt' WHERE shd_id='$sn_shdID'";
		$r_seriesHeaderUpd 	= mysqli_query($conaccountform,$q_seriesHeaderUpd) or die(mysql_error());
		echo "Generated Successfully<br/>with ".$counter." Duplicate Series Number";

		
	}



	include("conn_close.php");
	
 ?>