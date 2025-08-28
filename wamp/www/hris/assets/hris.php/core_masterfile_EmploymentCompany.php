<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$comp_createdBy 	= $_SESSION['hris_EmpID'];
	$comp_createdAt 	= date('Y/m/d H:i:s');
	$comp_modifiedBy 	= $_SESSION['hris_EmpID'];
	$comp_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idlistofHrAdministrativeCompany'){

		$idSearchCompany 	= $_POST['idSearchCompany'];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') order by comp_status asc, comp_id asc"; 
				
		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_counter 	= "SELECT COUNT(*) FROM company WHERE comp_id in ('$selected_id') and (comp_name LIKE '%".$idSearchCompany."%') 
						order by comp_status asc, comp_id asc"; 

		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "260";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_company 	= "SELECT * FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') order by comp_status asc, comp_id asc";
					
			}else if($config_area === "affiliates"){

				$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				if($d_rcount[0] == 1){

					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $d_sbranch['conreq_compID'];
						}
					}
					$selected_id = $get_branchid;

				}else{

					$get_branchid = '';
					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);

				}

				$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and (comp_name LIKE '%".$idSearchCompany."%') 
							order by comp_status asc, comp_id asc";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 		= $d_company['comp_id'];
					$comp_serial 	= $d_company['comp_serial'];
					$comp_name 		= $d_company['comp_name'];
					$comp_pafEmpID 	= $d_company['comp_pafEmpID'];

					$comp_category 	= $d_company['comp_category'];
					$comp_linkID 	= $d_company['comp_linkID'];

					$comp_status 	= $d_company['comp_status'];
					$comp_createdBy = $d_company['comp_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					if($comp_linkID != 0){

						$q_linkcompany 	= "SELECT * FROM company WHERE comp_category IN ('admin','standalone') and comp_id='$comp_linkID' and 
									comp_status='active'";
						$r_linkcompany 	= mysqli_query($conhris,$q_linkcompany) or die(mysql_error());
						$d_linkcompany 	= mysqli_num_rows($r_linkcompany);
						if($d_linkcompany > 0 ){
							while($d_linkcompany = mysqli_fetch_assoc($r_linkcompany)) {
								$companyLink = strtoupper($d_linkcompany['comp_name']);
							}
						}else{
							$companyLink = "No Available Link Company";
						}

					}else{

						$companyLink = "No Available Link Company";

					}

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$comp_createdBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
						    $employeeName 	= ucwords(strtolower($employeeName));
						    $employeeName 	= str_replace(" - ", "-", $employeeName);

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

						}
					}

					$q_empsignatory = "SELECT * FROM masterfile_employee WHERE EmpID='$comp_pafEmpID'";
					$r_empsignatory = mysqli_query($conhris,$q_empsignatory) or die(mysql_error());
					$d_empsignatory	= mysqli_num_rows($r_empsignatory);
					if($d_empsignatory > 0 ){
						while($d_empsignatory = mysqli_fetch_assoc($r_empsignatory)) {
							$getName 		= $d_empsignatory['FName'].' '.$d_empsignatory['MName'].' '.$d_empsignatory['LName'];
							$ExecutiveName 	= ucwords(strtolower($getName));
						}
					}else{
						$ExecutiveName 	= "Error";
					}

					$q_rcount = "SELECT COUNT(*) FROM branch WHERE comp_id='$comp_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($comp_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($comp_status === "active"){

		            	$bgcolor 	= "success";

		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$comp_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$comp_id.'*+*+*'.
			                            $comp_name.'*+*+*'.
			                            $comp_status.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $ExecutiveName.'*+*+*'.
	                                	$comp_category.'*+*+*'.
	                                	$companyLink.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$comp_name.', '.strtoupper($comp_category).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.$comp_id.' * Signatory : '.$ExecutiveName.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $comp_name.'*+*+*'.
					                            $comp_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ExecutiveName.'*+*+*'.
			                                	$comp_category.'*+*+*'.
			                                	$companyLink.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $comp_name.'*+*+*'.
					                            $comp_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ExecutiveName.'*+*+*'.
			                                	$comp_category.'*+*+*'.
			                                	$companyLink.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $comp_name.'*+*+*'.
					                            $comp_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ExecutiveName.'*+*+*'.
			                                	$comp_category.'*+*+*'.
			                                	$companyLink.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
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
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchCompany.'</b> in the List.</p>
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

	if($master_key === 'idNewCompanyModalConfirmationEvent'){

		$comp_id 		= $_POST["comp_id"];
		$comp_name 		= $_POST["comp_name"];
		$comp_pafEmpID 	= $_POST["comp_pafEmpID"];
		$comp_nameTemp 	= strtoupper($_POST["comp_name"]);
		$comp_status 	= $_POST["comp_status"];

		$comp_category 	= $_POST["comp_category"];
		$comp_linkID 	= $_POST["comp_linkID"];

		$comp_serial 	= 'comp'.substr(uniqid(), 5, 8);

		if($comp_id == 0){

			$q_companyCount = "SELECT COUNT(*) FROM company WHERE Ucase(comp_name)='$comp_nameTemp'"; 
			$r_companyCount = mysqli_query($conhris,$q_companyCount) or die(mysql_error());
			$d_companyCount = mysqli_fetch_row($r_companyCount);

			if($d_companyCount[0] == 0){

				$q_company 	= "INSERT INTO company VALUES(null,'$comp_serial','$comp_name','$comp_pafEmpID','$comp_category','$comp_linkID',
							'$comp_status','$comp_createdBy','$comp_createdAt','$comp_modifiedBy','$comp_modifiedAt')";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_company  = "UPDATE company SET comp_name='$comp_name', comp_pafEmpID='$comp_pafEmpID', comp_status='$comp_status', 
						comp_category='$comp_category', comp_linkID='$comp_linkID', comp_modifiedBy='$comp_modifiedBy', 
						comp_modifiedAt='$comp_modifiedAt' WHERE comp_id='$comp_id'";
			$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());

			echo "altered";

		}
	}



	if($master_key === 'idNewCompanyModalConfirmationRemoveEvent'){

		$comp_id 	= $_POST["comp_id"];
		$q_remove 	= "DELETE FROM company WHERE comp_id='$comp_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>