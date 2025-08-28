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

	if($master_key === 'getlistofEmployee'){

		$SofSidSpanYearStart 	= $_SESSION["SofSidSpanYearStart"];
		$SofSidSpanYearEnd 		= $_SESSION["SofSidSpanYearEnd"];
		$idheaderCompany 		= $_SESSION["idheaderCompany"];
		$SofSidSpanDate 		= date('m-d', strtotime($_SESSION["SofSidSpanDate"]));
		$SofSidSpanYearStart 	= date('Y-m-d', strtotime($SofSidSpanYearStart.'-'.$SofSidSpanDate));
		$SofSidSpanYearEnd 		= date('Y-m-d', strtotime($SofSidSpanYearEnd.'-'.$SofSidSpanDate));
		$currentDate 			= date('Y-m-d', strtotime($_SESSION["SofSidSpanDate"]));
		// echo $SofSidSpanYearStart.' '.$SofSidSpanYearEnd;
		$eventcounter 	= 0;
		$year 			= date('Y');

		if($idheaderCompany == 0){

			$q_anniversary 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
							employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
							(DATE_FORMAT(emps.emps_periodDate, '%Y-%m-%d') between '$SofSidSpanYearEnd' and '$SofSidSpanYearStart') and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=b.branch_id 
							and b.comp_id=c.comp_id and me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id 
							and empws.empws_metID=met.met_id and met.met_id=4 and me.me_mecID IN (1) order by emps.emps_periodDate desc, me.LName asc";

		}else{

			$q_anniversary 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
							employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
							(DATE_FORMAT(emps.emps_periodDate, '%Y-%m-%d') between '$SofSidSpanYearEnd' and '$SofSidSpanYearStart') and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=b.branch_id 
							and b.comp_id=c.comp_id and c.comp_id='$idheaderCompany' and me.me_empsID=emps.emps_id and 
							emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and empws.empws_metID=met.met_id and met.met_id=4 
							and me.me_mecID IN (1) order by emps.emps_periodDate desc, me.LName asc";

		}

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
				$empStatusID 	= $d_anniversary['me_empsID'];
				$getfinal 		= "";
				$q_empstatus = "SELECT * FROM employmentstatus as emps, 
							masterfile_employmentstatus as mes WHERE 
							emps.emps_mesID=mes.mes_id and 
							emps.emps_id='$empStatusID'";
				$r_empstatus = mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus = mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {

						$periodStart 		= date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
						$mes_id 			= $d_empstatus['mes_id'];
						$mes_particularName = $d_empstatus['mes_particular'];
						if($mes_id == 1 || $mes_id == 21){
							$mes_particular = "<span class='badge bg-success'>".
											$d_empstatus['mes_particular']."</span>";
						}else{
							$mes_particular = "<span class='badge bg-danger'>".
											$d_empstatus['mes_particular']."</span>";
						}

						if($d_empstatus['mes_particular'] === 'Active'){
							$periodEnd 	= date_create($currentDate);
						}else{
							$periodEnd 	= date_create($d_empstatus['emps_periodDate']);
						}

						$periodStart 	= date_create($periodStart);
						$periodDiff 	= date_diff($periodEnd,$periodStart);
						$numberofDays  	= $periodDiff->format("%a");

						if($numberofDays >= 365){
							$gettempone = $numberofDays / 365;
							if(is_int($gettempone)){

								if(is_int($gettempone) == 1){
									$getfinal 	= $gettempone.' Year';
								}else{
									$getfinal 	= $gettempone.' Years';
								}
									
							}else{
								$getyear 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getyear[1];
								$gettemptwo = $tempmonth * 12;
								$getmonth 	= explode(".",$gettemptwo);

								if(floor($gettempone) >=2){

									if($getmonth[0] == 0){
										$getfinal 	= $getyear[0].' Years';
									}else{
										$getfinal 	= $getyear[0].' Years & '.$getmonth[0].' Months';
									}

								}else{

									if($getmonth[0] == 0){
										$getfinal 	= $getyear[0].' Year';
									}else{
										if($getmonth[0] >= 2){
											$getfinal 	= $getyear[0].' Year & '.$getmonth[0].' Months';
										}else{
											$getfinal 	= $getyear[0].' Year & '.$getmonth[0].' Month';
										}
										
									}
								}
							}
						}

			    	}
				}else{
					$getfinal 			= "Not available";
					$mes_particular 	= "Unknown";
					$mes_particularName = "Unknown";
				}

				if($getfinal >= 1){

					$eventcounter 	= $eventcounter + 1;
					$branch_name 	= strtoupper($d_anniversary['comp_name']).', '.ucwords($d_anniversary['branch_name']);
					$callsign 		= strtoUpper($d_anniversary['CallSign']);
					if($callsign === "" || $callsign === "*"){
						$callsign = '';
					}else{
						$callsign = '('.$callsign.')';
					}

					if($getfinal == 1){
						$services = $getfinal.' of Service';
					}else{
						$services = $getfinal.' of Service';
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

					// <tr class="table-light">
                    //     <th scope="col" style="width: 50px;">#</th>
                    //     <th scope="col">Name</th>
                    //     <th scope="col">Company</th>
                    //     <th scope="col">Branch</th>
                    //     <th scope="col">Hired</th>
                    //     <th scope="col" class="text-end">Amount</th>
                    // </tr>

					echo '

						<tr>
                            <th scope="row" class="text-center">'.$eventcounter.'</th>
                            <td class="text-start">
                                <span class="fw-medium">'.$employeeName.' '.$callsign.'</span>
                            </td>
                            <td>'.$branch_name.'</td>
                            <td>'.$d_anniversary['mpos_particular'].'</td>
                            <td class="text-center">'.strtoupper(date("YMd", strtotime($d_anniversary['emps_periodDate']))).'</td>
                            <td class="text-end">'.$services.'</td>
                        </tr>
					';

					// echo '

					// 	<li class="list-group-item border-bottom border-top border-dashed">
                    //         <div class="d-flex align-items-start">
                    //         	<div class="flex-grow-1">
                    //                 <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Anniversary Celebration '.$eventcounter.'
                    //                 </div>
                    //             </div>
	                //             <div class="flex-shrink-0">
                    //                 <p class="text-muted fs-sm">'.strtoupper(date("YMd", strtotime($d_anniversary['emps_periodDate']))).'</p>
                    //             </div>
                    //         </div>
                    //         <div class="d-flex align-items-start">
                    //             <div class="flex-shrink-0 avatar-xs me-3">
                    //                 <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                    //             </div>
                    //             <div class="flex-grow-1 text-muted">
                    //                 <h5 class="fs-md mb-0">'.$employeeName.' '.$callsign.'</h5>
                    //                 <p class="mb-0">'.$d_anniversary['mpos_particular'].' • '.$branch_name.'</p>
                    //             </div>
                    //             <div class="flex-shrink-0">
                    //                 <p class="text-success fs-sm"><i class="ri-checkbox-circle-fill align-bottom me-1"></i>'.$services.'</p>
                    //             </div>
                    //         </div>
	                //     </li>

					// ';

				}
			}
		}
		if($eventcounter >0 ){
			$getCount 		= $eventcounter / 45;
			$getTotalloop 	= floor($getCount);

			for ($x = 1; $x <= $getTotalloop; $x++) {
			  	echo '

					<li class="list-group-item">
		                <div class="d-flex align-items-start">
		                	<div class="flex-grow-1"></div>
		                        <div class="flex-shrink-0">
		                        <p class="text-muted fs-sm"></p>
		                    </div>
		                </div>
		                <div class="d-flex align-items-start">
		                    <div class="flex-shrink-0 avatar-xs me-3"></div>
		                    <div class="flex-grow-1 text-muted">
		                        <h5 class="fs-md mb-0"></h5>
		                        <p class="mb-0"></p>
		                    </div>
		                    <div class="flex-shrink-0"></div>
		                </div>
		            </li>

				';
			}

		}
			

		// echo '

		// 	<li class="list-group-item">
        //         <div class="d-flex align-items-start">
        //         	<div class="flex-grow-1"></div>
        //                 <div class="flex-shrink-0">
        //                 <p class="text-muted fs-sm"></p>
        //             </div>
        //         </div>
        //         <div class="d-flex align-items-start">
        //             <div class="flex-shrink-0 avatar-xs me-3"></div>
        //             <div class="flex-grow-1 text-muted">
        //                 <h5 class="fs-md mb-0"></h5>
        //                 <p class="mb-0"></p>
        //             </div>
        //             <div class="flex-shrink-0"></div>
        //         </div>
        //     </li>
        //     <li class="list-group-item">
        //         <div class="d-flex align-items-start">
        //         	<div class="flex-grow-1"></div>
        //                 <div class="flex-shrink-0">
        //                 <p class="text-muted fs-sm"></p>
        //             </div>
        //         </div>
        //         <div class="d-flex align-items-start">
        //             <div class="flex-shrink-0 avatar-xs me-3"></div>
        //             <div class="flex-grow-1 text-muted">
        //                 <h5 class="fs-md mb-0"></h5>
        //                 <p class="mb-0"></p>
        //             </div>
        //             <div class="flex-shrink-0"></div>
        //         </div>
        //     </li>

		// ';

		
	}
	


	include("conn_close.php");
	
 ?>