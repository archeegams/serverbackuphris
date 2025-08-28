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


	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			// emps.emps_mesID IN (1,5) and
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
						empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
						(me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
		
		}else if($config_area === "affiliates"){

			$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;
				
			}else{
				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
			}

			// emps.emps_mesID IN (1,5) and 
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
						empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
						com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
	 	
		}
		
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

				$imagesource = "https://drive.google.com/file/d/1N-08utm2lNI2wRNwPysZNfSc-GxttgTJ/view?usp=drive_link";

				$imgvalues 	= parse_url($imagesource);
				$getHost 	= explode('/',$imgvalues['path']);
				$imagesource = "https://drive.google.com/thumbnail?id=".$getHost[3];




				// $src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
				// if (@getimagesize($src)) {
				// 	$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				// }else{
				// 	$imagesource = "../../motormate_hrms/dist/img/temp.png";
				// }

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


				$employeeCount = $employeeCount + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-3">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords(strtolower($getName)).' '.$getHost[3].'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}

		if($employeeCount == 0){

			echo '

				<div class="card rounded-0 border-0 shadow-none mb-0">
                    <div class="card-body">
	                    <div class="text-center py-4">
	                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                        <h5 class="mt-2">Sorry! No Employee Found</h5>
	                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' 
	                        Employee for you.</p>
	                    </div>
		            </div>
		        </div>

			';

		}

	}


	if($master_key === 'getIncaseofEmergency'){

		$_SESSION['idEmpID'] = $_POST["idEmpID"];
		$idEmpID = $_POST["idEmpID"];
		$qincase = "SELECT * FROM incaseofemergency WHERE ice_EmpID='$idEmpID'";
		$rincase = mysqli_query($conhris,$qincase) or die(mysql_error());
		$dincase = mysqli_num_rows($rincase);
		if($dincase > 0 ){
			while($dincase = mysqli_fetch_assoc($rincase)) {

				$ice_id 	= $dincase['ice_id'];
				if($dincase['ice_name'] === ""){
					$incase_name 	= "Fullname";
				}else{
					$incase_name 	= strtoupper($dincase['ice_name']);
				}
				
				if($dincase['ice_address'] === ""){
					$incase_address = "Address";
				}else{
					$incase_address	= $dincase['ice_address'];
				}

				if($dincase['ice_mobile'] === ""){
					$incase_number = "Mobile";
				}else{
					$incase_number	= $dincase['ice_mobile'];
				}
				
				
				$src = "../../../motormate_hrms/".$dincase['ice_signature'];
				if (@getimagesize($src)) {
					$signature = "../../motormate_hrms/".$dincase['ice_signature'];
				}else{
					$signature = "../../motormate_hrms/dist/signature/signature-scan.png";
				}

			}

		}else{

			$ice_id 		= 0;
			$incase_name 	= "Fullname";
			$incase_address = "Mobile";
			$incase_number	= "Address";
			$signature 		= "dist/signature/signature-scan.png";

		}

		echo $incase_name.'*+*+*'.$incase_number.'*+*+*'.$incase_address.'*+*+*'.$signature.'*+*+*'.$ice_id;

	}


	if($master_key === 'idConfirmationIncase'){

		$ice_id 		= $_POST["ice_id"];
		$ice_name 		= $_POST["ice_name"];
		$ice_mobile 	= $_POST["ice_mobile"];
		$ice_address 	= $_POST["ice_address"];

		$q_incaseemerge = "UPDATE incaseofemergency SET ice_name='$ice_name', 
						ice_address='$ice_address', ice_mobile='$ice_mobile', 
						ice_modifiedBy='$hris_EmpID', ice_modifiedAt='$datenowtime' 
						WHERE ice_id='$ice_id'";
		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
		echo "success";

	}


	if($master_key === 'getEmployeeInformation'){

		$employeeCount 	= 0;
		$idEmpID 		= $_POST["idEmpID"];
		// $q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps 
		// 			WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='1' 
		// 			and me.EmpID='$idEmpID'";
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$idEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo $imagesource;
				
			}
		}

	}


	if($master_key === 'idPrintInformation'){

		$_SESSION['idEmpIDPrint'] 		= $_POST["idEmpID"];
		$_SESSION['idIncaseIDPrint'] 	= $_POST["idIncaseID"];

	}


	include("conn_close.php");
	
 ?>