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

	if($master_key === 'getlistofEmployee'){

		$listofmasterfilecompany 		= $_POST["listofmasterfilecompany"];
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
			$yesterday 		= date('m-d', strtotime($datetoday.'-1 day'));
			$tomorrow 		= date('m-d', strtotime($datetoday.'+1 day'));
			$eventcounter 	= 0;
			$anniversarycnt = 0;
			$q_birthday = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
						employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
						DATE_FORMAT(me.me_birthDate, '%m-%d')='$getMonthDay' and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id 
						and c.comp_id='$listofmasterfilecompany' and me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
						and me.me_empwsID=empws.empws_id and empws.empws_metID=met.met_id 
						and me.me_mecID IN (1, 4) order by DATE_FORMAT(me.me_birthDate, '%m-%d') desc";
			$r_birthday = mysqli_query($conhris,$q_birthday) or die(mysql_error());
			$d_birthday = mysqli_num_rows($r_birthday);
			if($d_birthday > 0 ){
				while($d_birthday = mysqli_fetch_assoc($r_birthday)) {

					$eventcounter 	= $eventcounter + 1;
					$employeeName 	= $d_birthday['FName'].' '.$d_birthday['MName'].' '.$d_birthday['LName'];
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= strtoupper($employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);

					$bdayyear 		= date("Y", strtotime($d_birthday['me_birthDate']));
					$birthdate 		= strtoupper(date("YMd", strtotime($d_birthday['me_birthDate'])));
					$bmandday 		= strtoupper(date("m-d", strtotime($d_birthday['me_birthDate'])));
					$age 			= $year - $bdayyear;

					if($d_birthday['CallSign'] === '*'){
						$CallSign = '';
					}else{
						$CallSign = ' ('.strtoupper($d_birthday['CallSign']).')';
					}

					$src = "http://127.0.0.1/motormate_hrms/".$d_birthday['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_birthday['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";

					}

					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">';
	                            if($yesterday === $bmandday){
	                            	$birthdaycolor = "info";
	                            	echo '
	                            		<div class="flex-grow-1">
		                                    <div class="badge bg-info bg-gradient mb-2"><i class="mdi mdi-star"></i> Yesterday, Birthday Celebration</div>
		                                </div>
	                            	';
	                            }else if($tomorrow === $bmandday){
	                            	$birthdaycolor = "primary";
	                            	echo '
	                            		<div class="flex-grow-1">
		                                    <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i> Tomorrow, Birthday Celebration</div>
		                                </div>
	                            	';
	                            }else if($getMonthDay === $todaymonthday){
	                            	$birthdaycolor = "success";
	                            	echo '
	                            		<div class="flex-grow-1">
		                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Today, Birthday Celebration</div>
		                                </div>
	                            	';
	                            }else{
	                            	$birthdaycolor = "secondary";
	                            	echo '
	                            		<div class="flex-grow-1">
		                                    <div class="badge bg-secondary bg-gradient mb-2"><i class="mdi mdi-star"></i> Birthday Celebration</div>
		                                </div>
	                            	';
	                            }

	                                echo '<div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.$birthdate.'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
	                                    <p class="mb-0">'.$d_birthday['mpos_particular'].'</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-'.$birthdaycolor.' fs-sm"><i class="ri-cake-2-line align-bottom me-1"></i>'.ordinal($age).' Birth Day</p>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';
					
				}

			}

			$idFirstDay = date ("Y-m-d", strtotime("+1 day", strtotime($idFirstDay)));

		}

		

	}


	if($master_key === 'printBirthday'){

		$listofmasterfilecompany 							= $_POST["listofmasterfilecompany"];
		$idMonthName 						= $_POST["idMonthName"];
		$_SESSION['idheaderCompany'] 		= $listofmasterfilecompany;
		$_SESSION['idBirthdayMonthName'] 	= $idMonthName;

	}

	include("conn_close.php");
	
 ?>