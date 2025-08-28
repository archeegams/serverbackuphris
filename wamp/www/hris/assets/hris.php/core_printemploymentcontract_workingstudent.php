<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime			= date('Y/m/d H:i:s');
	$datenow 				= date('Y-m-d');
	$master_key 			= $_POST["master_key"];
	$config_area 			= $_SESSION['config_area'];
	$hris_EmpID 			= $_SESSION['hris_EmpID'];
	$hris_yearhired 		= $_SESSION['hris_yearhired'];
	$hris_empstatus 		= $_SESSION['hris_empstatus'];
	$printidEmpsID 			= $_SESSION['printidEmpsID'];
	$printmet_particular 	= $_SESSION['printmet_particular'];
	$printempws_metID 		= $_SESSION['printempws_metID'];

	function numberToWords($num) {

	    $ones = array(
	        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
	        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
	        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
	        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
	        18 => 'Eighteen', 19 => 'Nineteen'
	    );
	    $tens = array(
	        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
	        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
	    );
	    $hundreds = array('Hundred', 'Thousand', 'Million', 'Billion', 'Trillion', 'Quadrillion');

	    $num = number_format($num, 2, ".", ",");
	    $num_arr = explode(".", $num);
	    $wholenum = $num_arr[0];
	    $decnum = $num_arr[1];
	    $whole_arr = array_reverse(explode(",", $wholenum));
	    krsort($whole_arr);
	    $rettxt = "";
	    foreach ($whole_arr as $key => $i) {

	    	$y = ltrim($i,"0");
	    	if($y != ""){

	    		if($y < 20){
		    		$rettxt .= $ones[$y];
		    	} elseif ($y < 100) {
		    	    $rettxt .= $tens[substr($y, 0, 1)];
		    	    if(substr($y, 1, 1) != 0){
		            	$rettxt .= "-" . $ones[substr($y, 1, 1)];
		            }
		        } else {
		            $rettxt .= $ones[substr($y, 0, 1)] . " " . $hundreds[0] . " ";
		            $z = ltrim(substr($y, 1),"0");
		            if($z < 20){
		    			$rettxt .= $ones[$z];
			    	} elseif ($z < 100) {
			    	    $rettxt .= $tens[substr($z, 0, 1)];
			    	    if(substr($z, 1, 1) != 0){
			            	$rettxt .= "-" . $ones[substr($z, 1, 1)];
			            }
			        }
		        }

	    	}
		    	
	        if ($key > 0) {
	            $rettxt .= " " . $hundreds[$key] . " ";
	        }
	    }
	    $rettxt .= " Pesos";
	    $decnum = ltrim($decnum,"0");
	    if ($decnum > 0) {
	        $rettxt .= " and ";
	        if ($decnum < 20) {
	            $rettxt .= $ones[$decnum];
	        } elseif ($decnum < 100) {
	            $rettxt .= $tens[substr($decnum, 0, 1)];
	            $rettxt .= "-" . $ones[substr($decnum, 1, 1)];
	        }
	        $rettxt .= " Centavos";
	    }
	    return $rettxt;

	}

	if($master_key === 'getEmploymentContract'){

		$q_workStatus = "SELECT * from employmentworkstatus WHERE empws_id='$printidEmpsID'";
		$r_workStatus = mysqli_query($conhris,$q_workStatus) or die(mysql_error());
		$d_workStatus = mysqli_num_rows($r_workStatus);
		if($d_workStatus > 0 ){
			while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {

				$empws_appID 	= ucwords(strtolower($d_workStatus['empws_appID']));
				$periodStart 	= date("F d, Y", strtotime($d_workStatus['empws_periodStart']));
				$periodEnd 		= date("F d, Y", strtotime($d_workStatus['empws_periodEnd']));
				$empws_metID 	= $d_workStatus['empws_metID'];
				$empws_createdBy 	= $d_workStatus['empws_createdBy'];
				$empws_periodStart 	= date("Y-m-d", strtotime($d_workStatus['empws_periodStart']));

				if($printempws_metID == 4){

					$empr_mrtID = 2;

				}else{

					$empr_mrtID = 1;

				}

				$q_memploymenttype 	= "SELECT * from masterfile_employmenttype WHERE met_id='$printempws_metID'";
				$r_memploymenttype 	= mysqli_query($conhris,$q_memploymenttype) or die(mysql_error());
				$d_memploymenttype 	= mysqli_num_rows($r_memploymenttype);
				if($d_memploymenttype > 0 ){
					while($d_memploymenttype = mysqli_fetch_assoc($r_memploymenttype)) {
						$met_particular 	= $d_memploymenttype['met_particular'];
					}
				}else{
					$met_particular		= "UNKNOWN";
				}

				$q_empDesignation 	= "SELECT * from employmentdesignation WHERE empd_appID='$empws_appID' and 
									empd_effectiveDate>='$empws_periodStart' order by empd_effectiveDate asc limit 0,1";
				$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
				$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
				if($d_empDesignation > 0 ){
					while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {
						$empd_mposID 	= $d_empDesignation['empd_mposID'];
						$empd_branchID 	= $d_empDesignation['empd_branchID'];
					}
				}else{
					$empd_mposID 	= 0;
					$empd_branchID 	= 0;
				}

				$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				$d_position = mysqli_num_rows($r_position);
				if($d_position > 0 ){
					while($d_position = mysqli_fetch_assoc($r_position)) {
						$empPosition = strtoupper($d_position['mpos_particular']);
					}
				}else{
					$empPosition = "UNKNOWN";
				}

				$q_compBranch 	= "SELECT * from company as comp, branch as br WHERE comp.comp_id=br.comp_id and br.branch_id='$empd_branchID'";
				$r_compBranch 	= mysqli_query($conhris,$q_compBranch) or die(mysql_error());
				$d_compBranch 	= mysqli_num_rows($r_compBranch);
				if($d_compBranch > 0 ){
					while($d_compBranch = mysqli_fetch_assoc($r_compBranch)) {
						$comp_id 		= $d_compBranch['comp_id'];
						$comp_name 		= strtoupper($d_compBranch['comp_name']);
						$branch_name 	= strtoupper($d_compBranch['branch_name']);
					}
				}else{
					$comp_id 		= 0;
					$comp_name 		= "UNKNOWN";
					$branch_name 	= "UNKNOWN";
				}

				$src = "../../../motormate_hrms/dist/header/".$comp_id.".png";
				if (@getimagesize($src)) {
					$headerLink = "../../../motormate_hrms/dist/header/".$comp_id.".png";
				}else{
					$headerLink = "../../../motormate_hrms/dist/header/1.png";
				}

				// if($comp_id == 3){
				// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_cdo2cycles.png";
				// }else if($comp_id == 15){
				// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_mbc.png";
				// }else{
				// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_motormate.png";
				// }

				$q_empmaker = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and me.EmpID='$empws_createdBy' order by me.EmpID asc";
				$r_empmaker = mysqli_query($conhris,$q_empmaker) or die(mysql_error());
				$d_empmaker = mysqli_num_rows($r_empmaker);
				if($d_empmaker > 0 ){
					while($d_empmaker = mysqli_fetch_assoc($r_empmaker)) {
						if($d_empmaker['MName'] === ""){

							$empmakerName = htmlspecialchars_decode($d_empmaker['FName'], ENT_QUOTES).' '.htmlspecialchars_decode($d_empmaker['LName'], ENT_QUOTES);
						}else{
							$empmakerName = htmlspecialchars_decode($d_empmaker['FName'], ENT_QUOTES).' '.substr($d_empmaker['MName'], 0,1).'. '.htmlspecialchars_decode($d_empmaker['LName'], ENT_QUOTES);
						}
						$empmakerPosition = strtoupper($d_empmaker['mpos_particular']);
					}
				}else{
					$empmakerName 		= "HR NAME";
					$empmakerPosition 	= "HR POSITION";
				}


				// $q_empmaker = "SELECT * FROM masterfile_employee WHERE EmpID='$empws_createdBy'";
				// $r_empmaker = mysqli_query($conhris,$q_empmaker) or die(mysql_error());
				// $d_empmaker = mysqli_num_rows($r_empmaker);
				// if($d_empmaker > 0 ){
				// 	while($d_empmaker = mysqli_fetch_assoc($r_empmaker)) {
				// 		if($d_empmaker['MName'] === ""){

				// 			$empmakerName = htmlspecialchars_decode($d_empmaker['FName'], ENT_QUOTES).' '.htmlspecialchars_decode($d_empmaker['LName'], ENT_QUOTES);
				// 		}else{
				// 			$empmakerName = htmlspecialchars_decode($d_empmaker['FName'], ENT_QUOTES).' '.substr($d_empmaker['MName'], 0,1).'. '.htmlspecialchars_decode($d_empmaker['LName'], ENT_QUOTES);
				// 		}
				// 	}
				// }else{
				// 	$empmakerName 	= "";
				// }

				$q_empRate 	= "SELECT * from employmentrate WHERE empr_appID='$empws_appID' and empr_mrtID='$empr_mrtID' and 
							empr_periodDate='$empws_periodStart'";
				$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
				$d_empRate 	= mysqli_num_rows($r_empRate);
				if($d_empRate > 0 ){
					while($d_empRate = mysqli_fetch_assoc($r_empRate)) {
						$empr_period 	= ucwords($d_empRate['empr_period']);
						// $empr_basic  	= numberToWords($d_empRate['empr_basic']).' ('.number_format($d_empRate['empr_basic'],2).')';
						$empr_basic  	= number_format($d_empRate['empr_basic'],2);
					}
				}else{
					$empr_period 	= "Rate";
					$empr_basic		= 0;
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empws_appID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$currentAddress = "";
						if($d_employee['MName'] === ""){
							$idHiredName = htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES).' '.htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);

							;
						}else{
							$idHiredName = htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES).' '.substr($d_employee['MName'], 0,1).'. '.htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
						}
						// $idHiredName 	= strtoupper($d_employee['FName'].' '.substr($d_employee['MName'], 0,1).'. '.$d_employee['LName']);
						$empLastName 	= ucwords(strtolower($d_employee['LName']));
						// $empHiredDate 	= strtoupper(date("YMd", strtotime($d_employee['emps_periodDate'])));
						// $comp_id 		= $d_employee['comp_id'];
						// $comp_name 		= $d_employee['comp_name'];
						$me_salutation 	= $d_employee['me_salutation'];
						// $empd_mposID 	= $d_employee['empd_mposID'];
						$idHiredAddress = $d_employee['C_AddressBlkSt'].', '.$d_employee['C_AddressBrgy'];
						$idHiredCity 	= $d_employee['C_AddressCityTown'].', '.$d_employee['C_AddressProvince'];
						$me_appID 		= $d_employee['me_appID'];
						// if($comp_id == 3){
						// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_cdo2cycles.png";
						// }else if($comp_id == 15){
						// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_mbc.png";
						// }else{
						// 	$headerLink = "../../../motormate_hrms/dist/printHeader/header_motormate.png";
						// }

						$q_salutation 	= "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
						$r_salutation 	= mysqli_query($conhris,$q_salutation) or die(mysql_error());
						$d_salutation 	= mysqli_num_rows($r_salutation);
						if($d_salutation > 0 ){
							while($d_salutation = mysqli_fetch_assoc($r_salutation)) {
								$msal_particular 	= ucwords($d_salutation['msal_particular']);
							}
						}else{
							$msal_particular		= "UNKNOWN";
						}

						$C_AddressBlkSt 	= $d_employee['C_AddressBlkSt'];
						$C_AddressBrgy 		= $d_employee['C_AddressBrgy'];
						$C_AddressCityTown 	= $d_employee['C_AddressCityTown'];
						$C_AddressProvince 	= $d_employee['C_AddressProvince'];

						if($C_AddressBlkSt != "*"){
							$currentAddress = $currentAddress.''.$C_AddressBlkSt.', ';
						}
						if($C_AddressBrgy != "*"){
							$currentAddress = $currentAddress.''.$C_AddressBrgy.', ';
						}
						if($C_AddressCityTown != "*"){
							$currentAddress = $currentAddress.''.$C_AddressCityTown.', ';
						}
						if($C_AddressProvince != "*"){
							$currentAddress = $currentAddress.''.$C_AddressProvince;
						}

			    	}

				}

				echo $idHiredName.'*+*+*'.
					$idHiredAddress.'*+*+*'.
					strtoupper($currentAddress).'*+*+*'.
					$msal_particular.'. '.$empLastName.'*+*+*'.
					$empPosition.'*+*+*'.
					strtoupper($periodStart).'*+*+*'.
					strtoupper($periodEnd).'*+*+*'.
					$empr_period.'*+*+*'.
					$empr_basic.'*+*+*'.
					$headerLink.'*+*+*'.
					strtoupper($periodStart).'*+*+*'.
					strtoupper($empmakerName).'*+*+*'.
					strtoupper($met_particular).'*+*+*'.
					strtoupper($comp_name).'*+*+*'.
					strtoupper($empmakerPosition);

			}
		}


		

		
	

	}


	include("conn_close.php");
	
 ?>