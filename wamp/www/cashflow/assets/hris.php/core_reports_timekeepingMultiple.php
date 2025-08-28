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

		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active'";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {

				$comp_id 		= $d_branch['comp_id'];
				$branch_id 		= $d_branch['branch_id'];
				$branch_serial 	= $d_branch['branch_serial'];
				$branch_name 	= $d_branch['branch_name'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$q_rcount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and emps.emps_mesID='1' 
							and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and br.branch_id='$branch_id'";
				$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount 	= mysqli_fetch_row($r_rcount);

				echo '
				
					<li class="list-group-item list-group-item-warning">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$branch_id.'" 
                                	id="#" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.' • '.$d_rcount[0].' Employee</p>
                                </a><div class="text-muted fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($branch_serial).'</div>
                            </div>';

                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Attlog">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="generate*+*+*'.$branch_id.'*+*+*'.$branch_name.'">
			                            	<i class="ri-printer-line text-info align-baseline me-1"></i>
			                            </a>
			                        </div>

		                    	';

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
                                        <h5 class="mt-2">" Uh oh, No Branch Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchCompanyBranch.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'generateAttlog'){

		$idPeriodCover 					= $_POST["idPeriodCover"];
		$branchID 						= $_POST["branchID"];
		$_SESSION['tkbranchID'] 		= $branchID;
		$_SESSION['tkidPeriodCover'] 	= $idPeriodCover;

	}

	include("conn_close.php");
	
 ?>