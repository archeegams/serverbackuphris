<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$daystoday 		= date('d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$bcd_createdBy 	= $_SESSION['hris_EmpID'];
	$bcd_createdAt	= date('Y/m/d H:i:s');
	$bcd_modifiedBy = $_SESSION['hris_EmpID'];
	$bcd_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'modalbenefitscontributionConfirmationEvent'){
		
		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["EmpAppID"];
		$bcd_id 		= $_POST["bcd_id"];
		$bcd_mgovID 	= $_POST["bcd_mgovID"];
		$bcd_amount 	= $_POST["bcd_amount"];
		$bcd_status 	= $_POST["bcd_status"];
		$bcd_periodDate = date('Y-m-d', strtotime($_POST["bcd_periodDate"]));
		$bcd_serial 	= 'bcd'.substr(uniqid(), 5, 8);

		if($bcd_id == 0){

			$q_bcdumbercnt = "SELECT COUNT(*) FROM benefits_contributiondoctorate WHERE bcd_EmpID='$EmpID' and bcd_mgovID='$bcd_mgovID'"; 
			$r_bcdumbercnt = mysqli_query($conhris,$q_bcdumbercnt) or die(mysql_error());
			$d_bcdumbercnt = mysqli_fetch_row($r_bcdumbercnt);

			if($d_bcdumbercnt[0] == 0){

				$q_inbcdoctorate 	= "INSERT INTO benefits_contributiondoctorate VALUES(null,'$bcd_serial','$EmpID','$bcd_periodDate',
									'$bcd_mgovID','$bcd_amount','$bcd_status','$bcd_createdBy','$bcd_createdAt','$bcd_modifiedBy',
									'$bcd_modifiedAt')";
				$r_inbcdoctorate 	= mysqli_query($conhris,$q_inbcdoctorate) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upbcdoctorate 	= "UPDATE benefits_contributiondoctorate SET bcd_periodDate='$bcd_periodDate', bcd_mgovID='$bcd_mgovID', 
								bcd_amount='$bcd_amount', bcd_status='$bcd_status', bcd_modifiedBy='$bcd_modifiedBy', 
								bcd_modifiedAt='$bcd_modifiedAt' WHERE bcd_id ='$bcd_id'";
			$r_upbcdoctorate 	= mysqli_query($conhris,$q_upbcdoctorate) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'modalbenefitscontributionConfirmationRemoveEvent'){

		$bcd_id 			= $_POST["bcd_id"];
		$q_delbcdoctorate 	= "DELETE FROM benefits_contributiondoctorate WHERE bcd_id='$bcd_id'";
		$r_delbcdoctorate 	= mysqli_query($conhris,$q_delbcdoctorate) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'listofmasterfilecontributiondoctorate'){

		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["EmpAppID"];
		$q_pbcdumber 	= "SELECT * FROM benefits_contributiondoctorate WHERE bcd_EmpID='$EmpID' order by bcd_createdAt desc";
        $r_pbcdumber   	= mysqli_query($conhris,$q_pbcdumber) or die(mysql_error());
        $d_pbcdumber  	= mysqli_num_rows($r_pbcdumber);
        if($d_pbcdumber > 0 ){
            while($d_pbcdumber = mysqli_fetch_assoc($r_pbcdumber)) {

                $bcd_id 		= $d_pbcdumber['bcd_id'];
                $bcd_serial 	= strtoupper($d_pbcdumber['bcd_serial']);
                // $bcd_compID 	= $d_pbcdumber['bcd_compID'];
                $bcd_mgovID 	= $d_pbcdumber['bcd_mgovID'];
                $bcd_amount 	= $d_pbcdumber['bcd_amount'];
                $bcd_status 	= $d_pbcdumber['bcd_status'];
                $bcd_createdBy 	= $d_pbcdumber['bcd_createdBy'];
                $bcd_periodDate = date('Y-m-d', strtotime($d_pbcdumber['bcd_periodDate']));
                $tperiodDate 	= date('d M, Y', strtotime($d_pbcdumber['bcd_periodDate']));
                $bcd_createdAt 	= date('Y-m-d h:iA', strtotime($d_pbcdumber['bcd_createdAt']));
                $imagesource 	= "../../motormate_hrms/dist/img/temp.png";

                $q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_id='$bcd_mgovID'";
				$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
				$d_mgovernment = mysqli_num_rows($r_mgovernment);
				if($d_mgovernment > 0 ){
					while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
						$mgov_particular = strtoupper($d_mgovernment['mgov_particular']);
					}
				}else{
					$mgov_particular = "UNKNOWN";
				}

				$q_bcccompany = "SELECT * FROM benefits_contributioncompany WHERE bcc_EmpID='$EmpID'";
				$r_bcccompany = mysqli_query($conhris,$q_bcccompany) or die(mysql_error());
				$d_bcccompany = mysqli_num_rows($r_bcccompany);
				if($d_bcccompany > 0 ){
					while($d_bcccompany = mysqli_fetch_assoc($r_bcccompany)) {
						$bcc_id 	= $d_bcccompany['bcc_id'];
						$bcc_compID = $d_bcccompany['bcc_compID'];
					}
				}else{
					$bcc_id 	= 0;
					$bcc_compID = 0;
				}

				$q_mcompany = "SELECT * FROM company WHERE comp_id='$bcc_compID'";
				$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
				$d_mcompany = mysqli_num_rows($r_mcompany);
				if($d_mcompany > 0 ){
					while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
						$comp_name = strtoupper($d_mcompany['comp_name']);
					}
				}else{
					$comp_name = "UNKNOWN";
				}

                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$bcd_createdBy'";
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

						$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				if($bcd_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				// <p class="mb-0 text-dark">Number : '.$bcd_amount.' '.$fgovpattern.'</p>
				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Status : '.strtoupper($bcd_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.strtoupper(date('F d, Y', strtotime($bcd_periodDate))).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-3">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">Agency: '.$mgov_particular.'</h5>
                                    <p class="mb-0 text-dark">Company : '.$comp_name.'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Contribution">
							                    <a href="#" class="text-dark"
							                    	id="contri*+*+*'.
							                    	$bcd_id.'*+*+*'.
							                    	$mgov_particular.'*+*+*'.
							                    	$bcd_amount.'*+*+*'.
							                    	$bcd_status.'*+*+*'.
							                    	$tperiodDate.'*+*+*'.
							                    	$comp_name.'*+*+*'.
							                    	$bcc_id.'*+*+*'.
									                round($daystoday).'">
							                    	'.number_format($bcd_amount,2).'
							                    </a>
							                </div>
	                                	';
                                		echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                    <a href="#" 
							                    	id="edit*+*+*'.
							                    	$bcd_id.'*+*+*'.
							                    	$mgov_particular.'*+*+*'.
							                    	$bcd_amount.'*+*+*'.
							                    	$bcd_status.'*+*+*'.
							                    	$tperiodDate.'*+*+*'.
							                    	$comp_name.'*+*+*'.
							                    	$bcc_id.'*+*+*'.
									                round($daystoday).'">
							                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

		                                	

                                    	if($configCategory === "superadministrator"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Change Company">
								                    <a href="#" 
								                    	id="company*+*+*'.
								                    	$bcd_id.'*+*+*'.
								                    	$mgov_particular.'*+*+*'.
								                    	$bcd_amount.'*+*+*'.
								                    	$bcd_status.'*+*+*'.
								                    	$tperiodDate.'*+*+*'.
								                    	$comp_name.'*+*+*'.
								                    	$bcc_id.'*+*+*'.
									                    round($daystoday).'">
								                    	<i class="ri-building-line text-success align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$bcd_id.'*+*+*'.
								                    	$mgov_particular.'*+*+*'.
								                    	$bcd_amount.'*+*+*'.
								                    	$bcd_status.'*+*+*'.
								                    	$tperiodDate.'*+*+*'.
							                    		$comp_name.'*+*+*'.
							                    		$bcc_id.'*+*+*0">
								                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}else{

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Change Company">
								                    <a href="#" 
								                    	id="company*+*+*'.
								                    	$bcd_id.'*+*+*'.
								                    	$mgov_particular.'*+*+*'.
								                    	$bcd_amount.'*+*+*'.
								                    	$bcd_status.'*+*+*'.
								                    	$tperiodDate.'*+*+*'.
								                    	$comp_name.'*+*+*'.
								                    	$bcc_id.'*+*+*'.
								                    	round($daystoday).'">
								                    	<i class="ri-building-line text-success align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';
                                    	}

                                    echo '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';

            }

        }else{

        	$q_bccompany 	= "SELECT * FROM benefits_contributioncompany as bcc, company as comp WHERE bcc.bcc_compID=comp.comp_id and 
        					bcc.bcc_EmpID='$EmpID'";
			$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
			$d_bccompany 	= mysqli_num_rows($r_bccompany);
			if($d_bccompany > 0 ){
				while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {
					$bcc_id 		= $d_bccompany['bcc_id'];
					$comp_id 		= $d_bccompany['comp_id'];
					$comp_name 		= strtoupper($d_bccompany['comp_name']);
					$bcc_serial 	= $d_bccompany['bcc_serial'];
					$bcc_createdBy 	= $d_bccompany['bcc_modifiedBy'];
					$bcc_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_bccompany['bcc_createdAt'])));
					$employeeName 	= "System Generated";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$bcc_createdBy'";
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

							$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					echo '
					
						<li class="list-group-item list-group-item-primary">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$bcc_id.'" class="text-dark p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($comp_name).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.strtoupper($bcc_serial).', '.$bcc_createdAt.'</div>
	                            </div>
	                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Change Company">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="company*+*+*'.
			                            $bcc_id.'*+*+*'.
			                            $comp_id.'*+*+*'.
			                            $comp_id.'*+*+*'.
			                            $comp_id.'*+*+*'.
			                            $comp_id.'*+*+*'.
			                            $comp_name.'*+*+*'.
			                            $bcc_id.'">
		                            	<i class="ri-building-line text-secondary align-bottom me-1"></i>
		                            </a>
		                        </div>
			                </div>
	                    </li>

					';
				}
			}else{

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any Government Doctorate Contribution.</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>
		    	';

			}

        }

	}


	if($master_key === 'modalcompanySubmit'){

		$bcc_id 	= $_POST['bcc_id'];
		$bcd_compID = $_POST['bcd_compID'];
		$q_upbcdoctorate 	= "UPDATE benefits_contributioncompany SET bcc_compID='$bcd_compID', bcc_modifiedBy='$bcd_modifiedBy', 
							bcc_modifiedAt='$bcd_modifiedAt' WHERE bcc_id ='$bcc_id'";
		$r_upbcdoctorate 	= mysqli_query($conhris,$q_upbcdoctorate) or die(mysql_error());
		echo "altered";

	}


	if($master_key === 'listofmasterfilecompany'){

		$idSearchCompany 	= $_POST['idSearchCompany'];
		$bcd_mgovID 		= $_POST['bcd_mgovID'];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') and comp_status='active' 
						order by comp_id asc"; 
				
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
						and comp_status='active' order by comp_id asc"; 

		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "262";
		}else if($counter <= 9){
			$height = $counter * 59.1;
		}else{
			$height = "532";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_company 	= "SELECT * FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') and comp_status='active' 
							order by comp_id asc";
					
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
							and comp_status='active' order by comp_id asc";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 		= $d_company['comp_id'];
					$comp_serial 	= $d_company['comp_serial'];
					$comp_name 		= $d_company['comp_name'];
					$comp_pafEmpID 	= $d_company['comp_pafEmpID'];
					$comp_status 	= $d_company['comp_status'];
					$comp_createdBy = $d_company['comp_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$comp_createdBy'";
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

							$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../../motormate_hrms/dist/img/temp.png";
							}

						}
					}


					// $q_bccompanycnt = "SELECT COUNT(*) FROM benefits_contributioncompany WHERE bcc_compID='$comp_id' and bcc_status='active'"; 
					
					$q_bccompanycnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, 
									benefits_contributioncompany as bcc, employmentworkstatus as empws WHERE bcc.bcc_compID='$comp_id' and 
									bcc.bcc_status='active' and bcc.bcc_EmpID=me.EmpID and me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,21) 
									and me.me_empwsID=empws.empws_id and empws.empws_metID NOT IN (5,7) and me.me_empdID=empd.empd_id 
									and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
									empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";
					$r_bccompanycnt = mysqli_query($conhris,$q_bccompanycnt) or die(mysql_error());
					$d_bccompanycnt = mysqli_fetch_row($r_bccompanycnt);
					$bccompanycount = $d_bccompanycnt[0];

					if($bccompanycount == 0){
						$notation 	= strtoupper($comp_serial);
						$bgcolor 	= "primary";
					}else{
						$notation 	= '<span class="badge rounded-pill bg-success">'.$bccompanycount.'</span> Personnel';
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
	                                <a href="#'.$comp_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($comp_name).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.$notation.'</div>
	                            </div>';

		                        if($bccompanycount != 0){
		                           	echo '

		                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="print*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $comp_name.'*+*+*'.
					                            $comp_status.'*+*+*'.
					                            $bccompanycount.'*+*+*'.
					                            $bcd_mgovID.'">
				                            	<i class="ri-printer-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

		                           	';
		                        }

		                    echo '
		                    </div>
	                    </li>

					';
					
				}
				
			}else{


				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchCompany.'</b> in the List.</p>
				                            </div>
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

	if($master_key === 'benefits_contributiondoctorateprint'){

		$_SESSION['printdcontricompID'] 	= strtoupper($_POST["compID"]);
		$_SESSION['printdcontricompName'] 	= strtoupper($_POST["compName"]);
		$_SESSION['printdcontrimgovID'] 	= strtoupper($_POST["bcd_mgovID"]);
		$_SESSION['printdcontrimgovName'] 	= strtoupper($_POST["bcd_mgovNm"]);
		$_SESSION['headercompID'] 			= strtoupper($_POST["compID"]);
		echo "success";

	}




	include("conn_close.php");
	
 ?>