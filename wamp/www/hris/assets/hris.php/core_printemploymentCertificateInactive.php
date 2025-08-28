<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime				= date('Y/m/d H:i:s');
	$datenow 					= date('Y-m-d');
	$master_key 				= $_POST["master_key"];
	$applicant_id 				= $_SESSION['applicant_id'];
	$config_area 				= $_SESSION['config_area'];
	$hris_EmpID 				= $_SESSION['hris_EmpID'];
	$printcertificateID 		= $_SESSION['printcertificateID'];
	$printcertificatemccStatus 	= $_SESSION['printcertificatemccStatus'];
	$printcertificateempStatus 	= $_SESSION['printcertificateempStatus'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'certificateDetails'){

		$periodEnded 	= "";
		$periodStarted 	= "";
		$emps_mesID 	= 0;
		$q_certificate 	= "SELECT * from employmentcertificate WHERE coe_id='$printcertificateID'";
		$r_certificate 	= mysqli_query($conhris,$q_certificate) or die(mysql_error());
		$d_certificate 	= mysqli_num_rows($r_certificate);
		if($d_certificate > 0 ){
			while($d_certificate = mysqli_fetch_assoc($r_certificate)) {

				$coe_serial 	= $d_certificate['coe_serial'];
				$coe_appID 		= $d_certificate['coe_appID'];
				$coe_compName 	= htmlspecialchars_decode($d_certificate['coe_compName'], ENT_QUOTES);
				$coe_posName 	= $d_certificate['coe_posName'];
				$coe_purpose 	= $d_certificate['coe_purpose'];
				$coe_givendate 	= $d_certificate['coe_givendate'];
				$coe_signatory 	= $d_certificate['coe_signatory'];

				$getdays 		= ordinal(round(date('d', strtotime($coe_givendate))));
				$getmonthyear 	= date('F Y', strtotime($coe_givendate));

				$coe_givendate 	= 'Given this '.$getdays.' day of '.$getmonthyear;

				$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$coe_appID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {
						if($d_employee['me_gender'] === "Female"){
							$salutation = "Ms.";
							$pronoun 	= "she";
						}else{
							$salutation = "Mr.";
							$pronoun 	= "he";
						}
						if($d_employee['MName'] === ""){
							$fullname = $salutation.' '.$d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$fullname = $salutation.' '.$d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
					}
				}else{
					$fullname = "Unknown";
				}


				$q_empSignatory = "SELECT * from masterfile_employee WHERE me_appID='$coe_signatory'";
				$r_empSignatory = mysqli_query($conhris,$q_empSignatory) or die(mysql_error());
				$d_empSignatory = mysqli_num_rows($r_empSignatory);
				if($d_empSignatory > 0 ){
					while($d_empSignatory = mysqli_fetch_assoc($r_empSignatory)) {
						if($d_empSignatory['MName'] === ""){
							$signatoryfullname = $d_empSignatory['FName'].' '.$d_empSignatory['LName'];
						}else{
							$signatoryfullname = $d_empSignatory['FName'].' '.substr($d_empSignatory['MName'],0,1).'. '.$d_empSignatory['LName'];
						}
					}
				}else{

					$signatoryfullname = "Unknown";
				}

				if($printcertificatemccStatus === "inactive"){

					$empstatuscounter = 0;
					$q_empStatus 	= "SELECT * FROM employmentstatus WHERE emps_appID='$coe_appID' 
									order by emps_periodDate desc, emps_createdAt desc limit 0,2";
					$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
					$d_empStatus 	= mysqli_num_rows($r_empStatus);
					if($d_empStatus > 0 ){
						while($d_empStatus = mysqli_fetch_assoc($r_empStatus)){
							$empstatuscounter 	= $empstatuscounter + 1;

							if($empstatuscounter == 1){
								$periodEnded 	= date('F d, Y', strtotime($d_empStatus['emps_periodDate']));
								$emps_mesID 	= $d_empStatus['emps_mesID'];
							}else if($empstatuscounter == 2){
								$periodStarted 	= date('F d, Y', strtotime($d_empStatus['emps_periodDate']));

							}

						}
					}else{

						$periodEnded 	= date('F d, Y');
						$periodStarted 	= date('F d, Y');
						$emps_mesID 	= 0;

					}

					$periodDate = 'from '.$periodStarted.' until '.$periodEnded;

				}else if($printcertificatemccStatus === "active"){

					$empstatuscounter = 0;
					$q_empStatus 	= "SELECT * FROM employmentstatus WHERE emps_appID='$coe_appID' 
									order by emps_periodDate desc, emps_createdAt desc limit 0,1";
					$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
					$d_empStatus 	= mysqli_num_rows($r_empStatus);
					if($d_empStatus > 0 ){
						while($d_empStatus = mysqli_fetch_assoc($r_empStatus)){
							$empstatuscounter 	= $empstatuscounter + 1;

							if($empstatuscounter == 1){
								$periodEnded 	= date('F d, Y');
								$periodStarted 	= date('F d, Y', strtotime($d_empStatus['emps_periodDate']));
								$emps_mesID 	= $d_empStatus['emps_mesID'];
							}

						}
					}else{

						$periodEnded 	= date('F d, Y');
						$periodStarted 	= date('F d, Y');
						$emps_mesID 	= 0;

					}

					$periodDate = 'since '.$periodStarted.' up to present';

				}

				if($emps_mesID == 2 || $emps_mesID == 16){

					$secondparagraph = '&emsp;&emsp;&emsp;&emsp;It is further certified that as per available records, the above mentioned name shows a status of <b class="text-dark">'.$printcertificateempStatus.'</b> as the last date stated above. Which '.$pronoun.' did not comply with the <b class="text-dark">30 Days notice policy</b> in this company.';

				}else{

					$secondparagraph = '&emsp;&emsp;&emsp;&emsp;It is further certified that as per available records show that '.$pronoun.' has no pending administrative or criminal case in this company.';

				}



			}
		}else{

			$fullname 			= "Unknown";
			$coe_compName 		= "Unknown";
			$coe_posName 		= "Unknown";
			$coe_purpose 		= "Unknown";
			$coe_givendate 		= "Unknown";
			$signatoryfullname 	= "Unknown";
			$periodDate 		= 'Unknown';
			$secondparagraph 	= "&emsp;&emsp;&emsp;&emsp;Unknown";

		}


		echo $fullname.'*+*+*'.
		$coe_compName.'*+*+*'.
		$coe_posName.'*+*+*'.
		$coe_purpose.'*+*+*'.
		$coe_givendate.'*+*+*'.
		strtoupper($signatoryfullname).'*+*+*'.
		$periodDate.'*+*+*'.
		$secondparagraph;




	}




	include("conn_close.php");
	
 ?>