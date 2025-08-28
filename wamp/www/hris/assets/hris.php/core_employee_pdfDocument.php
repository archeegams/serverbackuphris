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


	if($master_key === 'getDocumentlist'){

		$q_uhistory = "SELECT * from uploadpdffile_history WHERE ui_emp_id='$hris_EmpID' 
					order by created_at desc";
		$r_uhistory = mysqli_query($conhris,$q_uhistory) or die(mysql_error());
		$d_uhistory = mysqli_num_rows($r_uhistory);
		if($d_uhistory > 0 ){
			while($d_uhistory = mysqli_fetch_assoc($r_uhistory)){

				$ui_emp_id 	= $d_uhistory['created_by'];
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ui_emp_id'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

			            $src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

			    	}

				}else{

					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}

				$getme_imageLink = explode("/",$d_uhistory['ui_link']);
				if(empty($getme_imageLink[6])){
					$getme_imageLink[6] = $getme_imageLink[5];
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
	                            <a href="#'.$hris_EmpID.'" 
	                            	id="pdfdocument*+*+*'.$d_uhistory['ui_link'].'" 
	                            	class="p-0"><p class="fw-medium text-truncate mb-0">
	                            	'.$getme_imageLink[6].'</p></a>
	                            <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('YMd h:i:sA', strtotime($d_uhistory['created_at']))).'</div>
	                        </div>';
	                        
	                    echo '</div>
	                </li>

				';

			}
		}


	}


	if($master_key === 'getEmployeeInformation'){

		$employeeCount 		= 0;
		$q_employee = "SELECT * FROM masterfile_employee as em, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE em.me_empsID=emps.emps_id 
					and emps.emps_mesID<>0 and em.me_empwsID<>0 and 
					em.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
					and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
					em.EmpID='$hris_EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];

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

				echo $EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource;

			}
			

		}

	}


	



	




	include("conn_close.php");
	
 ?>