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

	if($master_key === 'showlistofmasterfileemployeeconverter'){

		$payrollperiodStart = date('Y-m-d', strtotime($_SESSION['payrollperiodStart']));
		$payrollperiodEnd 	= date('Y-m-d', strtotime($_SESSION['payrollperiodEnd']));
		$payrollcompanyID 	= $_SESSION['payrollcompanyID'];
		$payrollcompanyName = $_SESSION['payrollcompanyName'];
		$payrollpaymentID 	= $_SESSION['payrollpaymentID'];
		$payrollpaymentDesc = $_SESSION['payrollpaymentDesc'];
		$payrollCategory = $_SESSION['payrollCategory'];
		$payrollAmount 		= $_SESSION['payrollAmount'];
		$payrollCategory 	= $_SESSION['payrollCategory'];

		$resperiondDay		= date('d', strtotime($payrollperiodEnd));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($payrollperiodEnd));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($payrollperiodEnd)));
		}
		$weeknumber 	= date('w', strtotime($resperiondpyDate));
		if($payrollpaymentID == 3){
			if($weeknumber == 0){
				$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}else{
			if($weeknumber == 0 || $weeknumber == 6){
				$payrollDate = date('Y-m-d', strtotime('last Friday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}

		$q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_id='$payrollpaymentID'";
		$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
		$d_mconverter 	= mysqli_num_rows($r_mconverter);
		if($d_mconverter > 0 ){
			while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {
				$mbn_format = $d_mconverter['mbn_format'];
			}
		}else{
			$mbn_format = "Unknown";
		}

		echo '<thead class="table-dark">
                <tr>
                    <td width="2%" class="text-center">#</td>
                    <td>EMPLOYEE</td>
					<td>COMPANY & BRANCH</td>
					<td>F.0 DESCRIPTION</td>
					<td class="text-end" style="width:20%">AMOUNT</td>
                </tr>
            </thead>
            <tbody>';

		$counter 		= 0;
		$totalAmount 	= 0;

		if($payrollCategory === "admin"){

			$get_branchid = '';
			$q_sbranch = "SELECT * FROM company WHERE comp_id='$payrollcompanyID' or comp_linkID='$payrollcompanyID'";
			$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
			$d_sbranch = mysqli_num_rows($r_sbranch);
			if($d_sbranch > 0 ){
				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

					$comp_id 	= $d_sbranch['comp_id'];
					$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('main','affiliateadmin') and 
								branch_baID='1' and branch_status='active' order by branch_id asc";
					$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
					$d_branch 	= mysqli_num_rows($r_branch);
					if($d_branch > 0 ){
						while($d_branch = mysqli_fetch_assoc($r_branch)) {
							$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
				    	}
					}
				}
			}
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, payroll_deductionsinout as pout, deduction_forinout as dfo, 
						masterfile_deductionout as mdfo WHERE me.EmpID=dfo.dfo_EmpID and me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and dfo.dfo_id=pout.pout_dfoID and mdfo.mdfo_id=dfo.dfo_mdfoID and mdfo.mdfo_category='forout' and 
						pout.pout_branchID IN ('$selected_id') and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' 
						and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd' 
						order by com.comp_id asc, br.branch_name asc, me.LName asc";

			$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee = mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$counter 		= $counter + 1;
					$dfo_mdfoID 	= $d_memployee['dfo_mdfoID'];
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_memployee['mdfo_particular'], ENT_QUOTES));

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
						echo '<td class="text-center">'.$counter.'.</td>';
						echo '<td class="">'.$memployeeName.'</td>';
						echo '<td class="">'.$companyName.', '.$branchName.'</td>';
						echo '<td class="">'.$mdfo_particular.'</td>';
						echo '<td class="text-end" style="width: 10%">'.number_format($pout_deducted,2).'</td>';
					echo '</tr>';
				}
			}

			if($counter == 0){
				echo '<tr>';
					echo '<td class="text-center" colspan="5">No Available For out Deductions</td>';
				echo '</tr>';
			}

			echo '</tbody>';
			echo '*+*+*';
			echo '
	            <tr class="border-top border-top-dashed fs-15">
	                <td scope="row">TOTAL AMOUNT</td>
	                <th class="text-end">'.number_format($totalAmount,2).'</th>
	            </tr>
	        ';
	        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
	        echo '*+*+*'.date('Ymd', strtotime($payrollDate));


	    }else if($payrollCategory === "cdobranch"){

	    	$get_branchid = '';
			$q_sbranch = "SELECT * FROM company WHERE comp_id='$payrollcompanyID' or comp_linkID='$payrollcompanyID'";
			$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
			$d_sbranch = mysqli_num_rows($r_sbranch);
			if($d_sbranch > 0 ){
				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

					$comp_id 	= $d_sbranch['comp_id'];
					$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
								branch_baID='1' and branch_status='active' order by branch_id asc";
					$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
					$d_branch 	= mysqli_num_rows($r_branch);
					if($d_branch > 0 ){
						while($d_branch = mysqli_fetch_assoc($r_branch)) {
							$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
				    	}
					}
					// $get_branchid = $get_branchid.', '.$d_sbranch['comp_id'];
				}
			}
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, payroll_deductionsinout as pout, deduction_forinout as dfo, 
						masterfile_deductionout as mdfo WHERE me.EmpID=dfo.dfo_EmpID and me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and dfo.dfo_id=pout.pout_dfoID and mdfo.mdfo_id=dfo.dfo_mdfoID and mdfo.mdfo_category='forout' and 
						pout.pout_branchID IN ('$selected_id') and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' 
						and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd' 
						order by com.comp_id asc, br.branch_name asc, me.LName asc";

			$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee = mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$counter 		= $counter + 1;
					$dfo_mdfoID 	= $d_memployee['dfo_mdfoID'];
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_memployee['mdfo_particular'], ENT_QUOTES));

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
						echo '<td class="text-center">'.$counter.'.</td>';
						echo '<td class="">'.$memployeeName.'</td>';
						echo '<td class="">'.$companyName.', '.$branchName.'</td>';
						echo '<td class="">'.$mdfo_particular.'</td>';
						echo '<td class="text-end" style="width: 10%">'.number_format($pout_deducted,2).'</td>';
					echo '</tr>';
				}
			}

			if($counter == 0){
				echo '<tr>';
					echo '<td class="text-center" colspan="5">No Available For out Deductions</td>';
				echo '</tr>';
			}

			echo '</tbody>';
			echo '*+*+*';
			echo '
	            <tr class="border-top border-top-dashed fs-15">
	                <td scope="row">TOTAL AMOUNT</td>
	                <th class="text-end">'.number_format($totalAmount,2).'</th>
	            </tr>
	        ';
	        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
	        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

	   	}else if($payrollCategory === "provincialbranch"){

	   		$get_branchid = '';
			$q_sbranch = "SELECT * FROM company WHERE comp_id='$payrollcompanyID' or comp_linkID='$payrollcompanyID'";
			$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
			$d_sbranch = mysqli_num_rows($r_sbranch);
			if($d_sbranch > 0 ){
				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

					$comp_id 	= $d_sbranch['comp_id'];
					$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
								branch_baID!=1 and branch_status='active' order by branch_id asc";
					$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
					$d_branch 	= mysqli_num_rows($r_branch);
					if($d_branch > 0 ){
						while($d_branch = mysqli_fetch_assoc($r_branch)) {
							$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
				    	}
					}
				}
			}
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, payroll_deductionsinout as pout, deduction_forinout as dfo, 
						masterfile_deductionout as mdfo WHERE me.EmpID=dfo.dfo_EmpID and me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and dfo.dfo_id=pout.pout_dfoID and mdfo.mdfo_id=dfo.dfo_mdfoID and mdfo.mdfo_category='forout' and 
						pout.pout_branchID IN ('$selected_id') and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' 
						and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd' 
						order by com.comp_id asc, br.branch_name asc, me.LName asc";

			$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee = mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$counter 		= $counter + 1;
					$dfo_mdfoID 	= $d_memployee['dfo_mdfoID'];
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_memployee['mdfo_particular'], ENT_QUOTES));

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
						echo '<td class="text-center">'.$counter.'.</td>';
						echo '<td class="">'.$memployeeName.'</td>';
						echo '<td class="">'.$companyName.', '.$branchName.'</td>';
						echo '<td class="">'.$mdfo_particular.'</td>';
						echo '<td class="text-end" style="width: 10%">'.number_format($pout_deducted,2).'</td>';
					echo '</tr>';
				}
			}

			if($counter == 0){
				echo '<tr>';
					echo '<td class="text-center" colspan="5">No Available For out Deductions</td>';
				echo '</tr>';
			}

			echo '</tbody>';
			echo '*+*+*';
			echo '
	            <tr class="border-top border-top-dashed fs-15">
	                <td scope="row">TOTAL AMOUNT</td>
	                <th class="text-end">'.number_format($totalAmount,2).'</th>
	            </tr>
	        ';
	        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
	        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

		}else{
			
			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, payroll_deductionsinout as pout, deduction_forinout as dfo, 
						masterfile_deductionout as mdfo WHERE me.EmpID=dfo.dfo_EmpID and me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and dfo.dfo_id=pout.pout_dfoID and mdfo.mdfo_id=dfo.dfo_mdfoID and mdfo.mdfo_category='forout' and 
						pout.pout_compID='$payrollcompanyID' and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' 
						and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd' 
						order by com.comp_id asc, br.branch_name asc, me.LName asc";

			$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee = mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$counter 		= $counter + 1;
					$dfo_mdfoID 	= $d_memployee['dfo_mdfoID'];
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_memployee['mdfo_particular'], ENT_QUOTES));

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
						echo '<td class="text-center">'.$counter.'.</td>';
						echo '<td class="">'.$memployeeName.'</td>';
						echo '<td class="">'.$companyName.', '.$branchName.'</td>';
						echo '<td class="">'.$mdfo_particular.'</td>';
						echo '<td class="text-end" style="width: 10%">'.number_format($pout_deducted,2).'</td>';
					echo '</tr>';
				}
			}

			if($counter == 0){
				echo '<tr>';
					echo '<td class="text-center" colspan="5">No Available For out Deductions</td>';
				echo '</tr>';
			}

			echo '</tbody>';
			echo '*+*+*';
			echo '
	            <tr class="border-top border-top-dashed fs-15">
	                <td scope="row">TOTAL AMOUNT</td>
	                <th class="text-end">'.number_format($totalAmount,2).'</th>
	            </tr>
	        ';
	        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
	        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

		}


	}

	include("conn_close.php");
	
 ?>