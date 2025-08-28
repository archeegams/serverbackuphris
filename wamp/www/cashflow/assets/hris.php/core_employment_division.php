<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$ediv_createdBy 	= $_SESSION['hris_EmpID'];
	$ediv_createdAt 	= date('Y/m/d H:i:s');
	$ediv_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ediv_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDeparmentlist'){

		$idSearchDivision = $_POST['idSearchDivision'];
		$ediv_compID 		= $_POST['ediv_compID'];
		if($ediv_compID == 0){

			$q_division 	= "SELECT * FROM masterfile_division as mdiv, employmentdivision as ediv, company as comp WHERE 
							mdiv.mdiv_id=ediv.ediv_mdivID and ediv.ediv_compID=comp.comp_id and 
							(mdiv.mdiv_particular LIKE '%".$idSearchDivision."%') order by ediv.ediv_status asc, mdiv.mdiv_particular asc";

		}else{

			$q_division 	= "SELECT * FROM masterfile_division as mdiv, employmentdivision as ediv, company as comp WHERE 
							mdiv.mdiv_id=ediv.ediv_mdivID and ediv.ediv_compID=comp.comp_id and comp.comp_id='$ediv_compID' and 
							(mdiv.mdiv_particular LIKE '%".$idSearchDivision."%') order by ediv.ediv_status asc, mdiv.mdiv_particular asc";

		}
		
		$r_division 	= mysqli_query($conhris,$q_division) or die(mysql_error());
		$d_division	= mysqli_num_rows($r_division);
		if($d_division > 0 ){
			while($d_division = mysqli_fetch_assoc($r_division)) {

				$ediv_id 			= $d_division['ediv_id'];
				$comp_id 			= $d_division['comp_id'];
				$mdiv_id 			= $d_division['mdiv_id'];
				$ediv_serial 		= $d_division['ediv_serial'];
				$mdiv_particular 	= $d_division['mdiv_particular'];
				$ediv_status 		= $d_division['ediv_status'];
				$comp_name 			= $d_division['comp_name'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdepartment WHERE edep_mdivID='$mdiv_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($ediv_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($ediv_status === "active"){

	            	$bgcolor 	= "success";
	            }

				echo '
				
					<li class="list-group-item list-group-item-'.$bgcolor.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$ediv_id.'" 
                                	id="idEmployee*+*+*'.$ediv_id.'*+*+*'.$mdiv_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdiv_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> 
                                	'.strtoupper($comp_name).' • '.strtoupper($ediv_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $ediv_id.'*+*+*'.
			                            strtoupper($mdiv_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $ediv_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $ediv_id.'*+*+*'.
			                            strtoupper($mdiv_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $ediv_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $ediv_id.'*+*+*'.
			                            strtoupper($mdiv_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $ediv_status.'">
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
                                        <p class="text-muted mb-0">We did not find any <b class="text-danger">'.$idSearchDivision.'</b> Division in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDivisionModalConfirmationEvent'){

		$ediv_id 		= $_POST["ediv_id"];
		$ediv_compID 	= $_POST["ediv_compID"];
		$ediv_mdivID 	= $_POST["ediv_mdivID"];
		$ediv_status 	= $_POST["ediv_status"];
		
		$ediv_serial 	= 'ediv'.substr(uniqid(), 5, 8);

		if($ediv_id == 0){

			$q_divisionCount = "SELECT COUNT(*) FROM employmentdivision WHERE ediv_mdivID='$ediv_mdivID' and ediv_compID='$ediv_compID'"; 
			$r_divisionCount = mysqli_query($conhris,$q_divisionCount) or die(mysql_error());
			$d_divisionCount = mysqli_fetch_row($r_divisionCount);

			if($d_divisionCount[0] == 0){

				$q_division 	= "INSERT INTO employmentdivision VALUES(null,'$ediv_serial','$ediv_compID','$ediv_mdivID','$ediv_status',
								'$ediv_createdBy','$ediv_createdAt','$ediv_modifiedBy','$ediv_modifiedAt')";
				$r_division 	= mysqli_query($conhris,$q_division) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_division  	= "UPDATE employmentdivision SET ediv_status='$ediv_status', ediv_modifiedBy='$ediv_modifiedBy', 
							ediv_modifiedAt='$ediv_modifiedAt' WHERE ediv_id='$ediv_id'";
			$r_division 	= mysqli_query($conhris,$q_division) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDivisionModalConfirmationRemoveEvent'){

		$ediv_id 	= $_POST["ediv_id"];
		$q_remove 	= "DELETE FROM employmentdivision WHERE ediv_id='$ediv_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>