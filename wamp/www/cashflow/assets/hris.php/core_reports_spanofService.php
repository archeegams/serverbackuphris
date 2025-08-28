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

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'idSpanYearStartEnd'){

		// echo '<option value="Select Year">Select Year</option>';
		$idSpanYear 	= $_POST["idSpanYear"];
		$yearsofService = 0;
		for ($x = $idSpanYear-1; $x >= 1991; $x--) {
			$yearsofService = $yearsofService + 1;
			// if($yearsofService == 1){
				echo '<option value="'.$x.'">'.ordinal($yearsofService).' Year of Service</option>';
			// }else{
				// echo '<option value="'.$x.'">'.ordinal($yearsofService).' Years</option>';
			// }

		}

	}



	if($master_key === 'getlistofEmployee'){

		$idCompany 		= $_POST["idCompany"];
		$idMonthName 	= $_POST["idMonthName"];
		$idFirstDayTemp = date('Y').'-'.$idMonthName.'-01';
		$idFirstDay 	= date('Y-m-d', strtotime($idFirstDayTemp));
		$idLastDay 		= date("Y-m-t", strtotime($idFirstDay));

		// echo $idFirstDay.' '.$idLastDay;

		while (strtotime($idFirstDay) <= strtotime($idLastDay)) {

			$getMonthDay  	= date("m-d", strtotime($idFirstDay));
			// echo $getMonthDay.'<br/>';
			$datetoday 		= date('Y-m-d');
			$year 			= date('Y');
			$todaymonthday 	= date('m-d');
			$eventcounter 	= 0;
			$anniversarycnt = 0;
			
			$q_anniversary 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
							employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
							DATE_FORMAT(emps.emps_periodDate, '%m-%d')='$getMonthDay' and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
							and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
							c.comp_id='$idCompany' and me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID=empws.empws_id and empws.empws_metID=met.met_id 
							and me.me_mecID IN (1, 4) order by emps.emps_periodDate, 
							me.LName asc";
			$r_anniversary 	= mysqli_query($conhris,$q_anniversary) or die(mysql_error());
			$d_anniversary 	= mysqli_num_rows($r_anniversary);
			if($d_anniversary > 0 ){
				while($d_anniversary = mysqli_fetch_assoc($r_anniversary)) {

					$employeeName 	= $d_anniversary['FName'].' '.$d_anniversary['MName'].' '.$d_anniversary['LName'];
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= ucwords(strtolower($employeeName));
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
					$serviceyear 	= date("Y", strtotime($d_anniversary['emps_periodDate']));
					$service 		= $year - $serviceyear;

					if($service <> 0){

						$eventcounter = $eventcounter + 1;

						if($service == 1){
							$services = $service.' YEAR OF SERVICE';
						}else{
							$services = $service.' YEARS OF SERVICE';
						}

						if($d_anniversary['CallSign'] === '*'){
							$CallSign = '';
						}else{
							$CallSign = ' ('.strtoupper($d_anniversary['CallSign']).')';
						}

						$src = "http://127.0.0.1/motormate_hrms/".$d_anniversary['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_anniversary['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

						echo '

							<li class="list-group-item border-bottom border-top border-dashed">
		                        <div>
		                            <div class="d-flex align-items-start">';

		                            	if($getMonthDay === $todaymonthday){

			                            	$annivColor = "success";
			                            	echo '<div class="flex-grow-1">
				                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Today Anniversary Celebration</div>
				                                </div>';

			                            }else{

			                            	$annivColor = "secondary";
			                            	echo '<div class="flex-grow-1">
				                                    <div class="badge bg-'.$annivColor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Anniversary Celebration</div>
				                                </div>';

			                            }

		                                

		                                echo '<div class="flex-shrink-0">
		                                    <p class="text-muted fs-sm">'.strtoupper(date("YMd", strtotime($d_anniversary['emps_periodDate']))).'</p>
		                                </div>
		                            </div>

		                            <div class="d-flex align-items-start">

		                                <div class="flex-shrink-0 avatar-xs me-3">
		                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="user-pic">
		                                </div>
		                                <div class="flex-grow-1 text-muted">
		                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
		                                    <p class="mb-0">'.$d_anniversary['mpos_particular'].'</p>
		                                </div>
		                                <div class="flex-shrink-0">
		                                    <p class="text-'.$annivColor.' fs-sm"><i class="ri-checkbox-circle-fill align-bottom me-1"></i>'.$services.'</p>
		                                </div>
		                            </div>
		                        </div>
		                    </li>

						';

					}
				}
			}

			$idFirstDay = date ("Y-m-d", strtotime("+1 day", strtotime($idFirstDay)));

		}

		

	}


	if($master_key === 'generateAttlog'){

		$idPeriodCover 					= $_POST["idPeriodCover"];
		$branchID 						= $_POST["branchID"];
		$_SESSION['tkbranchID'] 		= $branchID;
		$_SESSION['tkidPeriodCover'] 	= $idPeriodCover;

	}

	include("conn_close.php");
	
 ?>