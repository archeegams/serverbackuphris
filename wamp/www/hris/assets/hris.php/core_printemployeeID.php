<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'getEmpInformation'){

		$idEmpIDPrint 		= $_SESSION["idEmpIDPrint"];
		$idIncaseIDPrint 	= $_SESSION["idIncaseIDPrint"];
		
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
					employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=b.branch_id 
					and b.comp_id=c.comp_id and me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and 
					empws.empws_metID=met.met_id and me.EmpID='$idEmpIDPrint'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$comp_id 		= $d_employee['comp_id'];
				$EmpID 			= $d_employee['EmpID'];
				// $linkQrhere 	= "122.53.50.163/motormategroup/search/".$d_employee['me_serial'];
				$linkQrhere 	= "122.53.50.163/motormategroup/search/".$d_employee['me_serial'];
				
				// $me_serial 		= 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl='.$linkQrhere.'&choe=UTF-8';
				$me_serial 		= 'https://qrcode.tec-it.com/API/QRCode?data='.$linkQrhere;


				$me_companyID 	= $d_employee['me_companyID'];
				if($d_employee['MName'] === ""){
					$FullName 	= strtoupper($d_employee['FName'].' '.$d_employee['LName']);
				}else{
					$FullName 	= strtoupper($d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName']);
				}
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$me_imageLink 	= $d_employee['me_imageLink'];
				$me_appID 		= $d_employee['me_appID'];
				$me_mbtypeID 	= $d_employee['me_mbtypeID'];
				$me_birthDate 	= strtoupper(date("m-d-Y", strtotime($d_employee['me_birthDate'])));
				$emps_mesID 	= $d_employee['emps_mesID'];
				if($emps_mesID == 1 or $emps_mesID == 21){
					$hiredYear 	= date("Y") + 2;
					$hiredMD 	= date("m-d", strtotime($d_employee['emps_periodDate']));
					$dateHired 	= $hiredMD.'-'.$hiredYear;
				}else{
					$dateHired 	= date("m-d-Y", strtotime($d_employee['emps_periodDate']));
				}
				
				if($comp_id == 3 || $comp_id == 15 || $comp_id == 8){
					$borderColor = "blue";
				}else if($comp_id == 13){
					$borderColor = "green";
				}else{
					$borderColor = "red";
				}
				
				$Fimage = '../../../motormate_hrms/dist/id_format/'.$d_employee['comp_id'].'_front.jpg';
				$Bimage = '../../../motormate_hrms/dist/id_format/'.$d_employee['comp_id'].'_back.jpg';
				$Limage = '../../../motormate_hrms/dist/logo/'.$d_employee['comp_id'].'.png';

				$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {

					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];

				}else{

					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}

				// $imagesource = "https://drive.google.com/thumbnail?id=1EBypMs_MbeGHNlxMPC0rpAFdzdlHVzOa";

				// $q_beneFits = "SELECT * from employmentbenefits WHERE eben_appID='$me_appID'";
				// $r_beneFits = mysqli_query($conhris,$q_beneFits) or die(mysql_error());
				// $d_beneFits = mysqli_num_rows($r_beneFits);
				// if($d_beneFits > 0 ){
				// 	while($d_beneFits = mysqli_fetch_assoc($r_beneFits)) {
				// 		$idPrintSSS 		= strtoupper($d_beneFits['eben_sss']);
				// 		$idPrintTIN 		= strtoupper($d_beneFits['eben_tin']);
				// 		$idPrintPHILHEALTH 	= strtoupper($d_beneFits['eben_health']);
				// 	}
				// }else{
				// 	$idPrintSSS 		= "*";
				// 	$idPrintTIN 		= "*";
				// 	$idPrintPHILHEALTH 	= "*";
				// }

				$q_mgovnumber 	= "SELECT * from employmentgovernment_number as egovn, masterfile_government as mgov WHERE 
								egovn.egovn_mgovID=mgov.mgov_id and egovn.egovn_EmpID='$EmpID' and egovn.egovn_mgovID=4";
				$r_mgovnumber 	= mysqli_query($conhris,$q_mgovnumber) or die(mysql_error());
				$d_mgovnumber 	= mysqli_num_rows($r_mgovnumber);
				if($d_mgovnumber > 0 ){
					while($d_mgovnumber = mysqli_fetch_assoc($r_mgovnumber)) {
						$pattern 	= $d_mgovnumber['mgov_patternID'];
						$number 	= $d_mgovnumber['egovn_particular'];
						$egovresult = "";
						$counter 	= 0;
						$array 		= explode("-", $pattern);
						for ($i=0; $i < count($array); $i++) {
							$counter 	= $counter + $array[$i];
							if($i == 0){
								$getitem 	= substr($number, 0, $array[$i]);
								$retainname = substr($number, $array[$i]);
							}else{
								$getitem 	= substr($retainname, 0, $array[$i]);
								$retainname = substr($retainname, $array[$i]);
							}
							$egovresult = $egovresult.''.$getitem.'-';
						}
						$idPrintTIN 	= substr($egovresult, 0, -1);
					}
				}else{
					$idPrintTIN 	= "*";
				}

				$q_mgovnumber 	= "SELECT * from employmentgovernment_number as egovn, masterfile_government as mgov WHERE 
								egovn.egovn_mgovID=mgov.mgov_id and egovn.egovn_EmpID='$EmpID' and egovn.egovn_mgovID=3";
				$r_mgovnumber 	= mysqli_query($conhris,$q_mgovnumber) or die(mysql_error());
				$d_mgovnumber 	= mysqli_num_rows($r_mgovnumber);
				if($d_mgovnumber > 0 ){
					while($d_mgovnumber = mysqli_fetch_assoc($r_mgovnumber)) {
						$pattern 	= $d_mgovnumber['mgov_patternID'];
						$number 	= $d_mgovnumber['egovn_particular'];
						$egovresult = "";
						$counter 	= 0;
						$array 		= explode("-", $pattern);
						for ($i=0; $i < count($array); $i++) {
							$counter 	= $counter + $array[$i];
							if($i == 0){
								$getitem 	= substr($number, 0, $array[$i]);
								$retainname = substr($number, $array[$i]);
							}else{
								$getitem 	= substr($retainname, 0, $array[$i]);
								$retainname = substr($retainname, $array[$i]);
							}
							$egovresult = $egovresult.''.$getitem.'-';
						}
						$idPrintPHILHEALTH 	= substr($egovresult, 0, -1);
					}
				}else{
					$idPrintPHILHEALTH 	= "*";
				}


				$q_mgovnumber 	= "SELECT * from employmentgovernment_number as egovn, masterfile_government as mgov WHERE 
								egovn.egovn_mgovID=mgov.mgov_id and egovn.egovn_EmpID='$EmpID' and egovn.egovn_mgovID=1";
				$r_mgovnumber 	= mysqli_query($conhris,$q_mgovnumber) or die(mysql_error());
				$d_mgovnumber 	= mysqli_num_rows($r_mgovnumber);
				if($d_mgovnumber > 0 ){
					while($d_mgovnumber = mysqli_fetch_assoc($r_mgovnumber)) {
						$pattern 	= $d_mgovnumber['mgov_patternID'];
						$number 	= $d_mgovnumber['egovn_particular'];
						$egovresult = "";
						$counter 	= 0;
						$array 		= explode("-", $pattern);
						for ($i=0; $i < count($array); $i++) {
							$counter 	= $counter + $array[$i];
							if($i == 0){
								$getitem 	= substr($number, 0, $array[$i]);
								$retainname = substr($number, $array[$i]);
							}else{
								$getitem 	= substr($retainname, 0, $array[$i]);
								$retainname = substr($retainname, $array[$i]);
							}
							$egovresult = $egovresult.''.$getitem.'-';
						}
						$idPrintSSS 	= substr($egovresult, 0, -1);
					}
				}else{
					$idPrintSSS 	= "*";
				}

				$q_bloodType 	= "SELECT * from masterfile_bloodtype WHERE mbtype_id='$me_mbtypeID'";
				$r_bloodType 	= mysqli_query($conhris,$q_bloodType) or die(mysql_error());
				$d_bloodType 	= mysqli_num_rows($r_bloodType);
				if($d_bloodType > 0 ){
					while($d_bloodType = mysqli_fetch_assoc($r_bloodType)) {
						$idPrintBLOODTYPE 	= strtoupper($d_bloodType['mbtype_code']);
					}
				}else{
					$idPrintBLOODTYPE 	= "*";
				}

				$q_incaseemerge = "SELECT * from incaseofemergency WHERE ice_EmpID='$idEmpIDPrint'";
				$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
				$d_incaseemerge = mysqli_num_rows($r_incaseemerge);
				if($d_incaseemerge > 0 ){
					while($d_incaseemerge = mysqli_fetch_assoc($r_incaseemerge)) {
						$ice_name 		= strtoupper($d_incaseemerge['ice_name']);
						$ice_address 	= trim($d_incaseemerge['ice_address']);

						$ice_mobile 	= str_replace("(","",$d_incaseemerge['ice_mobile']);
						$ice_mobile 	= str_replace(")"," ",$ice_mobile);
						$ice_mobile 	= '+63 '.$ice_mobile;
						$sigsource 		= "../../../motormate_hrms/".$d_incaseemerge['ice_signature'];
						if (@getimagesize($sigsource)) {

							$ice_signature 	= "../../motormate_hrms/".$d_incaseemerge['ice_signature'];

						}else{

							$ice_signature 	= "../../motormate_hrms/dist/signature/signature-scan.png";
						}
						
					}
				}else{
					$ice_name 		= "-";
					$ice_address 	= "-";
					$ice_mobile 	= "-";
					$ice_signature 	= "../../motormate_hrms/dist/signature/signature-scan.png";
				}
				
				echo $Fimage.'*+*+*'.
					$Bimage.'*+*+*'.
					$FullName.'*+*+*'.
					$positionName.'*+*+*'.
					$imagesource.'*+*+*'.
					$idPrintSSS.'*+*+*'.
					$idPrintTIN.'*+*+*'.
					$idPrintPHILHEALTH.'*+*+*'.
					$me_birthDate.'*+*+*'.
					$idPrintBLOODTYPE.'*+*+*'.
					$dateHired.'*+*+*'.
					$Limage.'*+*+*'.
					$ice_name.'*+*+*'.
					$ice_address.'*+*+*'.
					$ice_mobile.'*+*+*'.
					$me_companyID.'*+*+*'.
					$ice_signature.'*+*+*'.
					$me_serial.'*+*+*'.
					$borderColor;

			}
		}

		

	}
	


	// include("conn_close.php");
	
 ?>