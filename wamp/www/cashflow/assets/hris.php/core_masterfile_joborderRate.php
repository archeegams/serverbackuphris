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
	$ba_createdBy 	= $_SESSION['hris_EmpID'];
	$ba_createdAt 	= date('Y/m/d H:i:s');
	$ba_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ba_modifiedAt	= date('Y/m/d H:i:s');


	if($master_key === 'idUnitModel'){

		$mum_mubID 	= $_POST['mum_mubID'];
		if($mum_mubID == 0){

			echo '<option selected id="0">Select Your Model</option>';
		}else{

			$q_unitBrand = "SELECT * FROM masterfile_unitmodel WHERE mum_mubID='$mum_mubID' order by mum_particular asc";
			$r_unitBrand = mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());
			$d_unitBrand = mysqli_num_rows($r_unitBrand);
			if($d_unitBrand > 0 ){
				while($d_unitBrand = mysqli_fetch_assoc($r_unitBrand)) {
					echo '<option id="'.$d_unitBrand['mum_id'].'">'.strtoupper($d_unitBrand['mum_particular']).'</option>';
				}
			}

		}
		

	}

	if($master_key === 'idRateList'){

		$idSearchRateList 	= $_POST['idSearchRateList'];
		$idUnitModel 		= $_POST['idUnitModel'];
		// echo $idSearchRateList.' '.$idUnitModel;
		if($idUnitModel == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchRateList.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}else{

			$q_jobOrderRate = "SELECT * FROM masterfile_joborderrate as mjr, masterfile_jobordername as mjn, masterfile_unitmodel as mum WHERE 
							mjr.mjr_mjnID=mjn.mjn_id and mum.mum_id=mjr.mjr_mumID and mjr.mjr_mumID='$idUnitModel' and 
							(mjn.mjn_particular LIKE '%".$idSearchRateList."%') order by mjn.mjn_particular asc";
			$r_jobOrderRate = mysqli_query($mgcservice,$q_jobOrderRate) or die(mysql_error());
			$d_jobOrderRate	= mysqli_num_rows($r_jobOrderRate);
			if($d_jobOrderRate > 0 ){
				while($d_jobOrderRate = mysqli_fetch_assoc($r_jobOrderRate)) {

					$mjr_id 		= $d_jobOrderRate['mjr_id'];
					$mjr_serial 	= $d_jobOrderRate['mjr_serial'];
					$mjr_mjnID 		= $d_jobOrderRate['mjr_mjnID'];
					$mjr_mumID 		= $d_jobOrderRate['mjr_mumID'];
					$mjr_rate 		= $d_jobOrderRate['mjr_rate'];
					$mjr_duration 	= $d_jobOrderRate['mjr_duration'];
					$mjn_particular = strtoupper($d_jobOrderRate['mjn_particular']);
					$mum_particular = strtoupper($d_jobOrderRate['mum_particular']);
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_rcount = "SELECT COUNT(*) FROM transaction_details WHERE td_mjrID='$mjr_id'"; 
					$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

					echo '
					
						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$mjr_id.'" 
	                                	id="idEmployee*+*+*'.$mjr_id.'*+*+*'.ucwords(strtolower($mum_particular)).'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mjn_particular.'</p>
	                                </a><div class="text-dark fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.$mum_particular.' • Rate : '.number_format($mjr_rate,2).' • Duration : '.date('H:i:s', strtotime($mjr_duration)).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mjr_id.'*+*+*'.
					                            ucwords(strtolower($mjn_particular)).'*+*+*'.
					                            ucwords(strtolower($mum_particular)).'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mjr_rate.'*+*+*'.
					                            date('H:i', strtotime($mjr_duration)).'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mjr_id.'*+*+*'.
					                            ucwords(strtolower($mjn_particular)).'*+*+*'.
					                            ucwords(strtolower($mum_particular)).'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mjr_rate.'*+*+*'.
					                            date('H:i', strtotime($mjr_duration)).'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mjr_id.'*+*+*'.
					                            ucwords(strtolower($mjn_particular)).'*+*+*'.
					                            ucwords(strtolower($mum_particular)).'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mjr_rate.'*+*+*'.
					                            date('H:i', strtotime($mjr_duration)).'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchRateList.' in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		}
			

	}

	if($master_key === 'idModelRateConfirmationSave'){

		$mjr_id 			= $_POST["mjr_id"];
		$mjr_serial 		= $_POST["mjr_serial"];
		$mjr_rate 	= $_POST["mjr_rate"];
		$mjr_rate 	= $_POST["mjr_rate"];
		$mjr_serialTemp 	= strtoupper($_POST["mjr_serial"]);
		$ba_serial 		= 'ba'.substr(uniqid(), 5, 8);

		if($mjr_id == 0){

			$q_masterfile_joborderrateCount = "SELECT COUNT(*) FROM masterfile_joborderrate WHERE Ucase(mjr_serial)='$mjr_serialTemp'"; 
			$r_jobOrderRateCount = mysqli_query($mgcservice,$q_masterfile_joborderrateCount) or die(mysql_error());
			$d_jobOrderRateCount = mysqli_fetch_row($r_jobOrderRateCount);

			if($d_jobOrderRateCount[0] == 0){

				$q_masterfile_joborderrate 	= "INSERT INTO masterfile_joborderrate VALUES(null,'$ba_serial','$mjr_serial','$mjr_rate',
								'$mjr_rate','$ba_createdBy','$ba_createdAt','$ba_modifiedBy','$ba_modifiedAt')";
				$r_jobOrderRate 	= mysqli_query($mgcservice,$q_masterfile_joborderrate) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_masterfile_joborderrate  	= "UPDATE masterfile_joborderrate SET mjr_serial='$mjr_serial', mjr_rate='$mjr_rate', mjr_rate='$mjr_rate', 
							ba_modifiedBy='$ba_modifiedBy', ba_modifiedAt='$ba_modifiedAt' WHERE mjr_id='$mjr_id'";
			$r_jobOrderRate 	= mysqli_query($mgcservice,$q_masterfile_joborderrate) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idModelRateRemoveSave'){

		$mjr_id 	= $_POST["mjr_id"];
		$q_remove 	= "DELETE FROM masterfile_joborderrate WHERE mjr_id='$mjr_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>