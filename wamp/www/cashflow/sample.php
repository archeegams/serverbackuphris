<?php

	session_start();
    include("assets/hris.php/conn_master.php");

    date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	// $datenow 		= date('2023-05-02');
	$datenow 		= date('Y-m-d');
	$effectiveDate 	= date('Y-m-d', strtotime("+6 months", strtotime($datenow)));
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');

	$todaysDate 	= date('Y-m-d');
	$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-25'));
	if($todaysDate >= $lastyerenddate){
		$emps_periodEnd = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
	}else{
		$emps_periodEnd = date('Y');
	}
	$lastyerenddate = date('Y').'-12-31';
	$lastyerenddatesix 	= date('Y-m-d', strtotime("+1 months", strtotime($lastyerenddate)));

	$oneday = date('Y-m-d', strtotime("+1 day", strtotime($datenow)));

    // if (isset($_SESSION['hrtimekeeping'])=="") {
    //     date_default_timezone_set("Asia/Manila"); 
    //     $hehe = hash('sha512', date('YHmids'));
    //     header("Location: ../index.php#$hehe");
    // }

	$date = new DateTime('last day of previous month');
	echo $date->format('Y-m-d');
	echo date('Y-m-d', strtotime('last day of previous month'));

	$year = 2024;
    $month = 2;
    echo '<br/>'.date('Y-m-t', strtotime($year . '-' . $month));

	// -------------- masterfile_transaction
	// $q_covered 	= "SELECT * from masterfile_branch";
	// $r_covered 	= mysqli_query($confinance,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {

	// 		$mbr_branchID 	= $d_covered['mbr_branchID'];
	// 		$q_bank 	= "SELECT * from masterfile_bankbranch WHERE mbb_branchID='$mbr_branchID'";
	// 		$r_bank 	= mysqli_query($confinance,$q_bank) or die(mysql_error());
	// 		$d_bank 	= mysqli_num_rows($r_bank);
	// 		if($d_bank > 0 ){
	// 			while($d_bank = mysqli_fetch_assoc($r_bank)) {
					
	// 				$mbb_mbnID 	= $d_bank['mbb_mbnID'];

	// 		    }

	// 		}else{
	// 			$mbb_mbnID 	= 0;

	// 		}
					
	// 		$mbr_branchID 	= $d_covered['mbr_branchID'];
	// 		$trans_serial 	= 'mt'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE cashflowheader_svsddetails SET svsd_mbnID='$mbb_mbnID' WHERE svsd_branchID='$mbr_branchID' and svsd_mcfhID='8'";
	// 		$r_incaseemerge = mysqli_query($confinance,$q_incaseemerge) or die(mysql_error());
	// 		echo $mbr_branchID." ".$mbb_mbnID."<br/>";
	//     }

	// }
	
	// echo $gettrap;
	// -------------- masterfile_transaction
	// $q_covered 	= "SELECT * from masterfile_transaction";
	// $r_covered 	= mysqli_query($mgcservice,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$trans_id 		= $d_covered['trans_id'];
	// 		$trans_serial 	= 'mt'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_transaction SET trans_serial='$trans_serial' WHERE trans_id='$trans_id'";
	// 		$r_incaseemerge = mysqli_query($mgcservice,$q_incaseemerge) or die(mysql_error());
	// 		echo $trans_serial."<br/>";
	//     }

	// }


	// // -------------- timekeepingtracking filing
	// $q_covered 	= "SELECT * from timekeepingtracking";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$tktr_id 		= $d_covered['tktr_id'];
	// 		$tktr_serial 	= $d_covered['tktr_serial'];
	// 		$tktr_empID 		= $d_covered['tktr_empID'];
	// 		$tktr_periodDate = $d_covered['tktr_periodDate'];
	// 		$tktr_createdBy 	= $d_covered['tktr_createdBy'];
	// 		$tktr_createdAt 	= $d_covered['tktr_createdAt'];

	// 		$q_tkfiling = "INSERT INTO timekeepingfiling VALUES(null,'$tktr_serial','$tktr_empID',
	// 					'$tktr_id','10','$tktr_periodDate','$tktr_periodDate','$tktr_createdBy','$tktr_createdAt')";
	// 		$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());
			
	// 		echo $tktr_id.' '.$tktr_serial.' '.$tktr_empID.' '.$tktr_periodDate.' '.$tktr_periodDate.' '.$tktr_createdAt.'<br/>';
	//     }

	// }

	// // -------------- timekeepingoverundertime filing
	// $q_covered 	= "SELECT * from timekeepingoverundertime";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$tou_id 		= $d_covered['tou_id'];
	// 		$tou_serial 	= $d_covered['tou_serial'];
	// 		$tou_empID 		= $d_covered['tou_empID'];
	// 		$tuo_category 	= $d_covered['tuo_category'];
	// 		if($tuo_category === "undertime"){
	// 			$ta_mtkaID = "21";
	// 		}else{
	// 			$ta_mtkaID = "22";
	// 		}
	// 		$tuo_periodStartDate = $d_covered['tuo_periodStartDate'];
	// 		$tuo_periodEndDate 	= $d_covered['tuo_periodEndDate'];
	// 		$tuo_createdBy 	= $d_covered['tuo_createdBy'];
	// 		$tuo_createdAt 	= $d_covered['tuo_createdAt'];

	// 		$q_tkfiling = "INSERT INTO timekeepingfiling VALUES(null,'$tou_serial','$tou_empID',
	// 					'$tou_id','$ta_mtkaID','$tuo_periodStartDate','$tuo_periodEndDate','$tuo_createdBy','$tuo_createdAt')";
	// 		$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());
			
	// 		echo $tou_id.' '.$tou_serial.' '.$tou_empID.' '.$tuo_periodStartDate.' '.$tuo_periodEndDate.' '.$tuo_createdAt.'<br/>';
	//     }

	// }

	// // -------------- timekeepingactivities filing
	// $q_covered 	= "SELECT * from timekeepingactivities";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ta_id 			= $d_covered['ta_id'];
	// 		$ta_serial 		= $d_covered['ta_serial'];
	// 		$ta_empID 		= $d_covered['ta_empID'];
	// 		$ta_mtkaID 		= $d_covered['ta_mtkaID'];
	// 		$ta_periodStart = $d_covered['ta_periodStart'];
	// 		$ta_periodEnd 	= $d_covered['ta_periodEnd'];
	// 		$ta_createdBy 	= $d_covered['ta_createdBy'];
	// 		$ta_createdAt 	= $d_covered['ta_createdAt'];

	// 		$q_tkfiling = "INSERT INTO timekeepingfiling VALUES(null,'$ta_serial','$ta_empID',
	// 					'$ta_id','$ta_mtkaID','$ta_periodStart','$ta_periodEnd','$ta_createdBy','$ta_createdAt')";
	// 		$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

	// 		echo $ta_id.' '.$ta_serial.' '.$ta_empID.' '.$ta_periodStart.' '.$ta_periodEnd.' '.$ta_createdAt.'<br/>';
	//     }

	// }


	// -------------- timekeepingperiodcover
	// $q_covered 	= "SELECT * from timekeepingperiodcover";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$tkc_id 		= $d_covered['tkc_id'];
	// 		$tkc_serial 	= 'tkc'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE timekeepingperiodcover SET tkc_serial='$tkc_serial' WHERE tkc_id='$tkc_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $tkc_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_cartoon
	// $q_covered 	= "SELECT * from masterfile_cartoon";
	// $r_covered 	= mysqli_query($conaccountform,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mc_id 		= $d_covered['mc_id'];
	// 		$mc_serial 	= 'mc'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_cartoon SET mc_serial='$mc_serial' WHERE mc_id='$mc_id'";
	// 		$r_incaseemerge = mysqli_query($conaccountform,$q_incaseemerge) or die(mysql_error());
	// 		echo $mc_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_accountableform
	// $q_covered 	= "SELECT * from masterfile_accountableform";
	// $r_covered 	= mysqli_query($conaccountform,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ma_id 		= $d_covered['ma_id'];
	// 		$ma_serial 	= 'ma'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_accountableform SET ma_serial='$ma_serial', 
	// 						ma_createdAt='$createdAt', ma_modifiedAt='$createdAt' WHERE ma_id='$ma_id'";
	// 		$r_incaseemerge = mysqli_query($conaccountform,$q_incaseemerge) or die(mysql_error());
	// 		echo $ma_serial."<br/>";
	//     }

	// }

	// $q_covered 	= "SELECT * from timekeepingoverundertime WHERE tuo_periodStartTime>tuo_periodEndTime and tuo_category='overtime' ORDER BY tou_id ASC";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {

	// 		$tou_id 				= $d_covered["tou_id"];
	// 		$tuo_periodStartDate 	= date('Y-m-d', strtotime($d_covered["tuo_periodStartDate"]));
	// 		$tuo_periodEndDate 		= date('Y-m-d', strtotime("+1 day", strtotime($tuo_periodStartDate)));

	// 		$q_incaseemerge = "UPDATE timekeepingoverundertime SET tuo_periodEndDate='$tuo_periodEndDate' WHERE tou_id='$tou_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $tou_id.' • '.$tuo_periodStartDate.' • '.$tuo_periodEndDate.'<br/>';
	//     }

	// }

	// $q_covered 	= "SELECT * from timekeepingoverundertime ORDER BY tou_id DESC";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {

	// 		$tou_id 				= $d_covered["tou_id"];
	// 		$tuo_breakDeduction 	= $d_covered["tuo_breakDeduction"];
	// 		$tuo_category 			= strtoupper($d_covered["tuo_category"]);
	// 		$oldtuo_periodEndTime 	= $d_covered["tuo_periodEndTime"];
	// 		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($d_covered["tuo_periodStartDate"])));
	// 		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($d_covered["tuo_periodStartTime"])));
	// 		$tuo_periodEndDate 		= strtoupper(date('Y-m-d', strtotime($d_covered["tuo_periodEndDate"])));
	// 		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($d_covered["tuo_periodEndTime"])));

	// 		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
	// 		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));

			 
	// 		$start_datetime 	= new DateTime($datetime_1); 
	// 		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
	// 		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
	// 		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;
	// 		$tuo_consume 		= number_format($FinalTotalConsume,2);

	// 		$q_incaseemerge = "UPDATE timekeepingoverundertime SET tuo_periodStartTime='$tuo_periodStartTime', tuo_periodEndTime='$tuo_periodEndTime', 
	// 					tuo_consume='$tuo_consume' WHERE tou_id='$tou_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $tou_id.' • '.$datetime_1.' • '.$datetime_2.' • '.$tuo_breakDeduction.' • '.number_format($FinalTotalConsume,2).' • '.$tuo_category."<br/>";
			
	//     }

	// }


	// $q_covered 	= "SELECT * from timekeepingoverundertime order by tou_id desc";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$tou_id 	= $d_covered['tou_id'];
	// 		$dateFiled 	= date('m-d-Y', strtotime($d_covered['date_filed']));
	// 		$tuo_postedNotation = 'Date Filed '.$dateFiled;
	// 		$tou_serial = 'tou'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE timekeepingoverundertime SET tou_serial='$tou_serial', tuo_postedNotation='$tuo_postedNotation' WHERE tou_id='$tou_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $tou_id.' '.$tuo_postedNotation."<br/>";
	//     }

	// }

	// $q_covered 	= "SELECT * from timekeepingactivities order by ta_id desc";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ta_id 			= $d_covered['ta_id'];
	// 		$ta_particular 	= htmlspecialchars($d_covered['ta_particular'], ENT_QUOTES);
	// 		$ta_mtkrID 		= htmlspecialchars($d_covered['ta_mtkrID'], ENT_QUOTES);

	// 		$hr_particular 	= $ta_particular.','.$ta_mtkrID;
	// 		$ta_serial 		= 'ta'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE timekeepingactivities SET hr_particular='$hr_particular' WHERE ta_id='$ta_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $ta_id."<br/>";
	//     }

	// }

	// $q_covered 	= "SELECT * from timekeepingactivities where ta_serial=''";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ta_id 		= $d_covered['ta_id'];
	// 		$ta_serial 	= 'ta'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE timekeepingactivities SET ta_serial='$ta_serial' WHERE ta_id='$ta_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $ta_serial."<br/>";
	//     }

	// }


	// $q_covered 	= "SELECT * from masterfile_employee";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$me_appID 		= $d_covered['me_appID'];

	// 		$q_count = "SELECT COUNT(*) FROM employmentbenefits WHERE eben_appID='$me_appID'"; 
	// 		$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
	// 		$d_count = mysqli_fetch_row($r_count);

	// 		if($d_count[0] == 0){

	// 			$q_allowances 	= "INSERT INTO employmentbenefits VALUES(null,'$me_appID','*','*','*','*','$createdBy','$createdAt','$createdBy','$createdAt')";
	// 			$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
	// 			echo $me_appID." Insert<br/>";

	// 		}else{
	// 			echo $me_appID."<br/>";
	// 		}
			
	//     }

	// }


	// for ($x = 11691; $x <= 11719; $x++) {
	//   echo "The number is: $x <br>";
	//   	// $mtky_serial 	= 'mtky'.substr(uniqid(), 5, 8);
	//   	// $mtky_tableName = 'timekeeping'.$x;
	//   	$q_allowances 	= "INSERT INTO employmentbenefits VALUES(null,'$x','*','*','*','*','$createdBy','$createdAt','$createdBy','$createdAt')";
	// 	$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
	// }


	// // ---for applicant setup

	// 	// for ($x = 11691; $x <= 11719; $x++) {
	// 	//   echo "The number is: $x <br>";
	// 	//   	// $mtky_serial 	= 'mtky'.substr(uniqid(), 5, 8);
	// 	//   	// $mtky_tableName = 'timekeeping'.$x;
	// 	//   	$q_allowances 	= "INSERT INTO applicant VALUES(null,'Applicant','$x','','','0','0','0','','','0','$datenow','','0','pending','0','1',
	// 	//   					'$createdBy','$createdAt','$createdBy','$createdAt')";
	// 	// 	$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
	// 	// }

	// 	$q_covered 	= "SELECT * from masterfile_employee WHERE me_appID BETWEEN '11685' and '11719'";
	// 	$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// 	$d_covered 	= mysqli_num_rows($r_covered);
	// 	if($d_covered > 0 ){
	// 		while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
	// 			$me_appID 	= $d_covered['me_appID'];
	// 			$LName 		= $d_covered['LName'];
	// 			$FName 		= $d_covered['FName'];
	// 			$me_gender 	= $d_covered['me_gender'];
	// 			$me_empdID 	= $d_covered['me_empdID'];
	// 			$me_empsID 	= $d_covered['me_empsID'];

	// 			$q_designation 	= "SELECT * from employmentdesignation WHERE empd_id='$me_empdID'";
	// 			$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
	// 			$d_designation 	= mysqli_num_rows($r_designation);
	// 			if($d_designation > 0 ){
	// 				while($d_designation = mysqli_fetch_assoc($r_designation)) {
						
	// 					$empd_mposID 	= $d_designation['empd_mposID'];
	// 			    }

	// 			}else{

	// 				$empd_mposID 	= 0;

	// 			}

	// 			$q_hired 	= "SELECT * from employmentstatus WHERE emps_id='$me_empsID'";
	// 			$r_hired 	= mysqli_query($conhris,$q_hired) or die(mysql_error());
	// 			$d_hired 	= mysqli_num_rows($r_hired);
	// 			if($d_hired > 0 ){
	// 				while($d_hired = mysqli_fetch_assoc($r_hired)) {
						
	// 					$emps_periodDate 	= $d_hired['emps_periodDate'];
	// 					$emps_periodDateNow = $d_hired['emps_periodDate'].' '.date('H:i:s');
	// 			    }

	// 			}else{

	// 				$emps_periodDate 	= date('Y-m-d');
	// 				$emps_periodDateNow = date('Y-m-d H:i:s');

	// 			}

	// 			// $q_applicantname = "UPDATE applicant SET app_fname='$FName', app_lname='$LName', app_gender='$me_gender', app_appliedFor='$empd_mposID', app_appliedDate='$emps_periodDate', app_createdAt='$emps_periodDateNow', app_modifiedAt='$emps_periodDateNow' WHERE app_id='$me_appID'";
	// 			// $r_applicantname = mysqli_query($conhris,$q_applicantname) or die(mysql_error());
	// 			echo 'Applicant Name : '.$LName." ".$FName.' <br/>';
	// 	    }

	// }




	// for ($x = 2019; $x <= date('Y'); $x++) {
	//   echo "The number is: $x <br>";
	//   	$mtky_serial 	= 'mtky'.substr(uniqid(), 5, 8);
	//   	$mtky_tableName = 'timekeeping'.$x;
	//   	$q_allowances 	= "INSERT INTO masterfile_timekeepingyear VALUES(null,'$mtky_serial','$x','$mtky_tableName',
	//   					'$createdBy','$createdAt','$createdBy','$createdAt')";
	// 	$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
	// }

	// // -------------- masterfile_timekeepingactivities
	// $q_covered 	= "SELECT * from masterfile_timekeepingactivities";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mtka_id 		= $d_covered['mtka_id'];
	// 		$mtka_serial 	= 'mtka'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_timekeepingactivities SET mtka_serial='$mtka_serial', mtka_createdBy='$createdBy', 
	// 						mtka_modifiedBy='$createdBy', mtka_createdAt='$createdAt', mtka_modifiedAt='$createdAt' WHERE mtka_id='$mtka_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mtka_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_timekeepingholidays
	// $q_covered 	= "SELECT * from masterfile_timekeepingholidays";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mtkh_id 		= $d_covered['mtkh_id'];
	// 		$mtkh_serial 	= 'mtkh'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_timekeepingholidays SET mtkh_serial='$mtkh_serial', mtkh_createdBy='$createdBy', 
	// 						mtkh_modifiedBy='$createdBy', mtkh_createdAt='$createdAt', mtkh_modifiedAt='$createdAt' WHERE mtkh_id='$mtkh_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mtkh_serial."<br/>";
	//     }

	// }
	


	// // -------------- masterfile_timekeepingremarks
	// $q_covered 	= "SELECT * from masterfile_timekeepingremarks";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mtkr_id 		= $d_covered['mtkr_id'];
	// 		$mtkr_serial 	= 'mtkr'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_timekeepingremarks SET mtkr_serial='$mtkr_serial', mtkr_createdBy='$createdBy', 
	// 						mtkr_modifiedBy='$createdBy', mtkr_createdAt='$createdAt', mtkr_modifiedAt='$createdAt' WHERE mtkr_id='$mtkr_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mtkr_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_benefitshmo
	// $q_covered 	= "SELECT * from masterfile_benefitshmo";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mbh_id 		= $d_covered['mbh_id'];
	// 		$mbh_serial 	= 'mbh'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_benefitshmo SET mbh_serial='$mbh_serial', mbh_createdBy='$createdBy', 
	// 						mbh_modifiedBy='$createdBy', mbh_createdAt='$createdAt', mbh_modifiedAt='$createdAt' WHERE mbh_id='$mbh_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mbh_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_allowancestype
	// $q_covered 	= "SELECT * from masterfile_allowancestype";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mac_id 		= $d_covered['mac_id'];
	// 		$mac_serial 	= 'mac'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_allowancestype SET mac_serial='$mac_serial', mac_createdBy='$createdBy', 
	// 						mac_modifiedBy='$createdBy', mac_createdAt='$createdAt', mac_modifiedAt='$createdAt' WHERE mac_id='$mac_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mac_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_position
	// $q_covered 	= "SELECT * from masterfile_position";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mpos_id 		= $d_covered['mpos_id'];
	// 		$mpos_serial 	= 'pos'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_position SET mpos_serial='$mpos_serial', mpos_createdBy='$createdBy', 
	// 						mpos_modifiedBy='$createdBy', mpos_createdAt='$createdAt', mpos_modifiedAt='$createdAt' WHERE mpos_id='$mpos_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mpos_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_disciplineoffense
	// $q_covered 	= "SELECT * from masterfile_disciplineoffense";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mdo_id 		= $d_covered['mdo_id'];
	// 		$mdo_serial 	= 'mdo'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_disciplineoffense SET mdo_serial='$mdo_serial', mdo_createdBy='$createdBy', 
	// 						mdo_modifiedBy='$createdBy', mdo_createdAt='$createdAt', mdo_modifiedAt='$createdAt' WHERE mdo_id='$mdo_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mdo_serial."<br/>";
	//     }

	// }



	// // -------------- masterfile_salutation
	// $q_covered 	= "SELECT * from masterfile_salutation";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$msal_id 		= $d_covered['msal_id'];
	// 		$msal_serial 	= 'ms'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_salutation SET msal_serial='$msal_serial', msal_createdBy='$createdBy', 
	// 						msal_modifiedBy='$createdBy', msal_createdAt='$createdAt', msal_modifiedAt='$createdAt' WHERE msal_id='$msal_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $msal_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_trainingdev
	// $q_covered 	= "SELECT * from masterfile_trainingdev";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mtd_id 		= $d_covered['mtd_id'];
	// 		$mtd_serial 	= 'mtd'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_trainingdev SET mtd_serial='$mtd_serial', mtd_createdBy='$createdBy', 
	// 						mtd_modifiedBy='$createdBy', mtd_createdAt='$createdAt', mtd_modifiedAt='$createdAt' WHERE mtd_id='$mtd_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mtd_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_religion
	// $q_covered 	= "SELECT * from masterfile_religion";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mreg_id 		= $d_covered['mreg_id'];
	// 		$mreg_serial 	= 'mreg'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_religion SET mreg_serial='$mreg_serial', mreg_createdBy='$createdBy', 
	// 						mreg_modifiedBy='$createdBy', mreg_createdAt='$createdAt', mreg_modifiedAt='$createdAt' WHERE mreg_id='$mreg_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mreg_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_familyrelation
	// $q_covered 	= "SELECT * from masterfile_familyrelation";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mfr_id 		= $d_covered['mfr_id'];
	// 		$mfr_serial 	= 'mfr'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_familyrelation SET mfr_serial='$mfr_serial', mfr_createdBy='$createdBy', 
	// 						mfr_modifiedBy='$createdBy', mfr_createdAt='$createdAt', mfr_modifiedAt='$createdAt' WHERE mfr_id='$mfr_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mfr_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_applicanttype
	// $q_covered 	= "SELECT * from applicanttype";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$atype_id 		= $d_covered['atype_id'];
	// 		$atype_serial 	= 'appt'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE applicanttype SET atype_serial='$atype_serial', atype_createdBy='$createdBy', 
	// 						atype_modifiedBy='$createdBy', atype_createdAt='$createdAt', atype_modifiedAt='$createdAt' WHERE atype_id='$atype_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $atype_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_applicantremark
	// $q_covered 	= "SELECT * from applicantremark";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$aremark_id 		= $d_covered['aremark_id'];
	// 		$aremark_serial 	= 'appr'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE applicantremark SET aremark_serial='$aremark_serial', aremark_createdBy='$createdBy', 
	// 						aremark_modifiedBy='$createdBy', aremark_createdAt='$createdAt', aremark_modifiedAt='$createdAt' WHERE aremark_id='$aremark_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $aremark_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_generationage
	// $q_covered 	= "SELECT * from masterfile_generationage";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mga_id 		= $d_covered['mga_id'];
	// 		$mga_serial 	= 'mga'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_generationage SET mga_serial='$mga_serial', mga_createdBy='$createdBy', 
	// 						mga_modifiedBy='$createdBy', mga_createdAt='$createdAt', mga_modifiedAt='$createdAt' WHERE mga_id='$mga_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mga_serial."<br/>";
	//     }

	// }


	// -------------- masterfile_category
	// $q_covered 	= "SELECT * from masterfile_employmentcategory";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mec_id 		= $d_covered['mec_id'];
	// 		$mec_serial 	= 'met'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_employmentcategory SET mec_serial='$mec_serial', mec_createdBy='$createdBy', 
	// 						mec_modifiedBy='$createdBy', mec_createdAt='$createdAt', mec_modifiedAt='$createdAt' WHERE mec_id='$mec_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mec_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_status
	// $q_covered 	= "SELECT * from masterfile_employmentstatus";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mes_id 		= $d_covered['mes_id'];
	// 		$mes_serial 	= 'mes'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_employmentstatus SET mes_serial='$mes_serial', mes_createdBy='$createdBy', 
	// 						mes_modifiedBy='$createdBy', mes_createdAt='$createdAt', mes_modifiedAt='$createdAt' WHERE mes_id='$mes_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mes_serial."<br/>";
	//     }

	// }

	// -------------- masterfile_type
	// $q_covered 	= "SELECT * from masterfile_employmenttype";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$met_id 		= $d_covered['met_id'];
	// 		$met_serial 	= 'met'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_employmenttype SET met_serial='$met_serial', met_createdBy='$createdBy', 
	// 						met_modifiedBy='$createdBy', met_createdAt='$createdAt', met_modifiedAt='$createdAt' WHERE met_id='$met_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $met_serial."<br/>";
	//     }

	// }


	// -------------- masterfile_profiling
	// $q_covered 	= "SELECT * from masterfile_profiling";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$prof_id 		= $d_covered['prof_id'];
	// 		$prof_serial 	= 'prof'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_profiling SET prof_serial='$prof_serial', prof_createdBy='$createdBy', 
	// 						prof_modifiedBy='$createdBy', prof_createdAt='$createdAt', prof_modifiedAt='$createdAt' WHERE prof_id='$prof_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $prof_serial."<br/>";
	//     }

	// }


	// -------------- masterfile_brancharea
	// $q_covered 	= "SELECT * from brancharea";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ba_id 		= $d_covered['ba_id'];
	// 		$ba_serial 	= 'ba'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE brancharea SET ba_serial='$ba_serial', ba_createdBy='$createdBy', ba_modifiedBy='$createdBy', ba_createdAt='$createdAt', 
	// 						ba_modifiedAt='$createdAt' WHERE ba_id='$ba_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $ba_serial."<br/>";
	//     }

	// }

	// // -------------- masterfile_branch
	// $q_covered 	= "SELECT * from branch";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$branch_id 		= $d_covered['branch_id'];
	// 		$branch_serial 	= 'br'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE branch SET branch_serial='$branch_serial' WHERE branch_id='$branch_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $branch_serial."<br/>";
	//     }

	// }


	// -------------- masterfile_company
	// $q_covered 	= "SELECT * from company";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$comp_id 		= $d_covered['comp_id'];
	// 		$comp_serial 	= 'comp'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE company SET comp_serial='$comp_serial', comp_createdBy='$createdBy', comp_modifiedBy='$createdBy', comp_createdAt='$createdAt', comp_modifiedAt='$createdAt' WHERE 
	// 						comp_id='$comp_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $comp_serial."<br/>";
	//     }

	// }


	// // -------------- masterfile_department
	// $q_covered 	= "SELECT * from masterfile_department";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mdep_id 		= $d_covered['mdep_id'];
	// 		$mdep_serial 	= 'dep'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_department SET mdep_serial='$mdep_serial', mdep_createdBy='$createdBy', mdep_modifiedBy='$createdBy', mdep_createdAt='$createdAt', mdep_modifiedAt='$createdAt' WHERE 
	// 						mdep_id='$mdep_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mdep_serial."<br/>";
	//     }

	// }
	// -------------- department end

	// -------------- masterfile_division

	// $q_covered 	= "SELECT * from masterfile_division";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$mdiv_id 		= $d_covered['mdiv_id'];
	// 		$mdiv_serial 	= 'div'.substr(uniqid(), 5, 8);

	// 		$q_incaseemerge = "UPDATE masterfile_division SET mdiv_serial='$mdiv_serial' WHERE 
	// 						mdiv_id='$mdiv_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $mdiv_serial."<br/>";
	//     }

	// }
	// -------------- division end


	// $q_WorkStatus 	= "SELECT * FROM employmentworkstatus";
	// $r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
	// $d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
	// if($d_WorkStatus > 0 ){
	// 	while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
	// 		$empws_id 				= $d_WorkStatus['empws_id'];
	// 		$empws_periodStartEnd 	= $d_WorkStatus['empws_periodStartEnd'];
	// 		$empwsperiod 			= explode(" - ", $empws_periodStartEnd);
	// 		$empws_periodEnd 		= date('Y-m-d', strtotime($empwsperiod[1]));
	// 		$empws_periodStart 		= date('Y-m-d', strtotime($empwsperiod[0]));

	// 		$q_uempworkStat = "UPDATE employmentworkstatus SET empws_periodEnd='$empws_periodEnd', 
	// 						empws_periodStart='$empws_periodStart' WHERE empws_id='$empws_id'";
	// 		$r_uempworkStat = mysqli_query($conhris,$q_uempworkStat) or die(mysql_error());

	// 		echo $d_WorkStatus['empws_periodStartEnd'].' '.$empws_periodEnd.' • '.$empws_periodStart.'<br/>';
    // 	}
	// }else{
	// 	$getwrkstatus = "Unknown";
	// }

	// $q_covered 	= "SELECT * from tblfiles";
	// $r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
	// $d_covered 	= mysqli_num_rows($r_covered);
	// if($d_covered > 0 ){
	// 	while($d_covered = mysqli_fetch_assoc($r_covered)) {
			
	// 		$ta_id 			= $d_covered['ta_id'];
	// 		$ta_periodDays 	= $d_covered['ta_periodDays'];

	// 		$q_incaseemerge = "UPDATE timekeepingactivities SET ta_periodDays='$ta_periodDays' WHERE 
	// 						ta_id='$ta_id'";
	// 		$r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
	// 		echo $ta_id."<br/>";
	//     }

	// }

 ?>