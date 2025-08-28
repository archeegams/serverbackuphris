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
	$hris_year_emps = $_SESSION['hris_year_emps'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	if($master_key === 'current_periodcover'){

		$activities = 0;
		$q_covered 	= "SELECT * from timekeepingperiodcover order by tkc_id desc limit 0,2";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_periodCover 	= $d_covered['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= $periodcovertemp[0];
				$periodend 			= $periodcovertemp[1];

	    	}

		}else{

			$tkc_id 		= 0;
			$periodstart 	= date('Y-m-d');
			$periodend 		= date('Y-m-d');

		}

		echo $tkc_id.'*+*+*'.$periodstart.'*+*+*'.$periodend.'*+*+*';

		$idEmpID 		= $hris_EmpID;
		$idPeriodStart 	= $periodstart;
		$idPeriodEnd 	= $periodend;
		$aidPeriodStart = $periodstart;
		$aidPeriodEnd 	= $periodend;
		$totalnumHours 	= 0;
		$cntRecentAct 	= 0;
		$numworkinghrs 	= 0;
		$numsundayhours = 0;
		$numsundaydays 	= 0;

		$numutcount 	= 0;
		$numunthrs 		= 0;

		$numabsentcount = 0;
		$numabsenthrs 	= 0;

		$numwithpaydays = 0;
		$numwithpayhrs 	= 0;

		$numvlsildays 	= 0;
		$numvlsilhrs 	= 0;

		$numtardiness 	= 0;
		$mintardiness 	= 0;


		while (strtotime($idPeriodStart) <= strtotime($idPeriodEnd)) {

			$tnumberOfHours 	= 0;
			$attlogcount 		= 0;
			$currentdate    	= date("Y-m-d", strtotime($idPeriodStart));
			$currentmonthday    = strtoupper(date("M-d", strtotime($idPeriodStart)));
			$attlogstart 		= "";
			$attlogend 			= "";
			$sunattlogstart 	= "";
			$sunattlogend 		= "";

			$q_biocount = "SELECT count(*) FROM timekeepingcurrent WHERE tk_date='$currentdate' 
						and tk_emp_id='$idEmpID' and tk_status='active' order by tk_time asc";
			$r_biocount = mysqli_query($conhris,$q_biocount) or die(mysql_error());
			$d_biocount = mysqli_fetch_row($r_biocount);
			$colspan 	= 10 - $d_biocount[0];

			echo '<tr>';
				echo '<td class="text-center">'.$currentmonthday.'</td>';

				$q_biometric 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$currentdate' 
								and tk_emp_id='$idEmpID' and tk_status='active' 
								order by tk_time asc";
				$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
				$d_biometric 	= mysqli_num_rows($r_biometric);
				if($d_biometric > 0 ){
					while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

						$tk_remarks 	= $d_biometric['tk_remarks'];
						$tk_linkid 		= $d_biometric['tk_linkid'];
						$attlogcount 	= $attlogcount + 1;
						$countlog 		= $attlogcount%2;
						$staticattlog 	= date('H:i', strtotime($d_biometric['tk_time']));
						$tnio_pTime 	= date('H:i:s', strtotime($d_biometric['tk_time']));

						$q_tknoinout 	= "SELECT * FROM timekeepingnoinout WHERE 
										tnio_periodDate='$currentdate' and tnio_empID='$idEmpID' 
										and tnio_periodTime='$tnio_pTime' 
										order by tnio_periodTime asc";
						$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
						$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
						if($d_tknoinout > 0 ){
							while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {
								$tnio_id = $d_tknoinout['tnio_id'];
							}
						}

						if($attlogcount == 1){

							$bioin 		= date('H:i', strtotime($d_biometric['tk_time']));
							$biohour 	= explode(":", $bioin);
							$timein 	= $biohour[0].':00';
							$timeend 	= $biohour[0].':20';

							if($timein < $bioin && $timeend > $bioin){

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
											id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">'.strtoupper(date("h:i", strtotime($d_biometric['tk_time']))).' ('.floor($biohour[1]).')
												</span>
											</a>
										</td>';

								}else{
									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" id="idFirstInLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', strtotime($timein)).'*#*#*'.date('H:i', strtotime($bioin)).'*#*#*'.floor($biohour[1]).'">
												'.strtoupper(date("h:i", strtotime($d_biometric['tk_time']))).' ('.floor($biohour[1]).')
											</a>
										</td>';
								}
								

							}else{

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", 
													strtotime($d_biometric['tk_time']))).'
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											'.strtoupper(date("h:i A", 
											strtotime($d_biometric['tk_time']))).'</td>';

								}

							}

							$sunattlogstart = strtotime($d_biometric['tk_time']);

						}else if($countlog == 0){

							if($d_biocount[0] == $attlogcount){

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", 
													strtotime($d_biometric['tk_time']))).'
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											'.strtoupper(date("h:i A", 
											strtotime($d_biometric['tk_time']))).'</td>';

								}

								$sunattlogend = strtotime($d_biometric['tk_time']);

							}else{

								$attlogstart = strtotime($d_biometric['tk_time']);

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											'.strtoupper(date("h:i A", 
												strtotime($d_biometric['tk_time']))).'</td>';

								}
								
							}

						}else if($countlog == 1 and $attlogcount >=3 ){

							$attlogend 		= strtotime($d_biometric['tk_time']);
							$lunchinexplode = explode(":", date('H:i', $attlogstart));
							$lunchotexplode = explode(":", date('H:i', $attlogend));
							$getHrstime 	= ($lunchotexplode[0] - $lunchinexplode[0]) * 60;


							if($getHrstime == 0){

								if(round($lunchinexplode[1]) == round($lunchotexplode[1])){
									$getMintime = $lunchinexplode[1] - $lunchotexplode[1];
								// }else if(round($lunchinexplode[1]) > round($lunchotexplode[1])){
								// 	$getMintime = "dako";
								}else{
									$getMintime = ($lunchotexplode[1] - $lunchinexplode[1]);
									// $getMintime = "gamay";
								}


							}else{

								if(round($lunchinexplode[1]) == round($lunchotexplode[1])){
									$getMintime = ($lunchinexplode[1] - $lunchotexplode[1]) + $getHrstime;
								}else if(round($lunchinexplode[1]) > round($lunchotexplode[1])){
									$getMintime = $getHrstime - ($lunchinexplode[1] - $lunchotexplode[1]);
								}else{
									$getMintime = $getHrstime - ($lunchinexplode[1] - $lunchotexplode[1]);
								}


							}

							if($getMintime == 60){

								echo '<td class="text-center" width="9%">
										'.strtoupper(date("h:i A", 
											strtotime($d_biometric['tk_time']))).'
									</td>';


							}else if($getMintime > 60){

								$initiallate = $getMintime - 60;

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" id="idBreakTimeLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', $attlogstart).'*#*#*'.date('H:i', $attlogend).'*#*#*'.$getMintime.'">
												'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
											</a>
										</td>';

								}
								

							}else{

								$snacktimestart = date('H:i:s', $attlogstart);
								$snacktimeend 	= date('H:i:s', $attlogend);
								$midmorningfrom = date('H:i:s', strtotime('9:00:00'));
								$midmorningend 	= date('H:i:s', strtotime('10:30:00'));
								$midafterfrom 	= date('H:i:s', strtotime('15:00:00'));
								$midafterend 	= date('H:i:s', strtotime('16:00:00'));

								if($snacktimestart > $midmorningfrom && $snacktimestart < $midmorningend || $snacktimestart > $midafterfrom && $snacktimestart < $midafterend){

									if($getMintime > 15){
										$initiallate = $getMintime - 15;
										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" id="idSnackTimeLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', $attlogstart).'*#*#*'.date('H:i', $attlogend).'*#*#*'.$getMintime.'">
													'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
												</a>
											</td>';

									}else{

										if($tk_remarks === "notimeinout"){

											echo '<td class="text-center" width="9%">
													<a href="javascript:void(0);" class="link-danger" 
														id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
														<span class="badge badge-pill bg-danger" data-key="t-hot">
															'.strtoupper(date("h:i A", 
																strtotime($d_biometric['tk_time']))).'
														</span>
													</a>
												</td>';

										}else{

											echo '<td class="text-center" width="9%">
													'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
												</td>';

										}

									}

								}else{

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
															strtotime($d_biometric['tk_time']))).'
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												'.strtoupper(date("h:i A", 
													strtotime($d_biometric['tk_time']))).'
											</td>';

									}

								}

							}

							if($d_biocount[0] == $attlogcount){

								$sunattlogend = strtotime($d_biometric['tk_time']);

							}

						}else if($d_biocount[0] == $attlogcount){

							if($d_biocount[0]%2 == 0){

								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											'.strtoupper(date("h:i A", 
												strtotime($d_biometric['tk_time']))).'</td>';

								}

								
							}else{


								if($tk_remarks === "notimeinout"){

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$gettotalmin.')
												</span>
											</a>
										</td>';

								}else{

									echo '<td class="text-center" width="9%">
											<a href="javascript:void(0);" class="link-danger">
												'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$gettotalmin.')
											</a>
										</td>';

								}

								
								// echo '<td class="text-center" width="9%">'.strtoupper(date("h:i A", 
								// 	strtotime($d_biometric['tk_time']))).'</td>';

							}
							
							$sunattlogend = strtotime($d_biometric['tk_time']);
						}

					}
				}

				$weekDay = date('w', strtotime($currentdate));


				$echoActivities = "";
				$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_empID='$idEmpID' 
								and ('".$currentdate."' BETWEEN ta_periodStart and ta_periodEnd) 
								order by ta_periodStart desc";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_num_rows($r_activities);
				if($d_activities > 0 ){
					while($d_activities = mysqli_fetch_assoc($r_activities)) {

						$cntRecentAct  	= $cntRecentAct + 1;
						$ta_tacCode 	= $d_activities['ta_tacCode'];
						if($d_activities['ta_periodDays'] >= 1){

							$numofdays 		= "Whole Day";
							$numberhours 	= 8;
							
						}else{

							$numofdays 		= "Half Day";
							$numberhours 	= 4;

						}
						$categorycolor 	= "warning";
						$q_tacategory 	= "SELECT * FROM timekeepingactivitiescategory 
										WHERE tac_code='$ta_tacCode'";
						$r_tacategory 	= mysqli_query($conhris,$q_tacategory) or die(mysql_error());
						$d_tacategory 	= mysqli_num_rows($r_tacategory);
						if($d_tacategory > 0 ){
							while($d_tacategory = mysqli_fetch_assoc($r_tacategory)) {
								$tac_particular = $d_tacategory['tac_particular'];
								$tac_category = $d_tacategory['tac_category'];
								if($tac_category === "approvedwithpay" || $tac_category === "withadditional"){
									$categorycolor 	= "success";
								}else if($tac_category === "approvedwithoutpay" || $tac_category === "withdeduction"){
									$categorycolor 	= "danger";
								}else if($tac_category === "bothwithandwithout"){
									$categorycolor 	= "info";
								}else{
									$categorycolor 	= "info";
								}
							}
						}else{
							$tac_particular = "{err}";
							$categorycolor 	= "warning";
						}
						}

							$numvlsildays 	= $numvlsildays + 1;
							$numvlsilhrs 	= $numvlsilhrs + $numberhours;
							$tnumberOfHours = $tnumberOfHours + $numberhours;
							$echoActivities = $echoActivities.' 
											<a href="javascript:void(0);" class="link-'.$categorycolor.'" 
												id="EventViewer*#*#*'.$ta_tacCode.'*#*#*'.$d_activities['ta_id'].'">
												<span class="badge badge-pill bg-'.$categorycolor.' '.$tac_category.'" data-key="t-hot">
													'.strtoupper($d_activities['ta_tacCode']).' ('.$numofdays.')
												</span>
											</a>';


						// if($ta_tacCode === "vacation" || $ta_tacCode === "sick"){

						// 	$numvlsildays 	= $numvlsildays + 1;
						// 	$numvlsilhrs 	= $numvlsilhrs + $numberhours;
						// 	$tnumberOfHours = $tnumberOfHours + $numberhours;
						// 	$echoActivities = $echoActivities.' 
						// 					<a href="javascript:void(0);" class="link-danger" 
						// 						id="EventViewer*#*#*'.$ta_tacCode.'*#*#*'.$d_activities['ta_id'].'">
						// 						<span class="badge badge-pill bg-success" data-key="t-hot">
						// 							'.strtoupper($d_activities['ta_tacCode']).' ('.$numofdays.')
						// 						</span>
						// 					</a>';

						// }else if($ta_tacCode === "ontrip" || $ta_tacCode === "incentive"){

						// 	if($weekDay == 0){

						// 		// $numwithpaydays = $numwithpaydays + 1;
						// 		// $numwithpayhrs 	= $numwithpayhrs + $numberhours;
						// 		// $tnumberOfHours = $tnumberOfHours + $numberhours;

						// 	}else{

						// 		$numwithpaydays = $numwithpaydays + 1;
						// 		$numwithpayhrs 	= $numwithpayhrs + $numberhours;
						// 		$tnumberOfHours = $tnumberOfHours + $numberhours;

						// 	}
							
						// 	$echoActivities = $echoActivities.' 
						// 					<a href="javascript:void(0);" class="link-danger" 
						// 						id="EventViewer*#*#*'.$ta_tacCode.'*#*#*'.$d_activities['ta_id'].'">
						// 						<span class="badge badge-pill bg-success" data-key="t-hot">
						// 							'.strtoupper($d_activities['ta_tacCode']).' ('.$numofdays.')
						// 						</span>
						// 					</a>';

						// }else if($ta_tacCode === "absent"){

						// 	$numabsentcount = $numabsentcount + 1;
						// 	$numabsenthrs 	= $numabsenthrs + $numberhours;
						// 	$echoActivities = $echoActivities.' 
						// 					<a href="javascript:void(0);" class="link-danger" 
						// 						id="EventViewer*#*#*'.$ta_tacCode.'*#*#*'.$d_activities['ta_id'].'">
						// 						<span class="badge badge-pill bg-danger" data-key="t-hot">
						// 							'.strtoupper($d_activities['ta_tacCode']).' ('.$numofdays.')
						// 						</span>
						// 					</a>';



						// }


			    	}
				}

				$q_tardiness 	= "SELECT * FROM tblemployeemasterfile as em, 
								timekeepingtardiness as tkt WHERE em.EmpID='$idEmpID' 
								and em.EmpID=tkt.tkt_empID and tkt.tkt_periodDate='$currentdate'
								order by tkt.tkt_periodDate desc";
				$r_tardiness 	= mysqli_query($conhris,$q_tardiness) or die(mysql_error());
				$d_tardiness 	= mysqli_num_rows($r_tardiness);
				if($d_tardiness > 0 ){
					while($d_tardiness = mysqli_fetch_assoc($r_tardiness)) {

						$tkt_timeMinute = $d_tardiness['tkt_timeMinute'];
						$numtardiness  	= $numtardiness + 1;
						$mintardiness 	= $mintardiness + $tkt_timeMinute;

						$echoActivities = $echoActivities.' 
										<a href="javascript:void(0);" class="link-danger" 
											id="EventViewer*#*#*tardiness*#*#*'.$d_tardiness['tkt_id'].'">
											<span class="badge badge-pill bg-danger" data-key="t-hot">
												Tardiness ('.$tkt_timeMinute.')
											</span>
										</a>';



			    	}
				}


				if($colspan == 10){

					if($weekDay == 0){
						
						echo '<td class="text-end" colspan="'.$colspan.'">
								'.$echoActivities.'
								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday
								</span>
                            </td>';

    				}else{

    					echo '<td class="text-end" colspan="'.$colspan.'">'.$echoActivities.'</td>';

    				}

				}else{

					if($weekDay == 0){

						if($d_biocount[0] > 1){

							$sungetHrstime 	= number_format(($sunattlogend - $sunattlogstart)/3600,2);
							$sungetMintime 	= number_format((($sungetHrstime-floor($sungetHrstime)) * 60 ),0);
						}else{

							$sungetHrstime = 0;
							$sungetMintime = 0;
						}
						
						if($d_biocount[0]%2 == 0){ 

							echo '<td class="text-end" colspan="'.$colspan.'">
									'.$echoActivities.'
									<span class="badge badge-pill bg-success" data-key="t-hot">Sunday '.$sungetHrstime.'</span>
									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                    	<i class="ri-add-circle-line align-middle text-success"></i>
                                	</button>
									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'">
                                        <i class="ri-timer-flash-line align-middle text-warning"></i>
                                    </button>
                            	</td>';

						}else{

							echo '<td class="text-end" colspan="'.$colspan.'">
									'.$echoActivities.'
									<span class="badge badge-pill bg-success" data-key="t-hot">Sunday '.$sungetHrstime.'</span>
									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                    	<i class="ri-add-circle-line align-middle text-danger"></i>
                                	</button>
	                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'">
                                        <i class="ri-timer-flash-line align-middle text-danger"></i>
                                    </button>
                            	</td>';

						}   

						if(floor($sungetHrstime) >= 8){

							$tnumberOfHours = $tnumberOfHours + 8;

						}else if(floor($sungetHrstime) >= 6){

							$tnumberOfHours = $tnumberOfHours + 6;

						}else if(floor($sungetHrstime) >= 4){

							$tnumberOfHours = $tnumberOfHours + 4;

						}else if(floor($sungetHrstime) >= 3){

							$tnumberOfHours = $tnumberOfHours + round($sungetHrstime);
							
						}else{

							$tnumberOfHours = $tnumberOfHours + floor($sungetHrstime);
							
						}
						
						$numsundaydays 	= $numsundaydays + 1;
						$numsundayhours = $numsundayhours + $tnumberOfHours;

    				}else{

    					if($d_biocount[0] > 1){

							$sungetHrstime 	= number_format(($sunattlogend - $sunattlogstart)/3600,2);
							$sungetMintime 	= number_format((($sungetHrstime-floor($sungetHrstime)) * 60 ),0);
						}else{

							$sungetHrstime = 0;
							$sungetMintime = 0;
						}

						if(floor($sungetHrstime) >= 8){

							$tnumberOfHours = $tnumberOfHours + 8;

						// }else if(floor($sungetHrstime) >= 5){
						}else if(floor($sungetHrstime) >= 4){

							// $tnumberOfHours = ($tnumberOfHours + floor($sungetHrstime))-1;
							// $tnumberOfHours = ($tnumberOfHours + round($sungetHrstime)) - 1;

							$tnumberOfHours = $tnumberOfHours + 4;

						}else{

							// $tnumberOfHours = $tnumberOfHours + floor($sungetHrstime);
							$tnumberOfHours = $tnumberOfHours + round($sungetHrstime);

						}

						// if more than 8 hours ang daily
						if($tnumberOfHours >= 8){

							$tnumberOfHours = 8;
							$numworkinghrs 	= $numworkinghrs + 8;

						}else{

							$numworkinghrs 	= $numworkinghrs + $tnumberOfHours;

						}

						

						if($d_biocount[0]%2 == 0){ 

							echo '<td class="text-end" colspan="'.$colspan.'">
									'.$echoActivities.'
									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                    	<i class="ri-add-circle-line align-middle text-success"></i>
                                	</button>
	                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'">
                                        <i class="ri-timer-flash-line align-middle text-warning"></i>
                                    </button>
                                </td>';

						}else{

							// just incase 1 attlog only per day
							if($d_biocount[0] == 1){

								echo '<td class="text-end" colspan="'.$colspan.'">
                               			'.$echoActivities.'
                               			<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idEntrynoinoutErr*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('h:i A', $sunattlogstart).'">
                                        	<i class="ri-add-circle-line align-middle text-danger"></i>
                                    	</button>
		                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                            <i class="ri-timer-flash-line align-middle text-danger"></i>
                                        </button>
                                	</td>';

							}else{

								echo '<td class="text-end" colspan="'.$colspan.'">
                               			'.$echoActivities.'
                               			<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idEntrynoinout*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('h:i A', $sunattlogstart).'*#*#*'.date('h:i A', $sunattlogend).'">
                                        	<i class="ri-add-circle-line align-middle text-danger"></i>
                                    	</button>
		                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                            <i class="ri-timer-flash-line align-middle text-danger"></i>
                                        </button>
                                	</td>';

							}
                               	

						}  

    					
    				}

				}

				$totalnumHours = $totalnumHours + $tnumberOfHours;
				echo '<td class="text-center">'.$tnumberOfHours.'</td>';

			echo '</tr>';

			$idPeriodStart = date ("Y-m-d", strtotime("+1 day", strtotime($idPeriodStart)));

		}

		$numworkingdays 	= $numworkinghrs / 8;
		$totalsummarycount  = $numworkinghrs + $numsundayhours + $numvlsilhrs + 
							$numwithpayhrs + $numabsenthrs + $numunthrs;

		echo "*+*+*";

		if($numworkinghrs !=0){

            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                    WD : '.number_format($numworkingdays,2).' Days • '.$numworkinghrs.' Hours
                </div>';

       	}
		
       	if($numsundayhours !=0){

       		echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                    Sunday: '.$numsundaydays.' x • '.$numsundayhours.' Hours
                </div>';

       	}


       	if($numvlsilhrs !=0){
       	
            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                    VL-SIL : '.$numvlsildays.' x • '.$numvlsilhrs.' Hours
                </div>';

       	}

       	if($numwithpayhrs !=0){
       	
            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
                    W-PAY : '.$numwithpaydays.' x • '.$numwithpayhrs.' Hours
                </div>';

       	}
            

        if($numabsenthrs != 0){

        	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
	                Absent : '.$numabsentcount.' Days • '.$numabsenthrs.' Hours
	            </div>';

        }

        if($numunthrs != 0){

        	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
                    Undertime : '.$numabsentcount.' x • '.$numunthrs.' Hours
                </div>';

        }

        if($mintardiness != 0){

        	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
                    Tardiness : '.$numtardiness.' x • '.$mintardiness.' Minutes
                </div>';

        }
        

        if($totalsummarycount == 0){

        	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>No Summary Data Found!
                </div>';

        }


        echo "*+*+*";

        $totalnumDays = $totalnumHours / 8;
        echo '<i class="ph-calendar align-middle me-1"></i>'.number_format($totalnumDays,2).' Days';



	}



	if($master_key === 'idEventViewer'){

		$idViewerKey 	= $_POST["idViewerKey"];
		$idEventID 		= $_POST["idEventID"];

		if($idViewerKey === "tardiness"){

			echo $idEventID;
			$q_tardiness 	= "SELECT * FROM timekeepingtardiness WHERE tkt_id='$idEventID'";
			$r_tardiness 	= mysqli_query($conhris,$q_tardiness) or die(mysql_error());
			$d_tardiness 	= mysqli_num_rows($r_tardiness);
			if($d_tardiness > 0 ){
				while($d_tardiness = mysqli_fetch_assoc($r_tardiness)) {

					$tkt_serial 	= $d_tardiness['tkt_serial'];
					$tkt_periodDate = date('Y-M-d', strtotime($d_tardiness['tkt_periodDate']));
					$tkt_timeStart 	= date('h:i A', strtotime($d_tardiness['tkt_timeStart']));
					$tkt_timeEnd 	= date('h:i A', strtotime($d_tardiness['tkt_timeEnd']));
					$tkt_timeMinute = $d_tardiness['tkt_timeMinute'];
					$tkt_remark 	= $d_tardiness['tkt_remark'];
					if($tkt_timeMinute == 1){
						$minParticular = "minute";
					}else{
						$minParticular = "minutes";
					}

					echo $tkt_serial.'*+*+*'.
						strtoupper($tkt_periodDate).'*+*+*'.
						$tkt_timeStart.'*+*+*'.
						$tkt_timeEnd.'*+*+*'.
						$tkt_timeMinute.'*+*+*'.
						$tkt_remark.' : <b class="text-primary-emphasis">'.
						$tkt_timeMinute.' '.$minParticular.'</b>*+*+*
						<div class="text-end">
                            <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                            	id="tardiness*#*#*remove*#*#*'.$idEventID.'" 
                            	role="button">Delete Forever</a>
                        </div>';

		    	}
			}

		}else if($idViewerKey === "notimeinout"){

			echo $idEventID;
			$q_tknoinout 	= "SELECT * FROM timekeepingnoinout WHERE tnio_id='$idEventID'";
			$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
			$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
			if($d_tknoinout > 0 ){
				while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {

					$tnio_serial 		= $d_tknoinout['tnio_serial'];
					$tnio_periodDate 	= date('Y-M-d', strtotime($d_tknoinout['tnio_periodDate']));
					$tnio_periodTime 	= date('h:i A', strtotime($d_tknoinout['tnio_periodTime']));
					$tnio_penalty 		= $d_tknoinout['tnio_penalty'];
					$tnio_remark 		= $d_tknoinout['tnio_remark'];
					$tnio_periodTimeEnd = "";

					echo $tnio_serial.'*+*+*'.
						strtoupper($tnio_periodDate).'*+*+*'.
						$tnio_periodTime.'*+*+*'.
						$tnio_periodTimeEnd.'*+*+*'.
						$tnio_remark.'*+*+*
						<b class="text-primary-emphasis">'.
						number_format($tnio_penalty,2).' Penalty</b>*+*+*
						<div class="text-end">
                            <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                            	id="notimeinout*#*#*remove*#*#*'.$idEventID.'" 
                            	role="button">Delete Forever</a>
                        </div>';


				}
			}

		// }else if($idViewerKey === "absent"){

		}else{

			// echo $idEventID;
			$q_tknoinout 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$idEventID'";
			$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
			$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
			if($d_tknoinout > 0 ){
				while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {

					$ta_tacID 			= $d_tknoinout['ta_tacID'];
					$ta_serial 			= $d_tknoinout['ta_serial'];
					$ta_periodStart 	= date('Y-M-d', strtotime($d_tknoinout['ta_periodStart']));
					$ta_periodEnd 		= date('Y-M-d', strtotime($d_tknoinout['ta_periodEnd']));
					$ta_periodDays 		= $d_tknoinout['ta_periodDays'];
					$ta_particular 		= $d_tknoinout['ta_particular'];

					if($ta_periodDays === "0.5"){
						$idEventDays = "Half Day";
					}else if($ta_periodDays == 1){
						$idEventDays = "1 Day";
					}else{
						$idEventDays = $ta_periodDays.' Days';
					}

					$q_tacategory 	= "SELECT * FROM timekeepingactivitiescategory 
									WHERE tac_id='$ta_tacID'";
					$r_tacategory 	= mysqli_query($conhris,$q_tacategory) or die(mysql_error());
					$d_tacategory 	= mysqli_num_rows($r_tacategory);
					if($d_tacategory > 0 ){
						while($d_tacategory = mysqli_fetch_assoc($r_tacategory)) {
							$tac_particular = $d_tacategory['tac_particular'];
							$tac_category = $d_tacategory['tac_category'];
							if($tac_category === "withpay"){
								$categorycolor 	= "success";
							}else if($tac_category === "withoutpay"){
								$categorycolor 	= "danger";
							}else if($tac_category === "both"){
								$categorycolor 	= "info";
							}
						}
					}else{
						$tac_particular = "{err}";
						$categorycolor 	= "warning";
					}

					if($ta_periodStart === $ta_periodEnd){
						$idEventDateActivities = $ta_periodStart;
					}else{
						$idEventDateActivities = $ta_periodStart.' - '.$ta_periodEnd;
					}

					echo '<div class="modal-header p-3 bg-'.$categorycolor.'-subtle">
                            <h5 class="modal-title">Event : '.$tac_particular.'</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div>*+*+*'.
                        strtoupper($idEventDateActivities).'*+*+*'.
                        strtoupper($ta_serial).'*+*+*'.
                        strtoupper($idEventDays).'*+*+*'.
                        $ta_particular;
                        
					// 	<b class="text-primary-emphasis">'.
					// 	number_format($ta_periodDays,2).' Day</b>*+*+*
					// 	<div class="text-end">
                    //         <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                    //         	id="notimeinout*#*#*remove*#*#*'.$idEventID.'" 
                    //         	role="button">Delete Forever</a>
                    //     </div>';


				}
			}


		}

	}

	if($master_key === 'EventButton'){

		$idEventKey 	= $_POST["idEventKey"];
		$idEventAction 	= $_POST["idEventAction"];
		$idEventLinkID 	= $_POST["idEventLinkID"];

		if($idEventKey === "tardiness"){

			if($idEventAction === "remove"){
				$q_remove 	= "DELETE FROM timekeepingtardiness WHERE tkt_id='$idEventLinkID'";
				$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
				echo "Data-Relation : Tardiness Link ID #".$idEventLinkID.' is Successfully Deleted!';
			}

		}else if($idEventKey === "notimeinout"){

			if($idEventAction === "remove"){
				$q_remove 	= "DELETE FROM timekeepingnoinout WHERE tnio_id='$idEventLinkID'";
				$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
				$q_linkid 	= "DELETE FROM timekeepingcurrent WHERE tk_linkid='$idEventLinkID' 
							and tk_remarks='notimeinout'";
				$r_linkid 	= mysqli_query($conhris,$q_linkid) or die(mysql_error());
				echo "Data-Relation : No In & Out Link ID #".$idEventLinkID.' is Successfully Deleted!';
			}

		}

	}
	



























	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'todaysevent'){

		$monthandday 	= date('m-d');
		$year 			= date('Y');
		$eventcounter 	= 0;
		$anniversarycnt = 0;
		$q_birthday = "SELECT em.emp_id,em.Salutation,em.FName,em.MName,em.LName,em.CallSign,
					em.DOB,c.comp_name,b.branch,p.position,em.Date_Hired,em.filename,em.Gender 
					FROM tblemployeemasterfile as em, employee_designation as ed, position as p, 
					branch as b, company as c, employee_employment_status as emps, 
					employee_workstatus as empw, employee_status as emstat WHERE 
					DATE_FORMAT(em.dob, '%m-%d')='$monthandday' and em.position_status_id=ed.empp_id 
					and ed.empp_position=p.posid and ed.empp_branch=b.branch_id and 
					b.comp_id=c.comp_id and em.emp_status_id=emps.emps_id and 
					(emps.emps_status=1 or emps.emps_status='21') and 
					em.work_status_id=empw.empw_id and empw.empw_status=emstat.emp_id 
					and emstat.emp_status<>'On-Call' order by em.DOB, em.Date_Hired, em.LName asc";
		$r_birthday = mysqli_query($conhris,$q_birthday) or die(mysql_error());
		$d_birthday = mysqli_num_rows($r_birthday);
		if($d_birthday > 0 ){
			while($d_birthday = mysqli_fetch_assoc($r_birthday)) {

				$eventcounter 	= $eventcounter + 1;
				$bdayyear 	= date("Y", strtotime($d_birthday['DOB']));
				$age 		= $year - $bdayyear;

				if($d_birthday['CallSign'] === '*'){
					$CallSign = '';
				}else{
					$CallSign = ' ('.strtoupper($d_birthday['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_birthday['filename'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_birthday['filename'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}

				echo '
					<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
                        <div class="card-body">
                            <div class="d-flex gap-2">
                                <div class="flex-shrink-0 position-relative">
                                    <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                                    <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-danger p-1"><span class="visually-hidden">unread messages</span></span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="text-muted clearfix float-end">
                                    	<b class="text-primary-emphasis">'.ordinal($age).' Birth Day</b></span>
                                    <h6 class="fs-md mb-1"><a href="#!" class="text-reset">
                                    	'.$d_birthday['FName'].' '.$d_birthday['MName'].' '.$d_birthday['LName'].'</a></h6>
                                    	<p class="text-muted mb-0">Member Since : 
                                    		<b class="text-primary-emphasis">'.strtoupper(date("YMd", strtotime($d_birthday['Date_Hired']))).'</b>
                                    	</p>
                                    	<p class="text-muted mb-0">Designation : 
                                    		<b class="text-primary-emphasis">'.$d_birthday['position'].'</b>
                                    	</p>
                                    	<p class="text-muted mb-0">Branch : 
                                    		<b class="text-primary-emphasis">'.$d_birthday['comp_name'].' '.$d_birthday['branch'].'</b>
                                    	</p>
                                </div>
                            </div>
                        </div>
                    </div>

				';

				
			}

		}

		$q_anniversary 	= "SELECT em.emp_id,em.Salutation,em.FName,em.MName,em.LName,
						em.CallSign,c.comp_name,b.branch,p.position,em.Date_Hired,em.filename,
						em.Gender FROM tblemployeemasterfile as em, employee_designation as ed, 
						position as p, branch as b, company as c, employee_employment_status as emps, 
						employee_workstatus as empw, employee_status as emstat WHERE 
						DATE_FORMAT(em.Date_Hired, '%m-%d')='$monthandday' and 
						em.position_status_id=ed.empp_id and ed.empp_position=p.posid 
						and ed.empp_branch=b.branch_id and b.comp_id=c.comp_id and 
						em.emp_status_id=emps.emps_id and emps.emps_status=1 and 
						em.work_status_id=empw.empw_id and empw.empw_status=emstat.emp_id 
						and emstat.emp_status<>'On-Call' order by em.Date_Hired, 
						em.LName asc";
		$r_anniversary 	= mysqli_query($conhris,$q_anniversary) or die(mysql_error());
		$d_anniversary 	= mysqli_num_rows($r_anniversary);
		if($d_anniversary > 0 ){
			while($d_anniversary = mysqli_fetch_assoc($r_anniversary)) {

				
				$serviceyear 	= date("Y", strtotime($d_anniversary['Date_Hired']));
				$service 		= $year - $serviceyear;

				if($service <> 0){

					$eventcounter = $eventcounter + 1;

					if($service == 1){
						$services = $service.' Year of Service';
					}else{
						$services = $service.' Years of Service';
					}

					if($d_anniversary['CallSign'] === '*'){
						$CallSign = '';
					}else{
						$CallSign = ' ('.strtoupper($d_anniversary['CallSign']).')';
					}

					$src = "http://127.0.0.1/motormate_hrms/".$d_anniversary['filename'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_anniversary['filename'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					// <div class="flex-shrink-0">
                    //     <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                    // </div>
					echo '
						<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
	                        <div class="card-body">
	                            <div class="d-flex gap-2">
	                                
	                                <div class="flex-shrink-0 position-relative">
                                        <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                                        <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-danger p-1"><span class="visually-hidden">unread messages</span></span>
                                    </div>
	                                
	                                <div class="flex-grow-1">
	                                    <span class="text-muted clearfix float-end">
	                                    	<b class="text-primary-emphasis">'.$services.'</b></span>
	                                    <h6 class="fs-md mb-1"><a href="#!" class="text-reset">
	                                    	'.$d_anniversary['FName'].' '.$d_anniversary['MName'].' '.$d_anniversary['LName'].'</a></h6>
	                                    	<p class="text-muted mb-0">Member Since : 
	                                    		<b class="text-primary-emphasis">'.strtoupper(date("YMd", strtotime($d_anniversary['Date_Hired']))).'</b>
	                                    	</p>
	                                    	<p class="text-muted mb-0">Designation : 
	                                    		<b class="text-primary-emphasis">'.$d_anniversary['position'].'</b>
	                                    	</p>
	                                    	<p class="text-muted mb-0">Branch : 
	                                    		<b class="text-primary-emphasis">'.$d_anniversary['comp_name'].' '.$d_anniversary['branch'].'</b>
	                                    	</p>
	                                </div>
	                            </div>
	                        </div>
	                    </div>

					';

				}
			}
		}

		if($eventcounter == 0){

			echo '

				<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
                    <div class="card-body">
	                    <div class="text-center py-4">
	                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                        <h5 class="mt-2">Sorry! No Event Found</h5>
	                        <p class="text-muted mb-0">We did not find any Events for you.</p>
	                    </div>
		            </div>
		        </div>

			';
		}

	}


	if($master_key === 'analytics'){

		$monthandday 	= date('m-d');
		$thisyearend 	= date('Y');

		$q_mgccount = "SELECT COUNT(*) FROM tblemployeemasterfile as em, 
					employee_designation as ed, position as p, employee_employment_status as eemps, 
					branch as br, company as com, employee_workstatus as empw, 
					employee_status as empst WHERE em.work_status_id<>'0' and 
					em.work_status_id=empw.empw_id and empw.empw_status=empst.emp_id and 
					empst.emp_status<>'Freelance' and em.emp_status_id=eemps.emps_id and 
					DATE_FORMAT(eemps.emps_date,'%Y')<='$thisyearend' and 
					(eemps.emps_status='1' or eemps.emps_status='21') 
					and em.position_status_id=ed.empp_id and ed.empp_position=p.posid and 
					ed.empp_branch=br.branch_id and br.comp_id=com.comp_id 
					order by eemps.emps_date desc";

		$r_mgccount = mysqli_query($conhris,$q_mgccount) or die(mysql_error());
		$d_mgccount = mysqli_fetch_row($r_mgccount);
		$gettotalemployee = $d_mgccount[0];

		echo '

			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <!-- <div class="dropdown float-end">
                            <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="text-muted fs-lg"><i class="mdi mdi-dots-vertical align-middle"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#">Today</a>
                                <a class="dropdown-item" href="#">Last Week</a>
                                <a class="dropdown-item" href="#">Last Month</a>
                                <a class="dropdown-item" href="#">Current Year</a>
                            </div>
                        </div> -->
                        <p class="fs-md text-muted mb-0">Total Employee</p>

                        <div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4"><span class="counter-value" data-target="'.$d_mgccount[0].'">'.$d_mgccount[0].'</span></h3>
                                <p class="text-warning mb-0"><i class="bi bi-arrow-up me-1"></i> 100%</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                </div>
            </div>

		';

		$q_regular 	= "SELECT COUNT(*) FROM tblemployeemasterfile as em, 
					employee_designation as ed, position as p, 
					employee_employment_status as eemps, branch as br, company as com, 
					employee_workstatus as empw WHERE em.emp_status_id=eemps.emps_id and 
					DATE_FORMAT(eemps.emps_date,'%Y')<='$thisyearend' and 
					em.work_status_id=empw.empw_id and empw.empw_status='4' and 
					(eemps.emps_status='1' or eemps.emps_status='21') and 
					em.position_status_id=ed.empp_id and ed.empp_position=p.posid and 
					ed.empp_branch=br.branch_id and br.comp_id=com.comp_id 
					order by eemps.emps_date desc";
		$r_regular 	= mysqli_query($conhris,$q_regular) or die(mysql_error());
		$d_regular 	= mysqli_fetch_row($r_regular);

		$gettempdata 		= $d_regular[0] / $gettotalemployee;
		$getpercentage 		= $gettempdata * 100;
		$getfinalpercentage = number_format($getpercentage, 1).'%';

		echo '

			<div class="col-xl-3 col-sm-6">
	            <div class="card">
	                <div class="card-body">
	                    <!-- <div class="dropdown float-end">
	                        <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
	                            <span class="text-muted fs-lg"><i class="mdi mdi-dots-vertical align-middle"></i></span>
	                        </a>
	                        <div class="dropdown-menu dropdown-menu-end">
	                            <a class="dropdown-item" href="#">Today</a>
	                            <a class="dropdown-item" href="#">Last Week</a>
	                            <a class="dropdown-item" href="#">Last Month</a>
	                            <a class="dropdown-item" href="#">Current Year</a>
	                        </div>
	                    </div> -->
	                    <p class="fs-md text-muted mb-0">Regular Employee</p>
	        
	                    <div class="row mt-4 align-items-end">
	                        <div class="col-lg-12">
	                            <h3 class="mb-4"><span class="counter-value" data-target="'.$d_regular[0].'">'.$d_regular[0].'</span></h3>
	                            <p class="text-danger mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getfinalpercentage.'</p>
	                        </div>
	                    </div>
	                </div>
	                <div class="progress progress-sm rounded-0" role="progressbar" 
	                    aria-valuenow="'.$getpercentage.'" aria-valuemin="0" aria-valuemax="100">
	                    <div class="progress-bar bg-danger" style="width: '.$getfinalpercentage.'"></div>
	                </div>
	            </div>
	        </div>

		';

		
		$q_saleshare = "SELECT COUNT(*) FROM tblemployeemasterfile as em, employee_designation as ed, 
					position as p, employee_employment_status as eemps, branch as br, company as com, 
					employee_workstatus as empw, employee_status as empst WHERE em.work_status_id<>'0' 
                	and em.work_status_id=empw.empw_id and empw.empw_status=empst.emp_id and 
                	empst.emp_status<>'Freelance' and em.emp_status_id=eemps.emps_id 
                	and (eemps.emps_status='1' or eemps.emps_status='21') 
					and em.position_status_id=ed.empp_id and ed.empp_position=p.posid and 
					DATE_FORMAT(eemps.emps_date,'%Y')<='$thisyearend' and 
					p.d_category='Sales & Operation' and ed.empp_branch=br.branch_id 
					and br.comp_id=com.comp_id order by eemps.emps_date desc";
		$r_saleshare = mysqli_query($conhris,$q_saleshare) or die(mysql_error());
		$d_saleshare = mysqli_fetch_row($r_saleshare);
		$getsalesoperation 	= $d_saleshare[0];

		$gettempdata 		= $getsalesoperation / $gettotalemployee;
		$getpercentage 		= $gettempdata * 100;
		$getfinalpercentage = number_format($getpercentage, 1).'%';

		echo '

			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <!-- <div class="dropdown float-end">
                            <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="text-muted fs-lg"><i class="mdi mdi-dots-vertical align-middle"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#">Today</a>
                                <a class="dropdown-item" href="#">Last Week</a>
                                <a class="dropdown-item" href="#">Last Month</a>
                                <a class="dropdown-item" href="#">Current Year</a>
                            </div>
                        </div> -->
                        <p class="fs-md text-muted mb-0">Sales & Operation</p>
            
                        <div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4"><span class="counter-value" data-target="'.$getsalesoperation.'">'.$getsalesoperation.'</span></h3>
                                <p class="text-info mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getfinalpercentage.'</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="'.$getsalesoperation.'" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: '.$getfinalpercentage.'"></div>
                    </div>
                </div>
            </div>

		';

		$q_supportshare = "SELECT COUNT(*) FROM tblemployeemasterfile as em, 
						employee_designation as ed, position as p, employee_employment_status as eemps, 
						branch as br, company as com, employee_workstatus as empw, 
						employee_status as empst WHERE em.work_status_id<>'0' 
						and em.work_status_id=empw.empw_id and empw.empw_status=empst.emp_id and 
						empst.emp_status<>'Freelance' and em.emp_status_id=eemps.emps_id and 
						(eemps.emps_status='1' or eemps.emps_status='21') 
						and em.position_status_id=ed.empp_id and ed.empp_position=p.posid and 
						DATE_FORMAT(eemps.emps_date,'%Y')<='$thisyearend' and 
						p.d_category='Support Group' and ed.empp_branch=br.branch_id 
						and br.comp_id=com.comp_id order by eemps.emps_date desc";
		$r_supportshare = mysqli_query($conhris,$q_supportshare) or die(mysql_error());
		$d_supportshare = mysqli_fetch_row($r_supportshare);
		$getsupportshr 	= $d_supportshare[0];

		$gettempdata 		= $getsupportshr / $gettotalemployee;
		$getpercentage 		= $gettempdata * 100;
		$getfinalpercentage = number_format($getpercentage, 1).'%';

		echo '
		
			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <!-- <div class="dropdown float-end">
                            <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="text-muted fs-lg"><i class="mdi mdi-dots-vertical align-middle"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#">Today</a>
                                <a class="dropdown-item" href="#">Last Week</a>
                                <a class="dropdown-item" href="#">Last Month</a>
                                <a class="dropdown-item" href="#">Current Year</a>
                            </div>
                        </div> -->
                        <p class="fs-md text-muted mb-0">Support Group</p>
            
                        <div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4"><span class="counter-value" data-target="'.$getsupportshr.'">'.$getsupportshr.'</span></h3>
                                <p class="text-success mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getfinalpercentage.' </p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="'.$getpercentage.'" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-success" style="width: '.$getfinalpercentage.'"></div>
                    </div>
                </div>
            </div>

		';

	}


	if($master_key === 'recentactivities'){

		$q_activities 	= "SELECT * FROM tblemployeemasterfile as em, tblfiles as tb WHERE 
						em.EmpID=tb.EmpIDLink and ('".$datenow."' BETWEEN lu_periodstart and lu_periodend) 
						order by tb.date_filed desc";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				if($d_activities['CallSign'] === '*'){
					$CallSign = "";
				}else{
					$CallSign = ' ('.strtoupper($d_activities['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_activities['filename'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_activities['filename'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}

				if($d_activities['l_noofdays'] <= 1.5){
					$numofdays = $d_activities['l_noofdays'].' Day';
				}else{
					$numofdays = $d_activities['l_noofdays'].' Days';
				}

				// <div class="flex-shrink-0">
                //     <img src="'.$imagesource.'" alt="" class="avatar-sm rounded" class="avatar-sm object-fit-cover rounded">
                // </div>

				echo '
					<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
                        <div class="card-body">
                            <div class="d-flex gap-2">
                                <div class="flex-shrink-0 position-relative">
                                    <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                                    <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-success p-1"><span class="visually-hidden">unread messages</span></span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="text-muted clearfix float-end">
                                    	<b class="text-primary-emphasis">'.$numofdays.'</b></span>
                                    <h6 class="fs-md mb-1"><a href="#!" class="text-reset">
                                    	'.$d_activities['FName'].' '.$d_activities['MName'].' '.$d_activities['LName'].$CallSign.'</a></h6>
                                    	<p class="text-muted mb-0">Category : 
                                    		<b class="text-primary-emphasis">
                                    		'.strtoupper($d_activities['filestatus']).'</b>
                                    	</p>
                                    	<p class="text-muted mb-0">End Date : 
                                    		<b class="text-primary-emphasis">'.strtoupper(date("YMd", strtotime($d_activities['lu_periodend']))).'</b>
                                    	</p>
                                </div>
                            </div>
                        </div>
                    </div>

				';

				// echo '<tr>';
				// 	if($d_activities['status'] === 'Approved with Pay' || $d_activities['status'] === 'Work on Restday'){
				// 		echo '<td width="1%"><span class="badge bg-green">-</span></td>';
				// 	}else{
				// 		echo '<td width="1%"><span class="badge bg-red">-</span></td>';
				// 	}
				// 	if($d_activities['CallSign'] === '*'){
				// 		$CallSign = "";
				// 	}else{
				// 		$CallSign = ' ('.$d_activities['CallSign'].')';
				// 	}
				// 	echo '<td width="5%">'.$d_activities['status'].'</td>';
				// 	echo '<td width="25%">'.ucwords(strtolower($d_activities['emp_id'])).'<br/></td>';
				// 	if(strtoupper(date("YMd", strtotime($d_activities['lu_periodstart']))) === strtoupper(date("YMd", strtotime($d_activities['lu_periodend'])))){
				// 		echo '<td width="8%">'.strtoupper(date("YMd", strtotime($d_activities['lu_periodstart']))).'</td>'; 
				// 	}else{
				// 		echo '<td width="8%">'.strtoupper(date("YMd", strtotime($d_activities['lu_periodstart'])))."<br/>".strtoupper(date("YMd", strtotime($d_activities['lu_periodend']))).'</td>'; 
				// 	}
					
	            //     echo '<td class="text-center">'.ucwords(strtolower($d_activities['l_noofdays'])).'</td>';
	            //     echo '<td>'.strtolower(htmlspecialchars_decode($d_activities['lu_reason'], ENT_QUOTES)).'</td>';
	            //    echo '<td>'.ucwords(strtolower(htmlspecialchars_decode($d_activities['Remarks'], ENT_QUOTES))).'</td>';
	            //     echo '<td width="10%">'.ucwords(strtolower($d_activities['filestatus'])).'</td>';
	            //     echo '<td width="5%">'.strtoupper(date("YMd", strtotime($d_activities['date_filed']))).'</td>';
	            // echo '</tr>';
	    	}
		}	

	}






	include("conn_close.php");
	
 ?>