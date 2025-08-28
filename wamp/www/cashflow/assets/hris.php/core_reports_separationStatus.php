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

	if($master_key === 'listofSeparationStatus'){
		 // and emps.emps_mesID NOT IN (1,21)
		$alternaten 	= 0;
		$idCompany 		= $_POST['idCompany'];
		$idMonthStart 	= $_POST['idMonthStart'];
		$idMonthEnd 	= $_POST['idMonthEnd'];
		$idYear 		= $_POST['idYear'];

		$idYearMonthStart 	= date("Y-m", strtotime($idYear.'-'.$idMonthStart));
		$idYearMonthEnd 	= date("Y-m", strtotime($idYear.'-'.$idMonthEnd));

		// echo $idYearMonthStart.' '.$idYearMonthEnd;
		// YEAR(emps_periodDate)='$idYear'

		$q_cntAll 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and com.comp_id='$idCompany' and 
					(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')"; 

					
		$r_cntAll 	= mysqli_query($conhris,$q_cntAll) or die(mysql_error());
		$d_cntAll 	= mysqli_fetch_row($r_cntAll);

		if($d_cntAll[0] > 0){

			$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus";
			$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
			$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
			if($d_MEmpStatus > 0 ){
				while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {

					$mes_id 		= $d_MEmpStatus['mes_id'];
					$mes_particular = strtoupper($d_MEmpStatus['mes_particular']);

					$q_cntAllME = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, 
								company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and 
								me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and com.comp_id='$idCompany' and 
								(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd') 
								and emps.emps_mesID='$mes_id'"; 
					$r_cntAllME = mysqli_query($conhris,$q_cntAllME) or die(mysql_error());
					$d_cntAllME = mysqli_fetch_row($r_cntAllME);

					if($d_cntAllME[0] > 0){

						$alternaten = $alternaten + 1;
						if($mes_id == 1 || $mes_id == 21){

							if($alternaten == 1){
								echo '
									<li class="p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-success align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

							if($alternaten == 2){
								echo '
									<li class="bg-light-subtle p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-success align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}


						}else{

							if($alternaten == 1){
								echo '
									<li class="p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-primary align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

							if($alternaten == 2){
								echo '
									<li class="bg-light-subtle p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-danger align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

						}
						
							
						if($alternaten == 2){
							$alternaten = 0;
						}

					}
						

		    	}
			}

		}else{

			echo '


				<div class="card rounded-0 border-bottom border-top border-dashed">
                    <div class="card rounded-0 border-0 shadow-none mb-0">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                <h5 class="mt-2">" Uh oh, No Employment Status Found "</h5>
                                <p class="text-muted mb-0">We did not find any Employment Status</p>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}
			
		
	}


	if($master_key === 'printEmpStatus'){

		$EmpStatusKey 					= $_POST["EmpStatusKey"];
		$EmploymentStatusID 			= $_POST["EmploymentStatusID"];
		$EmploymentStatusN 				= $_POST["EmploymentStatusN"];
		$idCompany 						= $_POST["idCompany"];
		$idYearMonthStart 				= $_POST["idYearMonthStart"];
		$idYearMonthEnd 				= $_POST["idYearMonthEnd"];
		$EmpStatusTotal 				= $_POST["EmpStatusTotal"];
		$_SESSION['EmpStatusKey'] 		= $EmpStatusKey;
		$_SESSION['EmploymentStatusID'] = $EmploymentStatusID;
		$_SESSION['EmploymentStatusN'] 	= $EmploymentStatusN;
		$_SESSION['idCompany'] 			= $idCompany;
		$_SESSION['idYearMonthStart'] 	= $idYearMonthStart;
		$_SESSION['idYearMonthEnd'] 	= $idYearMonthEnd;
		$_SESSION['EmpStatusTotal'] 	= $EmpStatusTotal;
		echo "Successfully";

	}

	include("conn_close.php");
	
 ?>