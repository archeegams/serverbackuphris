<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$printbmh_id 		= $_SESSION['printbmh_id'];
	$printbmh_monthName = $_SESSION['printbmh_monthName'];
	$printbmh_year 		= $_SESSION['printbmh_year'];
	$printbmh_branchID 	= $_SESSION['printbmh_branchID'];
	$printbmh_compID 	= $_SESSION['printbmh_compID'];
	$printbmh_depID 	= $_SESSION['printbmh_depID'];
	$printbmh_status 	= $_SESSION['printbmh_status'];
	$printbmh_monthNum 	= $_SESSION['printbmh_monthNum'];
	$printbmh_createdBy = $_SESSION['printbmh_createdBy'];
	$printbmh_position 	= $_SESSION['printbmh_position'];
	$printbmhapprovedBy = $_SESSION['printbmhapprovedBy'];

	if($master_key === 'tablelistofAllocation'){

		$q_lbcategory 	= "SELECT DISTINCT(bma.bma_mbcID), mbc.mbc_particular, mbc.mbc_description FROM budget_monthallocation as bma, 
						masterfile_budgetcategory as mbc WHERE bma.bma_mbcID=mbc.mbc_id and bma.bma_bmhID='$printbmh_id' 
						order by mbc.mbc_rank asc, bma.bma_mbcID asc";
		$r_lbcategory 	= mysqli_query($confinance,$q_lbcategory) or die(mysql_error());
		$d_lbcategory 	= mysqli_num_rows($r_lbcategory);
		if($d_lbcategory > 0 ){
			while($d_lbcategory = mysqli_fetch_assoc($r_lbcategory)) {

				$bma_mbcID 			= $d_lbcategory['bma_mbcID'];
				$mbc_particular 	= $d_lbcategory['mbc_particular'];
				$mbc_description 	= $d_lbcategory['mbc_description'];
				if($mbc_description != ""){
					$mbc_particular 	= $mbc_particular.' ('.$mbc_description.')';
				}

				$q_lballsum = "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$printbmh_id' and 
							bma_mbcID='$bma_mbcID' and bma_status NOT IN ('disapproved','cancelled')"; 
				$r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
				$d_lballsum = mysqli_fetch_row($r_lballsum);

				echo '

					<tr style="background-color: #d7e0fb !important">
						<td colspan="4">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1">
	                                '.$mbc_particular.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($d_lballsum[0],2).'
	                            </div>
	                        </div>
	                    </td>
	                    
	                </tr>
	            ';


			    $q_lballocation = "SELECT * FROM budget_monthallocation WHERE bma_bmhID='$printbmh_id' and bma_mbcID='$bma_mbcID' order by bma_id asc";
				$r_lballocation = mysqli_query($confinance,$q_lballocation) or die(mysql_error());
				$d_lballocation = mysqli_num_rows($r_lballocation);
				if($d_lballocation > 0 ){
					while($d_lballocation = mysqli_fetch_assoc($r_lballocation)) {

						$bma_id 			= $d_lballocation['bma_id'];
						$bma_mbyID 			= $d_lballocation['bma_mbyID'];
						$bma_description 	= htmlspecialchars_decode($d_lballocation['bma_description'], ENT_QUOTES);
						$bma_quantity 		= $d_lballocation['bma_quantity'];
						$bma_unitprice 		= $d_lballocation['bma_unitprice'];
						$bma_status 		= $d_lballocation['bma_status'];
						$bma_total 			= $bma_quantity * $bma_unitprice;

						$q_btransaction 	= "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
						$r_btransaction 	= mysqli_query($confinance,$q_btransaction) or die(mysql_error());
						$d_btransaction 	= mysqli_num_rows($r_btransaction);
						if($d_btransaction > 0 ){
							while($d_btransaction = mysqli_fetch_assoc($r_btransaction)) {
								$mby_particular = $d_btransaction['mby_particular'];
							}
						}else{
							$mby_particular = "UNKNOWN";
						}

						if($bma_status === "pending"){
							// $geticon = '<i class="ri-user-3-line text-primary align-bottom me-1"></i>';
							$geticon = '';
						}else if($bma_status === "hold"){
							// $geticon ='<i class="ri-pause-line text-warning align-middle me-1"></i> ';
							$geticon = '';
						}else if($bma_status === "approved"){
							$geticon = '<i class="ri-check-line text-success align-bottom me-1"></i>';
						}else if($bma_status === "disapproved"){
							$geticon = '<i class="ri-thumb-down-line text-danger align-bottom me-1"></i>';
						}

						echo '
							<tr>
								<td>
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1">
			                                '.$bma_description.'
			                            </div>
			                        </div>
			                    </td>
			                    <td>
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.$mby_particular.'
			                            </div>
			                        </div>
			                    </td>
			                    <td>
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.$bma_quantity.'
			                            </div>
			                        </div>
			                    </td>
			                    <td>
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-end">
			                                '.number_format($bma_unitprice,2).'
			                            </div>
			                        </div>
			                    </td>
			                    <td>
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-end">
			                                '.$geticon.''.number_format($bma_total,2).'
			                            </div>
			                        </div>
			                    </td>
			                    
			                </tr>
			            ';


					}
				}

			}
			
		// }else{

		// 	echo '
		// 		<tr colspan="5">
		// 			<td>
        //                 <div class="d-flex gap-2 align-items-center">
        //                     <div class="flex-grow-1">No Allocation Found!</div>
        //                 </div>
        //             </td>
        //         </tr>
        //     ';

		}
		// bma_status='approved'
		$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$printbmh_id' and 
					bma_status NOT IN ('disapproved','cancelled')"; 
		$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
		$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

		echo '

			<tr style="background-color: #eef0f7 !important">
				<td colspan="4">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1">OVER ALL TOTAL</div>
                    </div>
                </td>
                <td>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1 text-end">
                            '.number_format($d_lbtotal[0],2).'
                        </div>
                    </div>
                </td>
                
            </tr>
        ';

	}


	if($master_key === "budgetsignatory"){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and 
					me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and me.EmpID='$printbmhapprovedBy'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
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
				$positionName 	= $d_employee['mpos_particular'];

			}
		}else{

			$employeeName 	= "";
			$positionName 	= "";

		}

		echo $employeeName.'*+*+*'.$positionName;

	}


	include("conn_close.php");
	
 ?>