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
	$dnc_createdBy 	= $_SESSION['hris_EmpID'];
	$dnc_createdAt	= date('Y/m/d H:i:s');
	$dnc_modifiedBy = $_SESSION['hris_EmpID'];
	$dnc_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'listofrecentDisciplinaryAction'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$idTodayYear 	= $_POST["idTodayYear"];


		$q_empDisciplinecnt = "SELECT COUNT(*) FROM employmentdiscipline WHERE DATE_FORMAT(dnc_periodDate,'%Y')='$idTodayYear' and 
							dnc_EmpID='$EmpID' order by dnc_periodDate desc"; 
		$r_empDisciplinecnt = mysqli_query($conhris,$q_empDisciplinecnt) or die(mysql_error());
		$d_empDisciplinecnt = mysqli_fetch_row($r_empDisciplinecnt);
		$empDisciplinecount = $d_empDisciplinecnt[0];

		if($empDisciplinecount == 0){
			$height = "261";
		}else if($empDisciplinecount <= 3){
			$height = $empDisciplinecount * 115;
		}else{
			$height = "345";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-group list-group-flush">
		';


			$q_empDiscipline 	= "SELECT * FROM employmentdiscipline WHERE DATE_FORMAT(dnc_periodDate,'%Y')='$idTodayYear' and 
								dnc_EmpID='$EmpID' order by dnc_periodDate desc";
			$r_empDiscipline 	= mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
			$d_empDiscipline 	= mysqli_num_rows($r_empDiscipline);
			if($d_empDiscipline > 0 ){
				while($d_empDiscipline = mysqli_fetch_assoc($r_empDiscipline)){

					$dnc_id 		= $d_empDiscipline['dnc_id'];
					$dnc_mdtID 		= $d_empDiscipline['dnc_mdtID'];
					$dnc_detail 	= htmlspecialchars_decode($d_empDiscipline['dnc_detail'], ENT_QUOTES);
					$dnc_periodDate = date('d M, Y', strtotime($d_empDiscipline['dnc_periodDate']));
					$dnc_particular = htmlspecialchars_decode($d_empDiscipline['dnc_particular'], ENT_QUOTES);
					$dnc_mdoID 		= $d_empDiscipline['dnc_mdoID'];
					$dnc_mdvID 		= $d_empDiscipline['dnc_mdvID'];
					$dnc_createdBy 	= $d_empDiscipline['dnc_createdBy'];
					$dnc_modifiedBy = $d_empDiscipline['dnc_modifiedBy'];

					$q_disciplineType = "SELECT * FROM masterfile_disciplinetype WHERE mdt_id='$dnc_mdtID'";
					$r_disciplineType = mysqli_query($conhris,$q_disciplineType) or die(mysql_error());
					$d_disciplineType = mysqli_num_rows($r_disciplineType);
					if($d_disciplineType > 0 ){
						while($d_disciplineType = mysqli_fetch_assoc($r_disciplineType)) {
							$mdt_particular = strtoupper($d_disciplineType['mdt_particular']);
						}
					}else{
						$mdt_particular = "Unknown";
					}

					$q_disciplineOffense = "SELECT * FROM masterfile_disciplineoffense WHERE mdo_id='$dnc_mdoID'";
					$r_disciplineOffense = mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());
					$d_disciplineOffense = mysqli_num_rows($r_disciplineOffense);
					if($d_disciplineOffense > 0 ){
						while($d_disciplineOffense = mysqli_fetch_assoc($r_disciplineOffense)) {
							$mdo_particular = strtoupper($d_disciplineOffense['mdo_particular']);
						}
					}else{
						$mdo_particular = "Unknown";
					}

					$q_disciplineVerdict = "SELECT * FROM masterfile_disciplineverdict WHERE mdv_id='$dnc_mdvID'";
					$r_disciplineVerdict = mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());
					$d_disciplineVerdict = mysqli_num_rows($r_disciplineVerdict);
					if($d_disciplineVerdict > 0 ){
						while($d_disciplineVerdict = mysqli_fetch_assoc($r_disciplineVerdict)) {
							$mdv_particular = strtoupper($d_disciplineVerdict['mdv_particular']);
						}

					}else{
						$mdv_particular = "Unknown";
					}

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$dnc_createdBy'";
					$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
					$d_memployee = mysqli_num_rows($r_memployee);
					if($d_memployee > 0 ){
						while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

							if($d_memployee['MName'] === ""){
								$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
							}else{
								$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= ucwords(strtolower($memployeeName));
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							if($d_memployee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$historycount = 0;
					
					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mdo_particular.' • '.$mdv_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">Posted : '.strtoupper($dnc_periodDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="chat-user-img flex-shrink-0 me-3">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$mdt_particular.'</h5>';

	                                    if($dnc_particular === ""){
	                                    	echo '<p class="mb-0">Details : '.$dnc_detail.'</p>';
	                                    }else{
	                                    	echo '<p class="mb-0">Details : '.$dnc_detail.'<br/>Remarks : '.$dnc_particular.'</p>';
	                                    }

	                                echo '</div>';
	                                echo'<div class="flex-shrink-0">
			                               	<div class="hstack gap-3">';

			                               	if($dnc_mdvID == 1){

							                    echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Suspension : Add Date Range">
									                    <a href="#" 
									                    	id="suspension*+*+*'.
									                    	$dnc_id.'*+*+*'.
									                    	$mdt_particular.'*+*+*'.
									                    	$dnc_detail.'*+*+*'.
									                    	$dnc_periodDate.'*+*+*'.
									                    	$dnc_particular.'*+*+*'.
									                    	$mdo_particular.'*+*+*'.
									                    	$mdv_particular.'*+*+*'.
									                    	$historycount.'">
									                    	<i class="ri-calendar-line text-danger align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

		                               		}

			                               	if($configCategory === "superadministrator"){

			                               		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$dnc_id.'*+*+*'.
									                    	$mdt_particular.'*+*+*'.
									                    	$dnc_detail.'*+*+*'.
									                    	$dnc_periodDate.'*+*+*'.
									                    	$dnc_particular.'*+*+*'.
									                    	$mdo_particular.'*+*+*'.
									                    	$mdv_particular.'*+*+*'.
									                    	$historycount.'">
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

			                                	echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
									                    <a href="#" 
									                    	id="print*+*+*'.
									                    	$dnc_id.'*+*+*'.
									                    	$mdt_particular.'*+*+*'.
									                    	$dnc_detail.'*+*+*'.
									                    	$dnc_periodDate.'*+*+*'.
									                    	$dnc_particular.'*+*+*'.
									                    	$mdo_particular.'*+*+*'.
									                    	$mdv_particular.'*+*+*'.
									                    	$historycount.'">
									                    	<i class="ri-printer-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

			                                	echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
									                    <a href="#" 
									                    	id="remove*+*+*'.
									                    	$dnc_id.'*+*+*'.
									                    	$mdt_particular.'*+*+*'.
									                    	$dnc_detail.'*+*+*'.
									                    	$dnc_periodDate.'*+*+*'.
									                    	$dnc_particular.'*+*+*'.
									                    	$mdo_particular.'*+*+*'.
									                    	$mdv_particular.'*+*+*'.
									                    	$historycount.'">
									                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';
												

									        }else{
			                                	
			                                	if($dnc_createdBy === $hris_EmpID){

			                                		echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
										                    <a href="#" 
										                    	id="edit*+*+*'.
										                    	$dnc_id.'*+*+*'.
										                    	$mdt_particular.'*+*+*'.
										                    	$dnc_detail.'*+*+*'.
										                    	$dnc_periodDate.'*+*+*'.
										                    	$dnc_particular.'*+*+*'.
										                    	$mdo_particular.'*+*+*'.
										                    	$mdv_particular.'*+*+*'.
										                    	$historycount.'">
										                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';
					                                
					                                echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
										                    <a href="#" 
										                    	id="print*+*+*'.
										                    	$dnc_id.'*+*+*'.
										                    	$mdt_particular.'*+*+*'.
										                    	$dnc_detail.'*+*+*'.
										                    	$dnc_periodDate.'*+*+*'.
										                    	$dnc_particular.'*+*+*'.
										                    	$mdo_particular.'*+*+*'.
										                    	$mdv_particular.'*+*+*'.
										                    	$historycount.'">
										                    	<i class="ri-printer-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

								                }else if($configCategory === "hrmanager"){

			                                		echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
										                    <a href="#" 
										                    	id="edit*+*+*'.
										                    	$dnc_id.'*+*+*'.
										                    	$mdt_particular.'*+*+*'.
										                    	$dnc_detail.'*+*+*'.
										                    	$dnc_periodDate.'*+*+*'.
										                    	$dnc_particular.'*+*+*'.
										                    	$mdo_particular.'*+*+*'.
										                    	$mdv_particular.'*+*+*'.
										                    	$historycount.'">
										                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';
					                                
					                                echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
										                    <a href="#" 
										                    	id="print*+*+*'.
										                    	$dnc_id.'*+*+*'.
										                    	$mdt_particular.'*+*+*'.
										                    	$dnc_detail.'*+*+*'.
										                    	$dnc_periodDate.'*+*+*'.
										                    	$dnc_particular.'*+*+*'.
										                    	$mdo_particular.'*+*+*'.
										                    	$mdv_particular.'*+*+*'.
										                    	$historycount.'">
										                    	<i class="ri-printer-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

			                                	}else{

			                                		echo '
				                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
										                    <a href="#" 
										                    	id="print*+*+*'.
										                    	$dnc_id.'*+*+*'.
										                    	$mdt_particular.'*+*+*'.
										                    	$dnc_detail.'*+*+*'.
										                    	$dnc_periodDate.'*+*+*'.
										                    	$dnc_particular.'*+*+*'.
										                    	$mdo_particular.'*+*+*'.
										                    	$mdv_particular.'*+*+*'.
										                    	$historycount.'">
										                    	<i class="ri-printer-line text-info align-bottom me-1"></i>
										                    </a>
										                </div>
				                                	';

			                                	}

			                                }

	                                	echo '
	                            			</div>
	                            		</div>
	                            	';

	                            echo'
	                            
	                            </div>
	                        </div>
	                    </li>

					';


				}

			}else{

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Hooray! "</h5>
	                                        	<p class="text-muted mb-0">There were no disciplinary actions found in <b class="text-dark">'.$idTodayYear.'</b>.</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>
		    	';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'employmentDisciplineModalConfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$dnc_id 		= $_POST["dnc_id"];
		$dnc_mdtID 		= $_POST["dnc_mdtID"];
		$dnc_detail 	= htmlspecialchars($_POST["dnc_detail"], ENT_QUOTES);
		$dnc_periodDate = date('Y-m-d', strtotime($_POST["dnc_periodDate"]));
		$dnc_mdoID 		= $_POST["dnc_mdoID"];
		$dnc_mdvID 		= $_POST["dnc_mdvID"];
		$dnc_particular = htmlspecialchars($_POST["dnc_particular"], ENT_QUOTES);
		$dnc_serial 	= 'dnc'.substr(uniqid(), 5, 8);

		if($dnc_id == 0){

			$q_empDisciplinecnt = "SELECT COUNT(*) FROM employmentdiscipline WHERE dnc_EmpID='$EmpID' 
								and dnc_mdtID='$dnc_mdtID' and dnc_periodDate='$dnc_periodDate'"; 
			$r_empDisciplinecnt = mysqli_query($conhris,$q_empDisciplinecnt) or die(mysql_error());
			$d_empDisciplinecnt = mysqli_fetch_row($r_empDisciplinecnt);

			if($d_empDisciplinecnt[0] == 0){
				$q_inempDiscipline 	= "INSERT INTO employmentdiscipline VALUES(null,'$dnc_serial','$EmpID','$dnc_mdtID','$dnc_detail',
									'$dnc_periodDate','$dnc_particular','$dnc_mdoID','$dnc_mdvID','$dnc_createdBy',
									'$dnc_createdAt','$dnc_modifiedBy','$dnc_modifiedAt')";
				$r_inempDiscipline 	= mysqli_query($conhris,$q_inempDiscipline) or die(mysql_error());
				// $dnc_id 		= mysqli_insert_id($conhris);
				echo "success";

			}else{
				echo "duplicate";
			}
		}else{

			$q_upempDiscipline 	= "UPDATE employmentdiscipline SET dnc_mdtID='$dnc_mdtID', dnc_detail='$dnc_detail', 
								dnc_periodDate='$dnc_periodDate', dnc_particular='$dnc_particular', dnc_mdoID='$dnc_mdoID', 
								dnc_mdvID='$dnc_mdvID', dnc_modifiedBy='$dnc_modifiedBy', dnc_modifiedAt='$dnc_modifiedAt' 
								WHERE dnc_id='$dnc_id'";
			$r_upempDiscipline 	= mysqli_query($conhris,$q_upempDiscipline) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentDisciplineModalConfirmationRemoveEvent'){

		$dnc_id 			= $_POST["dnc_id"];
		$q_delempDiscipline = "DELETE FROM employmentdiscipline WHERE dnc_id='$dnc_id'";
		$r_delempDiscipline = mysqli_query($conhris,$q_delempDiscipline) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'employmentDisciplineprint'){

		$_SESSION['suspensiondnc_id']			= $_POST["dnc_id"];
		$_SESSION['suspensionmdt_particular']	= $_POST["mdt_particular"];
		$_SESSION['suspensiondnc_detail']		= $_POST["dnc_detail"];
		$_SESSION['suspensiondnc_periodDate']	= $_POST["dnc_periodDate"];
		$_SESSION['suspensiondnc_particular']	= $_POST["dnc_particular"];
		$_SESSION['suspensionmdo_particular']	= $_POST["mdo_particular"];
		$_SESSION['suspensionmdv_particular']	= $_POST["mdv_particular"];
		$_SESSION['suspensionEmpID']			= $_POST["EmpID"];
		$_SESSION['suspensionidEmpFullName']	= $_POST["idEmpFullName"];
		$_SESSION['suspensionidEmpPosition']	= $_POST["idEmpPosition"];

	}


	include("conn_close.php");
	
 ?>