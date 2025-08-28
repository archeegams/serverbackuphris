<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y-m-d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired	 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$rhmo_createdBy 	= $_SESSION['hris_EmpID'];
	$rhmo_createdAt		= date('Y-m-d H:i:s');
	$rhmo_modifiedBy 	= $_SESSION['hris_EmpID'];
	$rhmo_modifiedAt	= date('Y-m-d H:i:s');
	$configCategory 	= $_SESSION['config_category'];


	if($master_key === 'modalemploymentHMOConfirmationEvent'){

		$rhmo_id 				= $_POST["rhmo_id"];
		$rhmo_EmpID 			= $_POST["rhmo_EmpID"];
		$rhmo_ehmoID 			= $_POST["rhmo_ehmoID"];
		$rhmo_ehmoName 			= '#'.$_POST['rhmo_ehmoName'];
		$rhmo_quoID 			= $_POST["rhmo_quoID"];
		$rhmo_periodDate 		= date('Y-m-d', strtotime($_POST['rhmo_periodDate']));
		$rhmo_periodStart 		= date('Y-m-d', strtotime($_POST['rhmo_periodStart']));
		$rhmo_periodEnd 		= date('Y-m-d', strtotime($_POST['rhmo_periodEnd']));
		$rhmo_membermonthly 	= $_POST["rhmo_membermonthly"];
		$rhmo_memberquincena 	= $_POST["rhmo_memberquincena"];
		$rhmo_totalterm 		= $_POST["rhmo_totalterm"];
		$rhmo_membertamount 	= $_POST["rhmo_membertamount"];
		$rhmo_periodYear 		= date('Y', strtotime($_POST['rhmo_periodStart']));
		
		if($rhmo_id == 0){

			$q_hmorenewcnt 	= "SELECT COUNT(*) FROM employmenthmo_renewal WHERE rhmo_ehmoID='$rhmo_ehmoID' and rhmo_periodYear='$rhmo_periodYear'"; 
			$r_hmorenewcnt 	= mysqli_query($conhris,$q_hmorenewcnt) or die(mysql_error());
			$d_hmorenewcnt 	= mysqli_fetch_row($r_hmorenewcnt);

			if($d_hmorenewcnt[0] == 0){
				$rhmo_serial 	= 'rnw'.substr(uniqid(), 5, 8);
				$q_inhmorenewal = "INSERT INTO employmenthmo_renewal VALUES(null,'$rhmo_serial','$rhmo_periodYear','$rhmo_EmpID','$rhmo_ehmoID',
								'$rhmo_quoID','$rhmo_periodStart','$rhmo_periodEnd','$rhmo_membermonthly','$rhmo_memberquincena','$rhmo_totalterm',
								'$rhmo_membertamount','active','$rhmo_createdBy','$rhmo_createdAt','$rhmo_modifiedBy','$rhmo_modifiedAt')";
				$r_inhmorenewal = mysqli_query($conhris,$q_inhmorenewal) or die(mysql_error());
				$dfo_linkID 	= mysqli_insert_id($conhris);

				$dfo_serial 	= 'hmo'.substr(uniqid(), 5, 8);
				$q_imddforout 	= "INSERT INTO deduction_forinout VALUES(null,'$dfo_serial','$rhmo_EmpID','12','$dfo_linkID','$rhmo_periodDate',
								'$rhmo_periodStart','$rhmo_periodEnd','$rhmo_ehmoName','$rhmo_totalterm','$rhmo_membertamount','$rhmo_memberquincena',
								'$rhmo_membertamount','ongoing','$rhmo_createdBy','$rhmo_createdAt','$rhmo_modifiedBy','$rhmo_modifiedAt')";
				$r_imddforout 	= mysqli_query($conhris,$q_imddforout) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uphmorenewal = "UPDATE employmenthmo_renewal SET rhmo_quoID='$rhmo_quoID', rhmo_periodStart='$rhmo_periodStart', 
							rhmo_periodEnd='$rhmo_periodEnd', rhmo_membermonthly='$rhmo_membermonthly', rhmo_totalterm='$rhmo_totalterm',
							rhmo_memberquincena='$rhmo_memberquincena', rhmo_membertamount='$rhmo_membertamount', 
							rhmo_modifiedBy='$rhmo_modifiedBy', rhmo_modifiedAt='$rhmo_modifiedAt' WHERE rhmo_id ='$rhmo_id'";
			$r_uphmorenewal = mysqli_query($conhris,$q_uphmorenewal) or die(mysql_error());

			$q_upddforout 	= "UPDATE deduction_forinout SET dfo_startedDate='$rhmo_periodStart', dfo_endedDate='$rhmo_periodEnd', 
							dfo_particular='$rhmo_ehmoName', dfo_totalTerm='$rhmo_totalterm', dfo_totalAmount='$rhmo_membertamount', 
							dfo_totalDeduct='$rhmo_memberquincena', dfo_balance='$rhmo_membertamount', dfo_modifiedBy='$rhmo_modifiedBy', 
							dfo_modifiedAt='$rhmo_modifiedAt' WHERE dfo_linkID='$rhmo_id' and dfo_mdfoID='12'";
			$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'modalemploymentHMOConfirmationRemoveEvent'){

		$rhmo_id 		= $_POST["rhmo_id"];
		$q_uphmorenewal = "UPDATE employmenthmo_renewal SET rhmo_status='cancelled', rhmo_modifiedBy='$rhmo_modifiedBy', 
						rhmo_modifiedAt='$rhmo_modifiedAt' WHERE rhmo_id ='$rhmo_id'";
		$r_uphmorenewal = mysqli_query($conhris,$q_uphmorenewal) or die(mysql_error());
		$q_upddforout 	= "UPDATE deduction_forinout SET dfo_status='cancelled', dfo_modifiedBy='$rhmo_modifiedBy', 
						dfo_modifiedAt='$rhmo_modifiedAt' WHERE dfo_linkID='$rhmo_id' and dfo_mdfoID='12'";
		$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
		echo "Successfully Cancelled!";
	}

	if($master_key === 'modalemploymentHMOConfirmationReturnEvent'){

		$rhmo_id 		= $_POST["rhmo_id"];
		$q_uphmorenewal = "UPDATE employmenthmo_renewal SET rhmo_status='active', rhmo_modifiedBy='$rhmo_modifiedBy', 
						rhmo_modifiedAt='$rhmo_modifiedAt' WHERE rhmo_id ='$rhmo_id'";
		$r_uphmorenewal = mysqli_query($conhris,$q_uphmorenewal) or die(mysql_error());
		$q_upddforout 	= "UPDATE deduction_forinout SET dfo_status='ongoing', dfo_modifiedBy='$rhmo_modifiedBy', 
						dfo_modifiedAt='$rhmo_modifiedAt' WHERE dfo_linkID='$rhmo_id' and dfo_mdfoID='12'";
		$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
		echo "Successfully Cancelled!";
	}


	if($master_key === 'listofemploymentHMOActive'){

		echo '<option id="0">AVAILABLE HMO EMPLOYEE & DEPENDENTS</option>';
		$EmpID 		= $_POST["EmpID"];
		$q_empHMO 	= "SELECT * FROM employmenthmo WHERE ehmo_EmpID='$EmpID' and ehmo_status='active' order by ehmo_particular asc";
		$r_empHMO 	= mysqli_query($conhris,$q_empHMO) or die(mysql_error());
		$d_empHMO 	= mysqli_num_rows($r_empHMO);
		if($d_empHMO > 0 ){
			while($d_empHMO = mysqli_fetch_assoc($r_empHMO)) {

				$ehmo_particular 	= strtoupper($d_empHMO['ehmo_particular']);
				$ehmo_id 			= $d_empHMO['ehmo_id'];
				$ehmo_category 		= $d_empHMO['ehmo_category'];
				$ehmo_EmpName 		= strtoupper($d_empHMO['ehmo_EmpName']);
				echo '<option id="'.$ehmo_id.'*+*+*'.$ehmo_category.'">'.$ehmo_particular.', '.$ehmo_EmpName.'</option>';
			}
		}

	}

	
	if($master_key === 'gettotalamountanddeduction'){
		
		$rhmo_totalterm 		= $_POST['rhmo_totalterm'];
		$rhmo_membermonthly 	= $_POST['monthlypayment'];
		$ehmo_category 			= $_POST['ehmo_category'];
		if($ehmo_category === "employee"){
			$rhmo_membermonthly = $rhmo_membermonthly * 0.5;
		}
		$rhmo_memberquincena 	= $rhmo_membermonthly / 2;
		$rhmo_membertamount 	= $rhmo_membermonthly * $rhmo_totalterm;
		echo round($rhmo_membertamount, 2).'*+*+*'.
			round($rhmo_membermonthly, 2).'*+*+*'.
			round($rhmo_memberquincena, 2);


	}

	if($master_key === 'listofemploymentHMORenewal'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$periodYear 	= $_POST["periodYear"];
		$q_hmoRenewal 	= "SELECT * FROM employmenthmo_renewal WHERE rhmo_EmpID='$EmpID' and rhmo_periodYear='$periodYear' 
						order by rhmo_createdAt desc";
        $r_hmoRenewal   = mysqli_query($conhris,$q_hmoRenewal) or die(mysql_error());
        $d_hmoRenewal  	= mysqli_num_rows($r_hmoRenewal);
        if($d_hmoRenewal > 0 ){
            while($d_hmoRenewal = mysqli_fetch_assoc($r_hmoRenewal)) {

                $rhmo_id 			= $d_hmoRenewal['rhmo_id'];
                $rhmo_serial 		= strtoupper($d_hmoRenewal['rhmo_serial']);
                $rhmo_ehmoID 		= $d_hmoRenewal['rhmo_ehmoID'];
                $rhmo_quoID 		= $d_hmoRenewal['rhmo_quoID'];
                $rhmo_periodStart 	= date('d M, Y', strtotime($d_hmoRenewal['rhmo_periodStart']));
                $rhmo_periodEnd 	= date('d M, Y', strtotime($d_hmoRenewal['rhmo_periodEnd']));

                $rhmo_membermonthly 	= $d_hmoRenewal['rhmo_membermonthly'];
                $rhmo_memberquincena 	= $d_hmoRenewal['rhmo_memberquincena'];
                $rhmo_totalterm 		= $d_hmoRenewal['rhmo_totalterm'];
                $rhmo_membertamount 	= $d_hmoRenewal['rhmo_membertamount'];

                $rhmo_status 		= strtoupper($d_hmoRenewal['rhmo_status']);
                $rhmo_modifiedBy 	= $d_hmoRenewal['rhmo_modifiedBy'];
                $rhmo_givendate 	= date('Y-m-d', strtotime($d_hmoRenewal['rhmo_createdAt']));
                $rhmo_currentDate 	= date('d M, Y', strtotime($d_hmoRenewal['rhmo_createdAt']));
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $q_mhmo = "SELECT * FROM masterfile_benefitshmo WHERE mbh_id='$rhmo_ehmoID'";
				$r_mhmo = mysqli_query($conhris,$q_mhmo) or die(mysql_error());
				$d_mhmo = mysqli_num_rows($r_mhmo);
				if($d_mhmo > 0 ){
					while($d_mhmo = mysqli_fetch_assoc($r_mhmo)) {
						$mbh_particular = strtoupper(htmlspecialchars_decode($d_mhmo['mbh_particular'], ENT_QUOTES));
					}
				}else{
					$mbh_particular = "UNKNOWN";
				}

				$q_mhmoqoute = "SELECT * FROM masterfile_benefitshmoquote WHERE quo_id='$rhmo_quoID'";
				$r_mhmoqoute = mysqli_query($conhris,$q_mhmoqoute) or die(mysql_error());
				$d_mhmoqoute = mysqli_num_rows($r_mhmoqoute);
				if($d_mhmoqoute > 0 ){
					while($d_mhmoqoute = mysqli_fetch_assoc($r_mhmoqoute)) {
						$quo_id 		= $d_mhmoqoute['quo_id'];	
						$quo_serial 	= $d_mhmoqoute['quo_serial'];
						$quo_particular = $d_mhmoqoute['quo_particular'];
						$quo_roomboard 	= $d_mhmoqoute['quo_roomboard'];
						$quo_maxlimit 	= $d_mhmoqoute['quo_maxlimit'];
						$quo_withoutfee = $d_mhmoqoute['quo_withoutfee'];
						$quo_withvat 	= $d_mhmoqoute['quo_withvat'];
						$quo_monthly 	= round($d_mhmoqoute['quo_monthly'],2);
						$quo_status 	= $d_mhmoqoute['quo_status'];

						$q_hmolimit = "SELECT * FROM masterfile_benefitshmolimit WHERE lim_id='$quo_maxlimit'";
						$r_hmolimit = mysqli_query($conhris,$q_hmolimit) or die(mysql_error());
						$d_hmolimit	= mysqli_num_rows($r_hmolimit);
						if($d_hmolimit > 0 ){
							while($d_hmolimit = mysqli_fetch_assoc($r_hmolimit)) {
								$benefitsmaxlimit = number_format($d_hmolimit['lim_particular'],2);
							}
						}else{
							$benefitsmaxlimit = number_format(0,2);
						}

						$rhmo_ehmoParticular = strtoupper($quo_particular).', '.strtoupper($quo_roomboard).' * '.$benefitsmaxlimit.' * '.$quo_monthly;
					}
				}else{
					$benefitsmaxlimit 	= number_format(0,2);
					$quo_roomboard 		= "Unknown";
					$rhmo_ehmoParticular = strtoupper("Unknown").', '.strtoupper($quo_roomboard).' * '.$benefitsmaxlimit;
				}

				$q_emphmo 	= "SELECT * FROM employmenthmo WHERE ehmo_id='$rhmo_ehmoID'";
				$r_emphmo 	= mysqli_query($conhris,$q_emphmo) or die(mysql_error());
				$d_emphmo 	= mysqli_num_rows($r_emphmo);
				if($d_emphmo > 0 ){
					while($d_emphmo = mysqli_fetch_assoc($r_emphmo)) {
						$ehmo_EmpName 		= strtoupper($d_emphmo['ehmo_EmpName']);
						$ehmo_category 		= $d_emphmo['ehmo_category'];
						$ehmo_particular 	= strtoupper($d_emphmo['ehmo_particular']);
						$mbh_particular 	= $ehmo_EmpName.', '.$ehmo_particular;
						$rhmo_quoParticular = $ehmo_particular.', '.$ehmo_EmpName;
					}
				}else{
					$ehmo_category 		= "Unknown";
					$mbh_particular 	= "Unknown";
					$rhmo_quoParticular = $mbh_particular.', '.$ehmo_category;
				}
				


                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$rhmo_modifiedBy'";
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

				if($rhmo_status === "ACTIVE"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				$historycount = 0;

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Renewal Status : '.$rhmo_status.'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">Latest Update : '.strtoupper(date('M d, Y h:iA', strtotime($rhmo_createdAt))).'</p>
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
                                    <h5 class="fs-md mb-0">'.ucwords($ehmo_category).' : '.$mbh_particular.', '.number_format($rhmo_membertamount,2).'</h5>
                                    <p class="mb-0">Room & Board : <b class="text-dark">'.strtoupper($quo_roomboard).'</b>, Renewed : '.strtoupper($rhmo_periodStart).' - <b class="text-dark">Expired : '.strtoupper($rhmo_periodEnd).'</b></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	echo '
		                                	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Maximum Benefits Limit">
							                    <a href="#" class="text-dark"
							                    	id="rate*+*+*'.
							                    	$rhmo_id.'*+*+*'.
							                    	$rhmo_ehmoParticular.'*+*+*'.
							                    	$rhmo_quoParticular.'*+*+*'.
							                    	$rhmo_currentDate.'*+*+*'.
							                    	$rhmo_periodStart.'*+*+*'.
							                    	$rhmo_periodEnd.'*+*+*'.
							                    	$rhmo_membermonthly.'*+*+*'.
							                    	$rhmo_memberquincena.'*+*+*'.
							                    	$rhmo_totalterm.'*+*+*'.
							                    	$rhmo_membertamount.'*+*+*'.
							                    	$benefitsmaxlimit.'*+*+*'.
							                    	$rhmo_ehmoID.'*+*+*'.
							                    	$ehmo_category.'">
							                    	'.$benefitsmaxlimit.'
							                    </a>
							                </div>
	                                	';

                                    	if($rhmo_status != "CANCELLED"){
                                    		echo '
			                                	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                    <a href="#" 
								                    	id="edit*+*+*'.
								                    	$rhmo_id.'*+*+*'.
								                    	$rhmo_ehmoParticular.'*+*+*'.
								                    	$rhmo_quoParticular.'*+*+*'.
								                    	$rhmo_currentDate.'*+*+*'.
								                    	$rhmo_periodStart.'*+*+*'.
								                    	$rhmo_periodEnd.'*+*+*'.
								                    	$rhmo_membermonthly.'*+*+*'.
								                    	$rhmo_memberquincena.'*+*+*'.
								                    	$rhmo_totalterm.'*+*+*'.
								                    	$rhmo_membertamount.'*+*+*'.
								                    	$benefitsmaxlimit.'*+*+*'.
								                    	$rhmo_ehmoID.'*+*+*'.
								                    	$ehmo_category.'">
								                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

		                                	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
								                    <a href="#" 
								                    	id="print*+*+*'.
								                    	$rhmo_id.'*+*+*'.
								                    	$rhmo_ehmoParticular.'*+*+*'.
								                    	$rhmo_quoParticular.'*+*+*'.
								                    	$rhmo_currentDate.'*+*+*'.
								                    	$rhmo_periodStart.'*+*+*'.
								                    	$rhmo_periodEnd.'*+*+*'.
								                    	$rhmo_membermonthly.'*+*+*'.
								                    	$rhmo_memberquincena.'*+*+*'.
								                    	$rhmo_totalterm.'*+*+*'.
								                    	$rhmo_membertamount.'*+*+*'.
								                    	$benefitsmaxlimit.'*+*+*'.
								                    	$rhmo_ehmoID.'*+*+*'.
								                    	$ehmo_category.'">
								                    	<i class="ri-printer-line text-success align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}

	                                	if($configCategory === "superadministrator"){

		                                	if($rhmo_status === "CANCELLED"){
		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Return Renewal">
									                    <a href="#" 
									                    	id="returnback*+*+*'.
									                    	$rhmo_id.'*+*+*'.
									                    	$rhmo_ehmoParticular.'*+*+*'.
									                    	$rhmo_quoParticular.'*+*+*'.
									                    	$rhmo_currentDate.'*+*+*'.
									                    	$rhmo_periodStart.'*+*+*'.
									                    	$rhmo_periodEnd.'*+*+*'.
									                    	$rhmo_membermonthly.'*+*+*'.
									                    	$rhmo_memberquincena.'*+*+*'.
									                    	$rhmo_totalterm.'*+*+*'.
									                    	$rhmo_membertamount.'*+*+*'.
								                    		$benefitsmaxlimit.'*+*+*'.
								                    		$rhmo_ehmoID.'*+*+*'.
								                    		$ehmo_category.'">
									                    	<i class="ri-reply-line text-primary align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

		                                	}else{

		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Renewal">
									                    <a href="#" 
									                    	id="remove*+*+*'.
									                    	$rhmo_id.'*+*+*'.
									                    	$rhmo_ehmoParticular.'*+*+*'.
									                    	$rhmo_quoParticular.'*+*+*'.
									                    	$rhmo_currentDate.'*+*+*'.
									                    	$rhmo_periodStart.'*+*+*'.
									                    	$rhmo_periodEnd.'*+*+*'.
									                    	$rhmo_membermonthly.'*+*+*'.
									                    	$rhmo_memberquincena.'*+*+*'.
									                    	$rhmo_totalterm.'*+*+*'.
									                    	$rhmo_membertamount.'*+*+*'.
								                    		$benefitsmaxlimit.'*+*+*'.
								                    		$rhmo_ehmoID.'*+*+*'.
								                    		$ehmo_category.'">
									                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';
		                                	}

                                    	}

                                    echo '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';

            }
        }else{

        	echo '
				<li class="list-group-item border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                    <p class="text-muted mb-0">we did not find any HMO Renewal in Year <b class="text-dark">'.$periodYear.'</b> under your Name.</p>
                                </div>
                            </div>
				        </div>
				    </div>
                </li>

			';

        }

	}

	if($master_key === 'listofemploymenthmo_renewalprint'){
		
		$rhmo_serial 							= strtoupper($_POST["rhmo_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printcertificateID 					= $_POST["rhmo_id"];
		$printcertificatemccStatus 				= $_POST["mcc_status"];
		$_SESSION['printcertificateID'] 		= $printcertificateID;
		$_SESSION['printcertificatemccStatus'] 	= $printcertificatemccStatus;
		$_SESSION['printcertificateempStatus'] 	= $mes_particular;
		$_SESSION['printcertificatemccSerial'] 	= $rhmo_serial;
		echo "Successfully Employment Certificate!";

	}

	include("conn_close.php");
	
 ?>