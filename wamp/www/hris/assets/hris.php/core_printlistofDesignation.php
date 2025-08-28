<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime				= date('Y/m/d H:i:s');
	$datenow 					= date('Y-m-d');
	$master_key 				= $_POST["master_key"];
	$applicant_id 				= $_SESSION['applicant_id'];
	$config_area 				= $_SESSION['config_area'];
	$hris_EmpID 				= $_SESSION['hris_EmpID'];
	$hris_yearhired 			= $_SESSION['hris_yearhired'];
	$hris_empstatus 			= $_SESSION['hris_empstatus'];
	$plantillaKey 				= $_SESSION['plantillaKey'];
	$plantillaCompID 			= $_SESSION['plantillaCompID'];
	$plantillaName 				= $_SESSION['plantillaName'];
	$plantillaPositionTypeID 	= $_SESSION['plantillaPositionTypeID'];
	$comprintoption 			= $_SESSION['comprintoption'];


	if($master_key === 'designationlist'){

		$positionCnter 	= 0;
		$positionTotal 	= 0;

		if($comprintoption === "plantillaPosition"){

			$q_positionlist = "SELECT DISTINCT(mpos.mpos_id) as mpos_id, mpos.mpos_particular, mpos.mpos_status FROM masterfile_employee as me, 
							employmentdesignation as empd, masterfile_position as mpos, employmentstatus as emps, branch as br, company as com WHERE 
							me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$plantillaCompID' and emps.emps_mesID=1 and 
							me.me_mecID IN (1,4) order by mpos.mpos_particular asc";

		}else if($comprintoption === "plantillaPositionType"){

			$q_positionlist = "SELECT DISTINCT(mpos.mpos_id) as mpos_id, mpos.mpos_particular, mpos.mpos_status FROM masterfile_employee as me, 
							employmentdesignation as empd, masterfile_position as mpos, employmentposition as epos, employmentstatus as emps, 
							employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 and 
							me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID 
							and epos.epos_mpostID='$plantillaPositionTypeID' and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
							epos.epos_compID=com.comp_id and com.comp_id='$plantillaCompID' and me.me_mecID IN (1,4) order by mpos.mpos_particular asc";

		}

		$r_positionlist = mysqli_query($conhris,$q_positionlist) or die(mysql_error());
		$d_positionlist = mysqli_num_rows($r_positionlist);
		if($d_positionlist > 0 ){
			while($d_positionlist = mysqli_fetch_assoc($r_positionlist)) {
				
				$positionCnter 		= $positionCnter + 1;
				$mpos_id 			= $d_positionlist['mpos_id'];
				$mpos_particular 	= $d_positionlist['mpos_particular'];
				$mpos_status 		= $d_positionlist['mpos_status'];

				$q_mPositionCount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
									br.comp_id=com.comp_id and com.comp_id='$plantillaCompID' and mpos.mpos_id='$mpos_id' and emps.emps_mesID=1 
									and me.me_mecID IN (1,4)";
				$r_mPositionCount 	= mysqli_query($conhris,$q_mPositionCount) or die(mysql_error());
				$d_mPositionCount 	= mysqli_fetch_row($r_mPositionCount);

				$positionTotal 	= $positionTotal +$d_mPositionCount[0];
				$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$plantillaCompID' and epos_mposID='$mpos_id'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {

						$epos_headmposID 	= $d_empPosition['epos_headmposID'];
						$q_mpositionImmiate = "SELECT * from masterfile_position WHERE mpos_id='$epos_headmposID'";
						$r_mpositionImmiate = mysqli_query($conhris,$q_mpositionImmiate) or die(mysql_error());
						$d_mpositionImmiate = mysqli_num_rows($r_mpositionImmiate);
						if($d_mpositionImmiate > 0 ){
							while($d_mpositionImmiate = mysqli_fetch_assoc($r_mpositionImmiate)) {
								$immediateHead = strtoupper($d_mpositionImmiate['mpos_particular']);
							}
						}else{
							$immediateHead 	= "";
						}

						$epos_deputymposID 	= $d_empPosition['epos_deputymposID'];
						$q_mpositionDirect 	= "SELECT * from masterfile_position WHERE mpos_id='$epos_deputymposID'";
						$r_mpositionDirect 	= mysqli_query($conhris,$q_mpositionDirect) or die(mysql_error());
						$d_mpositionDirect 	= mysqli_num_rows($r_mpositionDirect);
						if($d_mpositionDirect > 0 ){
							while($d_mpositionDirect = mysqli_fetch_assoc($r_mpositionDirect)) {
								$directHead = strtoupper($d_mpositionDirect['mpos_particular']);
							}
						}else{
							$directHead 	= "";
						}

						$epos_mpostID 		= $d_empPosition['epos_mpostID'];
						$q_mpositionType 	= "SELECT * from masterfile_positiontype WHERE mpost_id='$epos_mpostID'";
						$r_mpositionType 	= mysqli_query($conhris,$q_mpositionType) or die(mysql_error());
						$d_mpositionType 	= mysqli_num_rows($r_mpositionType);
						if($d_mpositionType > 0 ){
							while($d_mpositionType = mysqli_fetch_assoc($r_mpositionType)) {
								$positionType = strtoupper($d_mpositionType['mpost_particular']);
							}
						}else{
							$positionType 	= "";
						}

					}
				}else{

					$immediateHead 	= "";
					$directHead 	= "";
					$positionType 	= "";

				}

				if($positionType === ""){

					$color = '<tr class="bg-danger">';

				}else{

					$color = '<tr>';

				}

				echo $color.'

						<td>
	                        <div class="d-flex gap-2 align-items-center" width="2%">
	                            <div class="flex-grow-1" style="text-align:center">
	                                '.$positionCnter.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="28%">
	                            <div class="flex-grow-1">
	                                '.$mpos_particular.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$immediateHead.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$directHead.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$positionType.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="10%">
	                            <div class="flex-grow-1" style="text-align:center">'.$d_mPositionCount[0].'
	                            </div>
	                        </div>
	                    </td>
	                    
	                </tr>
	            ';


	    	}

		}

		echo '

			<tr>
				<td colspan="5">
                    <div class="d-flex gap-2 align-items-center" width="2%">
                        <div class="flex-grow-1">
                            Total Employee
                        </div>
                    </div>
                </td>
                <td>
                    <div class="d-flex gap-2 align-items-center" width="10%">
                        <div class="flex-grow-1" style="text-align:center">'.$positionTotal.'
                        </div>
                    </div>
                </td>
                
            </tr>
        ';


	}

	include("conn_close.php");
	
 ?>