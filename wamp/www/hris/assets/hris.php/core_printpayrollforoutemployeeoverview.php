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

	if($master_key === 'showlistofforoutdeductionsummary'){

		$counter 			= 0;
		$totalAmount 		= 0;
		$payrollperiodStart = date('Y-m-d', strtotime($_SESSION['payrollperiodStart']));
		$payrollperiodEnd 	= date('Y-m-d', strtotime($_SESSION['payrollperiodEnd']));
		$selectedcompID 	= $_SESSION['deductioncompID'];
		$deductionID 		= $_SESSION['deductionID'];

		$resperiondDay		= date('d', strtotime($payrollperiodEnd));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($payrollperiodEnd));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($payrollperiodEnd)));
		}

		$weeknumber 	= date('w', strtotime($resperiondpyDate));
		if($weeknumber == 0){
			$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($resperiondpyDate)));
		}else{
			$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
		}

		echo '<thead class="table-dark">
				<tr>
					<td>EMPLOYEE</td>
					<td>COMPANY & BRANCH</td>
					<td class="text-end" style="width:20%">AMOUNT</td>';
		echo '</tr>
			</thead>
			<tbody class="list">';

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, payroll_deductionsinout as pout, deduction_forinout as dfo 
							WHERE me.EmpID=dfo.dfo_EmpID and me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and dfo.dfo_mdfoID='$deductionID' and dfo.dfo_id=pout.pout_dfoID and 
							pout.pout_compID IN ('$selectedcompID')and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' 
							and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd' 
							order by com.comp_id asc, br.branch_name asc, me.LName asc";

				$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				$d_memployee = mysqli_num_rows($r_memployee);
				if($d_memployee > 0 ){
					while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						$counter 		= $counter + 1;
						$companyName 	= ucwords(strtolower($d_memployee['comp_name']));
						$branchName 	= ucwords(strtolower($d_memployee['branch_name']));
						$pout_deducted 	= round($d_memployee['pout_deducted'],2);
						$totalAmount 	= $totalAmount + $pout_deducted;
						if($d_memployee['MName'] === ""){
							$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
						}else{
							$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						}
						$memployeeName 	= str_replace("-", " - ", $memployeeName);
					    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

						if($d_memployee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
						}
						$memployeeName = $memployeeName.''.$CallSign;

						echo '<tr>';
							echo '<td class="">'.$memployeeName.'</td>';
							echo '<td class="">'.$companyName.', '.$branchName.'</td>';
							echo '<td class="text-end">'.number_format($pout_deducted,2).'</td>';
						echo '</tr>';
					}
				}

				if($counter == 0){
					echo '<tr>';
						echo '<td class="text-center" colspan="3">No Available For out Deductions</td>';
					echo '</tr>';
				}

		echo '</tbody>';

		echo '*+*+*';

		echo '
            <tr class="border-bottom border-bottom-dashed fs-15">
                <td scope="row">TOTAL DEDUCTIONS</td>
                <th class="text-end">'.number_format($totalAmount,2).'</th>
            </tr>
        ';
		
        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

	}

	include("conn_close.php");
	
 ?>