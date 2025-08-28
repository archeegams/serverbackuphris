<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];

	$rbrfh_id 				= $_SESSION['requestbrfh_id'];
	$rbrfh_bmaID 			= $_SESSION['requestbrfh_bmaID'];
	$rbrfh_purpose 			= $_SESSION['requestbrfh_purpose'];
	$rbrfh_supplier 		= $_SESSION['requestbrfh_supplier'];
	$rbrfh_supplieraddress 	= $_SESSION['requestbrfh_supplieraddress'];
	$remployeeName 			= $_SESSION['requestemployeeName'];
	$rpaymentParticular 	= $_SESSION['requestpaymentParticular'];
	$rrequestFID 			= $_SESSION['requestrequestFID'];
	$rbrfh_appointment 		= $_SESSION['requestbrfh_appointment'];
	$rbrfh_modifiedAt 		= $_SESSION['requestbrfh_modifiedAt'];
	$rbma_description 		= $_SESSION['requestbma_description'];
	$rrequeststatus 		= $_SESSION['requestrequeststatus'];
	$rbrfh_compID 			= $_SESSION['requestbrfh_compID'];
	$rbrfh_branchID 		= $_SESSION['requestbrfh_branchID'];
	$rbrfh_depID 			= $_SESSION['requestbrfh_depID'];

	$rbrfh_approvedBy 		= $_SESSION['requestbrfh_approvedBy'];
	$rbrfh_approvedAt 		= $_SESSION['requestbrfh_approvedAt'];

	if($master_key === 'listofrequestiteminformation'){

		$brfi_brfhID 	= $rbrfh_id;

		$remainingBdget = 0;
		$budgetgTotal 	= 0;
		$rfitemcounter 	= 0;

		$q_rfitemcount 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc"; 
		$r_rfitemcount 	= mysqli_query($confinance,$q_rfitemcount) or die(mysql_error());
		$d_rfitemcount 	= mysqli_fetch_row($r_rfitemcount);


		$q_branch 	= "SELECT * FROM branch as bra, company as comp WHERE bra.comp_id=comp.comp_id and bra.branch_id='$rbrfh_branchID'";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				$branchName 	= ucwords(strtolower($d_branch['branch_name']));
				$companyName 	= strtoupper($d_branch['comp_name']);
	    	}
		}else{
			$branchName 	= "";
			$companyName 	= "Unknown";
		}

		$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_id='$rbrfh_depID' order by mdep_particular asc";
		$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
		$d_mdepartment = mysqli_num_rows($r_mdepartment);
		if($d_mdepartment > 0 ){
			while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
				$departmentName  = strtoupper($d_mdepartment['mdep_particular']);
			}
		}else{
			$departmentName  = "Unknown";
		}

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
				$budgetgTotal 		= $budgetgTotal + round($brfi_total,2);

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

	                    // if($brfi_units == null){

	                    // 	echo '

	                    // 		<td style="vertical-align: middle;">
			            //             <div class="d-flex gap-2 align-items-center">
			            //                 <div class="flex-grow-1 text-center">
			            //                     <span class="badge badge-pill bg-dark"> </span>
			            //                 </div>
			            //             </div>
			            //         </td>

	                    // 	';

	                    // }else{

	                    	echo '

	                    		<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.strtoupper($brfi_units).'
			                            </div>
			                        </div>
			                    </td>

	                    	';

	                    // }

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
		            ';

	                echo '

	                </tr>

	            ';

			}

		}

		// echo '#*#*#';

		echo '
            <tr class="fs-15">
                <td scope="row" colspan="3">GRAND TOTAL</td>
                <td class="text-end">P</td>
                <td class="text-end">'.number_format($budgetgTotal,2).'</td>
            </tr>
        ';

        echo '#*#*#';

        echo $companyName.', '.$branchName;

        echo '#*#*#';

        echo $departmentName;

        echo '#*#*#';

        if($rbrfh_approvedBy != 0){

        	$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$rbrfh_approvedBy'";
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

				}
			}

			echo '

				<p class="text-muted text-uppercase mb-4">Approved By,</p>
                <h6 class="fs-md" id="empSignatoryName">'.$employeeName.'</h6>
                <p class="text-muted mb-0">'.$rbrfh_approvedAt.'</p>

			';

			echo '#*#*#';

			echo $employeeName;

        }else{
        	echo '

				<p class="text-muted text-uppercase"></p>
			';

			echo '#*#*#';

			echo "Budget Officer";
        }



        // echo $rfitemcounter;

	}



	include("conn_close.php");
	
 ?>