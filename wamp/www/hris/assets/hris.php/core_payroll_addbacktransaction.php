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
	$padd_createdBy 	= $_SESSION['hris_EmpID'];
	$padd_createdAt	= date('Y/m/d H:i:s');
	$padd_modifiedBy = $_SESSION['hris_EmpID'];
	$padd_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'listofmasterfilepayrolladdback'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$idTodayYear 	= $_POST["idTodayYear"];

		$q_pyadbackcnt 	= "SELECT COUNT(*) FROM payroll_addback as padd, timekeepingperiodcover as tkc WHERE 
						DATE_FORMAT(tkc.tkc_periodPayroll,'%Y')='$idTodayYear' and padd.padd_EmpID='$EmpID' and 
						padd.padd_curpycoverID=tkc.tkc_id order by tkc.tkc_periodPayroll desc, padd.padd_createdAt desc";
		$r_pyadbackcnt 	= mysqli_query($conhris,$q_pyadbackcnt) or die(mysql_error());
		$d_pyadbackcnt 	= mysqli_fetch_row($r_pyadbackcnt);
		$pyadbackcount 	= $d_pyadbackcnt[0];

		if($pyadbackcount == 0){
			$height = "262";
		}else if($pyadbackcount <= 3){
			$height = $pyadbackcount * 95;
		}else{
			$height = "285";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-group list-group-flush">
		';

			$q_pyadback = "SELECT * FROM payroll_addback as padd, timekeepingperiodcover as tkc WHERE 
						DATE_FORMAT(tkc.tkc_periodPayroll,'%Y')='$idTodayYear' and padd.padd_EmpID='$EmpID' and 
						padd.padd_curpycoverID=tkc.tkc_id order by tkc.tkc_periodPayroll desc, padd.padd_createdAt desc"; 
	        $r_pyadback = mysqli_query($conhris,$q_pyadback) or die(mysql_error());
	        $d_pyadback = mysqli_num_rows($r_pyadback);
	        if($d_pyadback > 0 ){
	            while($d_pyadback = mysqli_fetch_assoc($r_pyadback)) {

	                $padd_id 			= $d_pyadback['padd_id'];
	                $padd_serial 		= strtoupper($d_pyadback['padd_serial']);
	                $padd_EmpID 		= $d_pyadback['padd_EmpID'];
	                $padd_category 		= $d_pyadback['padd_category'];

	                $padd_oldpycoverID 	= $d_pyadback['padd_oldpycoverID'];
	                $q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_id='$padd_oldpycoverID'";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							$tperiodcover 			= $d_tperiodcover['tkc_periodPayroll'];
							$padd_oldpycoverDate 	= strtoupper(date('M d, Y', strtotime($tperiodcover)));
				    	}
					}

	                $padd_curpycoverID 	= $d_pyadback['padd_curpycoverID'];
	                $q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_id='$padd_curpycoverID'";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							$tperiodcover 			= $d_tperiodcover['tkc_periodPayroll'];
							$padd_curpycoverDate 	= strtoupper(date('M d, Y', strtotime($tperiodcover)));
				    	}
					}

					$payrollDatetrap 	= date('Y-m-d', strtotime($padd_curpycoverDate));
	                $padd_particular 	= trim(htmlspecialchars_decode($d_pyadback['padd_particular'], ENT_QUOTES));
	                $padd_amount 		= $d_pyadback['padd_amount'];
	                $padd_status 		= $d_pyadback['padd_status'];
	                $padd_createdBy 	= $d_pyadback['padd_createdBy'];
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

	                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$padd_createdBy'";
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

					if($padd_status != "active"){
						$bgcolor = "danger";
					}else{
						$bgcolor = "success";
					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$padd_serial.' : '.
	                                    	strtoupper($padd_category).'
	                                    </div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-secondary fs-sm">Add Back Payroll Date : '.strtoupper($padd_curpycoverDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                            	<div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">Particular : '.$padd_particular.'</h5>
	                                    <p class="mb-0">Error Payroll Date : <b class="text-dark">'.$padd_oldpycoverDate.' '.$padd_status.'</b></p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3 ">';

	                                    	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Amount">
								                    <a href="#" class="text-dark"
								                    	id="print*+*+*'.
								                    	$padd_id.'*+*+*'.
								                    	$padd_category.'*+*+*'.
								                    	$padd_oldpycoverDate.'*+*+*'.
								                    	$padd_curpycoverDate.'*+*+*'.
								                    	$padd_particular.'*+*+*'.
								                    	$padd_amount.'" >
								                    	<b class="text-dark me-1">'.number_format($padd_amount,2).'</b>
								                    </a>
								                </div>
		                                	';

	                                    	if($configCategory === "superadministrator"){

			                                	if($padd_status === "cancelled"){

		                                			echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Return">
										                    <a href="#" 
										                    	id="return*+*+*'.
										                    	$padd_id.'*+*+*'.
										                    	$padd_category.'*+*+*'.
										                    	$padd_oldpycoverDate.'*+*+*'.
										                    	$padd_curpycoverDate.'*+*+*'.
										                    	$padd_particular.'*+*+*'.
										                    	$padd_amount.'" >
										                    	<i class="ri-reply-line text-primary align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

		                                		}else{

		                                			echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
										                    <a href="#" 
										                    	id="edit*+*+*'.
										                    	$padd_id.'*+*+*'.
										                    	$padd_category.'*+*+*'.
										                    	$padd_oldpycoverDate.'*+*+*'.
										                    	$padd_curpycoverDate.'*+*+*'.
										                    	$padd_particular.'*+*+*'.
										                    	$padd_amount.'" >
										                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

		                                			echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
										                    <a href="#" 
										                    	id="remove*+*+*'.
										                    	$padd_id.'*+*+*'.
										                    	$padd_category.'*+*+*'.
										                    	$padd_oldpycoverDate.'*+*+*'.
										                    	$padd_curpycoverDate.'*+*+*'.
										                    	$padd_particular.'*+*+*'.
										                    	$padd_amount.'" >
										                    	<i class="ri-delete-bin-2-line text-danger align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

		                                		}

			                                }else{

			                                	if($datenow < $payrollDatetrap){

			                                		if($padd_status === "cancelled"){

			                                			echo '
					                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Return">
											                    <a href="#" 
											                    	id="return*+*+*'.
											                    	$padd_id.'*+*+*'.
											                    	$padd_category.'*+*+*'.
											                    	$padd_oldpycoverDate.'*+*+*'.
											                    	$padd_curpycoverDate.'*+*+*'.
											                    	$padd_particular.'*+*+*'.
											                    	$padd_amount.'" >
											                    	<i class="ri-reply-line text-primary align-bottom me-1"></i>
											                    </a>
											                </div>
					                                	';

			                                		}else{

			                                			echo '
					                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
											                    <a href="#" 
											                    	id="edit*+*+*'.
											                    	$padd_id.'*+*+*'.
											                    	$padd_category.'*+*+*'.
											                    	$padd_oldpycoverDate.'*+*+*'.
											                    	$padd_curpycoverDate.'*+*+*'.
											                    	$padd_particular.'*+*+*'.
											                    	$padd_amount.'" >
											                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
											                    </a>
											                </div>
					                                	';

			                                			echo '
					                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
											                    <a href="#" 
											                    	id="remove*+*+*'.
											                    	$padd_id.'*+*+*'.
											                    	$padd_category.'*+*+*'.
											                    	$padd_oldpycoverDate.'*+*+*'.
											                    	$padd_curpycoverDate.'*+*+*'.
											                    	$padd_particular.'*+*+*'.
											                    	$padd_amount.'" >
											                    	<i class="ri-delete-bin-2-line text-danger align-bottom me-1"></i>
											                    </a>
											                </div>
					                                	';

			                                		}
			                                		
			                                	}else{

			                                		if($padd_status === "cancelled"){

			                                			echo '
					                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancelled">
											                    <a href="#" 
											                    	id="expiredcancel*+*+*'.
											                    	$padd_id.'*+*+*'.
											                    	$padd_category.'*+*+*'.
											                    	$padd_oldpycoverDate.'*+*+*'.
											                    	$padd_curpycoverDate.'*+*+*'.
											                    	$padd_particular.'*+*+*'.
											                    	$padd_amount.'" >
											                    	<i class="ri-close-line text-danger align-bottom me-1"></i>
											                    </a>
											                </div>
					                                	';

			                                		}else{

			                                			echo '
					                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Posted">
											                    <a href="#" 
											                    	id="check*+*+*'.
											                    	$padd_id.'*+*+*'.
											                    	$padd_category.'*+*+*'.
											                    	$padd_oldpycoverDate.'*+*+*'.
											                    	$padd_curpycoverDate.'*+*+*'.
											                    	$padd_particular.'*+*+*'.
											                    	$padd_amount.'" >
											                    	<i class="ri-check-line text-success align-bottom me-1"></i>
											                    </a>
											                </div>
					                                	';

			                                		}

			                                	}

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
				                                <h5 class="mt-2" id="searchresultName">" Hooray ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idTodayYear.'</b> loans or deductions</b></p>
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

	if($master_key === 'idmodalconfirmationaddbackEvent'){
		
		$padd_id 			= $_POST["padd_id"];
		$padd_compID 		= $_POST["padd_compID"];
		$padd_EmpID 		= $_POST["padd_EmpID"];
		$padd_oldpycoverID 	= $_POST["padd_oldpycoverID"];
		$padd_curpycoverID 	= $_POST["padd_curpycoverID"];
		$padd_category 		= $_POST["padd_category"];
		$padd_particular 	= htmlspecialchars($_POST["padd_particular"], ENT_QUOTES);
		$padd_amount 		= round($_POST["padd_amount"],2);
		$padd_serial 		= 'adb'.substr(uniqid(), 5, 8);
		
		if($padd_id == 0){

			$q_pyadback = "SELECT COUNT(*) FROM payroll_addback WHERE padd_EmpID='$padd_EmpID' and padd_oldpycoverID='$padd_oldpycoverID' 
						and padd_curpycoverID='$padd_curpycoverID' and padd_EmpID='$padd_EmpID' and padd_particular='$padd_particular' 
						and padd_amount='$padd_amount'"; 
			$r_pyadback = mysqli_query($conhris,$q_pyadback) or die(mysql_error());
			$d_pyadback = mysqli_fetch_row($r_pyadback);

			if($d_pyadback[0] == 0){
				$q_impyadback 	= "INSERT INTO payroll_addback VALUES(null,'$padd_serial','$padd_compID','$padd_EmpID','$padd_category',
								'$padd_oldpycoverID','$padd_curpycoverID','$padd_particular','$padd_amount','active','$padd_createdBy',
								'$padd_createdAt','$padd_modifiedBy','$padd_modifiedAt')";
				$r_impyadback 	= mysqli_query($conhris,$q_impyadback) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uppyadback 	= "UPDATE payroll_addback SET padd_oldpycoverID='$padd_oldpycoverID', padd_curpycoverID='$padd_curpycoverID', 
							padd_particular='$padd_particular', padd_amount='$padd_amount', padd_modifiedBy='$padd_modifiedBy', 
							padd_modifiedAt='$padd_modifiedAt', padd_category='$padd_category' WHERE padd_id ='$padd_id'";
			$r_uppyadback 	= mysqli_query($conhris,$q_uppyadback) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'idmodalconfirmationaddbackRemoveEvent'){

		$padd_id 		= $_POST["padd_id"];
		$q_uppyadback 	= "UPDATE payroll_addback SET padd_status='cancelled' WHERE padd_id ='$padd_id'";
		$r_uppyadback 	= mysqli_query($conhris,$q_uppyadback) or die(mysql_error());
		// $q_delpyadback 	= "DELETE FROM payroll_addback WHERE padd_id='$padd_id'";
		// $r_delpyadback 	= mysqli_query($conhris,$q_delpyadback) or die(mysql_error());
		echo "Successfully Cancelled!";

	}

	if($master_key === 'idmodalconfirmationaddbackReturnEvent'){

		$padd_id 		= $_POST["padd_id"];
		$q_uppyadback 	= "UPDATE payroll_addback SET padd_status='active' WHERE padd_id ='$padd_id'";
		$r_uppyadback 	= mysqli_query($conhris,$q_uppyadback) or die(mysql_error());
		// $q_delpyadback 	= "DELETE FROM payroll_addback WHERE padd_id='$padd_id'";
		// $r_delpyadback 	= mysqli_query($conhris,$q_delpyadback) or die(mysql_error());
		echo "Successfully Return Posting!";

	}

	if($master_key === 'dfo_startedDateplusyears'){
		$dfo_totalTerm 		= $_POST['dfo_totalTerm'];
		$dfo_startedDate 	= date('Y-m-d', strtotime("+".$dfo_totalTerm." months", strtotime($_POST["dfo_startedDate"])));
		echo date('d M, Y', strtotime("-1 day", strtotime($dfo_startedDate)));

		// echo date('d M, Y', strtotime($dfo_startedDate));

		// $twodays = date('Y-m-d', strtotime("+2 days", strtotime($lastyerenddate)));
	}

	if($master_key === 'gettotalquencina'){

		$dfo_totalTerm 		= $_POST["dfo_totalTerm"];
		$dfo_totalAmount 	= round($_POST["dfo_totalAmount"], 2);

		$dfo_totalDeductt 	= 0;
		$dfo_totalDeduct 	= 0;

		if($dfo_totalAmount === "" || $dfo_totalAmount == 0){
			$dfo_totalDeduct 	= 0;
		}else{
			$dfo_totalDeductt 	= $dfo_totalAmount / $dfo_totalTerm;
			$dfo_totalDeduct 	= $dfo_totalDeductt / 2;
		}
		echo round($dfo_totalDeduct, 2);

	}


	if($master_key === 'printForout'){

		$_SESSION['printfoID'] 		=  $_POST["padd_id"];
		$_SESSION['printEmpName'] 	=  $_POST["employeeName"];
		$_SESSION['headercompID'] 	=  $_POST["comp_id"];
		echo "success";

	}


	include("conn_close.php");
	
 ?>