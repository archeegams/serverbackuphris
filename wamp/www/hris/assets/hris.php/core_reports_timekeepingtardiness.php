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

	if($master_key === 'idBranch'){

		$comp_id 	= $_POST["comp_id"];
		$getYear 	= $_POST["getYear"];
		$getMonth 	= $_POST["getMonth"];
		$compName 	= $_POST["compName"];
		$getFirstd 	= date("Y-m-01", strtotime($getYear.'-'.$getMonth.'-01'));
		$getLastd 	= date("Y-m-t", strtotime($getFirstd));

		$q_mbranchcnt 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$comp_id' and branch_status='active'"; 
		$r_mbranchcnt 	= mysqli_query($conhris,$q_mbranchcnt) or die(mysql_error());
		$d_mbranchcnt 	= mysqli_fetch_row($r_mbranchcnt);
		$mbranchcount 	= $d_mbranchcnt[0];

		if($mbranchcount == 0){
			$height = "225";
		}else if($mbranchcount <= 10){
			$height = $mbranchcount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mbranch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active'";
			$r_mbranch 	= mysqli_query($conhris,$q_mbranch) or die(mysql_error());
			$d_mbranch	= mysqli_num_rows($r_mbranch);
			if($d_mbranch > 0 ){
				while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {

					$comp_id 		= $d_mbranch['comp_id'];
					$branch_id 		= $d_mbranch['branch_id'];
					$branch_serial 	= $d_mbranch['branch_serial'];
					$branch_name 	= $d_mbranch['branch_name'];
					$employeeName 	= "motormategroup";
					$imagesource 	= "../../motormate_hrms/dist/img/temp2.ico";

					$q_ttardinescnt = "SELECT COUNT(*) FROM timekeepingtardiness WHERE late_compID='$comp_id' and late_branchID='$branch_id' 
									and (late_periodDate BETWEEN '$getFirstd' and '$getLastd')"; 
					$r_ttardinescnt = mysqli_query($conhris,$q_ttardinescnt) or die(mysql_error());
					$d_ttardinescnt = mysqli_fetch_row($r_ttardinescnt);

					// $q_rcount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
					// 			masterfile_position as mpos, employmentstatus as emps, branch as br, 
					// 			company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and emps.emps_mesID='1' 
					// 			and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
					// 			empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					// 			and br.comp_id=com.comp_id and br.branch_id='$branch_id'";
					// $r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
					// $d_rcount 	= mysqli_fetch_row($r_rcount);

					if($d_ttardinescnt[0] != 0){
						$itemcolor = "danger";
					}else{
						$itemcolor = "success";
					}

					echo '
						
						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            ';

	                            if($d_ttardinescnt[0] != 0){

									echo '

										<div class="flex-grow-1 overflow-hidden">
			                                <a href="#'.$branch_id.'" 
			                                	id="#" class="p-0">
			                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.'</p>
			                                </a>
			                                <div class="text-dark fs-xs text-truncate"><i class="ri-timer-flash-line align-bottom text-'.$itemcolor.'"></i> 
			                                	<b class="text-dark">'.$d_ttardinescnt[0].'</b> Tardiness
			                                </div>
			                            </div>

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Tardiness">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="generate*+*+*'.
				                            	$branch_id.'*+*+*'.
				                            	$branch_name.'*+*+*'.
				                            	$compName.'*+*+*'.
				                            	$getFirstd.'*+*+*'.
				                            	$getLastd.'*+*+*'.
				                            	$comp_id.'">
				                            	<i class="ri-printer-line text-info align-baseline me-1"></i>
				                            </a>
				                        </div>

			                    	';

								}else{

									echo '

										<div class="flex-grow-1 overflow-hidden">
			                                <a href="#'.$branch_id.'" 
			                                	id="#" class="p-0">
			                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.'</p>
			                                </a>
			                                <div class="text-dark fs-xs text-truncate"><i class="ri-timer-flash-line align-bottom text-'.$itemcolor.'"></i> 
			                                	'.strtoupper($branch_serial).'
			                                </div>
			                            </div>

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="No Tardiness">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="checked*+*+*'.
				                            	$branch_id.'*+*+*'.
				                            	$branch_name.'*+*+*'.
				                            	$compName.'*+*+*'.
				                            	$getFirstd.'*+*+*'.
				                            	$getLastd.'*+*+*'.
				                            	$comp_id.'">
				                            	<i class="ri-check-line text-info align-baseline me-1"></i>
				                            </a>
				                        </div>

			                    	';

								}

	                        	echo'
	                        </div>
	                    </li>

					';

					


				}
				

			}else{
				
				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchCompanyBranch.' in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		echo '
        		</ul>
        	</div>
        ';
	}


	if($master_key === 'generatetardiness'){

		$_SESSION['tardinessbranchID'] 		= $_POST["branchID"];
		$_SESSION['tardinessbranchName'] 	= ', '.$_POST["branchName"];
		$_SESSION['tardinesscompID'] 		= $_POST["compID"];
		$_SESSION['tardinesscompName'] 		= $_POST["compName"];
		$_SESSION['tardinessdateFirstDay'] 	= $_POST["dateFirstDay"];
		$_SESSION['tardinessdateLastDay'] 	= $_POST["dateLastDay"];
		echo "success";

	}

	if($master_key === 'printtardiness'){

		$_SESSION['tardinesscompID'] 	= $_POST["compID"];
		$_SESSION['tardinesscompName'] 	= $_POST["compName"];
		$_SESSION['tardinessdateMonth'] = $_POST["getMonth"];
		$_SESSION['tardinessdateYear'] 	= $_POST["getYear"];
		echo "success";

	}

	

	include("conn_close.php");
	
 ?>