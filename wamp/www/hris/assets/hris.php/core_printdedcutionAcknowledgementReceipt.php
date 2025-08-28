<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$pout_dfoID 		= $_SESSION['printfoID'];
	$EmpName 			= $_SESSION['printEmpName'];
	$companyID 			= $_SESSION['headercompID'];

	if($master_key === 'showlistofmasterfileacknowledgementeceipt'){

		$activecounter 	= 0;

		$q_ddforout = "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_id='$pout_dfoID' and 
					dfo.dfo_mdfoID=mdfo.mdfo_id order by dfo.dfo_periodDate desc";
        $r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
        $d_ddforout = mysqli_num_rows($r_ddforout);
        if($d_ddforout > 0 ){
            while($d_ddforout = mysqli_fetch_assoc($r_ddforout)) {

            	$mdfo_id 			= $d_ddforout['mdfo_id'];
            	$showperiodDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_periodDate'])));
            	$showstartedDate 	= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_startedDate'])));
	            $showendedDate 		= strtoupper(date('M d, Y', strtotime($d_ddforout['dfo_endedDate'])));
            	$mdfo_particular 	= strtoupper(htmlspecialchars_decode($d_ddforout['mdfo_particular'], ENT_QUOTES));
            	$dfo_particular 	= htmlspecialchars_decode($d_ddforout['dfo_particular'], ENT_QUOTES);
            	$dfo_balance 		= number_format($d_ddforout['dfo_balance'], 2);
            	$dfo_totalAmount 	= number_format($d_ddforout['dfo_totalAmount'], 2);

            	if($mdfo_id == 14){
					$periodCover 	= $showperiodDate;
					$pcDetails 		= "Penalty :";
				}else{
					$periodCover 	= $showstartedDate.' - '.$showendedDate;
					$pcDetails 		= "Loan Amount :";
				}

            	$particularheader 	= $mdfo_particular.', '.$dfo_particular.' * RANGE : '.$periodCover.' * '.$pcDetails.' '.$dfo_totalAmount;
            }
        }else{
        	$particularheader 	= "UNKNOWN";
        	$dfo_balance 		= "UNKNOWN";
        	$dfo_totalAmount 	= 0;
        }

		echo '

			<div class="mt-4 mb-2">
                <div class="alert alert-secondary mb-0 text-center">
                    <span class="fw-semibold">PARTICULAR:</span>
                    <span >'.strtoupper($particularheader).'</span>
                </div>
            </div>

			<div class="table-responsive mt-2">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <td width="15%">AR#</td>
                            <td class="text-center" width="10%">AR DATE</td>
                            <td class="text-end">MAKER</td>
                            <td class="text-center" width="8%">CATEGORY</td>
                            <td class="text-end" width="10%">TO DEDUCT</td>
                            <td class="text-end" width="10%">DEDUCTED</td>
                            <td class="text-end" width="10%">BALANCE</td>
                        </tr>
                    </thead>
                    <tbody>';

				        $q_arpydeductio = "SELECT * FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID'";
						$r_arpydeductio = mysqli_query($conhris,$q_arpydeductio) or die(mysql_error());
						$d_arpydeductio = mysqli_num_rows($r_arpydeductio);
						if($d_arpydeductio > 0 ){
							while($d_arpydeductio = mysqli_fetch_assoc($r_arpydeductio)) {

								$pout_arnumber 		= $d_arpydeductio['pout_arnumber'];
								$pout_periodPayroll = date('M d, Y', strtotime($d_arpydeductio['pout_periodPayroll']));
								$pout_todeduct 		= $d_arpydeductio['pout_todeduct'];
								$pout_deducted 		= $d_arpydeductio['pout_deducted'];
								$pout_balance 		= $d_arpydeductio['pout_balance'];
								$pout_status 		= $d_arpydeductio['pout_status'];
								$pout_category 		= $d_arpydeductio['pout_category'];
								$pout_createdBy 	= $d_arpydeductio['pout_createdBy'];

								$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$pout_createdBy'";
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
									    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

									}
								}

								if($pout_status === "active"){

									if($pout_category === "manual"){
										$tablecolor = "table-dark";
										$categorynm = "manual";
									}else if($pout_category === "admin"){
										$tablecolor = "table-dark";
										$categorynm = "admin";
									}else if($pout_category === "pass"){
										$tablecolor = "table-info";
										$categorynm = "passed";
										$pout_deducted 	= 0;
									}else{
										$tablecolor = "table-success";
										$categorynm = "deducted";
									}

								}else{

									$tablecolor = "table-danger";
									$categorynm = "inactive";
									
								}

									

								echo '
									<tr class="'.$tablecolor.'">
										<td>'.strtoupper($pout_arnumber).'</td>
										<td class="text-center">'.strtoupper($pout_periodPayroll).'</td>
						                <td class="text-end">'.strtoupper($memployeeName).'</td>
						                <td class="text-center">'.strtoupper($categorynm).'</td>
						                <td class="text-end">'.number_format($pout_todeduct,2).'</td>
						                <td class="text-end">'.number_format($pout_deducted,2).'</td>
						                <td class="text-end">'.number_format($pout_balance,2).'</td>
						            </tr>
								';
								

							}
						}else{

							echo '
								<tr>
									<td colspan="6" class="text-center">* No Acknowledgement Receipt *</td>
									<td class="text-end">'.$dfo_totalAmount.'</td>
						        </tr>
							';

						}

                    echo '
                    </tbody>
                </table>
            </div>
		';

		

	}


	include("conn_close.php");
	
 ?>