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
	$printbranchKey 	= $_SESSION['printbranchKey'];
	$printbranchID 		= $_SESSION['printbranchID'];
	$config_category 	= $_SESSION['config_category'];

	
	if($master_key === 'branchEmployeelist'){
		echo $printbranchKey.' '.$printbranchID;
		$counter 	= 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
					and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and br.branch_id='$printbranchID' and me.me_mecID='1'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {
				$counter 	= $counter + 1;
				$EmpName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.substr($d_employee['MName'],0,1).'.';
				$PosName 	= $d_employee['mpos_particular'];
				$hiredDate 	= strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate'])));
				$BirthDay 	= date('M-d-Y', strtotime($d_employee['me_birthDate']));
				$RateID 	= $d_employee['me_emprID'];
				$me_appID 	= $d_employee['me_appID'];
				$me_empwsID = $d_employee['me_empwsID'];

				$q_empRate 	= "SELECT * from employmentrate WHERE empr_id='$RateID'";
				$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
				$d_empRate 	= mysqli_num_rows($r_empRate);
				if($d_empRate > 0 ){
					while($d_empRate = mysqli_fetch_assoc($r_empRate)){
						$empr_period 	= $d_empRate['empr_period'];
						$empr_basic 	= number_format($d_empRate['empr_basic'], 2);
						$RateInformation = $empr_period.' : '.$empr_basic;
					}
				}else{
					$RateInformation = "Unknown";
				}

				$q_workStatus 	= "SELECT * from employmentworkstatus as empws, masterfile_employmenttype as met WHERE empws.empws_metID=met.met_id and 
								empws.empws_id='$me_empwsID' and met.met_status='active'";
				$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
				$d_workStatus 	= mysqli_num_rows($r_workStatus);
				if($d_workStatus > 0 ){
					while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
						$workStatusType = strtoupper($d_workStatus['met_particular']);
					}
				}else{

					$workStatusType = "Unknown";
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
					}
				}else{
					$AllowanceInformation = "No Allowances";
				}


				echo '<tr>';
						echo '<td>'.$counter.'.</td>';
						echo '<td>'.strtoupper($EmpName).'</td>';
						echo '<td class="text-center">'.strtoupper($PosName).'</td>';
						echo '<td class="text-center">'.strtoupper($hiredDate).'</td>';
						echo '<td class="text-center">'.strtoupper($BirthDay).'</td>';
						echo '<td class="text-center">'.$workStatusType.'</td>';

						// if($config_category === "internalaudit" || $config_category === "internalauditHead"){

						// 	echo '<td class="text-center"> • </td>';
						// 	echo '<td class="text-center"> • </td>';

						// }else{

						// 	echo '<td class="text-center">'.$RateInformation.'</td>';
						// 	echo '<td class="text-center">'.$AllowanceInformation.'</td>';
							
						// }
						
				echo '</tr>';
			}
		}
		

	}
	


	include("conn_close.php");
	
 ?>