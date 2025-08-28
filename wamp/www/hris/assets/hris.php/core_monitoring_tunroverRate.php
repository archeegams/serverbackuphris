<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$getYear 		= date('Y');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	if($master_key === 'idturnoverRatelist'){

		$mgcstartActive = 0;
		$mgcendActive 	= 0;
		$mgctotalActive = 0;
		$mgctotalAve 	= 0;
		$mgctotalPert 	= 0;
		$getmesID 		= '';
		$mesIDInactive 	= '';
		$overATally 	= 0;
		$listofmasterfilecompany 	= $_POST['listofmasterfilecompany'];
		$listofmasterfilecompanyNm 	= $_POST['listofmasterfilecompanyNm'];
		$idYear 		= $_POST['idYear'];
		$totalActive 	= 0;
		$totalInActive 	= 0;

		$endmonth = 0;
		if($idYear === $getYear){
			$endmonth = date('m');
			if($endmonth <= 9){
				$height = $endmonth * 59.1;
				$height = $height + 59.1;
			}else{
				$height = "591";
			}
		}else{
			$endmonth = 12;
			$height = "591";
		}
		// $idYear 	= $idYear - 1;
		$periodStart 	= date('Y-m-d', strtotime($idYear.'-01-31'));
		$periodEnd 		= date('Y-m-d', strtotime($idYear.'-12-31'));

		$q_mgcactivecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and emps.emps_periodDate<='$periodStart' 
						and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$listofmasterfilecompany')";
		$r_mgcactivecnt = mysqli_query($conhris,$q_mgcactivecnt) or die(mysql_error());
		$d_mgcactivecnt = mysqli_fetch_row($r_mgcactivecnt);
		$mgcstartActive = $d_mgcactivecnt[0];

		$q_mgcendActcnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and emps.emps_periodDate<='$periodEnd' 
						and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$listofmasterfilecompany')";
		$r_mgcendActcnt = mysqli_query($conhris,$q_mgcendActcnt) or die(mysql_error());
		$d_mgcendActcnt = mysqli_fetch_row($r_mgcendActcnt);
		$mgcendActive 	= $d_mgcendActcnt[0];

		// echo $periodStart.' '.$periodEnd.' '.$mgcstartActive.' '.$mgcendActive;

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			
			for ($i = 1; $i <= $endmonth; $i++) {

	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT);
	        	$getymonth 	= $idYear.'-'.$monthID;
	        	$getwholnum = $i/2;
	        	if($getwholnum == floor($getwholnum)){
			        $color = "info";
			    }else{
			        $color = "primary";
			    }

			    $idYearMonthStart 	= date("Y-m", strtotime($idYear.'-'.$monthID));
				$idYearMonthEnd 	= date("Y-m", strtotime($idYear.'-'.$monthID));

	        	// $q_activecount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
				// 				employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='$mes_id' 
				// 				and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
				// 				empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
				// 				(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')";

				$q_activecount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
								(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') = '$getymonth')";
				$r_activecount 	= mysqli_query($conhris,$q_activecount) or die(mysql_error());
				$d_activecount 	= mysqli_fetch_row($r_activecount);

				$q_inactivecnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID NOT IN (1) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
								(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') = '$getymonth')";
				$r_inactivecnt 	= mysqli_query($conhris,$q_inactivecnt) or die(mysql_error());
				$d_inactivecnt 	= mysqli_fetch_row($r_inactivecnt);

				$q_memploymentStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id NOT IN (1) and mes_status='active'";
				$r_memploymentStatus 	= mysqli_query($conhris,$q_memploymentStatus) or die(mysql_error());
				$d_memploymentStatus 	= mysqli_num_rows($r_memploymentStatus);
				if($d_memploymentStatus > 0 ){
					while($d_memploymentStatus = mysqli_fetch_assoc($r_memploymentStatus)) {

						$mes_id 		= $d_memploymentStatus['mes_id'];
						$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
										employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='$mes_id' 
										and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
										empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
										(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')";
						$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
						$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
						if($d_mgcgroupCnt[0] != 0){

							$getmesID 		= $getmesID.', '.$mes_id;

						}
					}
				}

				$getmesIDlist 		= substr($getmesID, 1);
				$mesIDlist_array 	= array_map('intval', explode(',', $getmesIDlist));
				$mesIDlist 			= implode("','", $mesIDlist_array);

	    		echo '
							
					<li class="list-group-item list-group-item-'.$color.'">
		                <div class="d-flex align-items-center">
		                    <div class="flex-grow-1 overflow-hidden">
		                        <a href="#4" class="p-0">
		                        	<p class="fw-medium text-truncate mb-0"><i class="ri-calendar-check-line align-bottom text-info"></i> '.strtoupper($month).'</p>
		                        </a>
		                        <div class="text-dark fs-xs text-truncate"> '.
		                        	$listofmasterfilecompanyNm.'
		                        </div>
		                    </div>
		                    ';

		                    if($d_activecount[0] != 0){
		                    	$totalActive = $totalActive + $d_activecount[0];
		                    	echo '
			                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($month).' Hired">
			                            <a href="#" class="d-block text-body p-1 px-2"
			                            	id="printEmpStatus*+*+*1*+*+*Inactive*+*+*'.
								        	$listofmasterfilecompany.'*+*+*'.
								        	$idYearMonthStart.'*+*+*'.
								        	$idYearMonthEnd.'*+*+*'.
								        	$d_activecount[0].'*+*+*'.
								        	$listofmasterfilecompanyNm.'*+*+*1">
			                            	<i class="ri-check-line align-bottom text-success me-1"></i> '.$d_activecount[0].'
			                            </a>
			                        </div>
			                    ';
		                    }

		                    if($d_inactivecnt[0] != 0){
		                    	$totalInActive = $totalInActive + $d_inactivecnt[0];
		                    	echo '
			                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($month).' Separated">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="printEmpStatus*+*+*0*+*+*Inactive*+*+*'.
								        	$listofmasterfilecompany.'*+*+*'.
								        	$idYearMonthStart.'*+*+*'.
								        	$idYearMonthEnd.'*+*+*'.
								        	$d_inactivecnt[0].'*+*+*'.
								        	$listofmasterfilecompanyNm.'*+*+*'.$mesIDlist.'">
			                            	<i class="ri-close-line text-danger align-bottom me-1"></i> '.$d_inactivecnt[0].'
			                            </a>
			                        </div>
			                    ';
		                    }
		                    
	                        
		                echo '
		                </div>
		            </li>

				';

	        }

	        $idYearMonthStart 	= date("Y-m", strtotime($idYear.'-01'));
			$idYearMonthEnd 	= date("Y-m", strtotime($idYear.'-'.$endmonth));

			
			$q_memploymentStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id NOT IN (1) and mes_status='active'";
			$r_memploymentStatus 	= mysqli_query($conhris,$q_memploymentStatus) or die(mysql_error());
			$d_memploymentStatus 	= mysqli_num_rows($r_memploymentStatus);
			if($d_memploymentStatus > 0 ){
				while($d_memploymentStatus = mysqli_fetch_assoc($r_memploymentStatus)) {

					$mes_id 		= $d_memploymentStatus['mes_id'];
					$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='$mes_id' 
									and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
									empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
									(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')";
					$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
					$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
					if($d_mgcgroupCnt[0] != 0){

						$getmesID 		= $getmesID.', '.$mes_id;

					}
				}
			}

			$getmesIDlist 		= substr($getmesID, 1);
			$mesIDlist_array 	= array_map('intval', explode(',', $getmesIDlist));
			$mesIDlist 			= implode("','", $mesIDlist_array);

			if($listofmasterfilecompany != 0){
				$mgctotalActive = $mgcstartActive + $mgcendActive;
				$mgctotalAve 	= $mgctotalActive / 2;
				$mgctotalPert 	= ($totalInActive / $mgctotalAve) * 100;
			}

	        echo '
					
				<li class="list-group-item list-group-item-primary">
	                <div class="d-flex align-items-center">
	                    <div class="flex-grow-1 overflow-hidden">
	                        <a href="#" class="p-0">
	                        	<p class="fw-medium text-truncate mb-0">OVER-ALL TALLY</p>
	                        </a>
	                        <div class="text-dark fs-xs text-truncate"><i class="ri-store-3-line align-bottom text-primary"></i> '.
	                        	$listofmasterfilecompanyNm.'
	                        </div>
	                    </div>
	                    ';

	                    if($totalActive != 0){
	                    	echo '
		                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Hired">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            	id="printEmpStatus*+*+*1*+*+*Active*+*+*'.
							        	$listofmasterfilecompany.'*+*+*'.
							        	$idYearMonthStart.'*+*+*'.
							        	$idYearMonthEnd.'*+*+*'.
							        	$totalActive.'*+*+*'.
							        	$listofmasterfilecompanyNm.'*+*+*1">
		                            	<i class="ri-check-line align-bottom text-success me-1"></i> '.$totalActive.'
		                            </a>
		                        </div>
		                    ';
	                    }

	                    if($totalInActive != 0){
	                    	echo '
		                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Separated">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="printEmpStatus*+*+*0*+*+*Inactive*+*+*'.
							        	$listofmasterfilecompany.'*+*+*'.
							        	$idYearMonthStart.'*+*+*'.
							        	$idYearMonthEnd.'*+*+*'.
							        	$totalInActive.'*+*+*'.
							        	$listofmasterfilecompanyNm.'*+*+*'.
							        	$mesIDlist.'">
		                            	<i class="ri-close-line text-danger align-bottom me-1"></i> '.$totalInActive.'
		                            </a>
		                        </div>
		                    ';
	                    }

	                echo '
	                </div>
	            </li>

			';

		echo '
        		</ul>
        	</div>
        ';

        echo '#*#*#Beginning: '.$mgcstartActive.', Year End: '.$mgcendActive.'#*#*#'.number_format($mgctotalPert,1).'%';


	}

	if($master_key === 'printEmpStatus'){

		$_SESSION['empstatusKey'] 			= $_POST["empstatusKey"];
		$_SESSION['empstatusID'] 			= $_POST["empstatusID"];
		$_SESSION['empstatusParticular'] 	= $_POST["empstatusParticular"];
		$_SESSION['listofmasterfilecompany'] 				= $_POST["listofmasterfilecompany"];
		$_SESSION['idYearMonthStart'] 		= $_POST["idYearMonthStart"];
		$_SESSION['idYearMonthEnd'] 		= $_POST["idYearMonthEnd"];
		$_SESSION['empstatusTotal'] 		= $_POST["empstatusTotal"];
		$_SESSION['listofmasterfilecompanyName'] 			= $_POST["listofmasterfilecompanyName"];
		$_SESSION['mesIDInactivelist'] 		= $_POST["mesIDInactivelist"];
		echo "Successfully";

	}


	include("conn_close.php");
	
 ?>