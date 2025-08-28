<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$dateONLY 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'listofmasterfileARdeductions'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		echo '

			<div class="col-lg-12">
				<div class="card card-secondary">
	                <div class="card-body">
	                    <div class="d-flex align-items-center">
	                        <div class="flex-shrink-0">
	                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
	                        </div>
	                        <div class="flex-grow-1 ms-3">
	                            <p class="card-text"><span class="fw-medium">Payroll Deductions<br/>Acknowledgement Receipt Monitoring</p>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
		';

		$counter 	= 0;
		$q_ddforout = "SELECT * FROM deduction_forinout WHERE dfo_status='ongoing' order by dfo_startedDate desc";
		$r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
		$d_ddforout = mysqli_num_rows($r_ddforout);
		if($d_ddforout > 0 ){
			while($d_ddforout = mysqli_fetch_assoc($r_ddforout)) {

				$counter 		= $counter + 1;
				$dfo_id			= $d_ddforout['dfo_id'];
				$dfo_EmpID		= $d_ddforout['dfo_EmpID'];
				$dfo_balance	= $d_ddforout['dfo_balance'];
				$loanAmount		= $d_ddforout['dfo_totalAmount'];
				$tDeducitons	= round($d_ddforout['dfo_totalDeduct'],2);
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$dfo_EmpID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}
						$getName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
						$me_emprID 	= $d_employee['me_emprID'];

					}
				}else{

					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$me_emprID 		= 0;

				}

				$q_pyddinout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id' and 
								pout_status='active'"; 
				$r_pyddinout 	= mysqli_query($conhris,$q_pyddinout) or die(mysql_error());
				$d_pyddinout 	= mysqli_fetch_row($r_pyddinout);
				$dfo_balance 	= round($loanAmount,2) - round($d_pyddinout[0],2);
				if($dfo_balance <= 0.9){
					$dfo_balance 	= 0;
					$dfo_status 	= "paid";
				}else{
					$dfo_balance 	= round($dfo_balance, 2);
					$dfo_status 	= "ongoing";
				}

				// legit code here
				$q_uppyiout = "UPDATE payroll_deductionsinout SET pout_balance='$dfo_balance', pout_modifiedAt='$createdAt' WHERE pout_dfoID='$dfo_id' 
							order by pout_periodPayroll desc limit 1";
				$r_uppyiout = mysqli_query($conhris,$q_uppyiout) or die(mysql_error());

				$q_upddfout = "UPDATE deduction_forinout SET dfo_balance='$dfo_balance', dfo_status='$dfo_status' WHERE dfo_id='$dfo_id'";
				$r_upddfout = mysqli_query($conhris,$q_upddfout) or die(mysql_error());

				// for tesing codes here
				// $counter = 0;
				// $pout_id = 0;
				// $pout_balance 		= round($dfo_balance + $tDeducitons,2);
				// $q_poutdeductions 	= "SELECT * FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id' order by pout_periodPayroll desc limit 2";
				// $r_poutdeductions 	= mysqli_query($conhris,$q_poutdeductions) or die(mysql_error());
				// $d_poutdeductions 	= mysqli_num_rows($r_poutdeductions);
				// if($d_poutdeductions > 0 ){
				// 	while($d_poutdeductions = mysqli_fetch_assoc($r_poutdeductions)) {
				// 		$counter 		= $counter +  1;
				// 		$pout_id 		= $d_poutdeductions['pout_id'];
				// 		if($counter == 2){
				// 			$q_uppyiout = "UPDATE payroll_deductionsinout SET pout_balance='$pout_balance', pout_modifiedAt='$createdAt' WHERE 
				// 						pout_id='$pout_id'";
				// 			$r_uppyiout = mysqli_query($conhris,$q_uppyiout) or die(mysql_error());
				// 		}
				// 	}
				// }

				echo '
					<div class="col-lg-12">
						<div class="card card-success">
			                <div class="card-body">
			                    <div class="d-flex align-items-center">
			                        <div class="flex-shrink-0">
			                            <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                        </div>
			                        <div class="flex-grow-1 ms-3">
			                            <p class="card-text"><span class="fw-medium">'.$dfo_id.' * '.strtoupper($getName).'</span><br/>Balance : '.number_format($dfo_balance,2).'</p>
			                        </div>
			                    </div>
			                </div>
			            </div>
			        </div>
				';
			
			}
		}

		if($counter == 0){

			echo '

				<div class="card bg-success text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Acknowledgement Receipt</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}
	}

	include("conn_close.php");
	
 ?>