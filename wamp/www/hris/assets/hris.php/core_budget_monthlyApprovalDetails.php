<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$bma_createdBy 	= $_SESSION['hris_EmpID'];
	$bma_createdAt 	= date('Y/m/d H:i:s');
	$bma_modifiedBy = $_SESSION['hris_EmpID'];
	$bma_modifiedAt	= date('Y/m/d H:i:s');
	$bcurrentDate 	= date('Y-m-d');

	$bmh_id 		= $_SESSION['approvalbmh_id'];
	$bmh_monthName 	= $_SESSION['approvalbmh_monthName'];
	$bmh_year 		= $_SESSION['approvalbmh_year'];
	$bmh_branchID 	= $_SESSION['approvalbmh_branchID'];
	$bmh_compID 	= $_SESSION['approvalbmh_compID'];
	$bmh_depID 		= $_SESSION['approvalbmh_depID'];
	$bmh_status 	= $_SESSION['approvalbmh_status'];
	$bmh_monthNum 	= $_SESSION['approvalbmh_monthNum'];
	$bmh_createdBy 	= $_SESSION['approvalbmh_createdBy'];
	$bmh_position 	= $_SESSION['approvalbmh_position'];
	// $bmhapprovedBy 	= $_SESSION['bmhapprovedBy'];

	if($master_key === 'listofbudgetallocationforapproval'){

		$q_lbcategory 	= "SELECT DISTINCT(bma.bma_mbcID), mbc.mbc_particular, mbc.mbc_description FROM budget_monthallocation as bma, 
						masterfile_budgetcategory as mbc WHERE bma.bma_mbcID=mbc.mbc_id and bma.bma_bmhID='$bmh_id' order by mbc.mbc_rank asc";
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

				$q_lballsum = "SELECT SUM(bma_quantity*bma_unitprice) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and 
							bma_mbcID='$bma_mbcID'"; 
				$r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
				$d_lballsum = mysqli_fetch_row($r_lballsum);

				$q_lballcnt = "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_mbcID='$bma_mbcID'"; 
				$r_lballcnt = mysqli_query($confinance,$q_lballcnt) or die(mysql_error());
				$d_lballcnt = mysqli_fetch_row($r_lballcnt);

				echo '
					<tr class="table-primary">
				';
					echo '
						<td colspan="5">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1">
	                                '.$mbc_particular.'
	                            </div>
	                        </div>
	                    </td>
	                ';

	                if($d_lballcnt[0] >= 2){

	                	echo '
		                	<td>
		                        <div class="d-flex gap-2 align-items-center">
		                            <div class="flex-grow-1 text-end">
		                                '.number_format($d_lballsum[0],2).'
		                            </div>
		                        </div>
		                    </td>

		                ';
		                echo '
		                    <td>
		                        <div class="d-flex gap-2 align-items-center">
		                        </div>
		                    </td>
		                ';

	                }else{

	                	echo '
		                    <td colspan="2">
		                        <div class="d-flex gap-2 align-items-center">
		                        </div>
		                    </td>
		                ';

	                }

	            echo '
	                </tr>
	            ';


			    $q_lballocation = "SELECT * FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_mbcID='$bma_mbcID' order by bma_id asc";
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

						echo '
							<tr>
								<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1" >
			                                '.$bma_description.'
			                            </div>
			                        </div>
			                    </td>
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.$mby_particular.'
			                            </div>
			                        </div>
			                    </td>

			                ';

			                if($bma_status === "pending"){

		                    	echo '
		                    		<td class="text-primary" style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1 text-center">
				                                <button type="button" class="btn btn-primary btn-label right rounded-pill" 
				                                	id="'.$bma_status.'*#*#*'.
				                                	$bma_id.'*#*#*'.
				                                	$bma_description.'*#*#*'.
				                                	number_format($bma_total,2).'*#*#*'.
				                                	round($bma_total,2).'">
				                                	<i class="ri-funds-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Approval
				                                </button>
				                            </div>
				                        </div>
				                    </td>
		                    	';

		                    }else if($bma_status === "approved"){

		                    	echo '
		                    		<td class="text-success" style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1 text-center">
				                                <button type="button" class="btn btn-success btn-label right rounded-pill" 
				                                	id="'.$bma_status.'*#*#*'.
				                                	$bma_id.'*#*#*'.
				                                	$bma_description.'*#*#*'.
				                                	number_format($bma_total,2).'*#*#*'.
				                                	round($bma_total,2).'">
				                                	<i class="ri-check-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Approved
				                                </button>
				                            </div>
				                        </div>
				                    </td>
		                    	';

		                    }else if($bma_status === "hold"){

		                    	echo '
		                    		<td class="text-primary" style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1 text-center">
				                                <button type="button" class="btn btn-primary btn-label right rounded-pill" 
				                                	id="'.$bma_status.'*#*#*'.
				                                	$bma_id.'*#*#*'.
				                                	$bma_description.'*#*#*'.
				                                	number_format($bma_total,2).'*#*#*'.
				                                	round($bma_total,2).'">
				                                	<i class="ri-funds-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Hold
				                                </button>
				                            </div>
				                        </div>
				                    </td>
		                    	';

		                    }else if($bma_status === "disapproved"){

		                    	echo '
		                    		<td class="text-danger" style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1 text-center">
				                                <button type="button" class="btn btn-danger btn-label right rounded-pill" 
				                                	id="'.$bma_status.'*#*#*'.
				                                	$bma_id.'*#*#*'.
				                                	$bma_description.'*#*#*'.
				                                	number_format($bma_total,2).'*#*#*'.
				                                	round($bma_total,2).'">
				                                	<i class="ri-close-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Disapproved
				                                </button>
				                            </div>
				                        </div>
				                    </td>
		                    	';
		                    }

			                echo '

			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.$bma_quantity.'
			                            </div>
			                        </div>
			                    </td>

			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-end">
			                                '.number_format($bma_unitprice,2).'
			                            </div>
			                        </div>
			                    </td>
			                ';

			                echo '
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-end">
			                                '.number_format($bma_total,2).'
			                            </div>
			                        </div>
			                    </td>
			                ';

			                if($bma_status === "approved"){

			                	echo '

			                		<td style="vertical-align: middle;">
					                    <div class="gap-2 align-items-center">

					                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Allocation">
						                            <a href="#e'.$bma_id.'" class="link-success fs-base text-end" 
				                                    	id="allocationEdit*#*#*'.
					                                	$bma_id.'*#*#*'.
					                                	$bma_description.'*#*#*'.
					                                	number_format($bma_total,2).'*#*#*'.
					                                	round($bma_total,2).'*#*#*'.
					                                	$bma_quantity.'*#*#*'.
					                                	$bma_unitprice.'">
				                    					<i class="ri-pencil-line"></i>
				                    				</a>
						                        </div>
					                    </div>
					                </td>
			                	';

			                }else{

			                	echo '

			                		<td style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1">
				                                <span class="badge badge-pill bg-danger"> </span>
				                            </div>
				                        </div>
				                    </td>
			                	';
			                }

			            echo '
			                </tr>
			            ';


			            

			            // <td style="vertical-align: middle;" class="text-end">
		                //     <div class="hstack gap-2 justify-content-center">
                        //         <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="">
                        //         	<i class="ri-check-line align-middle text-success"></i>
                        //     	</button>
                        //         <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="">
                        //             <i class="ri-close-line align-middle text-danger"></i>
                        //         </button>
                        //     </div>
                        // </td>

					}
				}

				


			}
		}else{

			echo '
				<tr colspan="5">
					<td>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="flex-grow-1">No Allocation Found!</div>
                        </div>
                    </td>
                </tr>
            ';

		}

		$q_lbtotal 	= "SELECT SUM(bma_quantity*bma_unitprice) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_status!='disapproved'"; 
		$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
		$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

		echo '*+*+*'.number_format($d_lbtotal[0],2);
		// echo '

		// 	<tr class="table-light">
		// 		<td colspan="4">
        //             <div class="d-flex gap-2 align-items-center">
        //                 <div class="flex-grow-1">OVER ALL TOTAL</div>
        //             </div>
        //         </td>
        //         <td>
        //             <div class="d-flex gap-2 align-items-center">
        //                 <div class="flex-grow-1 text-end">
        //                     '.number_format($d_lbtotal[0],2).'
        //                 </div>
        //             </div>
        //         </td>
                
        //     </tr>
        // ';

	}


	if($master_key === 'idmodalbudgetstatusApprovedRejected'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='disapproved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "disapproved";

	}

	if($master_key === 'idmodalbudgetstatusRejectedApproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='approved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "approved";

	}

	if($master_key === 'idmodalbudgetstatusapprovaldisapproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='disapproved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "disapproved";

	}

	if($master_key === 'idmodalbudgetstatusapprovalapproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='approved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "approved";

	}


	if($master_key === 'modalbudgetallocationConfirmationEvent'){

		$bma_id 		= $_POST["bma_id"];
		$bma_quantity 	= $_POST["bma_quantity"];
		$bma_unitprice 	= $_POST["bma_unitprice"];
		$bma_total 		= $_POST["bma_total"];
		$bma_oldamount 	= $_POST["bma_oldamount"];
		
		if($bma_id == 0){

			// $q_cntallocation 	= "SELECT COUNT(*) FROM budget_monthallocation WHERE Ucase(bma_description)='$bma_description' and 
			// 					bma_quantity='$bma_quantity' and bma_unitprice='$bma_unitprice' and bma_bmhID='$bma_bmhID'"; 
			// $r_cntallocation 	= mysqli_query($confinance,$q_cntallocation) or die(mysql_error());
			// $d_cntallocation 	= mysqli_fetch_row($r_cntallocation);

			// if($d_cntallocation[0] == 0){

			// 	$q_inallocation = "INSERT INTO budget_monthallocation VALUES(null,'$bma_serial','$bma_bmhID','$bma_mbcID','$bma_mbyID',
			// 					'$bma_description','$bma_quantity','$bma_unitprice','pending','$bma_createdBy','$bma_createdAt',
			// 					'$bma_modifiedBy','$bma_modifiedAt')";
			// 	$r_inallocation = mysqli_query($confinance,$q_inallocation) or die(mysql_error());
			// 	echo "success";

			// }else{

				echo "duplicate";

			// }

		}else{

			$q_upallocation = "UPDATE budget_monthallocation SET bma_quantity='$bma_quantity', bma_unitprice='$bma_unitprice', 
							bma_modifiedAt='$bma_modifiedAt' WHERE bma_id='$bma_id'";
			$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'idmodalbudgetPostedBudgetEvent'){

		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='approved', bmh_approvedBy='$bma_modifiedBy', bmh_approvedAt='$bma_modifiedAt' 
						WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";

		$_SESSION['approvalbmh_id'] = "";
		$_SESSION['printbmh_id'] 	= "";

	}



























	


	if($master_key === 'idmodalbudgetApprovedAllEvent'){

		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='approved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_bmhID='$bmh_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());

		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='approved', bmh_approvedBy='$bma_modifiedBy', bmh_approvedAt='$bma_modifiedAt' 
						WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";

	}

	

	if($master_key === 'idmodalbudgetAllowAlterationEvent'){

		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='alteration', bmh_approvedBy='$bma_modifiedBy', bmh_approvedAt='$bma_modifiedAt' 
						WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";

		$_SESSION['approvalbmh_id'] = "";
		$_SESSION['printbmh_id'] 	= "";

	}


	if($master_key === 'idmodalbudgetstatusApprovedHold'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='hold', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "hold";

	}

	if($master_key === 'idmodalbudgetstatusApproveddisapproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='disapproved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "disapproved";

	}

	

	if($master_key === 'idmodalbudgetstatusHolddisapproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='disapproved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "disapproved";

	}


	if($master_key === 'idmodalbudgetstatusdisapprovedHold'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='hold', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "hold";

	}

	if($master_key === 'idmodalbudgetstatusdisapprovedApproved'){

		$bma_id 		= $_POST["bma_id"];
		$q_upallocation = "UPDATE budget_monthallocation SET bma_status='approved', bma_modifiedBy='$bma_modifiedBy', bma_modifiedAt='$bma_modifiedAt' 
						WHERE bma_id='$bma_id'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
		echo "approved";

	}



	include("conn_close.php");
	
 ?>