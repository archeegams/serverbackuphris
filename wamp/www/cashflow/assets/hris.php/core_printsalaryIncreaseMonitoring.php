<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$branchSalaryIncrase 	= $_SESSION['branchSalaryIncrase'];
	$config_category 	= $_SESSION['config_category'];


	if($master_key === 'branchEmployeelist'){
		$counter 	= 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,21)
					and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and br.branch_id='$branchSalaryIncrase' and me.me_mecID='1'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$allowanceAmount = 0;
				$counter 	= $counter + 1;
				$EmpName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.substr($d_employee['MName'],0,1).'.';
				$PosName 	= $d_employee['mpos_particular'];
				$hiredDate 	= strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate'])));
				$BirthDay 	= date('M-d-Y', strtotime($d_employee['me_birthDate']));
				$RateID 	= $d_employee['me_emprID'];
				$me_appID 	= $d_employee['me_appID'];

				$branch_baID 	= $d_employee['branch_baID'];

				$q_branchArea 	= "SELECT * from brancharea WHERE ba_id='$branch_baID'";
				$r_branchArea 	= mysqli_query($conhris,$q_branchArea) or die(mysql_error());
				$d_branchArea 	= mysqli_num_rows($r_branchArea);
				if($d_branchArea > 0 ){
					while($d_branchArea = mysqli_fetch_assoc($r_branchArea)){
						$ba_minimum 	= $d_branchArea['ba_minimum'];
						$ba_increase 	= $d_branchArea['ba_increase'];
					}
				}else{
					$ba_minimum 	= 0;
					$ba_increase 	= 0;
				}

				$q_empRate 	= "SELECT * from employmentrate WHERE empr_id='$RateID'";
				$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
				$d_empRate 	= mysqli_num_rows($r_empRate);
				if($d_empRate > 0 ){
					while($d_empRate = mysqli_fetch_assoc($r_empRate)){
						$empr_period 	= $d_empRate['empr_period'];
						$empr_basic 	= number_format($d_empRate['empr_basic'], 2);
						$RateInformation = $empr_period.' : '.$empr_basic;
						if($empr_period === "Daily Rate"){

							$newRate 		= ($ba_minimum / $d_empRate['empr_basic']) * $ba_increase;
							$newBasicRate 	= $d_empRate['empr_basic'] + $newRate;

						}else if($empr_period === "Package Rate"){

							$newRateTemp 	= ($d_empRate['empr_basic'] / 313) * 12;
							$newRate 		= ($ba_minimum / $newRateTemp) * $ba_increase;
							$newBasicRate 	= $newRateTemp + $newRate;

						}else if($empr_period === "Hourly Rate"){

							$newRateTemp 	= $d_empRate['empr_basic'] * 8;
							$newRate 		= ($ba_minimum / $newRateTemp) * $ba_increase;
							$newBasicRate 	= $newRateTemp + $newRate;

						}else{
							$newRate 		= 0;
							$newBasicRate 	= 0;
						}

						$newBasicMonthly 	= ($newBasicRate * 313) / 12;

					}
				}else{
					$RateInformation 	= "Unknown";
					$newRate 			= 0;
					$newBasicRate 		= 0;
					$newBasicMonthly 	= 0;
				}

				$AllowanceInformation = "";
				$q_empAllowance = "SELECT * from employmentallowances as empa, masterfile_allowancestype as mac WHERE 
								empa.empa_appID='$me_appID' and empa.empa_status='active' and empa.empa_macID=mac.mac_ID";
				$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());
				$d_empAllowance = mysqli_num_rows($r_empAllowance);
				if($d_empAllowance > 0 ){
					while($d_empAllowance = mysqli_fetch_assoc($r_empAllowance)){
						$mac_particular 		= $d_empAllowance['mac_particular'];
						$empa_amount 			= number_format($d_empAllowance['empa_amount'], 2);
						$AllowanceInformation 	= $AllowanceInformation.''.$mac_particular.' : '.$empa_amount.' • ';
						$allowanceAmount 		= $allowanceAmount + $d_empAllowance['empa_amount'];
					}
				}else{
					$AllowanceInformation 	= "No Allowances";
				}

				$totalAmount = $newBasicMonthly + $allowanceAmount;

				echo '<tr>';
						echo '<td class="text-center">'.$counter.'.</td>';
						echo '<td>'.strtoupper($EmpName).'</td>';
						echo '<td>'.strtoupper($PosName).'</td>';
						echo '<td class="text-center">'.strtoupper($hiredDate).'</td>';
						// echo '<td class="text-center">'.strtoupper($BirthDay).'</td>';
						echo '<td class="text-center">'.$RateInformation.'</td>';
						echo '<td class="text-center">'.$AllowanceInformation.'</td>';
						echo '<td class="text-center">'.number_format($allowanceAmount,2).'</td>';
						echo '<td class="text-center">'.number_format($newRate,2).'</td>';
						echo '<td class="text-center">'.number_format($newBasicRate,2).'</td>';
						echo '<td class="text-center">'.number_format($newBasicMonthly,2).'</td>';
						echo '<td class="text-center">'.number_format($totalAmount,2).'</td>';
				echo '</tr>';
			}
		}
		

	}

	if($master_key === 'printsalaryIncreaseMonitoringDetails'){

		$q_branch 	= "SELECT * from branch as br, company as comp WHERE br.branch_id='$branchSalaryIncrase' and br.comp_id=comp.comp_id";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)){
				$comp_name 		= strtoupper($d_branch['comp_name']);
				$branch_name 	= strtoupper($d_branch['branch_name']);
				$branch_baID 	= $d_branch['branch_baID'];
			}
		}else{
			$comp_name 		= "Unknown";
			$branch_name 	= "Unknown";
			$branch_baID 	= 0;
		}

		$q_branchArea 	= "SELECT * from brancharea WHERE ba_id='$branch_baID'";
		$r_branchArea 	= mysqli_query($conhris,$q_branchArea) or die(mysql_error());
		$d_branchArea 	= mysqli_num_rows($r_branchArea);
		if($d_branchArea > 0 ){
			while($d_branchArea = mysqli_fetch_assoc($r_branchArea)){
				$ba_minimum 	= $d_branchArea['ba_minimum'];
				$ba_increase 	= $d_branchArea['ba_increase'];
			}
		}else{
			$ba_minimum 	= 0;
			$ba_increase 	= 0;
		}

		echo $comp_name.', '.$branch_name.' • BASIC : '.number_format($ba_minimum, 2).' INCREASE : '.number_format($ba_increase, 2);

	}
	


	include("conn_close.php");
	
 ?>