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
	$mtky_createdBy 	= $_SESSION['hris_EmpID'];
	$mtky_createdAt 	= date('Y/m/d H:i:s');
	$mtky_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtky_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idYearslist'){

		$q_tYears = "SELECT * FROM masterfile_timekeepingyear order by mtky_status asc, mtky_year desc";
		$r_tYears = mysqli_query($conhris,$q_tYears) or die(mysql_error());
		$d_tYears	= mysqli_num_rows($r_tYears);
		if($d_tYears > 0 ){
			while($d_tYears = mysqli_fetch_assoc($r_tYears)) {

				$mtky_id 		= $d_tYears['mtky_id'];
				$mtky_serial 	= $d_tYears['mtky_serial'];
				$mtky_year 		= $d_tYears['mtky_year'];
				$mtky_tableName = $d_tYears['mtky_tableName'];
				$mtky_status 	= $d_tYears['mtky_status'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM timekeeping WHERE DATE_FORMAT(tk_date,'%Y')='$mtky_year'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            // if($mtky_status === "inactive"){

	            // 	$bgcolor 	= "danger";

	            // }else if($mtky_status === "active"){

	            // 	$bgcolor 	= "success";
	            // }

				echo '
				
					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mtky_id.'" 
                                	id="idEmployee*+*+*'.$mtky_id.'*+*+*'.$mtky_year.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtky_year.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mtky_serial).'</div>
                            </div>';

                            if($mtky_status === "pending"){

                            	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Create Table Name">
			                            <button class="btn btn-sm btn-success" id="createTable*+*+*'.$mtky_tableName.'*+*+*'.$mtky_year.'">
				                    		<i class="ri-user-smile-line align-bottom me-1"></i> Create
				                    	</button>
			                        </div>

		                    	';

                           	}else if($mtky_status === "successful"){

                           		if($d_rcount[0] == 0){


	                           		echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Year Close">
				                            <button class="btn btn-sm btn-success" id="completeAttlog*+*+*'.$mtky_year.'*+*+*'.$mtky_year.'">
					                    		<i class="ri-file-transfer-line align-bottom me-1"></i> Completed
					                    	</button>
				                        </div>

			                    	';

                           		}else{

                           			echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Attlog : '.$d_rcount[0].'">
				                            <button class="btn btn-sm btn-success" id="generateAttlog*+*+*'.$mtky_year.'*+*+*'.$mtky_year.'">
					                    		<i class="ri-file-transfer-line align-bottom me-1"></i> Transfer
					                    	</button>
				                        </div>

			                    	';

                           		}

                           	}

                            // if($configCategory === "superadministrator"){

	                        // 	echo '

	                        // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                //             <a href="#" class="d-block text-body p-1 px-2" 
			                //             id="edit*+*+*'.
			                //             $mtky_id.'*+*+*'.
			                //             $mtky_year.'*+*+*'.
			                //             $d_rcount[0].'*+*+*'.
			                //             $mtky_status.'">
			                //             	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                //             </a>
			                //         </div>
			                //         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                //             <a href="#" class="d-block text-body p-1 px-2" 
			                //             id="remove*+*+*'.
			                //             $mtky_id.'*+*+*'.
			                //             $mtky_year.'*+*+*'.
			                //             $d_rcount[0].'*+*+*'.
			                //             $mtky_status.'">
			                //             	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                //             </a>
			                //         </div>

	                        // 	';

	                        // }else{

	                        // 	echo '

		                    // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                //             <a href="#" class="d-block text-body p-1 px-2" 
			                //             id="edit*+*+*'.
			                //             $mtky_id.'*+*+*'.
			                //             $mtky_year.'*+*+*'.
			                //             $d_rcount[0].'*+*+*'.
			                //             $mtky_status.'">
			                //             	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                //             </a>
			                //         </div>

		                    // 	';

	                        // }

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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchYears.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idCreateTableConfirmationEvent'){

		$mtky_tableName = $_POST["mtky_tableName"];
		$mtky_year 		= $_POST["mtky_year"];
		$mtky_serial 	= $mtky_year.''.substr(uniqid(), 5, 8);

		$sql = "CREATE TABLE IF NOT EXISTS `".$mtky_tableName."` (
			  `tk_id` bigint(50) NOT NULL AUTO_INCREMENT,
			  `tk_serial` varchar(200) NOT NULL,
			  `tk_emp_id` bigint(50) NOT NULL,
			  `tk_bionumber` bigint(50) NOT NULL,
			  `tk_date` date NOT NULL,
			  `tk_time` time NOT NULL,
			  `tk_linkid` bigint(20) NOT NULL,
			  `tk_remarks` varchar(100) NOT NULL,
			  `tk_status` varchar(10) NOT NULL,
			  `tk_createdBy` bigint(20) NOT NULL,
			  `tk_createdAt` datetime NOT NULL,
			  `tk_modifiedBy` bigint(20) NOT NULL,
			  `tk_modifiedAt` datetime NOT NULL,
			  PRIMARY KEY (`tk_id`)
			) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;";

		// create table and check result
		if (mysqli_query($conhris, $sql)) {

			$q_tYears  	= "UPDATE masterfile_timekeepingyear SET mtky_status='successful', mtky_modifiedBy='$mtky_modifiedBy', 
						mtky_modifiedAt='$mtky_modifiedAt' WHERE mtky_year='$mtky_year'";
			$r_tYears 	= mysqli_query($conhris,$q_tYears) or die(mysql_error());
		    echo "Table created successfully";

		} else {

		    echo "Could not create table. Error: " . mysqli_error($conhris);

		}

		// if($mtky_id == 0){

		// 	$q_tYearsCount = "SELECT COUNT(*) FROM masterfile_timekeepingyear WHERE Ucase(mtky_year)='$mtky_yearTemp'"; 
		// 	$r_tYearsCount = mysqli_query($conhris,$q_tYearsCount) or die(mysql_error());
		// 	$d_tYearsCount = mysqli_fetch_row($r_tYearsCount);

		// 	if($d_tYearsCount[0] == 0){

		// 		$q_tYears 	= "INSERT INTO masterfile_timekeepingyear VALUES(null,'$mtky_serial','$mtky_year','$mtky_status',
		// 						'$mtky_createdBy','$mtky_createdAt','$mtky_modifiedBy','$mtky_modifiedAt')";
		// 		$r_tYears 	= mysqli_query($conhris,$q_tYears) or die(mysql_error());

		// 		echo "success";

		// 	}else{

		// 		echo "duplicate";

		// 	}

		// }else{

		// 	$q_tYears  	= "UPDATE masterfile_timekeepingyear SET mtky_year='$mtky_year', mtky_status='$mtky_status', 
		// 					mtky_modifiedBy='$mtky_modifiedBy', mtky_modifiedAt='$mtky_modifiedAt' WHERE mtky_id='$mtky_id'";
		// 	$r_tYears 	= mysqli_query($conhris,$q_tYears) or die(mysql_error());

		// 	echo "altered";

		// }
	}


	if($master_key === 'idNewYearsModalConfirmationRemoveEvent'){

		$mtky_id 		= $_POST["mtky_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingyear WHERE mtky_id='$mtky_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>