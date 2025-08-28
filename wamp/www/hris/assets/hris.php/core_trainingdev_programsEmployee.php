<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$emptd_createdBy 	= $_SESSION['hris_EmpID'];
	$emptd_createdAt	= date('Y/m/d H:i:s');
	$emptd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$emptd_modifiedAt 	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];


	if($master_key === 'employmenttrainingparticipantsUpcoming'){

		$trainingCount 	= 0;
		$q_trainingdev 	= "SELECT * FROM employmenttrainingdetails WHERE DATE_FORMAT(emptd_periodEnd,'%Y-%m-%d') >= '$datenow' 
						order by emptd_periodEnd desc";
		$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
		$d_trainingdev 	= mysqli_num_rows($r_trainingdev);
		if($d_trainingdev > 0 ){
			while($d_trainingdev = mysqli_fetch_assoc($r_trainingdev)) {

				
				$emptd_id 			= $d_trainingdev['emptd_id'];
				$emptd_mtdID 		= $d_trainingdev['emptd_mtdID'];
				$emptd_createdBy 	= $d_trainingdev['emptd_createdBy'];
				$emptd_periodStart 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart'])));
				$emptd_periodEnd 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodEnd'])));

				if($emptd_periodStart === $emptd_periodEnd){
					$emptd_period 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart'])));
				}else{
					$emptd_period 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart']))).' • '.
									strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodEnd'])));
				}

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_id='$emptd_mtdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {

						$mtd_particular 	= $d_mtrainingdev['mtd_particular'];
					}
				}else{
					$mtd_particular 	= "{err}";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emptd_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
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
					$EmpName 		= "Administrator";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_participant 	= "SELECT COUNT(*) FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptd_id' 
								and emptp_appID='$applicant_id'"; 
				$r_participant 	= mysqli_query($conhris,$q_participant) or die(mysql_error());
				$d_participant 	= mysqli_fetch_row($r_participant);

				if($d_participant[0] <> 0){

					$trainingCount 		= $trainingCount + 1;

					$q_notificationlogs = "SELECT * FROM notificationlogs WHERE notl_appID='$applicant_id' and 
										notl_viewAt='0000-00-00 00:00:00' and notl_category='TrainingDev' 
										and notl_readserial='pending' and notl_linkID='$emptd_id'";
					$r_notificationlogs = mysqli_query($conhris,$q_notificationlogs) or die(mysql_error());
					$d_notificationlogs = mysqli_num_rows($r_notificationlogs);
					if($d_notificationlogs > 0 ){
						while($d_notificationlogs = mysqli_fetch_assoc($r_notificationlogs)) {
							$notl_id = $d_notificationlogs['notl_id'];
							$q_unotificationlogs  	= "UPDATE notificationlogs SET notl_viewAt='$datenowtime' 
													WHERE notl_id='$notl_id'";
							$r_unotificationlogs 	= mysqli_query($conhris,$q_unotificationlogs) or die(mysql_error());
						}
					}else{
						$notl_id = 0;
					}

					$q_trainingdevpart 	= "SELECT * FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptd_id' 
										and emptp_appID='$applicant_id'";
					$r_trainingdevpart 	= mysqli_query($conhris,$q_trainingdevpart) or die(mysql_error());
					$d_trainingdevpart 	= mysqli_num_rows($r_trainingdevpart);
					if($d_trainingdevpart > 0 ){
						while($d_trainingdevpart = mysqli_fetch_assoc($r_trainingdevpart)) {
							$emptp_remarks 		= $d_trainingdevpart['emptp_remarks'];
							echo '

								<li class="list-group-item list-group-item-success">
			                        <div class="d-flex align-items-center">
			                            <div class="chat-user-img flex-shrink-0 me-2">
			                                <div class="avatar-xs">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
			                                </div>
			                            </div>
			                            <div class="flex-grow-1 overflow-hidden">
			                                <a href="#'.$emptd_id.'" 
			                                	id="programName*+*+*'.
			                                	$emptd_id.'*+*+*'.
			                                	$mtd_particular.'*+*+*'.
			                                	$emptd_period.'"
			                                	class="p-0">
			                                	<p class="fw-medium text-truncate mb-0">'.$mtd_particular.'</p>
			                                </a>
			                                <div class="text-muted fs-xs text-truncate"><i class="ri-calendar-event-line text-success align-bottom"></i> '.
			                                		$emptd_period.', '.$emptp_remarks.'
			                                </div>
			                            </div>';


			                            echo '

			                        		 <div class="flex-shrink-0 ms-3">
			                        		 	<button class="btn btn-sm btn-success" id="confirm*+*+*'.$notl_id.'*+*+*'.$emptd_id.'">
						                    		<i class="ri-user-smile-line align-bottom me-1"></i> Confirm
						                    	</button>
				                            </div>

			                        	';

			                        echo'</div>
			                    </li>

							';

						}
					}




				}
				
			}
		}

		if($trainingCount == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Upcoming Events "</h5>
                                        <p class="text-muted mb-0">We did not find any Training and Seminar Programs.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'employmenttrainingparticipantsHistory'){

		$trainingCount 	= 0;
		$q_trainingdev 	= "SELECT * FROM employmenttrainingdetails WHERE DATE_FORMAT(emptd_periodEnd,'%Y-%m-%d') < '$datenow' 
						order by emptd_periodStart desc";
		$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
		$d_trainingdev 	= mysqli_num_rows($r_trainingdev);
		if($d_trainingdev > 0 ){
			while($d_trainingdev = mysqli_fetch_assoc($r_trainingdev)) {

				
				$emptd_id 			= $d_trainingdev['emptd_id'];
				$emptd_mtdID 		= $d_trainingdev['emptd_mtdID'];
				$emptd_createdBy 	= $d_trainingdev['emptd_createdBy'];
				$emptd_periodStart 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart'])));
				$emptd_periodEnd 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodEnd'])));

				if($emptd_periodStart === $emptd_periodEnd){
					$emptd_period 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart'])));
				}else{
					$emptd_period 	= strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodStart']))).' • '.
									strtoupper(date('Y-M-d', strtotime($d_trainingdev['emptd_periodEnd'])));
				}

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_id='$emptd_mtdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {

						$mtd_particular 	= $d_mtrainingdev['mtd_particular'];
					}
				}else{
					$mtd_particular 	= "{err}";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emptd_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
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
					$EmpName 		= "Administrator";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_participant 	= "SELECT COUNT(*) FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptd_id' 
								and emptp_appID='$applicant_id'"; 
				$r_participant 	= mysqli_query($conhris,$q_participant) or die(mysql_error());
				$d_participant 	= mysqli_fetch_row($r_participant);

				if($d_participant[0] <> 0){

					$trainingCount 		= $trainingCount + 1;

					$q_notificationlogs = "SELECT * FROM notificationlogs WHERE notl_appID='$applicant_id' and 
										notl_viewAt='0000-00-00 00:00:00' and notl_category='TrainingDev' 
										and notl_readserial='pending' and notl_linkID='$emptd_id'";
					$r_notificationlogs = mysqli_query($conhris,$q_notificationlogs) or die(mysql_error());
					$d_notificationlogs = mysqli_num_rows($r_notificationlogs);
					if($d_notificationlogs > 0 ){
						while($d_notificationlogs = mysqli_fetch_assoc($r_notificationlogs)) {
							$notl_id = $d_notificationlogs['notl_id'];
							$q_unotificationlogs  	= "UPDATE notificationlogs SET notl_viewAt='$datenowtime' 
													WHERE notl_id='$notl_id'";
							$r_unotificationlogs 	= mysqli_query($conhris,$q_unotificationlogs) or die(mysql_error());
						}
					}else{

						$notl_id = 0;
					}

					$q_trainingdevpart 	= "SELECT * FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptd_id' 
										and emptp_appID='$applicant_id'";
					$r_trainingdevpart 	= mysqli_query($conhris,$q_trainingdevpart) or die(mysql_error());
					$d_trainingdevpart 	= mysqli_num_rows($r_trainingdevpart);
					if($d_trainingdevpart > 0 ){
						while($d_trainingdevpart = mysqli_fetch_assoc($r_trainingdevpart)) {
							$emptp_remarks 		= $d_trainingdevpart['emptp_remarks'];
							$emptp_status 		= $d_trainingdevpart['emptp_status'];
							echo '

								<li class="list-group-item list-group-item-success">
			                        <div class="d-flex align-items-center">
			                            <div class="chat-user-img flex-shrink-0 me-2">
			                                <div class="avatar-xs">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
			                                </div>
			                            </div>
			                            <div class="flex-grow-1 overflow-hidden">
			                                <a href="#'.$emptd_id.'" 
			                                	id="programName*+*+*'.
			                                	$emptd_id.'*+*+*'.
			                                	$mtd_particular.'*+*+*'.
			                                	$emptd_period.'"
			                                	class="p-0">
			                                	<p class="fw-medium text-truncate mb-0">'.$mtd_particular.'</p>
			                                </a>
			                                <div class="text-muted fs-xs text-truncate"><i class="ri-calendar-event-line text-success align-bottom"></i> '.
			                                		$emptd_period.', '.$emptp_remarks.'
			                                </div>
			                            </div>';


			                            echo '

				                            <div class="flex-shrink-0 ms-3">
				                                <div class="d-flex align-items-center gap-3">
					                                <div>
					                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($emptp_status)).'" class="btn btn-link p-0 fs-lg stretched-link shadow-none">
					                                        <i class="ri-check-line align-middle text-success"></i>
					                                    </button>
					                                </div>
					                                <div>
					                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($emptp_status)).'" class="btn btn-link p-0 fs-lg stretched-link shadow-none">
					                                        <i class="ri-close-line align-middle text-danger"></i>
					                                    </button>
					                                </div>
				                            	</div>
				                            </div>

			                        	';

			                        echo'</div>
			                    </li>

							';

						}
					}


				}
				
			}
		}

		if($trainingCount == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No History Programs "</h5>
                                        <p class="text-muted mb-0">We did not find any Training and Seminar Programs.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


















	if($master_key === 'emptd_mtdID'){

		$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_status='active' 
						order by mtd_id desc";
		$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
		$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
		if($d_mtrainingdev > 0 ){
			while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
				echo '<option id="'.$d_mtrainingdev['mtd_id'].'">'.$d_mtrainingdev['mtd_particular'].' '.$d_mtrainingdev['mtd_category'].'</option>';
			}
		}

	}


	if($master_key === 'employmenttrainingdetailsModalConfirmationEvent'){

		$emptd_id 			= $_POST["emptd_id"];
		$emptd_mtdID 		= $_POST["emptd_mtdID"];
		$emptd_periodStart 	= date('Y-m-d', strtotime($_POST["emptd_periodStart"]));
		$emptd_periodEnd 	= date('Y-m-d', strtotime($_POST["emptd_periodEnd"]));
		$emptd_scope 		= $_POST["emptd_scope"];
		$emptd_speaker 		= $_POST["emptd_speaker"];
		$emptd_address 		= $_POST["emptd_address"];
		$emptd_status 		= $_POST["emptd_status"];
		$emptd_serial 		= 'td'.substr(uniqid(), 0, 11);

		if($emptd_id == 0){

			$q_trainingdevCount = "SELECT COUNT(*) FROM employmenttrainingdetails WHERE emptd_mtdID='$emptd_mtdID' 
								and emptd_periodStart='$emptd_periodStart' and emptd_periodEnd='$emptd_periodEnd'"; 
			$r_trainingdevCount = mysqli_query($conhris,$q_trainingdevCount) or die(mysql_error());
			$d_trainingdevCount = mysqli_fetch_row($r_trainingdevCount);

			if($d_trainingdevCount[0] == 0){

				$q_trainingdev 	= "INSERT INTO employmenttrainingdetails VALUES(null,'$emptd_serial',
								'$emptd_mtdID','$emptd_scope','$emptd_periodStart','$emptd_periodEnd',
								'$emptd_speaker','$emptd_address','$emptd_status','$emptd_createdBy',
								'$emptd_createdAt','$emptd_modifiedBy','$emptd_modifiedAt')";
				$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_trainingdev  = "UPDATE employmenttrainingdetails SET emptd_mtdID='$emptd_mtdID', 
							emptd_scope='$emptd_scope', emptd_periodStart='$emptd_periodStart', 
							emptd_periodEnd='$emptd_periodEnd', emptd_speaker='$emptd_speaker', 
							emptd_address='$emptd_address', emptd_status='$emptd_status', 
							emptd_modifiedBy='$emptd_modifiedBy', emptd_modifiedAt='$emptd_modifiedAt' 
							WHERE emptd_id='$emptd_id'";
			$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'employmenttrainingdetailsEdit'){

		$emptd_id 		= $_POST["emptd_id"];
		$q_trainingdev 	= "SELECT * FROM employmenttrainingdetails WHERE emptd_id='$emptd_id'";
		$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
		$d_trainingdev 	= mysqli_num_rows($r_trainingdev);
		if($d_trainingdev > 0 ){
			while($d_trainingdev = mysqli_fetch_assoc($r_trainingdev)) {

				$emptd_id 			= $d_trainingdev['emptd_id'];
				$emptd_mtdID 		= $d_trainingdev['emptd_mtdID'];
				$empwe_scope 		= $d_trainingdev['emptd_scope'];
				$emptd_periodStart 	= date('d M, Y', strtotime($d_trainingdev['emptd_periodStart']));
				$emptd_periodEnd 	= date('d M, Y', strtotime($d_trainingdev['emptd_periodEnd']));
				$emptd_speaker 		= $d_trainingdev['emptd_speaker'];
				$emptd_address 		= $d_trainingdev['emptd_address'];
				$emptd_status 		= $d_trainingdev['emptd_status'];

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_id='$emptd_mtdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
						$mtrainingdev = $d_mtrainingdev['mtd_particular'].' '.$d_mtrainingdev['mtd_category'];
					}
				}else{
					$mtrainingdev = "Unknown";
				}

				echo $emptd_id.'*+*+*'.
					$mtrainingdev.'*+*+*'.
					$empwe_scope.'*+*+*'.
					$emptd_periodStart.'*+*+*'.
					$emptd_periodEnd.'*+*+*'.
					$emptd_speaker.'*+*+*'.
					$emptd_address.'*+*+*'.
					$emptd_status;

			}
		}

	}

	if($master_key === 'employmenttrainingdetailsRemove'){

		$emptd_id 	= $_POST['emptd_id'];
		$q_remove 	= "DELETE FROM employmenttrainingdetails WHERE emptd_id='$emptd_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}



	if($master_key === 'employmenttrainingparticipants'){

		$trainingdevCount 	= 0;
		$emptp_emptdID 	= $_POST['emptp_emptdID'];
		$q_trainingdev 	= "SELECT * FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptp_emptdID'";
		$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
		$d_trainingdev 	= mysqli_num_rows($r_trainingdev);
		if($d_trainingdev > 0 ){
			while($d_trainingdev = mysqli_fetch_assoc($r_trainingdev)) {

				$trainingdevCount 	= $trainingdevCount + 1;
				$emptp_id 			= $d_trainingdev['emptp_id'];
				$emptp_emptdID 		= $d_trainingdev['emptp_emptdID'];
				$emptp_appID 		= $d_trainingdev['emptp_appID'];
				$emptp_remarks 		= $d_trainingdev['emptp_remarks'];

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev as mtd, employmenttrainingdetails as emptd 
								WHERE mtd.mtd_id=emptd.emptd_mtdID and emptd.emptd_id='$emptp_emptdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
						$mtrainingdev = $d_mtrainingdev['mtd_particular'].' '.$d_mtrainingdev['mtd_category'];
					}
				}else{
					$mtrainingdev = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$emptp_appID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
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
					$EmpName 		= "Administrator";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$emptp_id.'" 
                                	id="programName*+*+*'.
                                	$emptp_id.'*+*+*'.
                                	$emptp_appID.'*+*+*'.
                                	$mtrainingdev.'*+*+*'.
                                	strtoupper($EmpName).'*+*+*'.
                                	$imagesource.'*+*+*'.
                                	$emptp_remarks.'"
                                	class="p-0">
                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($EmpName).'</p>
                                </a>
                                <div class="text-muted fs-xs text-truncate"><i class="ri-calendar-event-line text-success align-bottom"></i> '.$emptp_remarks.'
                                </div>
                            </div>';


                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		 <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Change from '.$emptp_remarks.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="cancel*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-2-line align-middle text-warning"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Forever" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="remove*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-line align-middle text-danger"></i>
			                                    </button>
			                                </div>
		                            	</div>
		                            </div>

	                        	';

	                        }else{

	                        	echo '

	                        		 <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Change from '.$emptp_remarks.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.
				                                	$emptd_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="cancel*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-2-line align-middle text-warning"></i>
			                                    </button>
			                                </div>
		                            	</div>
		                            </div>

	                        	';

	                        }

                        echo'</div>
                    </li>

				';
			}
		}

		if($trainingdevCount == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Participant Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Participant for this Training and Seminar Programs.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		// if($config_area === "mgc"){

		// 	$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
		// 				or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
		// 				'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
		// 				or me.me_companyID LIKE '%".$idSearchEmployee."%') 
		// 				order by emps.emps_periodDate desc limit 0,15";
		
		// }else if($config_area === "affiliates"){

		// 	$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
		// 	$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		// 	$d_count = mysqli_fetch_row($r_count);

		// 	if($d_count[0] == 1){

		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;
				
		// 	}else{
		// 		$get_branchid 	= '';
		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);
		// 	}

		// 	$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
		// 				and (me.FName LIKE '%".$idSearchEmployee."%' 
		// 				or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
		// 				'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
		// 				or me.me_companyID LIKE '%".$idSearchEmployee."%') 
		// 				order by emps.emps_periodDate desc limit 0,15";

	 	
		// }
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
					or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
					'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
					or me.me_companyID LIKE '%".$idSearchEmployee."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
						$mes_id = $d_MEmpStatus['mes_id'];
						if($mes_id == 1 || $mes_id == 21){
							$getEmpStatus 	= "<span class='badge bg-success'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}else{
							$getEmpStatus 	= "<span class='badge bg-danger'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}


			    	}
				}else{
					$getEmpStatus 	= "Unknown";
					$mes_particular = "Unknown";
				}


				$employeeCount = $employeeCount + 1;
				// id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'" class="p-0">
				echo '
				
					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$imagesource.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.ucwords(strtolower($getName)).'</p>
                                </a>';

                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

                                }else{

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
                                }
                                
                            echo '</div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$employeeCount = 0;
			
			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' in Participant List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'employeeParticipantModalConfirmationEvent'){

		$emptp_appID 		= $_POST["emptp_appID"];
		$emptp_emptdID 		= $_POST["emptp_emptdID"];
		$emptp_serial 		= 'etp'.substr(uniqid(), 0, 11);
		$notl_serial 		= 'ntl'.substr(uniqid(), 0, 11);

		$q_trainingdevcount = "SELECT COUNT(*) FROM employmenttrainingparticipants WHERE emptp_appID='$emptp_appID' 
							and emptp_emptdID='$emptp_emptdID'"; 
		$r_trainingdevcount = mysqli_query($conhris,$q_trainingdevcount) or die(mysql_error());
		$d_trainingdevcount = mysqli_fetch_row($r_trainingdevcount);

		if($d_trainingdevcount[0] == 0){

			$q_trainingdev 	= "INSERT INTO employmenttrainingparticipants VALUES(null,'$emptp_serial',
							'$emptp_emptdID','$emptp_appID','Participant','active',
							'$emptd_createdBy','$emptd_createdAt','$emptd_modifiedBy','$emptd_modifiedAt')";
			$r_trainingdev 	= mysqli_query($conhris,$q_trainingdev) or die(mysql_error());
			// $emptp_id 		= mysqli_insert_id($conhris);

			$q_notiflogs 	= "INSERT INTO notificationlogs VALUES(null,'$notl_serial','$emptp_appID','TrainingDev',
							'$emptp_emptdID','0','pending','0000-00-00 00:00:00','$emptd_modifiedBy','$emptd_modifiedAt')";
			$r_notiflogs 	= mysqli_query($conhris,$q_notiflogs) or die(mysql_error());

			echo "success";

		}else{

			echo "duplicate";

		}

	}


	if($master_key === 'employeeParticipantModalConfirmationRemoveEvent'){

		$emptp_id 	= $_POST['emptp_id'];
		$q_remove 	= "DELETE FROM employmenttrainingparticipants WHERE emptp_id='$emptp_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}






	include("conn_close.php");
	
 ?>