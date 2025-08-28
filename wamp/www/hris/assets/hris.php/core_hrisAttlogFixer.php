<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$currentDate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'listofmasterfileARdeductions'){

		$currentDay = date('d', strtotime($currentDate));

		if($currentDay == 1 || $currentDay == 16){

			$q_periodCover 	= "SELECT * from timekeepingperiodcover WHERE tkc_status='closed' order by tkc_id desc limit 0,1";
			$r_periodCover 	= mysqli_query($conhris,$q_periodCover) or die(mysql_error());
			$d_periodCover 	= mysqli_num_rows($r_periodCover);
			if($d_periodCover > 0 ){
				while($d_periodCover = mysqli_fetch_assoc($r_periodCover)) {
					$periodDCover 	= $d_periodCover['tkc_periodCover'];
					$arrpcattlog 	= explode(" ", $periodDCover);
					$periodStart 	= date('Y-m-d', strtotime($arrpcattlog[0]));
					$periodEnd 		= date('Y-m-d', strtotime($arrpcattlog[1]));
				}
			}else{
				$periodDCover 	= "Error";
				$periodStart 	= date('Y-m-d');
				$periodEnd 		= date('Y-m-d');
			}

			$imageIcon 	= "../../motormate_hrms/dist/img/temp2.ico";
			echo '

				<div class="col-lg-12">
					<div class="card card-secondary">
		                <div class="card-body">
		                    <div class="d-flex align-items-center">
		                        <div class="flex-shrink-0">
		                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
		                        </div>
		                        <div class="flex-grow-1 ms-3">
		                            <p class="card-text"><span class="fw-medium">Attlog Period Cover<br/>'.
		                            	strtoupper(date('M d, Y', strtotime($periodStart))).' - '.strtoupper(date('M d, Y', strtotime($periodEnd))).'</p>
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </div>
			';

			$counter 	= 0;

			if($periodDCover === "Error"){

				$counter 	= 0;
				$bgcolor 	= "danger";

			}else{

				$periodYear 	= date('Y', strtotime($periodEnd));
				$dbtableName 	= "timekeeping".$periodYear;
				$q_tcurrent = "SELECT * from timekeepingcurrent WHERE tk_date BETWEEN '$periodStart' and '$periodEnd' order by tk_date asc";
				$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
				$d_tcurrent = mysqli_num_rows($r_tcurrent);
				if($d_tcurrent > 0 ){
					while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {
					
						$counter  		= $counter + 1;
						$tk_id 			= $d_tcurrent['tk_id'];
						$tk_serial 		= 'tf'.substr(uniqid(), 5, 8);
						$tk_emp_id 		= $d_tcurrent['tk_emp_id'];
						$tk_bionumber 	= $d_tcurrent['tk_bionumber'];
						$tk_date 		= $d_tcurrent['tk_date'];
						$tk_time 		= $d_tcurrent['tk_time'];
						$tk_linkid 		= $d_tcurrent['tk_linkid'];
						$tk_remarks 	= $d_tcurrent['tk_remarks'];
						$tk_status 		= $d_tcurrent['tk_status'];
						$tk_createdBy 	= $d_tcurrent['tk_createdBy'];
						$tk_createdAt 	= $d_tcurrent['tk_createdAt'];
						$tk_modifiedBy 	= $d_tcurrent['tk_modifiedBy'];
						$tk_modifiedAt 	= $createdAt;

						// $q_prevcount 	= "SELECT COUNT(*) FROM ".$dbtableName." WHERE tk_emp_id='$tk_emp_id' and 
						// 				tk_bionumber='$tk_bionumber' and tk_date='$tk_date' and tk_time='$tk_time'";
					    // $r_prevcount 	= mysqli_query($conhris,$q_prevcount) or die(mysql_error());
					    // $d_prevcount 	= mysqli_fetch_row($r_prevcount);
					    // $prevtracker 	= $d_prevcount[0];

						// if($prevtracker == 0){

							$q_intcurrent  	= "INSERT INTO ".$dbtableName." VALUES(null,'$tk_serial','$tk_emp_id','$tk_bionumber',
											'$tk_date','$tk_time',$tk_linkid,'$tk_remarks','$tk_status','$tk_createdBy','$tk_createdAt',
											'$tk_modifiedBy','$tk_modifiedAt')";
					        $r_intcurrent 	= mysqli_query($conhris,$q_intcurrent) or die(mysql_error());
					        
						// }


						echo '
							<div class="col-lg-12">
								<div class="card card-success">
					                <div class="card-body">
					                    <div class="d-flex align-items-center">
					                        <div class="flex-shrink-0">
					                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
					                        </div>
					                        <div class="flex-grow-1 ms-3">
					                            <p class="card-text"><span class="fw-medium">'.$tk_id.' * '.strtoupper($tk_emp_id).'</span><br/>Date : '.strtoupper(date('M d, Y', strtotime($tk_date))).' '.strtoupper(date('h:i:s A', strtotime($tk_time))).'</p>
					                        </div>
					                    </div>
					                </div>
					            </div>
					        </div>
						';

						$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_id='$tk_id'";
						$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());

				    }

				}

				if($counter == 0){

					$bgcolor = "success";

				}else{

					$bgcolor = "primary";

				}
					

			}
			
			

			

			if($counter == 0){

				echo '

					<div class="card bg-'.$bgcolor.' text-white text-center p-3">
	                    <blockquote class="card-blockquote m-0">
	                        <p>You are safe no available attlog</p>
	                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
	                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
	                        </footer>
	                    </blockquote>
	                </div>

				';

			}

		}else{

			$imageIcon 	= "../../motormate_hrms/dist/img/temp2.ico";
			echo '

				<div class="col-lg-12">
					<div class="card card-secondary">
		                <div class="card-body">
		                    <div class="d-flex align-items-center">
		                        <div class="flex-shrink-0">
		                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
		                        </div>
		                        <div class="flex-grow-1 ms-3">
		                            <p class="card-text"><span class="fw-medium">Attlog Transfer<br/>'.$currentDay.' is not allowed to Transfer</p>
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