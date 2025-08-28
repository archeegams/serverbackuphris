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
	$shID 			= $_SESSION['shID'];

	if($master_key === 'shInformation'){

		$q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_id='$shID'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$sh_id 			= $d_seriesHeader['sh_id'];
				$sh_serial 		= strtoupper($d_seriesHeader['sh_serial']);
				$sh_periodDate 	= strtoupper(date('YMd', strtotime($d_seriesHeader['sh_periodDate'])));
				$sh_compID 		= $d_seriesHeader['sh_compID'];
				$sh_branchID 	= $d_seriesHeader['sh_branchID'];
				$sh_remarks 	= $d_seriesHeader['sh_remarks'];

				$q_company 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id='$sh_compID' 
							and br.branch_id='$sh_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$comp_name = strtoupper($d_company['comp_name']).', '.strtoupper($d_company['branch_name']);
					}
				}else{
					$comp_name = "Error, Please Refresh";
				}

				echo 'TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).' • '.
					$sh_serial.'*+*+*'.
					$sh_periodDate.'*+*+*'.
					$comp_name.'*+*+*'.
					$sh_id;

			}
		}

	}


	if($master_key === 'idNewSeriesNumberConfirmationSave'){

		$shd_id 			= $_POST["shd_id"];
		$shd_shID 			= $_POST["shd_shID"];
		$shd_maID 			= $_POST["shd_maID"];
		$shd_seriesPrefix 	= $_POST["shd_seriesPrefix"];
		$shd_seriesStart 	= $_POST["shd_seriesStart"];
		$shd_seriesEnd 		= $_POST["shd_seriesEnd"];
		$shd_serial 		= 'shd'.substr(uniqid(), 5, 8);
		$shd_quantityTemp 	= ($shd_seriesEnd - $shd_seriesStart) + 1;
		$shd_quantity 		= $shd_quantityTemp / 50;

		if($shd_seriesStart < $shd_seriesEnd){

			if(is_int($shd_quantity)){
				
				if($shd_id == 0){

					$q_seriesHeader = "SELECT COUNT(*) FROM seriesheaderdetails WHERE shd_maID='$shd_maID' and 
									shd_seriesStart='$shd_seriesStart' and shd_seriesEnd='$shd_seriesEnd' and 
									shd_seriesPrefix='$shd_seriesPrefix' and shd_shID='$shd_shID'"; 
					$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
					$d_seriesHeader = mysqli_fetch_row($r_seriesHeader);

					if($d_seriesHeader[0] == 0){

						$q_seriesHeaderIns 	= "INSERT INTO seriesheaderdetails VALUES(null,'$shd_serial','$shd_shID','$shd_seriesPrefix',
											'$shd_seriesStart','$shd_seriesEnd','$shd_maID','pending','$shd_createdBy','$shd_createdAt',
											'$shd_modifiedBy','$shd_modifiedAt','0','0000-00-00 00:00:00')";
						$r_seriesHeaderIns 	= mysqli_query($conaccountform,$q_seriesHeaderIns) or die(mysql_error());

						echo "success";

					}else{

						echo "duplicate";

					}

				}else{

					$q_seriesHeaderUpd  = "UPDATE seriesheaderdetails SET shd_maID='$shd_maID', shd_seriesPrefix='$shd_seriesPrefix', 
										shd_seriesStart='$shd_seriesStart', shd_seriesEnd='$shd_seriesEnd', shd_modifiedBy='$shd_modifiedBy', 
										shd_modifiedAt='$shd_modifiedAt' WHERE shd_id='$shd_id'";
					$r_seriesHeaderUpd 	= mysqli_query($conaccountform,$q_seriesHeaderUpd) or die(mysql_error());

					echo "altered";

				}


			}else{

				echo "error";

			}

		}else{

			echo "error";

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
						$accountForm 	= strtoupper($d_accountableForm['ma_particular']).' ('.strtoupper($d_accountableForm['ma_code']).')';
					}
				}else{
					$ma_particular 	= "ERROR";
					$accountForm 	= "Select Accountable Form";
				}
				if($shd_seriesPrefix === ""){
					$shd_seriesPrefixTemp = "";
				}else{
					$shd_seriesPrefixTemp = " ( ".$shd_seriesPrefix." )";
				}

				$counter = $counter + 1;

				echo '
				
					<li class="list-group-item list-group-item-success">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs m">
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
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $shd_id.'*+*+*'.
				                            $shd_shID.'*+*+*'.
				                            $accountForm.'*+*+*'.
				                            $shd_seriesPrefix.'*+*+*'.
				                            $shd_seriesStart.'*+*+*'.
				                            $shd_seriesEnd.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="remove*+*+*'.
				                            $shd_id.'*+*+*'.
				                            $shd_shID.'*+*+*'.
				                            $accountForm.'*+*+*'.
				                            $shd_seriesPrefix.'*+*+*'.
				                            $shd_seriesStart.'*+*+*'.
				                            $shd_seriesEnd.'">
			                            	<i class="ri-delete-bin-2-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>
	                        	';

                            }else{

                            	if($configCategory === "superadministrator"){

                            		echo '
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Generation">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="cancelgenerated*+*+*'.
					                            $shd_id.'*+*+*'.
					                            $shd_shID.'*+*+*'.
					                            $accountForm.'*+*+*'.
					                            $shd_seriesPrefix.'*+*+*'.
					                            $shd_seriesStart.'*+*+*'.
					                            $shd_seriesEnd.'">
				                            	<i class="ri-delete-bin-2-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>
		                        	';

                            	}
                            	
                            	echo '
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Already Generate Series Number">
			                            <button class="btn btn-sm btn-success" id="generated">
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
			                            <div class="spinner-border text-success" role="status">
			                                <span class="visually-hidden">Loading...</span>
			                            </div>
			                            <div class="mt-4">
			                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        	<p class="text-muted mb-0">We did not find any Series Number Transmittal.</p>
			                            </div>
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


	if($master_key === 'idNewSeriesNumberRemoveSave'){

		$shd_id 	= $_POST["shd_id"];
		$q_remove 	= "DELETE FROM seriesheaderdetails WHERE shd_id='$shd_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Remove!";

	}

	if($master_key === 'idNewSeriesNumberPublishSave'){

		$shd_shID 	= $_POST["shd_shID"];
		$q_publish  = "UPDATE seriesheader SET sh_remarks='publish', sh_publishBy='$shd_modifiedBy', 
					sh_publishAt='$shd_modifiedAt' WHERE sh_id='$shd_shID'";
		$r_publish 	= mysqli_query($conaccountform,$q_publish) or die(mysql_error());
		echo "Successfully Publish!";
		$_SESSION['shID'] = "";
		
	}
	


	include("conn_close.php");
	
 ?>