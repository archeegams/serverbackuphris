<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$bma_createdBy 	= $_SESSION['hris_EmpID'];
	$bma_createdAt 	= date('Y/m/d H:i:s');
	$bma_modifiedBy = $_SESSION['hris_EmpID'];
	$bma_modifiedAt	= date('Y/m/d H:i:s');
	$bma_bmhID 		= $_SESSION['bmh_id'];
	$bcutoffDate 	= date('Y-m-d', strtotime($_SESSION['cutoffbudgesession']));
	$bcurrentDate 	= date('Y-m-d');
	$bcurrentbranch = $_SESSION['branch_id'];
	$bcurrentcompID = $_SESSION['company_id'];
	$bcurrentdepID 	= $_SESSION['hris_departmentID'];

	if($master_key === 'idbudgetcategorylist'){

		$currentMonth 	= date('m');
		$currentYear 	= date('Y');
		$minusMonth 	= $currentMonth - 1;
		$previouscount 	= 0;

		if($minusMonth == 0){

			$minusMonth = 12;
			$minusYear 	= $currentYear - 1;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}else{

			$minusYear 	= $currentYear;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_budgetcategory WHERE mbc_status='active' order by mbc_rank asc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 8){
			$height = $counter * 58;
		}else{
			$height = "490";
		}

		
			// <div class="accordion custom-accordionwithicon accordion-fill-success" id="accordionFill">
		// <div class="accordion lefticon-accordion custom-accordionwithicon accordion-border-box" id="accordionlefticon">
		echo '
			<div data-simplebar style="max-height: '.$height.'px;">
				<div class="accordion custom-accordionwithicon custom-accordion-border accordion-border-box accordion-primary" id="accordionBordered">
				
		';

			$q_bcategory = "SELECT * FROM masterfile_budgetcategory WHERE mbc_status='active' order by mbc_rank asc";
			$r_bcategory = mysqli_query($confinance,$q_bcategory) or die(mysql_error());
			$d_bcategory = mysqli_num_rows($r_bcategory);
			if($d_bcategory > 0 ){
				while($d_bcategory = mysqli_fetch_assoc($r_bcategory)) {

					$mbc_id 			= $d_bcategory['mbc_id'];
					$mbc_serial 		= $d_bcategory['mbc_serial'];
					$mbc_particular 	= ucwords(strtolower($d_bcategory['mbc_particular']));
					$mbc_description 	= $d_bcategory['mbc_description'];
					$mbc_status 		= $d_bcategory['mbc_status'];
					$mbc_createdBy 		= $d_bcategory['mbc_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/budget.png";
					$q_cntallocation = "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_bmhID='$bma_bmhID' and bma_mbcID='$mbc_id'"; 
					$r_cntallocation = mysqli_query($confinance,$q_cntallocation) or die(mysql_error());
					$d_cntallocation = mysqli_fetch_row($r_cntallocation);

					if($d_cntallocation[0] == 0){
						$totalAmount = "";
					}else{
						$totalAmount = '<span class="badge rounded-pill bg-primary ms-1">'.$d_cntallocation[0].'</span>';
					}

					$previouscount 	= 0;
					$q_dallocation 	= "SELECT DISTINCT(bma_description), bma_id FROM budget_monthallocation WHERE bma_mbcID='$mbc_id' and 
									DATE_FORMAT(bma_createdAt,'%Y-%m-%d')<='$getcurDate' and bma_createdBy='$bma_createdBy' 
									GROUP BY bma_description ORDER BY bma_modifiedAt DESC limit 0,10";
					$r_dallocation 	= mysqli_query($confinance,$q_dallocation) or die(mysql_error());
					$d_dallocation 	= mysqli_num_rows($r_dallocation);
					if($d_dallocation > 0 ){
						while($d_dallocation = mysqli_fetch_assoc($r_dallocation)) {
							$previouscount 	= $previouscount + 1;
						}
					}



					echo '
						<div class="accordion-item">
							<a href="#" class="p-0" 
		                    	id="details*+*+*'.
		                    	$mbc_id.'*+*+*'.
		                    	$mbc_particular.'*+*+*'.
		                    	$mbc_description.'*+*+*'.
		                    	$mbc_status.'*+*+*'.
		                    	$previouscount.'">
	                            <h2 class="accordion-header" id="accordionborderedExample'.$mbc_id.'">
	                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accor_borderedExamplecollapse'.$mbc_id.'" aria-expanded="true" aria-controls="accor_borderedExamplecollapse'.$mbc_id.'">
	                                    '.ucwords(strtolower($mbc_particular)).''.$totalAmount.'
	                                </button>
	                            </h2>
	                            <div id="accor_borderedExamplecollapse'.$mbc_id.'" class="accordion-collapse collapse" aria-labelledby="accordionborderedExample'.$mbc_id.'" data-bs-parent="#accordionBordered">
	                                <div class="accordion-body">
	                                    '.$mbc_description.'
	                                </div>
	                            </div>
                            </a>
                        </div>
	                    
					';

					// echo '
					
					// 	<li class="list-group-item list-group-item-success">
	                //         <div class="d-flex align-items-center">
	                //         	<div class="chat-user-img flex-shrink-0 me-2">
	                //                 <div class="avatar-xs">
					// 		            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
					// 		                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					// 		            </div>
	                //                 </div>
	                //             </div>
	                //             <div class="flex-grow-1 overflow-hidden">
	                //                 <a href="#" class="p-0" 
	                //                 	id="details*+*+*'.
	                //                 	$mbc_id.'*+*+*'.
	                //                 	$mbc_particular.'*+*+*'.
	                //                 	$mbc_description.'*+*+*'.
	                //                 	$mbc_status.'*+*+*'.
	                //                 	$previouscount.'">
	                //                 	<p class="fw-medium text-truncate mb-0"> '.$mbc_particular.'</p>
	                //                 	<div class="text-info fs-xs text-truncate">• '.$mbc_description.'</div>
                    //             	</a>
					// 			</div>';

					// 			if($d_cntallocation[0] != 0){

					// 				echo '

			        //             		<div data-bs-toggle="tooltip" data-bs-placement="top" title="# of Entry">
				    //                         <a href="#" class="d-block text-body p-1 px-2" 
				    //                         	id="printDetails*+*+*">
					//                             <span class="badge rounded-pill bg-primary ms-1">'.$d_cntallocation[0].'</span>
				    //                         </a>
				    //                     </div>

			        //             	';

					// 			}else{

					// 				// echo '

			        //             	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="# of Entry">
				    //                 //         <a href="#" class="d-block text-body p-1 px-2" 
				    //                 //         	id="printDetails*+*+*">
					//                 //             <span class="badge rounded-pill bg-danger ms-1">'.$d_cntallocation[0].'</span>
				    //                 //         </a>
				    //                 //     </div>

			        //             	// ';

					// 			}

	                //         echo'</div>
	                //     </li>

					// ';
					
				}

			}else{

				echo '
					<li class="list-group-item">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any budget category in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		
        echo '		
				</div>
        	</div>
        ';

	}

	if($master_key === 'idNewAllocationchecker'){

		if($bcutoffDate >= $bcurrentDate){
			echo "allowed";
		}else{
			echo "cutoff";
		}

	}


	if($master_key === 'modalbudgetallocationConfirmationEvent'){

		$bma_id 			= $_POST["bma_id"];
		$bma_mbcID 			= $_POST["bma_mbcID"];
		$bma_mbyID 			= $_POST["bma_mbyID"];
		$bma_description 	= trim(htmlspecialchars($_POST["bma_description"], ENT_QUOTES));
		$bma_quantity 		= $_POST["bma_quantity"];
		$bma_unitprice 		= $_POST["bma_unitprice"];
		$bma_total 			= $_POST["bma_total"];
		$bma_serial 		= 'bma'.substr(uniqid(), 5, 8);

		if($bcutoffDate >= $bcurrentDate){

			if($bma_id == 0){

				$q_cntallocation 	= "SELECT COUNT(*) FROM budget_monthallocation WHERE Ucase(bma_description)='$bma_description' and 
									bma_quantity='$bma_quantity' and bma_unitprice='$bma_unitprice' and bma_bmhID='$bma_bmhID'"; 
				$r_cntallocation 	= mysqli_query($confinance,$q_cntallocation) or die(mysql_error());
				$d_cntallocation 	= mysqli_fetch_row($r_cntallocation);

				if($d_cntallocation[0] == 0){

					$q_inallocation = "INSERT INTO budget_monthallocation VALUES(null,'$bma_serial','$bma_bmhID','$bma_mbcID','$bma_mbyID',
									'$bma_description','$bma_quantity','$bma_unitprice','pending','$bma_createdBy','$bma_createdAt',
									'$bma_modifiedBy','$bma_modifiedAt')";
					$r_inallocation = mysqli_query($confinance,$q_inallocation) or die(mysql_error());
					echo "success";

				}else{

					echo "duplicate";

				}

			}else{

				$q_upallocation = "UPDATE budget_monthallocation SET bma_mbyID='$bma_mbyID', bma_description='$bma_description', 
								bma_quantity='$bma_quantity', bma_unitprice='$bma_unitprice', bma_modifiedBy='$bma_modifiedBy', 
								bma_modifiedAt='$bma_modifiedAt' WHERE bma_id='$bma_id'";
				$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());
				echo "altered";

			}

		}else{
			echo "cutoff";
		}
	}


	if($master_key === 'modalbudgetallocationConfirmationRemoveEvent'){

		$bma_id 		= $_POST["bma_id"];
		$q_rmallocation = "DELETE FROM budget_monthallocation WHERE bma_id='$bma_id'";
		$r_rmallocation = mysqli_query($confinance,$q_rmallocation) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idbudgetallocationlist'){

		$mbc_id 		= $_POST['mbc_id'];
		$mbc_particular = $_POST['mbc_particular'];
		$mbc_status 	= $_POST['mbc_status'];

		$q_counter 	= "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_mbcID='$mbc_id' and bma_bmhID='$bma_bmhID' order by bma_id desc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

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
		
		// echo '

		// 	<div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 500px;">
		// 		<ul class="list-group list-group-flush">
		// ';

			$q_ballocation = "SELECT * FROM budget_monthallocation WHERE bma_mbcID='$mbc_id' and bma_bmhID='$bma_bmhID' order by bma_id desc";
			$r_ballocation = mysqli_query($confinance,$q_ballocation) or die(mysql_error());
			$d_ballocation = mysqli_num_rows($r_ballocation);
			if($d_ballocation > 0 ){
				while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

					$bma_id 			= $d_ballocation['bma_id'];
					$bma_serial 		= $d_ballocation['bma_serial'];
					$bma_mbyID 			= $d_ballocation['bma_mbyID'];
					$bma_description 	= htmlspecialchars_decode($d_ballocation['bma_description'], ENT_QUOTES);
					$bma_quantity 		= $d_ballocation['bma_quantity'];
					$bma_unitprice 		= $d_ballocation['bma_unitprice'];
					$bma_status 		= $d_ballocation['bma_status'];
					$bma_createdBy 		= $d_ballocation['bma_createdBy'];
					$bma_total 			= $bma_quantity * $bma_unitprice;
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/budget.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$bma_createdBy'";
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

					$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
					$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
					$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
					if($d_budgetpayment > 0 ){
						while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
							$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
				    	}
					}else{
						$mby_particular = "ERROR";
					}

					if($bma_status === "pending"){
						$textcolor = "info";
					}else if($bma_status === "disapproved"){
						$textcolor = "danger";
					}else if($bma_status === "approved"){
						$textcolor = "success";
					}else{
						$textcolor = "success";
					}

					echo '
	                        
                        <div class="list-group-item nested-1"> 
                        	<div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex">
                                        <i class="ri-pushpin-2-fill fs-lg align-bottom text-'.$textcolor.' me-1"></i> 
                                        <label style="margin-top:3px;">'.ucwords(strtolower($mby_particular)).', Qty : '.$bma_quantity.'</label>
                                    </div>
                                </div>
                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" title="bah">
                                	'.number_format($bma_total,2).'
                               	</div>
                            </div>
                            <div class="list-group nested-list nested-sortable">
                                <div class="list-group-item nested-2">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex">
                                            	<i class="mdi mdi-checkbox-blank-circle font-size-11 text-'.$textcolor.' me-1"></i> 
                                            		'.$bma_description.', Amount : '.number_format($bma_unitprice,2).'
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                        	<div class="d-flex align-items-center">';

                                        		if($bma_status === "pending" || $bma_status === "hold"){

		                                    		if($mbc_status === "alteration"){

		                                    			echo '
							                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                            <a href="#" class="d-block text-body p-1 px-2"
									                            	id="edit*+*+*'.
										                            $bma_id.'*+*+*'.
										                            $mby_particular.'*+*+*'.
										                            $bma_description.'*+*+*'.
										                            $bma_quantity.'*+*+*'.
										                            $bma_unitprice.'*+*+*'.
										                            number_format($bma_total,2).'*+*+*'.
										                            $mbc_particular.'">
									                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                            </a>
									                        </div>

							                        	';

		                                    		}else{

		                                    			if($bcutoffDate >= $bcurrentDate){
			                                    			
			                                    			echo '

								                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
										                            <a href="#" class="d-block text-body p-1 px-2"
										                            	id="edit*+*+*'.
											                            $bma_id.'*+*+*'.
											                            $mby_particular.'*+*+*'.
											                            $bma_description.'*+*+*'.
											                            $bma_quantity.'*+*+*'.
											                            $bma_unitprice.'*+*+*'.
											                            number_format($bma_total,2).'*+*+*'.
											                            $mbc_particular.'">
										                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
										                            </a>
										                        </div>
										                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
										                            <a href="#" class="d-block text-body p-1 px-2"
										                            	id="remove*+*+*'.
											                            $bma_id.'*+*+*'.
											                            $mby_particular.'*+*+*'.
											                            $bma_description.'*+*+*'.
											                            $bma_quantity.'*+*+*'.
											                            $bma_unitprice.'*+*+*'.
											                            number_format($bma_total,2).'*+*+*'.
											                            $mbc_particular.'">
										                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
										                            </a>
										                        </div>

								                        	';

			                                    		}else{

			                                    			echo '

								                        		<div data-bs-toggle="tooltip" data-bs-placement="top">
										                            <a href="#" class="d-block text-body p-1 px-2"
										                            	id="cutoff*+*+*'.
											                            $bma_id.'*+*+*'.
											                            $mby_particular.'*+*+*'.
											                            $bma_description.'*+*+*'.
											                            $bma_quantity.'*+*+*'.
											                            $bma_unitprice.'*+*+*'.
											                            number_format($bma_total,2).'*+*+*'.
											                            $mbc_particular.'">
											                            <button type="button" class="btn btn-secondary btn-label right rounded-pill">
											                            	<i class="ri-scissors-cut-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Cut-off
											                            </button>
										                            </a>
										                        </div>

								                        	';

			                                    		}

		                                    		}

												}else if($bma_status === "disapproved"){

													// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
							                        //     <a href="#">
							                        //     	<button type="button" class="btn btn-danger btn-label right rounded-pill">
								                    //         	<i class="ri-close-line label-icon align-middle rounded-pill fs-lg ms-2"></i> 
								                    //         	Disapproved
								                    //         </button>
							                        //     </a>
							                        // </div>
													echo '

														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
								                            <a href="#" class="d-block text-body p-1 px-2">
								                            	<i class="ri-radio-button-line text-danger align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

												}else if($bma_status === "approved"){

													echo '

														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
								                            <a href="#" class="d-block text-body p-1 px-2">
								                            	<i class="ri-check-line text-success align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

													// echo '

													// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
								                    //         <a href="#">
								                    //         	<button type="button" class="btn btn-success btn-label right rounded-pill">
									                //             	<i class="ri-check-line label-icon align-middle rounded-pill fs-lg ms-2"></i> 
									                //             	Approved
									                //             </button>
								                    //         </a>
								                    //     </div>

							                    	// ';

												}

                                        	echo '
                                        	</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					';

					// echo '

					// 	<li class="list-group-item">
	                //         <div>
	                //             <div class="d-flex align-items-start">
	                //                 <div class="flex-grow-1">
	                //                     <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Transaction Type : '.$mby_particular.'</div>
	                //                 </div>
	                //                 <div class="flex-shrink-0">
	                //                     <p class="text-secondary fs-sm">'.number_format($bma_total,2).'</p>
	                //                 </div>
	                //             </div>

	                //             <div class="d-flex align-items-start">

	                //             	<div class="chat-user-img flex-shrink-0 me-3">
		            //                     <div class="avatar-xs">
					// 			            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
					// 			                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					// 			            </div>
		            //                     </div>
		            //                 </div>
		                                
	                //                 <div class="flex-grow-1 text-muted">
	                //                     <h5 class="fs-md mb-0">Descripiton : '.$bma_description.'</h5>
	                //                     <p class="mb-0">Quantity : '.$bma_quantity.' • UNITPRICE : '.number_format($bma_unitprice,2).'</p>
	                //                 </div>
	                //                 <div class="flex-shrink-0">
	                //                     <div class="hstack gap-3">';

	                //                     	if($bma_status === "pending" || $bma_status === "hold"){

	                //                     		if($mbc_status === "alteration"){

	                //                     			echo '
					// 	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
					// 			                            <a href="#" 
					// 			                            	id="edit*+*+*'.
					// 				                            $bma_id.'*+*+*'.
					// 				                            $mby_particular.'*+*+*'.
					// 				                            $bma_description.'*+*+*'.
					// 				                            $bma_quantity.'*+*+*'.
					// 				                            $bma_unitprice.'*+*+*'.
					// 				                            number_format($bma_total,2).'*+*+*'.
					// 				                            $mbc_particular.'">
					// 			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
					// 			                            </a>
					// 			                        </div>

					// 	                        	';

	                //                     		}else{

	                //                     			if($bcutoffDate >= $bcurrentDate){
		                                    			
		            //                         			echo '

					// 		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
					// 				                            <a href="#" 
					// 				                            	id="edit*+*+*'.
					// 					                            $bma_id.'*+*+*'.
					// 					                            $mby_particular.'*+*+*'.
					// 					                            $bma_description.'*+*+*'.
					// 					                            $bma_quantity.'*+*+*'.
					// 					                            $bma_unitprice.'*+*+*'.
					// 					                            number_format($bma_total,2).'*+*+*'.
					// 					                            $mbc_particular.'">
					// 				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
					// 				                            </a>
					// 				                        </div>
					// 				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
					// 				                            <a href="#" 
					// 				                            	id="remove*+*+*'.
					// 					                            $bma_id.'*+*+*'.
					// 					                            $mby_particular.'*+*+*'.
					// 					                            $bma_description.'*+*+*'.
					// 					                            $bma_quantity.'*+*+*'.
					// 					                            $bma_unitprice.'*+*+*'.
					// 					                            number_format($bma_total,2).'*+*+*'.
					// 					                            $mbc_particular.'">
					// 				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
					// 				                            </a>
					// 				                        </div>

					// 		                        	';

		            //                         		}else{

		            //                         			echo '

					// 		                        		<div data-bs-toggle="tooltip" data-bs-placement="top">
					// 				                            <a href="#" 
					// 				                            	id="cutoff*+*+*'.
					// 					                            $bma_id.'*+*+*'.
					// 					                            $mby_particular.'*+*+*'.
					// 					                            $bma_description.'*+*+*'.
					// 					                            $bma_quantity.'*+*+*'.
					// 					                            $bma_unitprice.'*+*+*'.
					// 					                            number_format($bma_total,2).'*+*+*'.
					// 					                            $mbc_particular.'">
					// 					                            <button type="button" class="btn btn-secondary btn-label right rounded-pill">
					// 					                            	<i class="ri-scissors-cut-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Cut-off
					// 					                            </button>
					// 				                            </a>
					// 				                        </div>

					// 		                        	';

		            //                         		}


	                //                     		}

		                                    		

					// 						}else if($bma_status === "disapproved"){

					// 							echo '

					// 	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
					// 		                            <a href="#">
					// 		                            	<button type="button" class="btn btn-danger btn-label right rounded-pill">
					// 			                            	<i class="ri-close-line label-icon align-middle rounded-pill fs-lg ms-2"></i> 
					// 			                            	Disapproved
					// 			                            </button>
					// 		                            </a>
					// 		                        </div>

					// 	                    	';

					// 						}else if($bma_status === "approved"){

					// 							echo '

					// 								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
					// 		                            <a href="#">
					// 		                            	<button type="button" class="btn btn-success btn-label right rounded-pill">
					// 			                            	<i class="ri-check-line label-icon align-middle rounded-pill fs-lg ms-2"></i> 
					// 			                            	Approved
					// 			                            </button>
					// 		                            </a>
					// 		                        </div>

					// 	                    	';

					// 						}

	                //                     echo '
	                //                     </div>
	                //                 </div>
	                //             </div>
	                //         </div>
	                //     </li>

					// ';
					
				}

			}else{

				echo '
					
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
                                    <p class="text-muted mb-0">We did not find any '.$mbc_particular.' in the List.</p>
                                </div>
                            </div>
				        </div>
				    </div>

				';

				// echo '
				// 	<li class="list-group-item">
	            //         <div>
				// 			<div class="card rounded-0 border-0 shadow-none mb-0">
			    //                 <div class="card-body text-center p-5">
	            //                     <div class="spinner-border text-success" role="status">
	            //                         <span class="visually-hidden">Loading...</span>
	            //                     </div>
	            //                     <div class="mt-4">
	            //                         <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
	            //                         <p class="text-muted mb-0">We did not find any '.$mbc_particular.' in the List.</p>
	            //                     </div>
	            //                 </div>
				// 	        </div>
				// 	    </div>
	            //     </li>

				// ';

			}

		
        echo '
        	</div>
        ';

	}


	if($master_key === 'idmonthlybudgetlistprintDetails'){

		$totalalloc 	= 0;
		$bmh_createdAt 	= date('F d, Y');
		$q_vwmbudget 	= "SELECT * FROM budget_monthheader WHERE bmh_id='$bma_bmhID'";
		$r_vwmbudget 	= mysqli_query($confinance,$q_vwmbudget) or die(mysql_error());
		$d_vwmbudget	= mysqli_num_rows($r_vwmbudget);
		if($d_vwmbudget > 0 ){
			while($d_vwmbudget = mysqli_fetch_assoc($r_vwmbudget)) {

				$bmh_id 		= $d_vwmbudget['bmh_id'];
				$bmh_compID 	= $d_vwmbudget['bmh_compID'];
				$bmh_branchID 	= $d_vwmbudget['bmh_branchID'];
				$bmh_depID 		= $d_vwmbudget['bmh_depID'];
				$bmh_position 	= $d_vwmbudget['bmh_position'];
				$bmh_status 	= $d_vwmbudget['bmh_status'];
				$bmh_month 		= date('F', mktime(0, 0, 0, $d_vwmbudget['bmh_month'], 10)); 
				$bmh_year 		= $d_vwmbudget['bmh_year'];
				$getFirstDay 	= date('Y-m-d', strtotime($bmh_year.'-'.$d_vwmbudget['bmh_month'].'-01'));
				$getLastDay 	= date("Y-m-t");
				$bmh_createdBy 	= $d_vwmbudget['bmh_createdBy'];
				$bmh_createdAt 	= date('F d, Y', strtotime($d_vwmbudget['bmh_createdAt']));
				$bmh_approvedBy = $d_vwmbudget['bmh_approvedBy'];
				$employeeName 	= "Admin";
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
                			and br.comp_id=com.comp_id and EmpID='$bmh_createdBy'";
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

				$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
							and bma_status='approved'"; 
				$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
				$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
				$totalalloc = $totalalloc + round($d_lbtotal[0],2);

				$q_company 	= "SELECT * FROM company WHERE comp_id='$bmh_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$companyName = $d_company['comp_name'];
					}
				}else{
					$companyName = "Unknown";
				}

				$q_branch 	= "SELECT * FROM branch WHERE branch_id='$bmh_branchID'";
				$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
				$d_branch 	= mysqli_num_rows($r_branch);
				if($d_branch > 0 ){
					while($d_branch = mysqli_fetch_assoc($r_branch)) {
						$branchName = $d_branch['branch_name'];
					}
				}else{
					$branchName = "Unknown";
				}


				$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_id='$bmh_depID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)) {
						$departmentName = $d_department['mdep_particular'];
					}
				}else{
					$departmentName = "Unknown";
				}

				$_SESSION['printbmh_id'] 		= $bmh_id;
				$_SESSION['printbmh_monthName'] = $bmh_month;
				$_SESSION['printbmh_year'] 		= $bmh_year;
				$_SESSION['printbmh_branchID'] 	= $branchName;
				$_SESSION['printbmh_compID'] 	= $companyName;
				$_SESSION['printbmh_depID'] 	= $departmentName;
				$_SESSION['printbmh_status'] 	= $bmh_status;
				$_SESSION['printbmh_monthNum'] 	= $d_vwmbudget['bmh_month'];
				$_SESSION['printbmh_createdBy'] = $employeeName;
				$_SESSION['printbmh_position'] 	= $bmh_position;
				$_SESSION['printbmhapprovedBy'] = $bmh_approvedBy;
				$_SESSION['printbudgetcreated'] = $bmh_createdAt;
				echo $bmh_month.''.$bmh_year;
				
			}

		}else{



		}

	}

	if($master_key === 'idpreviousbudgetcategorylist'){

		$mbc_id 		= $_POST['mbc_id'];
		$mbc_particular = $_POST['mbc_particular'];
		$currentMonth 	= date('m');
		$currentYear 	= date('Y');
		$minusMonth 	= $currentMonth - 1;
		$previouscount 	= 0;

		if($minusMonth == 0){

			$minusMonth = 12;
			$minusYear 	= $currentYear - 1;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}else{

			$minusYear 	= $currentYear;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}


		$q_counter 	= "SELECT COUNT(DISTINCT(bma_description)) FROM budget_monthallocation WHERE bma_mbcID='$mbc_id' and 
					DATE_FORMAT(bma_createdAt,'%Y-%m-%d')<='$getcurDate' and bma_createdBy='$bma_createdBy' 
					ORDER BY bma_modifiedAt DESC limit 0,10"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "260";
		}else if($counter <= 5){
			$height = $counter * 130;
		}else{
			$height = "560";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
		';
		
		// echo '

		// 	<div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 500px;">
		// 		<ul class="list-group list-group-flush">
		// ';

			// $q_dallocation 	= "SELECT DISTINCT(bma_description) FROM budget_monthallocation WHERE bma_mbcID='$mbc_id'";
			$q_dallocation 	= "SELECT DISTINCT(bma_description), bma_id FROM budget_monthallocation WHERE bma_mbcID='$mbc_id' and 
							DATE_FORMAT(bma_createdAt,'%Y-%m-%d')<='$getcurDate' and bma_createdBy='$bma_createdBy' 
							GROUP BY bma_description ORDER BY bma_modifiedAt DESC limit 0,10";
			$r_dallocation 	= mysqli_query($confinance,$q_dallocation) or die(mysql_error());
			$d_dallocation 	= mysqli_num_rows($r_dallocation);
			if($d_dallocation > 0 ){
				while($d_dallocation = mysqli_fetch_assoc($r_dallocation)) {

					$previouscount 		= $previouscount + 1;
					$bma_description 	= trim(htmlspecialchars($d_dallocation['bma_description'], ENT_QUOTES));
					$bma_id 			= $d_dallocation['bma_id'];

					$q_ballocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$bma_id' order by bma_modifiedAt desc limit 0,1";
					$r_ballocation = mysqli_query($confinance,$q_ballocation) or die(mysql_error());
					$d_ballocation = mysqli_num_rows($r_ballocation);
					if($d_ballocation > 0 ){
						while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

							$bma_id 			= $d_ballocation['bma_id'];
							$bma_serial 		= $d_ballocation['bma_serial'];
							$bma_mbyID 			= $d_ballocation['bma_mbyID'];
							$bma_description 	= htmlspecialchars_decode($d_ballocation['bma_description'], ENT_QUOTES);
							$bma_quantity 		= $d_ballocation['bma_quantity'];
							$bma_unitprice 		= $d_ballocation['bma_unitprice'];
							$bma_status 		= $d_ballocation['bma_status'];
							$bma_createdBy 		= $d_ballocation['bma_createdBy'];
							$bma_createdAt 		= $d_ballocation['bma_createdAt'];
							$bma_total 			= $bma_quantity * $bma_unitprice;
							$employeeName 		= "Admin";
							$imagesource 		= "../assets/images/hris.icon/budget.png";

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
			                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' 
			                			and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
			                			empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and EmpID='$bma_createdBy'";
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

							$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
							$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
							$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
							if($d_budgetpayment > 0 ){
								while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
									$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
						    	}
							}else{
								$mby_particular = "ERROR";
							}

							if($bma_status === "disapproved"){
								$bgcolor = "white";
								$textcolor 	= "danger";
							}else{
								$bgcolor 	= "white";
								$textcolor 	= "primary";
							}

							if($bcutoffDate >= $bcurrentDate){
								$checkerentry = "allowed";
							}else{
								$checkerentry = "cutoff";
							}

							echo '
	                        	<a href="#" 
	                        		id="'.$checkerentry.'*+*+*0*+*+*'.
		                            $mby_particular.'*+*+*'.
		                            $bma_description.'*+*+*'.
		                            $bma_quantity.'*+*+*'.
		                            $bma_unitprice.'*+*+*'.
		                            number_format($bma_total,2).'*+*+*'.
		                            $mbc_particular.'">
			                        <div class="list-group-item nested-1"> 
			                        	<div class="d-flex align-items-center">
			                                <div class="flex-grow-1">
			                                    <div class="d-flex">
			                                        <i class="ri-reply-fill fs-lg align-bottom text-'.$textcolor.' me-1"></i> 
			                                        <label style="margin-top:3px;">'.ucwords(strtolower($mby_particular)).', Qty : '.$bma_quantity.'</label>
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" title="bah">
			                                	'.number_format($bma_total,2).'
			                               	</div>
			                            </div>
			                            <div class="list-group nested-list nested-sortable">
			                                <div class="list-group-item nested-2">
			                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-'.$textcolor.' me-1"></i> 
			                                    '.$bma_description.'
			                                </div>
			                            </div>
			                        </div>
			                    </a>
							';

							// echo '

							// 	<li class="list-group-item bg-'.$bgcolor.'">
			                //         <div>
			                //         	<a href="#" 
			                //         		id="'.$checkerentry.'*+*+*0*+*+*'.
				            //                 $mby_particular.'*+*+*'.
				            //                 $bma_description.'*+*+*'.
				            //                 $bma_quantity.'*+*+*'.
				            //                 $bma_unitprice.'*+*+*'.
				            //                 number_format($bma_total,2).'*+*+*'.
				            //                 $mbc_particular.'"
				            //                 class="p-0" id="details">
				            //                 <div class="d-flex align-items-start">
				            //                     <div class="flex-grow-1">
				            //                         <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.'</div>
				            //                     </div>
				            //                     <div class="flex-shrink-0">
				            //                         <p class="text-secondary fs-sm">'.number_format($bma_total,2).'</p>
				            //                     </div>
				            //                 </div>

				            //                 <div class="d-flex align-items-start">
				            //                 	<div class="chat-user-img flex-shrink-0 me-3">
					        //                         <div class="avatar-xs">
							// 				            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							// 				                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							// 				            </div>
					        //                         </div>
					        //                     </div>
				            //                     <div class="flex-grow-1 text-muted">
				            //                         <p class="mb-0"><b>Descripiton</b> : '.$bma_description.'</p>
				            //                     </div>
				            //                 </div>
				            //             </a>
			                //         </div>
			                //     </li>

							// ';
							
						}

					}

				}
			}else{

				echo '
					
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
                                    <p class="text-muted mb-0">We did not find any '.$mbc_particular.' in the List.</p>
                                </div>
                            </div>
				        </div>
				    </div>

				';

				// echo '
				// 	<li class="list-group-item">
	            //         <div>
				// 			<div class="card rounded-0 border-0 shadow-none mb-0">
			    //                 <div class="card-body text-center p-5">
	            //                     <div class="spinner-border text-success" role="status">
	            //                         <span class="visually-hidden">Loading...</span>
	            //                     </div>
	            //                     <div class="mt-4">
	            //                         <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
	            //                         <p class="text-muted mb-0">We did not find any previous '.$mbc_particular.' in the List.</p>
	            //                     </div>
	            //                 </div>
				// 	        </div>
				// 	    </div>
	            //     </li>

				// ';

			}

		
        // echo '
        // 		</ul>
        // 	</div>
        // ';

		echo '
        	</div>
        ';

	}


	if($master_key === 'totalAllocationBudget'){

		$totalalloc = 0;
		$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bma_bmhID'"; 
		$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
		$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
		$totalalloc = number_format($d_lbtotal[0],2);
		echo $totalalloc;
	}

	if($master_key === 'modalpublishedbudgetallocationConfirmationEvent'){

		$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bma_bmhID'"; 
		$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
		$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
		$totalalloc = round($d_lbtotal[0],2);

		$q_upallocation = "UPDATE budget_monthheader SET bmh_status='published', bmh_modifiedBy='$bma_modifiedBy', 
						bmh_modifiedAt='$bma_modifiedAt' WHERE bmh_id='$bma_bmhID'";
		$r_upallocation = mysqli_query($confinance,$q_upallocation) or die(mysql_error());

		// echo $bma_bmhID;

		$mbpn_serial 	= 'mbpn'.substr(uniqid(), 5, 8);
		$q_inmbnotification = "INSERT INTO notification_monthlybudgetproposal VALUES(null,'$mbpn_serial','$bcurrentcompID','$bcurrentbranch',
							'$bcurrentdepID','$bma_bmhID','$totalalloc','0','$bma_createdAt','0','$bma_createdAt','$bma_createdBy',
							'$bma_createdAt')";
		$r_inmbnotification = mysqli_query($confinance,$q_inmbnotification) or die(mysql_error());
		$_SESSION['bmh_id'] = "";
		echo "Successfully Published!";

	}
	

	include("conn_close.php");
	
 ?>