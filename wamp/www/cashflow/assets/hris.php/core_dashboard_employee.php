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

					<div class="card">
                        <div class="card-body">
                            <div class="dropdown float-end">
                               <!--  <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"><i class="bx bx-dots-horizontal-rounded"></i></a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Edit</a>
                                    <a class="dropdown-item" href="#">Action</a>
                                    <a class="dropdown-item" href="#">Remove</a>
                                </div> -->
                                <div class="flex-shrink-0 fs-lg fw-medium">
                                    <p>'.ordinal($age).' Birth Day</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 position-relative">
                                    <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                                    <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-success p-1"><span class="visually-hidden">unread messages</span></span>
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <h5 class="fs-md"><a href="#" class="text-dark">'.$d_birthday['FName'].' '.$d_birthday['MName'].' '.$d_birthday['LName'].'</a></h5>
                                    <p class="text-muted mb-0">'.$d_birthday['position'].'</p>
                                </div>
                            </div>
                            <div class="mt-2">
                                <p class="text-muted mb-1"><i class="bi bi-database align-baseline me-1"></i> 
                                	'.strtoupper(date("YMd", strtotime($d_birthday['Date_Hired']))).'</p>
                                <p class="text-muted mb-1"><i class="bi bi-building align-baseline me-1"></i> 
                                	'.strtoupper($d_birthday['comp_name']).' '.$d_birthday['branch'].'</p>
                            </div>
                        </div>
                    </div>

				';
				// echo '
				// 	<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
                //         <div class="card-body">
                //             <div class="d-flex gap-2">
                //                 <div class="flex-shrink-0 position-relative">
                //                     <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                //                     <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-danger p-1"><span class="visually-hidden">unread messages</span></span>
                //                 </div>
                //                 <div class="flex-grow-1">
                //                     <span class="text-muted clearfix float-end">
                //                     	<b class="text-primary-emphasis">'.ordinal($age).' Birth Day</b></span>
                //                     <h6 class="fs-md mb-1"><a href="#!" class="text-reset">
                //                     	'.$d_birthday['FName'].' '.$d_birthday['MName'].' '.$d_birthday['LName'].'</a></h6>
                //                     	<p class="text-muted mb-0">Member Since : 
                //                     		<b class="text-primary-emphasis">'.strtoupper(date("YMd", strtotime($d_birthday['Date_Hired']))).'</b>
                //                     	</p>
                //                     	<p class="text-muted mb-0">Designation : 
                //                     		<b class="text-primary-emphasis">'.$d_birthday['position'].'</b>
                //                     	</p>
                //                     	<p class="text-muted mb-0">Branch : 
                //                     		<b class="text-primary-emphasis">'.$d_birthday['comp_name'].' '.$d_birthday['branch'].'</b>
                //                     	</p>
                //                 </div>
                //             </div>
                //         </div>
                //     </div>

				// ';

				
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

					echo '

						<div class="card">
	                        <div class="card-body">
	                            <div class="dropdown float-end">
	                               <!--  <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"><i class="bx bx-dots-horizontal-rounded"></i></a>
	                                <div class="dropdown-menu dropdown-menu-end">
	                                    <a class="dropdown-item" href="#">Edit</a>
	                                    <a class="dropdown-item" href="#">Action</a>
	                                    <a class="dropdown-item" href="#">Remove</a>
	                                </div> -->
	                                <div class="flex-shrink-0 fs-lg fw-medium">
	                                    <p>'.$services.'</p>
	                                </div>
	                            </div>
	                            <div class="d-flex align-items-center">
	                                <div class="flex-shrink-0 position-relative">
	                                    <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
	                                    <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-success p-1"><span class="visually-hidden">unread messages</span></span>
	                                </div>
	                                <div class="flex-grow-1 ms-2">
	                                    <h5 class="fs-md"><a href="#" class="text-dark">'.$d_anniversary['FName'].' '.$d_anniversary['MName'].' '.$d_anniversary['LName'].'</a></h5>
	                                    <p class="text-muted mb-0">'.$d_anniversary['position'].'</p>
	                                </div>
	                            </div>
	                            <div class="mt-4">
	                                <p class="text-muted mb-1"><i class="bi bi-database align-baseline me-1"></i> '.strtoupper(date("YMd", strtotime($d_anniversary['Date_Hired']))).'</p>
	                                <p class="text-muted mb-1"><i class="bi bi-building align-baseline me-1"></i> '.strtoupper($d_anniversary['comp_name']).' '.$d_anniversary['branch'].'</p>
	                            </div>
	                        </div>
	                    </div>
	                                            
					';
					// echo '
					// 	<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
	                //         <div class="card-body">
	                //             <div class="d-flex gap-2">
	                                
	                //                 <div class="flex-shrink-0 position-relative">
                    //                     <img src="'.$imagesource.'" alt="" class="avatar-sm rounded">
                    //                     <span class="position-absolute top-0 start-100 translate-middle badge border border-2 border-white rounded-circle bg-danger p-1"><span class="visually-hidden">unread messages</span></span>
                    //                 </div>
	                                
	                //                 <div class="flex-grow-1">
	                //                     <span class="text-muted clearfix float-end">
	                //                     	<b class="text-primary-emphasis">'.$services.'</b></span>
	                //                     <h6 class="fs-md mb-1"><a href="#!" class="text-reset">
	                //                     	'.$d_anniversary['FName'].' '.$d_anniversary['MName'].' '.$d_anniversary['LName'].'</a></h6>
	                //                     	<p class="text-muted mb-0">Member Since : 
	                //                     		<b class="text-primary-emphasis">'.strtoupper(date("YMd", strtotime($d_anniversary['Date_Hired']))).'</b>
	                //                     	</p>
	                //                     	<p class="text-muted mb-0">Designation : 
	                //                     		<b class="text-primary-emphasis">'.$d_anniversary['position'].'</b>
	                //                     	</p>
	                //                     	<p class="text-muted mb-0">Branch : 
	                //                     		<b class="text-primary-emphasis">'.$d_anniversary['comp_name'].' '.$d_anniversary['branch'].'</b>
	                //                     	</p>
	                //                 </div>
	                //             </div>
	                //         </div>
	                //     </div>

					// ';

				}
			}
		}

		if($eventcounter == 0){

			echo '

				<div class="card rounded-0 border-0 shadow-none mb-0">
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

		$q_activities 	= "SELECT * FROM tblemployeemasterfile as em, timekeepingactivities as ta, 
						timekeepingactivitiescategory as tac WHERE em.EmpID=ta.ta_empID 
						and ta.ta_tacID=tac.tac_id and ('".$datenow."' BETWEEN ta_periodStart 
						and ta_periodEnd) order by ta.ta_createdAt desc";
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

				if($d_activities['ta_periodDays'] <= 1.5){
					$numofdays = $d_activities['ta_periodDays'].' Day';
				}else{
					$numofdays = $d_activities['ta_periodDays'].' Days';
				}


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
                                    	<p class="text-muted mb-0"><i class="bi bi-file-text align-baseline me-1"></i> 
                                    		<b class="text-primary-emphasis">
                                    		'.strtoupper($d_activities['tac_particular']).'</b>
                                    	</p>';
                                    
                                    if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){
                                    	
                                    	echo '
                                    		<p class="text-muted mb-0"><i class="bi bi-calendar2 align-baseline me-1"></i> '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd']))).'</p>
                                    	';

                                    }else{

                                    	echo '
                                    		<p class="text-muted mb-0"><i class="bi bi-calendar2 align-baseline me-1"></i> '.strtoupper(date("YMd", strtotime($d_activities['ta_periodStart']))).' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd']))).'</p>
                                    	';

                                    }
                                echo '</div>
                            </div>
                        </div>
                    </div>

				';
	    	}
		}	

	}






	include("conn_close.php");
	
 ?>