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
	$elp_createdBy 	= $_SESSION['hris_EmpID'];
	$elp_createdAt	= date('Y/m/d H:i:s');
	$elp_modifiedBy = $_SESSION['hris_EmpID'];
	$elp_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	function numberToWords($num) {

	    $ones = array(
	        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
	        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
	        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
	        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
	        18 => 'Eighteen', 19 => 'Nineteen'
	    );
	    $tens = array(
	        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
	        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
	    );
	    $hundreds = array('Hundred', 'Thousand', 'Million', 'Billion', 'Trillion', 'Quadrillion');

	    $num = number_format($num, 2, ".", ",");
	    $num_arr = explode(".", $num);
	    $wholenum = $num_arr[0];
	    $decnum = $num_arr[1];
	    $whole_arr = array_reverse(explode(",", $wholenum));
	    krsort($whole_arr);
	    $rettxt = "";
	    foreach ($whole_arr as $key => $i) {

	    	$y = ltrim($i,"0");
	    	if($y != ""){

	    		if($y < 20){
		    		$rettxt .= $ones[$y];
		    	} elseif ($y < 100) {
		    	    $rettxt .= $tens[substr($y, 0, 1)];
		    	    if(substr($y, 1, 1) != 0){
		            	$rettxt .= "-" . $ones[substr($y, 1, 1)];
		            }
		        } else {
		            $rettxt .= $ones[substr($y, 0, 1)] . " " . $hundreds[0] . " ";
		            $z = ltrim(substr($y, 1),"0");
		            if($z < 20){
		    			$rettxt .= $ones[$z];
			    	} elseif ($z < 100) {
			    	    $rettxt .= $tens[substr($z, 0, 1)];
			    	    if(substr($z, 1, 1) != 0){
			            	$rettxt .= "-" . $ones[substr($z, 1, 1)];
			            }
			        }
		        }

	    	}
		    	
	        if ($key > 0) {
	            $rettxt .= " " . $hundreds[$key] . " ";
	        }
	    }
	    $rettxt .= " Pesos";
	    $decnum = ltrim($decnum,"0");
	    if ($decnum > 0) {
	        $rettxt .= " and ";
	        if ($decnum < 20) {
	            $rettxt .= $ones[$decnum];
	        } elseif ($decnum < 100) {
	            $rettxt .= $tens[substr($decnum, 0, 1)];
	            $rettxt .= "-" . $ones[substr($decnum, 1, 1)];
	        }
	        $rettxt .= " Centavos";
	    }
	    return $rettxt;

	}

	if($master_key === 'idEmployeelastpPaylist'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$q_emplastpaycnt 	= "SELECT COUNT(*) FROM employmentlastpay WHERE elp_EmpID='$EmpID' order by elp_createdAt desc"; 
		$r_emplastpaycnt 	= mysqli_query($conhris,$q_emplastpaycnt) or die(mysql_error());
		$d_emplastpaycnt 	= mysqli_fetch_row($r_emplastpaycnt);
		$emplastpaycount 	= $d_emplastpaycnt[0];

		if($emplastpaycount == 0){
			$height = "225";
		}else if($emplastpaycount <= 3){
			$height = $emplastpaycount * 95;
		}else{
			$height = "285";
		}


		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-group list-group-flush">
		';

			$q_emplastpay 	= "SELECT * FROM employmentlastpay WHERE elp_EmpID='$EmpID' order by elp_createdAt desc";
	        $r_emplastpay   = mysqli_query($conhris,$q_emplastpay) or die(mysql_error());
	        $d_emplastpay  	= mysqli_num_rows($r_emplastpay);
	        if($d_emplastpay > 0 ){
	            while($d_emplastpay = mysqli_fetch_assoc($r_emplastpay)) {

	                $elp_id 			= $d_emplastpay['elp_id'];
	                $elp_serial 		= strtoupper($d_emplastpay['elp_serial']);
	                $elp_EmpID 			= $d_emplastpay['elp_EmpID'];
	                $elp_periodDateExt 	= date('F d, Y', strtotime($d_emplastpay['elp_periodDate']));
	                $elp_periodDate 	= date('d M, Y', strtotime($d_emplastpay['elp_periodDate']));

	                $elp_periodExitDate = date('Y-m-d', strtotime($d_emplastpay['elp_periodDate']));

	                $q_empDesignation 	= "SELECT * from employmentdesignation WHERE empd_appID='$EmpAppID' and 
										empd_effectiveDate<='$elp_periodExitDate' order by empd_effectiveDate desc limit 0,1";
					$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
					$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
					if($d_empDesignation > 0 ){
						while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {
							$empd_mposID 	= $d_empDesignation['empd_mposID'];
							$empd_branchID 	= $d_empDesignation['empd_branchID'];
						}
					}else{
						$empd_mposID 	= 0;
						$empd_branchID 	= 0;
					}

					$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
					$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
					$d_position = mysqli_num_rows($r_position);
					if($d_position > 0 ){
						while($d_position = mysqli_fetch_assoc($r_position)) {
							$empPosition = strtoupper($d_position['mpos_particular']);
						}
					}else{
						$empPosition = "UNKNOWN";
					}

					$q_compBranch 	= "SELECT * from company as comp, branch as br WHERE comp.comp_id=br.comp_id and br.branch_id='$empd_branchID'";
					$r_compBranch 	= mysqli_query($conhris,$q_compBranch) or die(mysql_error());
					$d_compBranch 	= mysqli_num_rows($r_compBranch);
					if($d_compBranch > 0 ){
						while($d_compBranch = mysqli_fetch_assoc($r_compBranch)) {
							$comp_id 		= $d_compBranch['comp_id'];
							$comp_name 		= strtoupper($d_compBranch['comp_name']);
							// $branch_name 	= strtoupper($d_compBranch['branch_name']);
						}
					}else{
						$comp_id 		= 0;
						$comp_name 		= "UNKNOWN";
						// $branch_name 	= "UNKNOWN";
					}

	                $elp_totalAmount 	= $d_emplastpay['elp_totalAmount'];
	                $elp_totalAmountWrd = numberToWords($elp_totalAmount);
	                $elp_totalDeduction = $d_emplastpay['elp_totalDeduction'];
	                $elp_createdBy 		= $d_emplastpay['elp_createdBy'];
	                if($elp_totalDeduction == 0){
	                	$elp_totalDeductionWrd 	= "";
	                }else{
	                	$elp_totalDeductionWrd 	= numberToWords($elp_totalDeduction);
	                }
	                $elp_EmpIDFirst 	= $d_emplastpay['elp_EmpIDFirst'];
	                $elp_EmpIDSecond 	= $d_emplastpay['elp_EmpIDSecond'];
	                $elp_sssNumber 		= strtoupper($d_emplastpay['elp_sssNumber']);
	                $elp_modifiedBy 	= date('Y-m-d', strtotime($d_emplastpay['elp_modifiedBy']));
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

					$q_memployeeFirst = "SELECT * FROM masterfile_employee WHERE EmpID='$elp_EmpIDFirst'";
					$r_memployeeFirst = mysqli_query($conhris,$q_memployeeFirst) or die(mysql_error());
					$d_memployeeFirst	= mysqli_num_rows($r_memployeeFirst);
					if($d_memployeeFirst > 0 ){
						while($d_memployeeFirst = mysqli_fetch_assoc($r_memployeeFirst)) {
							if($d_memployeeFirst['MName'] === ""){
								$memployeeNameFirst = $d_memployeeFirst['FName'].' '.$d_memployeeFirst['LName'];
							}else{
								$memployeeNameFirst = $d_memployeeFirst['FName'].' '.substr($d_memployeeFirst['MName'],0,1).'. '.$d_memployeeFirst['LName'];
							}
						}
					}else{
						$memployeeNameFirst = "Unknown";
					}

					$q_memployeeSecond = "SELECT * FROM masterfile_employee WHERE EmpID='$elp_EmpIDSecond'";
					$r_memployeeSecond = mysqli_query($conhris,$q_memployeeSecond) or die(mysql_error());
					$d_memployeeSecond	= mysqli_num_rows($r_memployeeSecond);
					if($d_memployeeSecond > 0 ){
						while($d_memployeeSecond = mysqli_fetch_assoc($r_memployeeSecond)) {
							if($d_memployeeSecond['MName'] === ""){
								$memployeeNameSecond = $d_memployeeSecond['FName'].' '.$d_memployeeSecond['LName'];
							}else{
								$memployeeNameSecond = $d_memployeeSecond['FName'].' '.substr($d_memployeeSecond['MName'],0,1).'. '.$d_memployeeSecond['LName'];
							}
						}
					}else{
						$memployeeNameSecond = "Unknown";
					}

	                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$elp_createdBy'";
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



					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$elp_serial.' : SSS#'.$elp_sssNumber.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-secondary fs-sm">'.strtoupper($elp_periodDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                            	<div class="chat-user-img flex-shrink-0 me-3">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">Last Pay Amount: '.number_format($elp_totalAmount,2).', Deduction: '.number_format($elp_totalDeduction,2).'</h5>
	                                    <p class="mb-0">Witness : '.$memployeeNameFirst.' & '.$memployeeNameSecond.'</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">';

	                                    	if($elp_modifiedBy === $datenow){

	                                    		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$elp_id.'*+*+*'.
									                    	$elp_periodDate.'*+*+*'.
									                    	$elp_totalAmount.'*+*+*'.
									                    	$elp_totalDeduction.'*+*+*'.
									                    	$elp_EmpIDFirst.'*+*+*'.
									                    	$memployeeNameFirst.'*+*+*'.
									                    	$elp_EmpIDSecond.'*+*+*'.
									                    	$memployeeNameSecond.'*+*+*'.
									                    	$elp_sssNumber.'*+*+*'.
									                    	$elp_EmpID.'*+*+*'.
									                    	$elp_totalAmountWrd.'*+*+*'.
									                    	$elp_totalDeductionWrd.'*+*+*'.
									                    	$elp_periodDateExt.'*+*+*'.
									                    	$comp_name.'">
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

	                                    	}

		                                	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Waiver & Quitclaim">
								                    <a href="#" 
								                    	id="printwaiver*+*+*'.
								                    	$elp_id.'*+*+*'.
								                    	$elp_periodDate.'*+*+*'.
								                    	$elp_totalAmount.'*+*+*'.
								                    	$elp_totalDeduction.'*+*+*'.
								                    	$elp_EmpIDFirst.'*+*+*'.
								                    	$memployeeNameFirst.'*+*+*'.
								                    	$elp_EmpIDSecond.'*+*+*'.
								                    	$memployeeNameSecond.'*+*+*'.
								                    	$elp_sssNumber.'*+*+*'.
								                    	$elp_EmpID.'*+*+*'.
								                    	$elp_totalAmountWrd.'*+*+*'.
								                    	$elp_totalDeductionWrd.'*+*+*'.
									                    $elp_periodDateExt.'*+*+*'.
									                    $comp_name.'">
								                    	<i class="ri-printer-line text-success align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

		                                	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Authority & Consent">
								                    <a href="#" 
								                    	id="printauthority*+*+*'.
								                    	$elp_id.'*+*+*'.
								                    	$elp_periodDate.'*+*+*'.
								                    	$elp_totalAmount.'*+*+*'.
								                    	$elp_totalDeduction.'*+*+*'.
								                    	$elp_EmpIDFirst.'*+*+*'.
								                    	$memployeeNameFirst.'*+*+*'.
								                    	$elp_EmpIDSecond.'*+*+*'.
								                    	$memployeeNameSecond.'*+*+*'.
								                    	$elp_sssNumber.'*+*+*'.
								                    	$elp_EmpID.'*+*+*'.
								                    	$elp_totalAmountWrd.'*+*+*'.
								                    	$elp_totalDeductionWrd.'*+*+*'.
									                    $elp_periodDateExt.'*+*+*'.
									                    $comp_name.'">
								                    	<i class="ri-printer-line text-primary align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

		                                	if($configCategory === "superadministrator"){

		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$elp_id.'*+*+*'.
									                    	$elp_periodDate.'*+*+*'.
									                    	$elp_totalAmount.'*+*+*'.
									                    	$elp_totalDeduction.'*+*+*'.
									                    	$elp_EmpIDFirst.'*+*+*'.
									                    	$memployeeNameFirst.'*+*+*'.
									                    	$elp_EmpIDSecond.'*+*+*'.
									                    	$memployeeNameSecond.'*+*+*'.
									                    	$elp_sssNumber.'*+*+*'.
									                    	$elp_EmpID.'*+*+*'.
									                    	$elp_totalAmountWrd.'*+*+*'.
									                    	$elp_totalDeductionWrd.'*+*+*'.
									                    	$elp_periodDateExt.'*+*+*'.
									                    	$comp_name.'">
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

	                                    		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
									                    <a href="#" 
									                    	id="remove*+*+*'.
									                    	$elp_id.'*+*+*'.
									                    	$elp_periodDate.'*+*+*'.
									                    	$elp_totalAmount.'*+*+*'.
									                    	$elp_totalDeduction.'*+*+*'.
									                    	$elp_EmpIDFirst.'*+*+*'.
									                    	$memployeeNameFirst.'*+*+*'.
									                    	$elp_EmpIDSecond.'*+*+*'.
									                    	$memployeeNameSecond.'*+*+*'.
									                    	$elp_sssNumber.'*+*+*'.
									                    	$elp_EmpID.'*+*+*'.
									                    	$elp_totalAmountWrd.'*+*+*'.
									                    	$elp_totalDeductionWrd.'*+*+*'.
									                    	$elp_periodDateExt.'*+*+*'.
									                    	$comp_name.'">
									                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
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
	                                    <p class="text-muted mb-0">We did not find any Waiver and Quitclaim in the List.</p>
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

	if($master_key === 'idEmployeelastpPayModalConfirmationEvent'){
		
		$elp_id 			= $_POST["elp_id"];
		$elp_EmpID 			= $_POST["elp_EmpID"];
		$elp_periodDate 	= date("Y-m-d", strtotime($_POST["elp_periodDate"]));
		$elp_totalAmount 	= $_POST["elp_totalAmount"];
		$elp_totalDeduction = $_POST["elp_totalDeduction"];
		$elp_EmpIDFirst 	= $_POST["elp_EmpIDFirst"];
		$elp_EmpIDSecond 	= $_POST["elp_EmpIDSecond"];
		$elp_sssNumber 		= $_POST["elp_sssNumber"];
		
		if($elp_id == 0){

			$q_emplastpaycnt = "SELECT COUNT(*) FROM employmentlastpay WHERE elp_periodDate='$elp_periodDate' and elp_EmpID='$elp_EmpID'"; 
			$r_emplastpaycnt = mysqli_query($conhris,$q_emplastpaycnt) or die(mysql_error());
			$d_emplastpaycnt = mysqli_fetch_row($r_emplastpaycnt);

			if($d_emplastpaycnt[0] == 0){
				$elp_serial 	= 'lp'.substr(uniqid(), 5, 8);
				$q_inemplastpay = "INSERT INTO employmentlastpay VALUES(null,'$elp_serial','$elp_EmpID','$elp_periodDate',
								'$elp_totalAmount','$elp_totalDeduction','$elp_EmpIDFirst','$elp_EmpIDSecond','$elp_sssNumber',
								'$elp_createdBy','$elp_createdAt','$elp_modifiedBy','$elp_modifiedAt')";
				$r_inemplastpay = mysqli_query($conhris,$q_inemplastpay) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upemplastpay = "UPDATE employmentlastpay SET elp_periodDate='$elp_periodDate', elp_totalAmount='$elp_totalAmount', 
							elp_totalDeduction='$elp_totalDeduction', elp_EmpIDFirst='$elp_EmpIDFirst', elp_EmpIDSecond='$elp_EmpIDSecond', 
							elp_modifiedBy='$elp_modifiedBy', elp_modifiedAt='$elp_modifiedAt' WHERE elp_id ='$elp_id'";
			$r_upemplastpay = mysqli_query($conhris,$q_upemplastpay) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'idEmployeelastpPayModalRemoveEvent'){

		$elp_id 		= $_POST["elp_id"];
		$q_delemplastpay = "DELETE FROM employmentlastpay WHERE elp_id='$elp_id'";
		$r_delemplastpay = mysqli_query($conhris,$q_delemplastpay) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'idEmployeelastpPaylistprint'){

		$_SESSION['lpelp_id'] 				=  $_POST["elp_id"];
		$_SESSION['lpelp_periodDate'] 		=  strtoupper(date('d M, Y', strtotime($_POST["elp_periodDate"])));
		$_SESSION['lpelp_totalAmount'] 		=  $_POST["elp_totalAmount"];
		$_SESSION['lpelp_totalDeduction'] 	=  $_POST["elp_totalDeduction"];
		$_SESSION['lpelp_EmpIDFirst'] 		=  $_POST["elp_EmpIDFirst"];
		$_SESSION['lpmemployeeNameFirst'] 	=  $_POST["memployeeNameFirst"];
		$_SESSION['lpelp_EmpIDSecond'] 		=  $_POST["elp_EmpIDSecond"];
		$_SESSION['lpmemployeeNameSecond'] 	=  $_POST["memployeeNameSecond"];
		$_SESSION['lpelp_sssNumber'] 		=  $_POST["elp_sssNumber"];
		$_SESSION['lpelp_EmpID'] 			=  $_POST["elp_EmpID"];
		$_SESSION['lpcompName'] 			=  $_POST["exitcompanyName"];
		$_SESSION['lpidEmpFullName'] 		=  $_POST["idEmpFullName"];
		$_SESSION['lpelp_totalAmountWrd'] 	=  $_POST["elp_totalAmountWrd"];
		$_SESSION['lpelp_totalDeductionWrd'] 	=  $_POST["elp_totalDeductionWrd"];
		$_SESSION['lpelp_periodDateExt'] 	=  strtoupper($_POST["elp_periodDateExt"]);
		$_SESSION['lpcurrentAddress'] 		=  strtoupper($_POST["currentAddress"]);
		
		echo "Successfully Printable!";

	}

	include("conn_close.php");
	
 ?>