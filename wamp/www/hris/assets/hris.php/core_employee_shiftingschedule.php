<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$currentdate 		= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$ttsd_createdBy 	= $_SESSION['hris_EmpID'];
	$ttsd_createdAt		= date('Y/m/d H:i:s');
	$ttsd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ttsd_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];
	$userdepartmentID 	= $_SESSION['hris_departmentID'];
	$userbranchID 		= $_SESSION['branch_id'];
	$currentfirstdate = date('Y-m-d', strtotime(date('Y-m'.'-01')));

	if($master_key === 'showlistofmasterfilescheduler'){

		$ttsd_EmpID 	= $_SESSION['hris_EmpID'];
		$q_tscheduler 	= "SELECT * FROM timekeepingtimescheduler WHERE ttsd_EmpID='$ttsd_EmpID' and ttsd_periodEnd>='$currentfirstdate' 
						order by ttsd_periodStart desc";
        $r_tscheduler   = mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
        $d_tscheduler  	= mysqli_num_rows($r_tscheduler);
        if($d_tscheduler > 0 ){
            while($d_tscheduler = mysqli_fetch_assoc($r_tscheduler)) {

                $ttsd_id 			= $d_tscheduler['ttsd_id'];
                $ttsd_serial 		= strtoupper($d_tscheduler['ttsd_serial']);
                $ttsd_periodStart 	= $d_tscheduler['ttsd_periodStart'];
                $ttsd_periodEnd 	= $d_tscheduler['ttsd_periodEnd'];
                $ttsd_periodDays 	= $d_tscheduler['ttsd_periodDays'];
                $ttsd_timein 		= $d_tscheduler['ttsd_timein'];
                $ttsd_timeout 		= $d_tscheduler['ttsd_timeout'];
                $ttsd_break 		= $d_tscheduler['ttsd_break'];
                $ttsd_hours 		= $d_tscheduler['ttsd_hours'];

                $ttsd_tdhID 		= $d_tscheduler['ttsd_tdhID'];
                $ttsd_createdBy 	= $d_tscheduler['ttsd_createdBy'];
                $ttsd_createdAt 	= date('M d, Y h:iA', strtotime($d_tscheduler['ttsd_createdAt']));
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $pHours = $ttsd_periodDays.' days';
                if($ttsd_periodStart === $ttsd_periodEnd){
                	if($ttsd_tdhID == 1){
	                	$pHours = "Open Date";
	            	}
                	$dRange = date('M d, Y', strtotime($ttsd_periodStart));
                }else{
                	$dRange = date('M d, Y', strtotime($ttsd_periodStart)).' - '.date('M d, Y', strtotime($ttsd_periodEnd));
                }

                $q_mtdutyhours = "SELECT * FROM masterfile_tdutyhours WHERE tdh_id='$ttsd_tdhID'";
				$r_mtdutyhours = mysqli_query($conhris,$q_mtdutyhours) or die(mysql_error());
				$d_mtdutyhours = mysqli_num_rows($r_mtdutyhours);
				if($d_mtdutyhours > 0 ){
					while($d_mtdutyhours = mysqli_fetch_assoc($r_mtdutyhours)) {
						$tdh_particular = $d_mtdutyhours['tdh_particular'];
						$tdh_timein 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timein']));
						$tdh_timeout 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timeout']));
						$tdh_break 		= $d_mtdutyhours['tdh_break'];
						$tdh_hours 		= $d_mtdutyhours['tdh_hours'].' Hours Duty';
						if($tdh_break == 0){
							$breaknotation = "out";
						}else{
							$breaknotation = $tdh_break.' hr';
						}
						$tdh_particular = 'New '.ucwords(strtolower($d_mtdutyhours['tdh_particular'])).' Schedule';

						$tdh_timeinout 	= $tdh_timein.' - '.$tdh_timeout.' with '.$breaknotation.' break';
					}
				}else{
					$tdh_particular = "Unknown";
					$tdh_timeinout 	= "Error Time";
					$tdh_hours 		= "0 Hour Duty";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ttsd_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						if($d_employee['MName'] === ""){
							$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= ucwords(strtolower($employeeName));
					    $employeeName 	= str_replace(" - ", "-", $employeeName);
						$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($imgsource)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$employeeName 	= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="col-lg-3 col-sm-6">
	                    <div class="form-check card-radio rounded-bottom-0">
	                        <input id="shippingAddress01" name="shippingAddress" type="radio" class="form-check-input" checked="">
	                        <label class="form-check-label" for="shippingAddress01">
	                            <span class="mb-3 fw-semibold d-block text-muted text-uppercase">'.$tdh_particular.'</span>

	                            <span class="fs-md mb-2 d-block fw-medium">'.strtoupper($dRange).'</span>
	                            <span class="text-muted fw-normal text-wrap mb-1 d-block"><b class="text-dark">'.$tdh_timeinout.'</b></span>
	                            <span class="text-muted fw-normal d-block">'.$tdh_hours.', Posted By '.$employeeName.'</span>
	                        </label>
	                    </div>
	                </div>
               	';

            }
        }else{

        	echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Hooray "</h5>
                                        	<p class="text-muted mb-0">No shifting schedule was found in the list.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

        }

	}

	include("conn_close.php");
	
 ?>