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
	$configCategory = $_SESSION['config_category'];
	$empra_createdBy 	= $_SESSION['hris_EmpID'];
	$empra_createdAt	= date('Y/m/d H:i:s');
	$empra_modifiedBy 	= $_SESSION['hris_EmpID'];
	$empra_modifiedAt	= date('Y/m/d H:i:s');


	if($master_key === 'idEmployeeDepartment'){

		$reassignmentCount 		= 0;
		$comp_id 		= $_POST['comp_id'];
		
		$q_mdepartment 	= "SELECT * FROM masterfile_department as mdep, employmentdepartment as edep WHERE mdep.mdep_id=edep.edep_mdepID 
						and edep_compID='$comp_id' and mdep.mdep_status='active'";
		$r_mdepartment 	= mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
		$d_mdepartment	= mysqli_num_rows($r_mdepartment);
		if($d_mdepartment > 0 ){
			while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {

				$mdep_id 			= $d_mdepartment['mdep_id'];
				$mdep_particular 	= $d_mdepartment['mdep_particular'];
				
				$q_rcount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='1' and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' 
							and empd.empd_mdepID='$mdep_id'"; 
				$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount 	= mysqli_fetch_row($r_rcount);
				
				echo '

					<div class="col-xxl-4 col-sm-4">
                        <div class="card border border-dashed">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-3">
                                        <div class="badge bg-secondary-subtle text-secondary">'.$mdep_particular.'</div>
                                    </div>
                                </div>

                                <div class="chat-message-list mt-3 chat-call-list" data-simplebar 
                                    style="max-height: 60px;">
                                    <ul class="list-unstyled chat-list" id="getApplicant">
                                        <li class="list-group-item list-group-item-success">
					                        <div class="d-flex align-items-center">
					                            <div class="chat-user-img flex-shrink-0 me-2">
					                                <div class="avatar-xs">
					                                    <img src="../assets/images/users/avatar-8.jpg" class="rounded-circle img-fluid" alt="">
					                                </div>
					                            </div>
					                            <div class="flex-grow-1 overflow-hidden">
					                                <a href="#"
					                                	class="p-0">
					                                	<p class="fw-medium text-truncate mb-0">Gabriel Palmer</p>
					                                </a>
					                                <div class="text-muted fs-xs text-truncate">Graphic Designer
					                                </div>
					                            </div>
					                        </div>
					                    </li>
                                    </ul>
                                </div>
                                <div class="card-body p-1 text-center">
                                </div>
                                <h5 class="fs-xs">Team Member
                                	<span class="text-danger float-end">
                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Employee">
				                            <a href="#" class="d-block text-body p-1 px-2">
				                            	<p class="text-success">'.$d_rcount[0].'</p>
				                            </a>
				                        </div>

				                    </span>
                                </h5>
                                <div class="progress progress-sm">
                                    <div class="progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="23" aria-valuemin="0" aria-valuemax="100" style="width: 23%; visibility: visible; animation-name: animationProgress;">
                                    </div>
                                </div>
                                <div class="d-flex mt-3 align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-group">';

	                                            // $q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
												$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
															masterfile_position as mpos, employmentstatus as emps, branch as br, 
															company as com WHERE me.me_empsID=emps.emps_id 
															and emps.emps_mesID='1' and me.me_empdID=empd.empd_id and 
															empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
															and br.comp_id=com.comp_id and com.comp_id='$comp_id' and empd.empd_mdepID='$mdep_id'";
												$r_employee = mysqli_query($conhris,$q_employee) or 
															die(mysql_error());
												$d_employee	= mysqli_num_rows($r_employee);
												if($d_employee > 0 ){
													while($d_employee = mysqli_fetch_assoc($r_employee)) {

														$EmpName = ucwords(strtolower($d_employee['FName'])).' '.ucwords(strtolower($d_employee['LName']));
														$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
														if (@getimagesize($src)) {
															$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
														}else{
															$imagesource = "../../motormate_hrms/dist/img/temp.png";
														}

														echo '

														<a href="#!" class="avatar-group-item">
		                                                    <div class="avatar-xxs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
		                                                        <img src="'.$imagesource.'" alt="" class="rounded-circle img-fluid">
		                                                    </div>
		                                                </a>

														';

													}
												}else{


													$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

													echo '

														<a href="#!" class="avatar-group-item">
		                                                    <div class="avatar-xxs" data-bs-toggle="tooltip" data-bs-placement="top" title="Unknown">
		                                                        <img src="'.$imagesource.'" alt="" class="rounded-circle img-fluid">
		                                                    </div>
		                                                </a>

														';

												}
                                                
                                            echo '</div>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>

				';
				

			}
			

		}else{
			
			echo '

				<div>
                    <div class="card rounded-0 border border-dashed">
                        <div class="card rounded-0 border-0 shadow-none mb-0">
                            <div class="card-body">
                                <div class="text-center py-5">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Department Found "</h5>
                                    <p class="text-muted mb-0">We did not find any Department.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}









































































	include("conn_close.php");
	
 ?>