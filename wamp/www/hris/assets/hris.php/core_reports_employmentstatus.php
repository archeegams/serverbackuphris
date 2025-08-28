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

	if($master_key === 'idemploymentStatuslist'){

		$getmesID 		= '';
		$mesIDInactive 	= '';
		$totalmeStatus 	= 0;
		$totalinactive 	= 0;
		$listofmasterfilecompany 		= $_POST['listofmasterfilecompany'];
		$listofmasterfilecompanyName 	= $_POST['listofmasterfilecompanyName'];
		$idMonthStart 	= $_POST['idMonthStart'];
		$idMonthEnd 	= $_POST['idMonthEnd'];
		$idYear 		= $_POST['idYear'];

		$idYearMonthStart 	= date("Y-m", strtotime($idYear.'-'.$idMonthStart));
		$idYearMonthEnd 	= date("Y-m", strtotime($idYear.'-'.$idMonthEnd));
		$totalmeStatus 		= $totalmeStatus + 2;

		$q_memploymentStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_status='active'";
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

					$totalmeStatus 	= $totalmeStatus + 1;
					$getmesID 		= $getmesID.', '.$mes_id;

				}
			}
		}

		$getmesIDlist 		= substr($getmesID, 1);
		$mesIDlist_array 	= array_map('intval', explode(',', $getmesIDlist));
		$mesIDlist 			= implode("','", $mesIDlist_array);

		if($totalmeStatus == 0){
			$height = "230";
		}else if($totalmeStatus <= 10){
			$height = $totalmeStatus * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_mgcRegular 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentworkstatus as empws, branch as br, company as com WHERE me.me_empwsID=empws.empws_id and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empws.empws_metID=4 and me.me_mecID IN (1, 4) and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
							(DATE_FORMAT(empws.empws_periodStart, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')";
			$r_mgcRegular 	= mysqli_query($conhris,$q_mgcRegular) or die(mysql_error());
			$d_mgcRegular 	= mysqli_fetch_row($r_mgcRegular);


			echo '
					
				<li class="list-group-item list-group-item-success">
	                <div class="d-flex align-items-center">
	                    <div class="flex-grow-1 overflow-hidden">
	                        <a href="#4" class="p-0">
	                        	<p class="fw-medium text-truncate mb-0">REGULAR</p>
	                        </a>
	                        <div class="text-dark fs-xs text-truncate"><i class="ri-check-line align-bottom text-success"></i> '.
	                        	strtoupper(date('Ymdhis')).'
	                        </div>
	                    </div>
	                    <div data-bs-toggle="tooltip" data-bs-placement="top" title="REGULAR">
	                        <a href="#" class="d-block text-body p-1 px-2" 
	                        	id="printEmpStatus*+*+*4*+*+*Regular*+*+*'.
	                        	$listofmasterfilecompany.'*+*+*'.
			                	$idYearMonthStart.'*+*+*'.
			                	$idYearMonthEnd.'*+*+*'.
			                	$d_mgcRegular[0].'*+*+*'.
			                	$listofmasterfilecompanyName.'*+*+*4">
	                        	<span class="badge rounded-pill bg-success text-white status">'.$d_mgcRegular[0].'</span>
	                        </a>
	                    </div>
	                 </div>
	            </li>

			';

			$q_memStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id in ('$mesIDlist')";
			$r_memStatus 	= mysqli_query($conhris,$q_memStatus) or die(mysql_error());
			$d_memStatus 	= mysqli_num_rows($r_memStatus);
			if($d_memStatus > 0 ){
				while($d_memStatus = mysqli_fetch_assoc($r_memStatus)) {

					$mes_id 		= $d_memStatus['mes_id'];
					$mes_particular = strtoupper($d_memStatus['mes_particular']);

					$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID='$mes_id' 
									and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
									empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$listofmasterfilecompany' and 
									(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')";
					$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
					$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);

					if($mes_id == 1){

	                	$bgcolor 	= "success";
	                	$icon 		= "ri-check-line";

	                }else{

	                	$bgcolor 	= "danger";
	                	$icon 		= "ri-close-fill";

	                }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
		                    <div class="d-flex align-items-center">
		                        <div class="flex-grow-1 overflow-hidden">
		                            <a href="#'.$mes_id.'" class="p-0">
		                            	<p class="fw-medium text-truncate mb-0">'.$mes_particular.'</p>
		                            </a>
		                            <div class="text-dark fs-xs text-truncate"><i class="'.$icon.' align-bottom text-'.$bgcolor.'"></i> '.
		                            	strtoupper($d_memStatus['mes_serial']).'
		                            </div>
		                        </div>';

		                        if($mes_id == 1){

		                        	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($mes_particular)).'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="printEmpStatus*+*+*'.
				                            	$mes_id.'*+*+*'.
				                            	ucwords(strtolower($mes_particular)).'*+*+*'.
				                            	$listofmasterfilecompany.'*+*+*'.
							                	$idYearMonthStart.'*+*+*'.
							                	$idYearMonthEnd.'*+*+*'.
							                	$d_mgcgroupCnt[0].'*+*+*'.
							                	$listofmasterfilecompanyName.'*+*+*'.
							                	$mes_id.'">
				                            	<span class="badge rounded-pill bg-success text-white status">'.$d_mgcgroupCnt[0].'</span>
				                            </a>
				                        </div>
	                            	';

		                        }else{

		                        	$totalinactive = $totalinactive + $d_mgcgroupCnt[0];
		                        	$mesIDInactive = $mesIDInactive.', '.$mes_id;
		                        	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($mes_particular)).'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="printEmpStatus*+*+*'.
				                            	$mes_id.'*+*+*'.
				                            	ucwords(strtolower($mes_particular)).'*+*+*'.
				                            	$listofmasterfilecompany.'*+*+*'.
							                	$idYearMonthStart.'*+*+*'.
							                	$idYearMonthEnd.'*+*+*'.
				                            	$d_mgcgroupCnt[0].'*+*+*'.
				                            	$listofmasterfilecompanyName.'*+*+*'.
				                            	$mesIDInactive.'">
				                            	<span class="badge rounded-pill bg-'.$bgcolor.' text-white status">'.$d_mgcgroupCnt[0].'</span>
				                            </a>
				                        </div>
	                            	';

		                        }

		               	echo'</div>
		                </li>

					';
				}
			}

			if($totalinactive != 0){

				$getmesIDInactive 	= substr($mesIDInactive, 1);
				$mesIDInactiveArray = array_map('intval', explode(',', $getmesIDInactive));
				$mesIDInactivelist 	= implode("','", $mesIDInactiveArray);

				echo '
						
					<li class="list-group-item list-group-item-primary">
		                <div class="d-flex align-items-center">
		                    <div class="flex-grow-1 overflow-hidden">
		                        <a href="#'.$mes_id.'" class="p-0">
		                        	<p class="fw-medium text-truncate mb-0">INACTIVE EMPLOYEE</p>
		                        </a>
		                        <div class="text-dark fs-xs text-truncate"><i class="ri-close-fill align-bottom text-primary"></i> '.
		                        	strtoupper('mes'.substr(uniqid(), 5, 8)).'
		                        </div>
		                    </div>
		                    <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Inactive">
		                        <a href="#" class="d-block text-body p-1 px-2" 
		                        	id="printEmpStatus*+*+*0*+*+*Inactive*+*+*'.
		                        	$listofmasterfilecompany.'*+*+*'.
				                	$idYearMonthStart.'*+*+*'.
				                	$idYearMonthEnd.'*+*+*'.
		                        	$totalinactive.'*+*+*'.
		                        	$listofmasterfilecompanyName.'*+*+*'.
		                        	$mesIDInactivelist.'">
		                        	<span class="badge rounded-pill bg-primary text-white status">'.$totalinactive.'</span>
		                        </a>
		                    </div>
		                </div>
		            </li>

				';

			}
			

		echo '
        		</ul>
        	</div>
        ';
		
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