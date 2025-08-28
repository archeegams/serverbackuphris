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
	$epos_createdBy 	= $_SESSION['hris_EmpID'];
	$epos_createdAt 	= date('Y/m/d H:i:s');
	$epos_modifiedBy 	= $_SESSION['hris_EmpID'];
	$epos_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfiledesignation'){

		$comp_id 			= $_POST['comp_id'];
		$searchdesignation 	= $_POST['searchdesignation'];

		$q_emppositioncnt 	= "SELECT COUNT(*) FROM employmentposition as epos, masterfile_position as mpos WHERE mpos.mpos_id=epos.epos_mposID 
							and epos.epos_compID='$comp_id' and (mpos.mpos_particular LIKE '%".$searchdesignation."%') 
							order by epos.epos_status asc, mpos.mpos_particular asc limit 0,50";
		$r_emppositioncnt 	= mysqli_query($conhris,$q_emppositioncnt) or die(mysql_error());
		$d_emppositioncnt 	= mysqli_fetch_row($r_emppositioncnt);
		$emppositioncount 	= $d_emppositioncnt[0];

		if($emppositioncount == 0){
			$height = "225";
		}else if($emppositioncount <= 10){
			$height = $emppositioncount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_empposition 	= "SELECT * FROM employmentposition as epos, masterfile_position as mpos WHERE mpos.mpos_id=epos.epos_mposID 
							and epos.epos_compID='$comp_id' and (mpos.mpos_particular LIKE '%".$searchdesignation."%') 
							order by epos.epos_status asc, mpos.mpos_particular asc limit 0,50";
			$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
			$d_empposition	= mysqli_num_rows($r_empposition);
			if($d_empposition > 0 ){
				while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
					$epos_id 			= $d_empposition['epos_id'];
					$mpos_id 			= $d_empposition['mpos_id'];
					$epos_mdepID 		= $d_empposition['epos_mdepID'];
					$epos_serial 		= $d_empposition['epos_serial'];
					$mpos_particular 	= strtoupper(trim($d_empposition['mpos_particular']));
					$epos_status 		= $d_empposition['epos_status'];
					$epos_profID 		= $d_empposition['epos_profID'];
					$epos_mpostID 		= $d_empposition['epos_mpostID'];
					$epos_confCategory 	= $d_empposition['epos_confCategory'];
					$epos_createdBy 	= $d_empposition['epos_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../../motormate_hrms/dist/img/temp.png";

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$epos_createdBy'";
					$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
					$d_memployee = mysqli_num_rows($r_memployee);
					if($d_memployee > 0 ){
						while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

							if($d_memployee['MName'] === ""){
								$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
							}else{
								$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= ucwords(strtolower($memployeeName));
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							if($d_memployee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_id='$epos_mdepID'";
					$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
					$d_mdepartment = mysqli_num_rows($r_mdepartment);
					if($d_mdepartment > 0 ){
						while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
							$mdep_particular = strtoupper($d_mdepartment['mdep_particular']);
						}
					}else{
						$mdep_particular = "UNKNOWN";
					}

					$q_mprofiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$epos_profID'";
					$r_mprofiling = mysqli_query($conhris,$q_mprofiling) or die(mysql_error());
					$d_mprofiling = mysqli_num_rows($r_mprofiling);
					if($d_mprofiling > 0 ){
						while($d_mprofiling = mysqli_fetch_assoc($r_mprofiling)) {
							$epos_profName = strtoupper($d_mprofiling['prof_particular']);
						}
					}else{
						$epos_profName = "UNKNOWN";
					}

					$q_mpositionType = "SELECT * FROM masterfile_positiontype WHERE mpost_id='$epos_mpostID'";
					$r_mpositionType = mysqli_query($conhris,$q_mpositionType) or die(mysql_error());
					$d_mpositionType = mysqli_num_rows($r_mpositionType);
					if($d_mpositionType > 0 ){
						while($d_mpositionType = mysqli_fetch_assoc($r_mpositionType)) {
							$mpost_particular = strtoupper($d_mpositionType['mpost_particular']);
						}
					}else{
						$mpost_particular 	= "UNKNOWN";
					}

					$q_empdesignationcnt 	= "SELECT COUNT(*) FROM employmentdesignation as empd, branch as br, company as com WHERE 
											empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and 
											empd.empd_mposID='$mpos_id'"; 
					$r_empdesignationcnt 	= mysqli_query($conhris,$q_empdesignationcnt) or die(mysql_error());
					$d_empdesignationcnt 	= mysqli_fetch_row($r_empdesignationcnt);

					$q_empposemployeecnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
											employmentstatus as emps, branch as br, company as com WHERE me.me_empdID=empd.empd_id and 
											me.me_empsID=emps.emps_id and emps.emps_mesID='1' and empd.empd_branchID=br.branch_id and 
											empd.empd_mposID='$mpos_id' and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
					$r_empposemployeecnt 	= mysqli_query($conhris,$q_empposemployeecnt) or die(mysql_error());
					$d_empposemployeecnt 	= mysqli_fetch_row($r_empposemployeecnt);

		            if($epos_status === "inactive" || $d_empposemployeecnt[0] == 0){
		            	$bgcolor 	= "danger";
		            }else if($epos_status === "active"){
		            	$bgcolor 	= "success";
		            }

		            if($d_empposemployeecnt[0] != 0){

		            	echo '
						
							<li class="list-group-item list-group-item-'.$bgcolor.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$epos_id.'" class="p-0">
		                                	<p class="fw-medium text-truncate mb-0">'.
		                                		$mpos_particular.' • '.strtoupper($epos_profName).'
		                                	</p>
		                                </a>
		                                <div class="text-info fs-xs text-truncate">'.
		                                	$mdep_particular.', '.$mpost_particular.' • '.strtoupper($epos_confCategory).'
		                                </div>
		                            </div>';

		                            if($d_empposemployeecnt[0] == 0){
		                            	echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="tally*+*+*'.
						                            $epos_id.'*+*+*'.
						                            strtoupper($mpos_particular).'*+*+*'.
						                            $d_empdesignationcnt[0].'*+*+*'.
						                            $epos_status.'">
					                            </a>
					                        </div>

				                    	';
		                            }else{
		                            	echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Tally">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="tally*+*+*'.
						                            $epos_id.'*+*+*'.
						                            strtoupper($mpos_particular).'*+*+*'.
						                            $d_empdesignationcnt[0].'*+*+*'.
						                            $epos_status.'">
					                            	<span class="badge rounded-pill bg-success text-white status">'.$d_empposemployeecnt[0].'</span>
					                            </a>
					                        </div>

				                    	';
		                            }
		                            	

		                            if($configCategory === "superadministrator"){

			                        	echo '

			                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
					                            <a href="#" class="d-block text-body p-1 px-2" 
					                            	id="edit*+*+*'.
						                            $epos_id.'*+*+*'.
						                            strtoupper($mpos_particular).'*+*+*'.
						                            $d_empdesignationcnt[0].'*+*+*'.
						                            $epos_status.'">
					                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
					                            </a>
					                        </div>
					                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.
						                            $epos_id.'*+*+*'.
						                            strtoupper($mpos_particular).'*+*+*'.
						                            $d_empdesignationcnt[0].'*+*+*'.
						                            $epos_status.'">
					                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
					                            </a>
					                        </div>

			                        	';

			                        }else{

			                        	echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.
						                            $epos_id.'*+*+*'.
						                            strtoupper($mpos_particular).'*+*+*'.
						                            $d_empdesignationcnt[0].'*+*+*'.
						                            $epos_status.'">
					                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
					                            </a>
					                        </div>

				                    	';

			                        }

		                        echo'</div>
		                    </li>

						';

		            }
					
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
								<div class="text-center py-5">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchdesignation.'</b> department in the List.</p>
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

	if($master_key === 'modallistofmasterfiledesignationConfirmationEvent'){

		$epos_id 			= $_POST['epos_id'];
		$comp_id 			= $_POST['comp_id'];
		$epos_mposID 		= $_POST['epos_mposID'];
		$epos_profID 		= $_POST['profilingID'];
		$epos_mpostID 		= $_POST['postypeID'];
		$departmentID 		= $_POST['departmentID'];
		$epos_status 		= $_POST['epos_status'];
		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$epos_confCategory 	= $_POST['epos_confCategory'];
		$epos_serial 		= 'epos'.substr(uniqid(), 5, 8);

		if($epos_id == 0){

			$q_posCount = "SELECT count(*) FROM employmentposition WHERE epos_compID='$comp_id' 
						and epos_mposID='$epos_mposID'";
			$r_posCount = mysqli_query($conhris,$q_posCount) or die(mysql_error());
			$d_posCount = mysqli_fetch_row($r_posCount);

			if($d_posCount[0] == 0){

				$q_inmposition 	= "INSERT INTO employmentposition VALUES(null,'$epos_serial','$comp_id','$departmentID','$epos_mposID',
								'$epos_profID','$epos_mpostID','$epos_headmposID','$epos_deputymposID','$epos_confCategory','$epos_status',
								'$epos_createdBy','$epos_createdAt','$epos_modifiedBy','$epos_modifiedAt')";
				$r_inmposition 	= mysqli_query($conhris,$q_inmposition) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";
				
			}

		}else{

			$q_upmposition  = "UPDATE employmentposition SET epos_profID='$epos_profID', epos_mpostID='$epos_mpostID', 
							epos_mdepID='$departmentID', epos_headmposID='$epos_headmposID', epos_deputymposID='$epos_deputymposID', 
							epos_confCategory='$epos_confCategory', epos_status='$epos_status', epos_modifiedBy='$epos_modifiedBy', 
							epos_modifiedAt='$epos_modifiedAt' WHERE epos_id='$epos_id'";
			$r_upmposition 	= mysqli_query($conhris,$q_upmposition) or die(mysql_error());
			echo "altered";

		}

		
	}

	if($master_key === 'showlistofmasterfiledesignationEdit'){

		$epos_id 		= $_POST['epos_id'];
		$q_mposition 	= "SELECT * FROM employmentposition WHERE epos_id='$epos_id'";
		$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
		$d_mposition	= mysqli_num_rows($r_mposition);
		if($d_mposition > 0 ){
			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {

				$epos_id 			= $d_mposition['epos_id'];
				$comp_id 			= $d_mposition['epos_compID'];
				$epos_mdepID 		= $d_mposition['epos_mdepID'];
				$epos_mposID 		= $d_mposition['epos_mposID'];
				$epos_profID 		= $d_mposition['epos_profID'];
				$epos_mpostID 		= $d_mposition['epos_mpostID'];
				$epos_headmposID 	= $d_mposition['epos_headmposID'];
				$epos_deputymposID 	= $d_mposition['epos_deputymposID'];
				$epos_status 		= $d_mposition['epos_status'];
				$epos_confCategory 	= $d_mposition['epos_confCategory'];

				$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_id='$epos_mdepID'";
				$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
				$d_mdepartment = mysqli_num_rows($r_mdepartment);
				if($d_mdepartment > 0 ){
					while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
						$mdep_particular = strtoupper($d_mdepartment['mdep_particular']);
					}
				}else{
					$mdep_particular = "UNKNOWN";
				}

				$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_mposID'";
				$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition = mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
						$epos_mposName = strtoupper($d_mposition['mpos_particular']);
					}
				}else{
					$epos_mposName = "UNKNOWN";
				}

				$q_mprofiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$epos_profID'";
				$r_mprofiling = mysqli_query($conhris,$q_mprofiling) or die(mysql_error());
				$d_mprofiling = mysqli_num_rows($r_mprofiling);
				if($d_mprofiling > 0 ){
					while($d_mprofiling = mysqli_fetch_assoc($r_mprofiling)) {
						$epos_profName = strtoupper($d_mprofiling['prof_particular']);
					}
				}else{
					$epos_profName = "UNKNOWN";
				}

				$q_mpositionType = "SELECT * FROM masterfile_positiontype WHERE mpost_id='$epos_mpostID'";
				$r_mpositionType = mysqli_query($conhris,$q_mpositionType) or die(mysql_error());
				$d_mpositionType = mysqli_num_rows($r_mpositionType);
				if($d_mpositionType > 0 ){
					while($d_mpositionType = mysqli_fetch_assoc($r_mpositionType)) {
						$mpost_particular = strtoupper($d_mpositionType['mpost_particular']);
					}
				}else{
					$mpost_particular 	= "UNKNOWN";
				}

				$q_company 	= "SELECT * from company WHERE comp_id='$comp_id'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$comp_name = strtoupper($d_company['comp_name']);
					}
				}else{
					$comp_name = "Select Your Company";
				}

				$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
				$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition = mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
						$epos_headmposName = $d_mposition['mpos_particular'];
					}
				}else{
					$epos_headmposName = "";
				}

				$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
				$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition = mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
						$epos_deputymposName = $d_mposition['mpos_particular'];
					}
				}else{
					$epos_deputymposName = "";
				}

				$q_empposemployeecnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
										employmentstatus as emps, branch as br, company as com WHERE me.me_empdID=empd.empd_id and 
										me.me_empsID=emps.emps_id and emps.emps_mesID='1' and empd.empd_branchID=br.branch_id and 
										empd.empd_mposID='$epos_mposID' and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
				$r_empposemployeecnt 	= mysqli_query($conhris,$q_empposemployeecnt) or die(mysql_error());
				$d_empposemployeecnt 	= mysqli_fetch_row($r_empposemployeecnt);

				if($d_empposemployeecnt[0] == 0){
					$epos_status = "inactive";
				}

				echo $epos_id.'*+*+*'.
					$epos_mposID.'*+*+*'.
					strtoupper($epos_mposName).'*+*+*'.
					$comp_name.'*+*+*'.
					$epos_profName.'*+*+*'.
					$epos_status.'*+*+*'.
					$epos_headmposID.'*+*+*'.
					strtoupper($epos_headmposName).'*+*+*'.
					$epos_deputymposID.'*+*+*'.
					strtoupper($epos_deputymposName).'*+*+*'.
					$mpost_particular.'*+*+*'.
					$epos_confCategory.'*+*+*'.
					$mdep_particular;
			}
		}

	}

	if($master_key === 'modallistofmasterfiledesignationConfirmationRemoveEvent'){

		$epos_id 	= $_POST["epos_id"];
		$q_remove 	= "DELETE FROM employmentposition WHERE epos_id='$epos_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>