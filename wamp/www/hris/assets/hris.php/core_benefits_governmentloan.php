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
	$dfo_createdBy 	= $_SESSION['hris_EmpID'];
	$dfo_createdAt	= date('Y/m/d H:i:s');
	$dfo_modifiedBy = $_SESSION['hris_EmpID'];
	$dfo_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'idDeductionforOutlist'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];
		$periodYear = $_POST["periodYear"];
		$q_ddforout = "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE 
					('$periodYear' BETWEEN DATE_FORMAT(dfo.dfo_startedDate,'%Y') and DATE_FORMAT(dfo.dfo_endedDate,'%Y')) and 
					dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID=mdfo.mdfo_id and mdfo.mdfo_privilege='hrhealthbenefits' and mdfo_id IN (7,11) 
					order by dfo.dfo_periodDate desc";
        $r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
        $d_ddforout = mysqli_num_rows($r_ddforout);
        if($d_ddforout > 0 ){
            while($d_ddforout = mysqli_fetch_assoc($r_ddforout)) {

                $dfo_id 			= $d_ddforout['dfo_id'];
                $dfo_serial 		= strtoupper($d_ddforout['dfo_serial']);
                $dfo_EmpID 			= $d_ddforout['dfo_EmpID'];
                $dfo_mdfoID 		= $d_ddforout['dfo_mdfoID'];
                $dfo_periodDate 	= date('d M, Y', strtotime($d_ddforout['dfo_periodDate']));
                $dfo_startedDate 	= date('d M, Y', strtotime($d_ddforout['dfo_startedDate']));
                $dfo_endedDate 		= date('d M, Y', strtotime($d_ddforout['dfo_endedDate']));

                $showperiodDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_periodDate'])));
                $showstartedDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_startedDate'])));
                $showendedDate 		= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_endedDate'])));

                $dfo_particular 	= htmlspecialchars_decode($d_ddforout['dfo_particular'], ENT_QUOTES);
                $dfo_totalTerm 		= $d_ddforout['dfo_totalTerm'];
                $dfo_totalAmount 	= $d_ddforout['dfo_totalAmount'];
                $dfo_totalDeduct 	= $d_ddforout['dfo_totalDeduct'];
                $dfo_balance 		= $d_ddforout['dfo_balance'];
                $dfo_status 		= $d_ddforout['dfo_status'];
                $dfo_createdBy 		= $d_ddforout['dfo_createdBy'];
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $q_mdeductionOUT = "SELECT * FROM masterfile_deductionout WHERE mdfo_id='$dfo_mdfoID'";
				$r_mdeductionOUT = mysqli_query($conhris,$q_mdeductionOUT) or die(mysql_error());
				$d_mdeductionOUT = mysqli_num_rows($r_mdeductionOUT);
				if($d_mdeductionOUT > 0 ){
					while($d_mdeductionOUT = mysqli_fetch_assoc($r_mdeductionOUT)) {
						$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionOUT['mdfo_particular'], ENT_QUOTES));
					}
				}else{
					$mdfo_particular = "UNKNOWN";
				}

                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$dfo_createdBy'";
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

				$gettransac = 0;

				$q_pydinouttotal = "SELECT SUM(pout_deducted), COUNT(pout_deducted) FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id'"; 
				$r_pydinouttotal = mysqli_query($conhris,$q_pydinouttotal) or die(mysql_error());
				$d_pydinouttotal = mysqli_fetch_row($r_pydinouttotal);
				if($d_pydinouttotal[0] === ""){
					$getbalance = round($dfo_totalAmount, 2);
					$gettransac = $d_pydinouttotal[1];
				}else{
					$getbalance = round($dfo_totalAmount, 2) - round($d_pydinouttotal[0], 2);
					$gettransac = $d_pydinouttotal[1];
				}

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> '.
                                    	$mdfo_particular.'
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">T-Date: '.strtoupper($showperiodDate).'</p>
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
                                    <h5 class="fs-md mb-0">Particular : '.$dfo_particular.', '.$showstartedDate.' - '.$showendedDate.'</h5>
                                    <p class="mb-0">Loanable Amount: <b class="text-dark">'.number_format($dfo_totalAmount,2).'</b> • Deduction per QUINCENA: <b class="text-dark">'.number_format($dfo_totalDeduct,2).'</b></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3 ">';

                                    	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Balance">
							                    <a href="#" class="text-dark"
							                    	id="print*+*+*'.
							                    	$dfo_id.'*+*+*'.
							                    	$mdfo_particular.'*+*+*'.
							                    	$dfo_periodDate.'*+*+*'.
							                    	$dfo_startedDate.'*+*+*'.
							                    	$dfo_endedDate.'*+*+*'.
							                    	$dfo_particular.'*+*+*'.
							                    	$dfo_totalTerm.'*+*+*'.
							                    	$dfo_totalAmount.'*+*+*'.
							                    	$dfo_totalDeduct.'*+*+*'.
							                    	$gettransac.'" >
							                    	<b class="text-dark me-2">'.number_format($getbalance,2).'</b>
							                    	<i class="ri-printer-line text-success align-bottom"></i>
							                    </a>
							                </div>
	                                	';

                                    	if($configCategory === "superadministrator" || $gettransac == 0){

	                                    	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                    <a href="#" 
								                    	id="edit*+*+*'.
								                    	$dfo_id.'*+*+*'.
								                    	$mdfo_particular.'*+*+*'.
								                    	$dfo_periodDate.'*+*+*'.
								                    	$dfo_startedDate.'*+*+*'.
								                    	$dfo_endedDate.'*+*+*'.
								                    	$dfo_particular.'*+*+*'.
								                    	$dfo_totalTerm.'*+*+*'.
								                    	$dfo_totalAmount.'*+*+*'.
								                    	$dfo_totalDeduct.'*+*+*'.
								                    	$gettransac.'" >
								                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

	                                		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$dfo_id.'*+*+*'.
								                    	$mdfo_particular.'*+*+*'.
								                    	$dfo_periodDate.'*+*+*'.
								                    	$dfo_startedDate.'*+*+*'.
								                    	$dfo_endedDate.'*+*+*'.
								                    	$dfo_particular.'*+*+*'.
								                    	$dfo_totalTerm.'*+*+*'.
								                    	$dfo_totalAmount.'*+*+*'.
								                    	$dfo_totalDeduct.'*+*+*'.
								                    	$gettransac.'" >
								                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

		                                }else{
		                                	if($getbalance > 0.5){

		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$dfo_id.'*+*+*'.
									                    	$mdfo_particular.'*+*+*'.
									                    	$dfo_periodDate.'*+*+*'.
									                    	$dfo_startedDate.'*+*+*'.
									                    	$dfo_endedDate.'*+*+*'.
									                    	$dfo_particular.'*+*+*'.
									                    	$dfo_totalTerm.'*+*+*'.
									                    	$dfo_totalAmount.'*+*+*'.
									                    	$dfo_totalDeduct.'*+*+*'.
									                    	$gettransac.'" >
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

		                                	}
		                                }


                                    	// if($dfo_modifiedBy === $datenow){

                                    	// 	echo '
		                                // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								        //             <a href="#" 
								        //             	id="edit*+*+*'.
								        //             	$dfo_id.'*+*+*'.
								        //             	$dfo_periodDate.'*+*+*'.
								        //             	$dfo_totalAmount.'*+*+*'.
								        //             	$dfo_particular.'*+*+*'.
								        //             	$dfo_EmpIDFirst.'*+*+*'.
								        //             	$memployeeNameFirst.'*+*+*'.
								        //             	$dfo_EmpIDSecond.'*+*+*'.
								        //             	$memployeeNameSecond.'*+*+*'.
								        //             	$dfo_memoNumber.'*+*+*'.
								        //             	$dfo_EmpID.'*+*+*'.
								        //             	$dfo_totalAmountWrd.'*+*+*'.
								        //             	$dfo_particularWrd.'*+*+*'.
								        //             	$dfo_periodDateExt.'">
								        //             	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								        //             </a>
								        //         </div>
		                                // 	';

                                    	// }

	                                	// echo '
	                                	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Waiver & Quitclaim">
							            //         <a href="#" 
							            //         	id="printwaiver*+*+*'.
							            //         	$dfo_id.'*+*+*'.
							            //         	$dfo_periodDate.'*+*+*'.
							            //         	$dfo_totalAmount.'*+*+*'.
							            //         	$dfo_particular.'*+*+*'.
							            //         	$dfo_EmpIDFirst.'*+*+*'.
							            //         	$memployeeNameFirst.'*+*+*'.
							            //         	$dfo_EmpIDSecond.'*+*+*'.
							            //         	$memployeeNameSecond.'*+*+*'.
							            //         	$dfo_memoNumber.'*+*+*'.
							            //         	$dfo_EmpID.'*+*+*'.
							            //         	$dfo_totalAmountWrd.'*+*+*'.
							            //         	$dfo_particularWrd.'*+*+*'.
								        //             $dfo_periodDateExt.'">
							            //         	<i class="ri-printer-line text-success align-bottom me-1"></i>
							            //         </a>
							            //     </div>
	                                	// ';

	                                	// echo '
	                                	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Authority & Consent">
							            //         <a href="#" 
							            //         	id="printauthority*+*+*'.
							            //         	$dfo_id.'*+*+*'.
							            //         	$dfo_periodDate.'*+*+*'.
							            //         	$dfo_totalAmount.'*+*+*'.
							            //         	$dfo_particular.'*+*+*'.
							            //         	$dfo_EmpIDFirst.'*+*+*'.
							            //         	$memployeeNameFirst.'*+*+*'.
							            //         	$dfo_EmpIDSecond.'*+*+*'.
							            //         	$memployeeNameSecond.'*+*+*'.
							            //         	$dfo_memoNumber.'*+*+*'.
							            //         	$dfo_EmpID.'*+*+*'.
							            //         	$dfo_totalAmountWrd.'*+*+*'.
							            //         	$dfo_particularWrd.'*+*+*'.
								        //             $dfo_periodDateExt.'">
							            //         	<i class="ri-printer-line text-primary align-bottom me-1"></i>
							            //         </a>
							            //     </div>
	                                	// ';

	                                	// if($configCategory === "superadministrator"){

	                                	// 	echo '
		                                // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								        //             <a href="#" 
								        //             	id="edit*+*+*'.
								        //             	$dfo_id.'*+*+*'.
								        //             	$dfo_periodDate.'*+*+*'.
								        //             	$dfo_totalAmount.'*+*+*'.
								        //             	$dfo_particular.'*+*+*'.
								        //             	$dfo_EmpIDFirst.'*+*+*'.
								        //             	$memployeeNameFirst.'*+*+*'.
								        //             	$dfo_EmpIDSecond.'*+*+*'.
								        //             	$memployeeNameSecond.'*+*+*'.
								        //             	$dfo_memoNumber.'*+*+*'.
								        //             	$dfo_EmpID.'*+*+*'.
								        //             	$dfo_totalAmountWrd.'*+*+*'.
								        //             	$dfo_particularWrd.'*+*+*'.
								        //             	$dfo_periodDateExt.'">
								        //             	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								        //             </a>
								        //         </div>
		                                // 	';

                                    	// 	echo '
		                                // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								        //             <a href="#" 
								        //             	id="remove*+*+*'.
								        //             	$dfo_id.'*+*+*'.
								        //             	$dfo_periodDate.'*+*+*'.
								        //             	$dfo_totalAmount.'*+*+*'.
								        //             	$dfo_particular.'*+*+*'.
								        //             	$dfo_EmpIDFirst.'*+*+*'.
								        //             	$memployeeNameFirst.'*+*+*'.
								        //             	$dfo_EmpIDSecond.'*+*+*'.
								        //             	$memployeeNameSecond.'*+*+*'.
								        //             	$dfo_memoNumber.'*+*+*'.
								        //             	$dfo_EmpID.'*+*+*'.
								        //             	$dfo_totalAmountWrd.'*+*+*'.
								        //             	$dfo_particularWrd.'*+*+*'.
								        //             	$dfo_periodDateExt.'">
								        //             	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								        //             </a>
								        //         </div>
		                                // 	';

                                    	// }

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
				<li class="list-group-item border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Hooray ! "</h5>
                                    <p class="text-muted mb-0">we did not find any Government Loan in Year <b class="text-dark">'.$periodYear.'</b> under your Name.</p>
                                </div>
                            </div>
				        </div>
				    </div>
                </li>

			';


        }


	}

	if($master_key === 'idDeductionforOutModalConfirmationEvent'){
		
		$dfo_id 			= $_POST["dfo_id"];
		$dfo_EmpID 			= $_POST["dfo_EmpID"];
		$dfo_mdfoID 		= $_POST["dfo_mdfoID"];
		$dfo_periodDate 	= date("Y-m-d", strtotime($_POST["dfo_periodDate"]));
		$dfo_startedDate 	= date("Y-m-d", strtotime($_POST["dfo_startedDate"]));
		$dfo_endedDate 		= date("Y-m-d", strtotime($_POST["dfo_endedDate"]));
		$dfo_particular 	= trim(htmlspecialchars($_POST["dfo_particular"], ENT_QUOTES));
		$dfo_totalTerm 		= $_POST["dfo_totalTerm"];
		$dfo_totalAmount 	= $_POST["dfo_totalAmount"];
		$dfo_totalDeduct 	= $_POST["dfo_totalDeduct"];
		$dfo_serial 		= 'gov'.substr(uniqid(), 5, 8);
		
		if($dfo_id == 0){

			$q_ddforout = "SELECT COUNT(*) FROM deduction_forinout WHERE dfo_mdfoID='$dfo_mdfoID' and dfo_totalAmount='$dfo_totalAmount' 
						and dfo_totalDeduct='$dfo_totalDeduct' and dfo_totalTerm='$dfo_totalTerm' and dfo_EmpID='$dfo_EmpID' and 
						dfo_particular='$dfo_particular'"; 
			$r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
			$d_ddforout = mysqli_fetch_row($r_ddforout);

			if($d_ddforout[0] == 0){
				$q_imddforout 	= "INSERT INTO deduction_forinout VALUES(null,'$dfo_serial','$dfo_EmpID','$dfo_mdfoID','0','$dfo_periodDate',
								'$dfo_startedDate','$dfo_endedDate','$dfo_particular','$dfo_totalTerm','$dfo_totalAmount','$dfo_totalDeduct',
								'$dfo_totalAmount','ongoing','$dfo_createdBy','$dfo_createdAt','$dfo_modifiedBy','$dfo_modifiedAt')";
				$r_imddforout 	= mysqli_query($conhris,$q_imddforout) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upddforout 	= "UPDATE deduction_forinout SET dfo_mdfoID='$dfo_mdfoID', dfo_periodDate='$dfo_periodDate', 
							dfo_startedDate='$dfo_startedDate', dfo_endedDate='$dfo_endedDate', dfo_particular='$dfo_particular', 
							dfo_totalTerm='$dfo_totalTerm', dfo_totalAmount='$dfo_totalAmount', dfo_totalDeduct='$dfo_totalDeduct', 
							dfo_balance='$dfo_totalAmount', dfo_modifiedBy='$dfo_modifiedBy', dfo_modifiedAt='$dfo_modifiedAt' 
							WHERE dfo_id ='$dfo_id'";
			$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'idDeductionforOutModalRemoveEvent'){

		$dfo_id 		= $_POST["dfo_id"];
		$q_delddforout 	= "DELETE FROM deduction_forinout WHERE dfo_id='$dfo_id'";
		$r_delddforout 	= mysqli_query($conhris,$q_delddforout) or die(mysql_error());
		echo "Successfully Deleted!";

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

	if($master_key === 'idDeductionforOutlistprint'){

		$_SESSION['lpdfo_id'] 				=  $_POST["dfo_id"];
		$_SESSION['lpdfo_periodDate'] 		=  strtoupper(date('d M, Y', strtotime($_POST["dfo_periodDate"])));
		$_SESSION['lpdfo_totalAmount'] 		=  $_POST["dfo_totalAmount"];
		$_SESSION['lpdfo_particular'] 		=  $_POST["dfo_particular"];
		$_SESSION['lpdfo_EmpIDFirst'] 		=  $_POST["dfo_EmpIDFirst"];
		$_SESSION['lpmemployeeNameFirst'] 	=  $_POST["memployeeNameFirst"];
		$_SESSION['lpdfo_EmpIDSecond'] 		=  $_POST["dfo_EmpIDSecond"];
		$_SESSION['lpmemployeeNameSecond'] 	=  $_POST["memployeeNameSecond"];
		$_SESSION['lpdfo_memoNumber'] 		=  $_POST["dfo_memoNumber"];
		$_SESSION['lpdfo_EmpID'] 			=  $_POST["dfo_EmpID"];
		$_SESSION['lpcompName'] 			=  $_POST["compName"];
		$_SESSION['lpidEmpFullName'] 		=  $_POST["idEmpFullName"];
		$_SESSION['lpdfo_totalAmountWrd'] 	=  $_POST["dfo_totalAmountWrd"];
		$_SESSION['lpdfo_particularWrd'] 	=  $_POST["dfo_particularWrd"];
		$_SESSION['lpdfo_periodDateExt'] 	=  strtoupper($_POST["dfo_periodDateExt"]);
		$_SESSION['lpcurrentAddress'] 		=  strtoupper($_POST["currentAddress"]);
		
		echo "Successfully Printable!";

	}

	include("conn_close.php");
	
 ?>