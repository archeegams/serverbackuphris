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