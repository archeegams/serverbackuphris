<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y-m-d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$bmh_createdBy 	= $_SESSION['hris_EmpID'];
	$bmh_createdAt 	= date('Y-m-d H:i:s');
	$bmh_modifiedBy = $_SESSION['hris_EmpID'];
	$bmh_modifiedAt	= date('Y-m-d H:i:s');
	$bmh_compID 	= $_SESSION['company_id'];
	$bmh_branchID 	= $_SESSION['branch_id'];
	$bmh_depID 		= $_SESSION['hris_departmentID'];
	$bmh_position 	= $_SESSION['hris_position'];

	if($master_key === 'listofrequestformforapproval'){

		date_default_timezone_set("Asia/Manila");
		$grandTotalRF 	= 0;
		$searchRequestFormNumber = $_POST['searchRequestFormNumber'];

		if($configCategory === "branchhead"){

			$q_counter 	= "SELECT COUNT(*) FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
						(brfh_id LIKE '%".$searchRequestFormNumber."%') order by brfh_id asc";
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}else if($configCategory === "departmenthead" || $configCategory === "superadministrator" || $configCategory === "internalaudithead" 
			|| $configCategory === "internalaccountinghead" || $configCategory === "hrmanager" || $configCategory === "hrmanagerpmo"){

			$q_counter 	= "SELECT COUNT(*) FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
						brfh_depID='$bmh_depID' and (brfh_id LIKE '%".$searchRequestFormNumber."%') order by brfh_id asc";
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}else if($configCategory === "internalaccounting" || $configCategory === "internalaudit" || $configCategory === "budgetandassethead"){

			$q_counter 	= "SELECT COUNT(*) FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and 
						(brfh_id LIKE '%".$searchRequestFormNumber."%') order by brfh_id asc";
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}else{

			$q_counter 	= "SELECT COUNT(*) FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
						brfh_depID='$bmh_depID' and  brfh_modifiedBy='$bmh_modifiedBy' and (brfh_id LIKE '%".$searchRequestFormNumber."%') 
						order by brfh_id asc";
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}
			

		if($counter == 0){
			$height = "260";
		}else if($counter <= 4){
			$height = $counter * 125;
		}else{
			$height = "560";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
		';


			if($configCategory === "branchhead"){

				$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
							(brfh_id LIKE '%".$searchRequestFormNumber."%') order by brfh_id asc";

			}else if($configCategory === "departmenthead" || $configCategory === "superadministrator" || $configCategory === "internalaudithead" 
				|| $configCategory === "internalaccountinghead" || $configCategory === "hrmanager" || $configCategory === "hrmanagerpmo"){

				$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
							brfh_depID='$bmh_depID' and (brfh_id LIKE '%".$searchRequestFormNumber."%') order by brfh_id asc";

			}else if($configCategory === "internalaccounting" || $configCategory === "internalaudit" || $configCategory === "budgetandassethead"){

				$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and (brfh_id LIKE '%".$searchRequestFormNumber."%') 
							order by brfh_id asc";

			}else{

				$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_compID='$bmh_compID' and brfh_branchID='$bmh_branchID' and 
							brfh_depID='$bmh_depID' and  brfh_modifiedBy='$bmh_modifiedBy' and (brfh_id LIKE '%".$searchRequestFormNumber."%') 
							order by brfh_id asc";
			}

			// $q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfn_brfhID' order by brfh_modifiedAt asc";
			$r_rfheader = mysqli_query($confinance,$q_rfheader) or die(mysql_error());
			$d_rfheader = mysqli_num_rows($r_rfheader);
			if($d_rfheader > 0 ){
				while($d_rfheader = mysqli_fetch_assoc($r_rfheader)) {

					$counter 		= $counter + 1;
					$brfh_id 		= $d_rfheader['brfh_id'];
					$requestFID 	= str_pad($brfh_id, 8, '0', STR_PAD_LEFT);
					$brfh_serial 	= $d_rfheader['brfh_serial'];
					$brfh_bmaID 	= $d_rfheader['brfh_bmaID'];
					$brfh_purpose 	= htmlspecialchars_decode($d_rfheader['brfh_purpose'], ENT_QUOTES);
					$brfh_mbyID 	= $d_rfheader['brfh_mbyID'];
					$brfh_supplier 	= htmlspecialchars_decode($d_rfheader['brfh_supplier'], ENT_QUOTES);
					$brfh_supplieraddress 	= htmlspecialchars_decode($d_rfheader['brfh_supplieraddress'], ENT_QUOTES);
					$brfh_status 	= $d_rfheader['brfh_status'];
					$brfhmodifiedBy = $d_rfheader['brfh_modifiedBy'];
					$employeeName 	= "Admin";
					$brfh_appointment = date('d M, Y', strtotime($d_rfheader['brfh_appointment']));
					$brfh_modifiedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_modifiedAt']));
					$imagesource 	= "../assets/images/hris.icon/budget.png";

					$brfh_compID 	= $d_rfheader['brfh_compID'];
					$brfh_branchID 	= $d_rfheader['brfh_branchID'];
					$brfh_depID 	= $d_rfheader['brfh_depID'];

					$brfh_approvedBy = $d_rfheader['brfh_approvedBy'];
					$brfh_approvedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_approvedAt']));

					$q_bhallocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$brfh_bmaID'";
					$r_bhallocation = mysqli_query($confinance,$q_bhallocation) or die(mysql_error());
					$d_bhallocation = mysqli_num_rows($r_bhallocation);
					if($d_bhallocation > 0 ){
						while($d_bhallocation = mysqli_fetch_assoc($r_bhallocation)) {
							$bma_description 	= htmlspecialchars_decode($d_bhallocation['bma_description'], ENT_QUOTES);
						}
					}else{
						$bma_description 	= "Unknown";
					}

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$brfhmodifiedBy'";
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

					$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
					$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
					$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
					if($d_budgetpayment > 0 ){
						while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
							$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
				    	}
					}else{
						$mby_particular = "ERROR";
					}

					$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
					$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
					$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);

					$requestnumber 	= str_pad($brfh_id, 8, '0', STR_PAD_LEFT);
					$totalRequest 	= $d_brfitemall[0];

					// $textcolor 		= "primary";
					if($brfh_status === "pending"){
						$textcolor = "dark";
						$requeststatus = "Pending Request";
					}else if($brfh_status === "approved"){
						$textcolor = "success";
						$requeststatus = "Approved Request";
					}else if($brfh_status === "publish"){
						$textcolor = "info";
						$requeststatus = "For Approval";
					}else if($brfh_status === "disapproved"){
						$textcolor = "danger";
						$requeststatus = "Disapproved Request";
					}

					$grandTotalRF 	= $grandTotalRF + $totalRequest;

					echo '
	                        
                        <div class="list-group-item nested-1"> 
                        	<div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex">
                                        <i class="ri-funds-line fs-lg align-bottom text-'.$textcolor.' me-1"></i> 
                                        <label style="margin-top:3px;">'.$mby_particular.', RF#'.$requestnumber.'</label>
                                    </div>
                                </div>
                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($requeststatus).'">
                                	<span class="badge badge-pill bg-'.$textcolor.'"> </span>
                                	'.number_format($totalRequest,2).'
                               	</div>
                            </div>
                            <div class="list-group nested-list nested-sortable">
                                <div class="list-group-item nested-2">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex">
                                                Supplier : '.$brfh_supplier.', Purpose : '.$brfh_purpose.'
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                        	<div class="d-flex align-items-center">';

                                        	echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="RF#'.$brfh_id.' Details">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            	id="rfapproval*+*+*'.
						                            	$brfh_id.'*+*+*'.
						                            	$brfh_bmaID.'*+*+*'.
						                            	$brfh_purpose.'*+*+*'.
						                            	$brfh_supplier.'*+*+*'.
						                            	$brfh_supplieraddress.'*+*+*'.
						                            	$employeeName.'*+*+*'.
						                            	$mby_particular.'*+*+*'.
						                            	$requestFID.'*+*+*'.
						                            	$brfh_appointment.'*+*+*'.
						                            	strtoupper($brfh_modifiedAt).'*+*+*'.
						                            	$bma_description.'*+*+*'.
						                            	$requeststatus.'*+*+*'.
						                            	$brfh_compID.'*+*+*'.
						                            	$brfh_branchID.'*+*+*'.
						                            	$brfh_depID.'*+*+*'.
						                            	$brfh_approvedBy.'*+*+*'.
						                            	$brfh_approvedAt.'">
						                            	<i class="ri-article-line text-'.$textcolor.' align-bottom me-1"></i>
						                            </a>
						                        </div>

					                    	';

					                    	echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="RF#'.$brfh_id.' Print">
						                            <a href="#" class="d-block text-body p-1 px-2"
						                            	id="printDetails*+*+*'.
						                            	$brfh_id.'*+*+*'.
						                            	$brfh_bmaID.'*+*+*'.
						                            	$brfh_purpose.'*+*+*'.
						                            	$brfh_supplier.'*+*+*'.
						                            	$brfh_supplieraddress.'*+*+*'.
						                            	$employeeName.'*+*+*'.
						                            	$mby_particular.'*+*+*'.
						                            	$requestFID.'*+*+*'.
						                            	$brfh_appointment.'*+*+*'.
						                            	strtoupper($brfh_modifiedAt).'*+*+*'.
						                            	$bma_description.'*+*+*'.
						                            	$requeststatus.'*+*+*'.
						                            	$brfh_compID.'*+*+*'.
						                            	$brfh_branchID.'*+*+*'.
						                            	$brfh_depID.'*+*+*'.
						                            	$brfh_approvedBy.'*+*+*'.
						                            	$brfh_approvedAt.'">
						                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
						                            </a>
						                        </div>

					                    	';

                                        echo '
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
						<div class="card rounded-0 border-0 border-top border-dashed shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">Request Form #'.$searchRequestFormNumber.'</b> in the List.</p>
                                </div>
                            </div>
				        </div>
				    </div>

				';

			}

		
        echo '
        	</div>
        ';

	}


	if($master_key === 'listofrequestiteminformation'){

		$brfi_brfhID 	= $_POST['brfi_brfhID'];

		$remainingBdget = 0;
		$budgetgTotal 	= 0;
		$rfitemcounter 	= 0;

		$q_rfitemcount 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc"; 
		$r_rfitemcount 	= mysqli_query($confinance,$q_rfitemcount) or die(mysql_error());
		$d_rfitemcount 	= mysqli_fetch_row($r_rfitemcount);


		$q_budgetrfitem = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc";
		$r_budgetrfitem = mysqli_query($confinance,$q_budgetrfitem) or die(mysql_error());
		$d_budgetrfitem = mysqli_num_rows($r_budgetrfitem);
		if($d_budgetrfitem > 0 ){
			while($d_budgetrfitem = mysqli_fetch_assoc($r_budgetrfitem)) {

				$brfi_id 			= $d_budgetrfitem['brfi_id'];
				$brfi_serial 		= $d_budgetrfitem['brfi_serial'];
				$brfi_brfhID 		= $d_budgetrfitem['brfi_brfhID'];
				$brfi_particular 	= strtoupper(htmlspecialchars_decode($d_budgetrfitem['brfi_particular'], ENT_QUOTES));
				$brfi_quantity 		= $d_budgetrfitem['brfi_quantity'];
				$brfi_units 		= trim(strtoupper($d_budgetrfitem['brfi_units']));
				$brfi_unitprice 	= $d_budgetrfitem['brfi_unitprice'];
				$brfi_totalAmount 	= $d_budgetrfitem['brfi_totalAmount'];
				$brfi_actualprice 	= $d_budgetrfitem['brfi_actualprice'];
				$brfi_total 		= $brfi_quantity * $brfi_unitprice;
				$brfi_status 		= $d_budgetrfitem['brfi_status'];
				$brfi_traptype 		= $d_budgetrfitem['brfi_traptype'];
				$brfi_modifiedBy 	= $d_budgetrfitem['brfi_modifiedBy'];

				echo '
					<tr>
						<td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-center">
	                            	'.$brfi_quantity.'
	                            </div>
	                        </div>
	                    </td>
	                    ';

	                    if($brfi_units == null){

	                    	echo '

	                    		<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                <span class="badge badge-pill bg-dark"> </span>
			                            </div>
			                        </div>
			                    </td>

	                    	';

	                    }else{

	                    	echo '

	                    		<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.strtoupper($brfi_units).'
			                            </div>
			                        </div>
			                    </td>

	                    	';

	                    }

	                    if($brfi_traptype === "contingency"){

	                    	echo '
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1">
			                                Contingency : '.strtoupper($brfi_particular).'
			                            </div>
			                        </div>
			                    </td>
			                ';

	                    }else{

	                    	$rfitemcounter = $rfitemcounter + 1;
	                    	echo '
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1">
			                                '.strtoupper($brfi_particular).'
			                            </div>
			                        </div>
			                    </td>
			                ';

	                    }

	                echo '
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_unitprice,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_totalAmount,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
		                    <div class="gap-2 align-items-center">
	                        	<div class="hstack gap-2">
	                        	';

	                        	if($brfi_status === "cancelled" || $brfi_status === "disapproved"){


	                        		echo '
			                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($brfi_status).'">
				                            <a href="a#'.$brfi_id.'" class="link-primary fs-base text-end" 
		                                    	id="backtorequest*#*#*'.
						                    	$brfi_id.'*#*#*'.
						                    	$brfi_particular.'*#*#*'.
						                    	$brfi_quantity.'*#*#*'.
						                    	$brfi_units.'*#*#*'.
						                    	round($brfi_unitprice,2).'*#*#*'.
						                    	round($brfi_totalAmount,2).'*#*#*'.
						                    	$brfi_traptype.'">
		                    					<span class="badge badge-pill bg-danger"> </span>
		                    				</a>
				                        </div>
				                    ';
				                }else if($brfi_status === "pending"){


	                        		echo '
			                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($brfi_status).'">
				                            <a href="a#'.$brfi_id.'" class="link-primary fs-base text-end" 
		                                    	id="backtorequest*#*#*'.
						                    	$brfi_id.'*#*#*'.
						                    	$brfi_particular.'*#*#*'.
						                    	$brfi_quantity.'*#*#*'.
						                    	$brfi_units.'*#*#*'.
						                    	round($brfi_unitprice,2).'*#*#*'.
						                    	round($brfi_totalAmount,2).'*#*#*'.
						                    	$brfi_traptype.'">
		                    					<span class="badge badge-pill bg-primary"> </span>
		                    				</a>
				                        </div>
				                    ';

	                        	}else{

	                        		$budgetgTotal 	= $budgetgTotal + $brfi_total;

	                        		echo '
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($brfi_status).'">
				                            <a href="#r'.$brfi_id.'" class="link-danger fs-base text-end"
		                                    	id="display*#*#*'.
						                    	$brfi_id.'*#*#*'.
						                    	$brfi_particular.'*#*#*'.
						                    	$brfi_quantity.'*#*#*'.
						                    	$brfi_units.'*#*#*'.
						                    	round($brfi_unitprice,2).'*#*#*'.
						                    	round($brfi_totalAmount,2).'*#*#*'.
						                    	$brfi_traptype.'">
		                    					<span class="badge badge-pill bg-success"> </span>
		                    				</a>
				                        </div>
				                    ';

	                        	}

			                    echo '
                                </div>
		                    </div>
		                </td>
		            ';

	                echo '

	                </tr>

	            ';

			}

		}

		echo '#*#*#';

		echo '
            <tr class="fs-15">
                <td scope="row">GRAND TOTAL</td>
                <td class="text-end">'.number_format($budgetgTotal,2).'</td>
            </tr>
        ';

        echo '#*#*#';

        echo round($budgetgTotal,2);

        echo '#*#*#';

        echo number_format($budgetgTotal,2);

        echo '#*#*#';

        echo $rfitemcounter;

	}

	if($master_key === 'listofrequestformforapprovalprintDetails'){

		$_SESSION['requestbrfh_id'] 			= $_POST["brfh_id"];
		$_SESSION['requestbrfh_bmaID'] 			= $_POST["brfh_bmaID"];
		$_SESSION['requestbrfh_purpose'] 		= $_POST["brfh_purpose"];
		$_SESSION['requestbrfh_supplier'] 		= $_POST["brfh_supplier"];
		$_SESSION['requestbrfh_supplieraddress'] = $_POST["brfh_supplieraddress"];
		$_SESSION['requestemployeeName'] 		= $_POST["employeeName"];
		$_SESSION['requestpaymentParticular'] 	= $_POST["paymentParticular"];
		$_SESSION['requestrequestFID'] 			= $_POST["requestFID"];
		$_SESSION['requestbrfh_appointment'] 	= $_POST["brfh_appointment"];
		$_SESSION['requestbrfh_modifiedAt'] 	= $_POST["brfh_modifiedAt"];
		$_SESSION['requestbma_description'] 	= $_POST["bma_description"];
		$_SESSION['requestrequeststatus'] 		= $_POST["requeststatus"];
		$_SESSION['requestbrfh_compID'] 		= $_POST["brfh_compID"];
		$_SESSION['requestbrfh_branchID'] 		= $_POST["brfh_branchID"];
		$_SESSION['requestbrfh_depID'] 			= $_POST["brfh_depID"];
		$_SESSION['requestbrfh_approvedBy'] 	= $_POST["brfh_approvedBy"];
		$_SESSION['requestbrfh_approvedAt'] 	= $_POST["brfh_approvedAt"];
		
	}



















	if($master_key === 'listofrequestformforapprovaladdDetails'){

		date_default_timezone_set("Asia/Manila");
		$cutoffDate 	= date('Y-m-d', strtotime($_SESSION['cutoffbudgesession']));
		$currentDate 	= date('Y-m-d');
		$brfh_status 	= $_POST["brfh_status"];

		if($brfh_status === "alteration"){

			$_SESSION['bmh_id'] 		= $_POST["bmh_id"];
			$_SESSION['bmh_monthName'] 	= $_POST["bmh_monthName"];
			$_SESSION['bmh_year'] 		= $_POST["bmh_year"];
			$_SESSION['bmh_branchID'] 	= $_POST["bmh_branchID"];
			$_SESSION['bmh_compID'] 	= $_POST["bmh_compID"];
			$_SESSION['bmh_depID'] 		= $_POST["bmh_depID"];
			$_SESSION['brfh_status'] 	= $_POST["brfh_status"];
			$_SESSION['bmh_monthNum'] 	= $_POST["bmh_monthNum"];
			$_SESSION['bmh_createdBy'] 	= $_POST["bmh_createdBy"];
			$_SESSION['bmh_position'] 	= $_POST["bmh_position"];
			$_SESSION['bmh_approvedBy'] = $_POST["bmh_approvedBy"];
			// $_SESSION['budgetmonthName'] = $_POST["bmh_monthName"];
			echo "newallocation";

		}else{

			if($currentDate > $cutoffDate){

				echo "alreadycutoff";

			}else{

				$_SESSION['bmh_id'] 		= $_POST["bmh_id"];
				$_SESSION['bmh_monthName'] 	= $_POST["bmh_monthName"];
				$_SESSION['bmh_year'] 		= $_POST["bmh_year"];
				$_SESSION['bmh_branchID'] 	= $_POST["bmh_branchID"];
				$_SESSION['bmh_compID'] 	= $_POST["bmh_compID"];
				$_SESSION['bmh_depID'] 		= $_POST["bmh_depID"];
				$_SESSION['brfh_status'] 	= $_POST["brfh_status"];
				$_SESSION['bmh_monthNum'] 	= $_POST["bmh_monthNum"];
				$_SESSION['bmh_createdBy'] 	= $_POST["bmh_createdBy"];
				$_SESSION['bmh_position'] 	= $_POST["bmh_position"];
				$_SESSION['bmh_approvedBy'] = $_POST["bmh_approvedBy"];
				// $_SESSION['budgetmonthName'] = $_POST["bmh_monthName"];
				echo "newallocation";

			}

		}
			
		
	}

	


	include("conn_close.php");
	
 ?>