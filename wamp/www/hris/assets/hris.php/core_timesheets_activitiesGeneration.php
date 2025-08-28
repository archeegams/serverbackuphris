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


	if($master_key === 'idDeparment'){

		$branch_id 	= $_POST["branch_id"];
		$comp_id 	= $_POST["comp_id"];

		echo '<option selected id="0">Select Your Department</option>';
		if($comp_id != 0 && $branch_id == 0){

			$q_tdepartment 	= "SELECT DISTINCT(mdep.mdep_id) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='1' and me.me_empwsID<>'0' and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
						empd.empd_branchID=br.branch_id and com.comp_id='$comp_id' and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id
						order by mdep.mdep_particular asc";

		}else{

			$q_tdepartment 	= "SELECT DISTINCT(mdep.mdep_id) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='1' and me.me_empwsID<>'0' and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
						empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id
						order by mdep.mdep_particular asc";
		}
		
		$r_tdepartment 	= mysqli_query($conhris,$q_tdepartment) or die(mysql_error());
		$d_tdepartment 	= mysqli_num_rows($r_tdepartment);
		if($d_tdepartment > 0 ){
			while($d_tdepartment = mysqli_fetch_assoc($r_tdepartment)) {

				$departmentid 	= $d_tdepartment['mdep_id'];
				echo $departmentid.'<br/>';

				$q_department = "SELECT * FROM masterfile_department WHERE mdep_id='$departmentid' order by mdep_particular asc";
				$r_department = mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department = mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)) {
						echo '<option id="'.$d_department['mdep_id'].'">'.strtoupper($d_department['mdep_particular']).'</option>';
					}
				}
	    	}
		}

	}


	if($master_key === 'idEmployeelist'){

		$comp_id 	= $_POST["comp_id"];
		$branch_id 	= $_POST["branch_id"];
		$dep_ID 	= $_POST["dep_ID"];

		if($dep_ID == 0){

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE 
						me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
						and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id order by me.lname asc";

		}else{

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE 
						me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
						and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and mdep.mdep_id='$dep_ID' 
						order by me.lname asc";

		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "230";
		}else if($memployeecnt <= 10){
			$height = $memployeecnt * 58.2;
		}else{
			$height = "587";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com, masterfile_department as mdep WHERE 
							me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
							br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com, masterfile_department as mdep WHERE 
							me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
							br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and mdep.mdep_id='$dep_ID' 
							order by me.lname asc";

			}


			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 			= $d_memployee['EmpID'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= ucwords(strtolower($employeeName));
				    $employeeName 	= str_replace(" - ", "-", $employeeName);

					if($d_memployee['CallSign'] === '*'){
						$CallSign 	= '';
					}else{
						$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
					}

					$src = "../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					echo '

						<li class="list-group-item list-group-item-success">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$EmpID.'" 
	                                	id="#" 
	                                	class="p-0"><p class="fw-medium text-truncate mb-0">'.$employeeName.''.$CallSign.'</p></a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-file-zip-line text-success align-bottom"></i> '.strtoupper(date("Y-M-d", strtotime($d_memployee['emps_periodDate']))).', '.$mpos_particular.'</div>
	                            </div>';

	                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Activity">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="print*+*+*'.$EmpID.'">
			                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>

		                    	';
	                            
	                        echo '</div>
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
	                                        <p class="text-muted mb-0">We did not find any Employee in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';


			}


		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'idEmployeelist_print'){

		$_SESSION['idActivityEmpID'] 	= $_POST["idEmpID"];
		$_SESSION['idActivityYear'] 	= $_POST["idYear"];

	}



	include("conn_close.php");
	
 ?>