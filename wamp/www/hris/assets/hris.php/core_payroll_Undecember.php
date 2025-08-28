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
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$periodYear 	= date('Y');


	if($master_key === 'listofmasterfilebasicsalary'){

		$tkc_periodYear = $_POST["pcperiodYear"];
		$totalnetpay 	= 0;

		echo '

			<thead class="text-muted">
                <tr class="table-dark">
                    <td scope="col" class="">Month</td>
                    <td scope="col" class="text-end" style="width: 20%">Quincena</td>
                    <td scope="col" class="text-end" style="width: 20%">EoM</td>
                    <td scope="col" class="text-end" style="width: 20%">Total</td>
                </tr>
            </thead>
            <tbody class="">

		';

		for ($i = 1; $i <= 12; $i++) {

        	$month 		= date('F', mktime(0, 0, 0, $i, 10));
        	
        	echo '
				<tr class="border-top border-dashed">
		            <td class="">'.strtoupper($month).'</td>';

		            $counter 			= 0;
		            $gettempTotal 		= 0;

		            $q_cntthirthenmonth = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE pmbs_EmpID='$hris_EmpID' and pmbs_payrollYear='$tkc_periodYear' 
										and pmbs_payrollMonth='$i' and pmbs_status IN ('closed','manual') order by pmbs_payrollDate asc"; 
					$r_cntthirthenmonth = mysqli_query($conhris,$q_cntthirthenmonth) or die(mysql_error());
					$d_cntthirthenmonth = mysqli_fetch_row($r_cntthirthenmonth);

					if($d_cntthirthenmonth[0] == 1){

						$q_pthirtheenmonth 	= "SELECT * FROM payroll_monthlybasicsalary WHERE pmbs_EmpID='$hris_EmpID' and pmbs_payrollYear='$tkc_periodYear' 
											and pmbs_payrollMonth='$i' and pmbs_status IN ('closed','manual') order by pmbs_payrollDate asc";
						$r_pthirtheenmonth 	= mysqli_query($conhris,$q_pthirtheenmonth) or die(mysql_error());
						$d_pthirtheenmonth 	= mysqli_num_rows($r_pthirtheenmonth);
						if($d_pthirtheenmonth > 0 ){
							while($d_pthirtheenmonth = mysqli_fetch_assoc($r_pthirtheenmonth)) {
								$counter 			= $counter + 1;
								$pmbs_payrollDate 	= $d_pthirtheenmonth['pmbs_payrollDate'];
								$pmbs_payrollMonth 	= $d_pthirtheenmonth['pmbs_payrollMonth'];
								$pmbs_amount 		= round($d_pthirtheenmonth['pmbs_amount'],2);
								$getPayrollDay 		= date('d', strtotime($pmbs_payrollDate));
								$gettempTotal 		= $gettempTotal + $pmbs_amount;

								if($getPayrollDay == 15){
									echo '<td class="text-end" style="width:15%">0.00</td>';
									echo '<td class="text-end" style="width:15%">'.number_format($pmbs_amount,2).'</td>';
								}else{
									echo '<td class="text-end" style="width:15%">'.number_format($pmbs_amount,2).'</td>';
									echo '<td class="text-end" style="width:15%">0.00</td>';
								}
								

							}
						}


					}else if($d_cntthirthenmonth[0] == 2){

						$q_pthirtheenmonth 	= "SELECT * FROM payroll_monthlybasicsalary WHERE pmbs_EmpID='$hris_EmpID' and pmbs_payrollYear='$tkc_periodYear' 
											and pmbs_payrollMonth='$i' and pmbs_status IN ('closed','manual') order by pmbs_payrollDate asc";
						$r_pthirtheenmonth 	= mysqli_query($conhris,$q_pthirtheenmonth) or die(mysql_error());
						$d_pthirtheenmonth 	= mysqli_num_rows($r_pthirtheenmonth);
						if($d_pthirtheenmonth > 0 ){
							while($d_pthirtheenmonth = mysqli_fetch_assoc($r_pthirtheenmonth)) {
								$counter 			= $counter + 1;
								$pmbs_payrollDate 	= $d_pthirtheenmonth['pmbs_payrollDate'];
								$pmbs_payrollMonth 	= $d_pthirtheenmonth['pmbs_payrollMonth'];
								$pmbs_amount 		= round($d_pthirtheenmonth['pmbs_amount'],2);
								$getPayrollDay 		= date('d', strtotime($pmbs_payrollDate));
								$gettempTotal 		= $gettempTotal + $pmbs_amount;

								echo '<td class="text-end" style="width:15%">'.number_format($pmbs_amount,2).'</td>';

							}
						}

					}

					$totalnetpay = $totalnetpay + $gettempTotal;
					
					if($counter == 0){
						echo '<td class="text-end" style="width:15%">0.00</td>';
						echo '<td class="text-end" style="width:15%">0.00</td>';
					}

		            echo '
		            <td class="text-end" style="width:15%">'.number_format($gettempTotal,2).'</td>
		        </tr>
		    ';

        }

        echo '</tbody>';

        echo '*+*+*';

        $getestimatedTotal = $totalnetpay / 12;

        echo number_format($getestimatedTotal,2);
			

	}



	if($master_key === 'periodcoverhistoryDetails'){

		$_SESSION['pypsEmployeeID'] 	= $_SESSION['hris_EmpID'];
		$_SESSION['pypsEmployeeAppID'] 	= $_SESSION['applicant_id'];
		$_SESSION['pypsEmployeeName'] 	= ucwords(strtolower($_SESSION['hris_fullname']));
		$_SESSION['pypspayrollStart'] 	= $_POST["payrollStart"];
		$_SESSION['pypspayrollEnd'] 	= $_POST["payrollEnd"];
		$_SESSION['pypspayrollDate'] 	= $_POST["payrollEnd"];
		$_SESSION['payrollmmecID'] 		= $_POST["payrollmmecID"];
		$_SESSION['headercompID'] 		= $_SESSION['company_id'];
		$_SESSION['headerbranchID'] 	= $_SESSION['branch_id'];
		echo "success";

	}

	if($master_key === 'modalprintindividualattlogconfirmation'){

		$_SESSION['pypcEmployeeID'] 	= $_SESSION['hris_EmpID'];
		$_SESSION['pypcEmployeeAppID'] 	= $_SESSION['applicant_id'];
		$_SESSION['pypcEmployeeName'] 	= ucwords(strtolower($_SESSION['hris_fullname']));
		$_SESSION['pypcpayrollStart'] 	= $_POST["payrollStart"];
		$_SESSION['pypcpayrollEnd'] 	= $_POST["payrollEnd"];
		$_SESSION['pypcpayrollDate'] 	= $_POST["payrollEnd"];
		$_SESSION['payrollmmecID'] 		= $_POST["payrollmmecID"];
		$_SESSION['headercompID'] 		= $_SESSION['company_id'];
		$_SESSION['headerbranchID'] 	= $_SESSION['branch_id'];
		echo "success";

	}

	include("conn_close.php");
	
 ?>