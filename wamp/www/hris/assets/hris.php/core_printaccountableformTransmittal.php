<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$shID 			= $_SESSION['shID'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}


	if($master_key === 'snInformation'){

		$q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_id='$shID'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$sh_id 			= $d_seriesHeader['sh_id'];
				$sh_serial 		= strtoupper($d_seriesHeader['sh_serial']);
				$sh_periodDate 	= strtoupper(date('F d, Y', strtotime($d_seriesHeader['sh_periodDate'])));
				$sh_compID 		= $d_seriesHeader['sh_compID'];
				$sh_branchID 	= $d_seriesHeader['sh_branchID'];
				$sh_remarks 	= $d_seriesHeader['sh_remarks'];
				$sh_createdBy 	= $d_seriesHeader['sh_createdBy'];
				$sh_postedBy 	= $d_seriesHeader['sh_postedBy'];
				$sh_notation 	= $d_seriesHeader['sh_notation'];
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com 
							WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and me.EmpID='$sh_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

						$creteadCompBranch 	= strtoupper($d_employee['comp_name']).', '.$d_employee['branch_name'];
						$createdName 		= strtoupper($d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName']);
						$createdPosition 	= $d_employee['mpos_particular'];

					}
				}else{
					$creteadCompBranch 	= "Company Branch From Error";
					$createdName 		= "Error Name";
					$createdPosition 	= "Error Position";
				}

				$q_empPost 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com 
							WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and me.EmpID='$sh_postedBy'";
				$r_empPost = mysqli_query($conhris,$q_empPost) or die(mysql_error());
				$d_empPost = mysqli_num_rows($r_empPost);
				if($d_empPost > 0 ){
					while($d_empPost = mysqli_fetch_assoc($r_empPost)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_empPost['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_empPost['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

						$PostedCompBranch 	= strtoupper($d_empPost['comp_name']).', '.$d_empPost['branch_name'];
						$PostedName 		= strtoupper($d_empPost['FName'].' '.substr($d_empPost['MName'],0,1).'. '.$d_empPost['LName']);
						$PostedPosition 	= $d_empPost['mpos_particular'];

					}
				}else{

					if($sh_createdBy == 0){

						$PostedCompBranch 	= "Company Branch From Error";
						$PostedName 		= "";
						$PostedPosition 	= "";

					}else{

						$PostedCompBranch 	= "Company Branch From Error";
						$PostedName 		= "";
						$PostedPosition 	= "";

					}
					
				}

				$q_company 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id='$sh_compID' 
							and br.branch_id='$sh_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$comp_name = strtoupper($d_company['comp_name']).', '.$d_company['branch_name'];
					}
				}else{
					$comp_name = "Company Branch To Error";
				}

			}
		}

		echo '<b>#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).'</b>*+*+*DATE : <b>'.
			$sh_periodDate.'<b/>*+*+*SERIAL : <b>'.
			$sh_serial.'<b/>*+*+*FROM : <b>'.
			$creteadCompBranch.'<b/>*+*+*TO : <b>'.
			$comp_name.'<b/>*+*+*'.
			$createdName.'*+*+*'.
			$createdPosition.'*+*+*'.
			$PostedName.'*+*+*'.
			$PostedPosition.'*+*+*'.
			$sh_notation.'*+*+*'.
			strtoupper($sh_remarks);

	}


	if($master_key === 'seriesheaderdetailslist'){

		$counter 		= 0;
		$totalquantity 	= 0;
		$q_seriesHeader = "SELECT * FROM seriesheaderdetails WHERE shd_shID='$shID'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$shd_id 			= $d_seriesHeader['shd_id'];
				$shd_shID 			= $d_seriesHeader['shd_shID'];
				$shd_serial 		= strtoupper($d_seriesHeader['shd_serial']);
				$shd_seriesPrefix 	= $d_seriesHeader['shd_seriesPrefix'];
				$shd_seriesStart 	= $d_seriesHeader['shd_seriesStart'];
				$shd_seriesEnd 		= $d_seriesHeader['shd_seriesEnd'];
				$shd_maID 			= $d_seriesHeader['shd_maID'];
				$shd_remarks 		= $d_seriesHeader['shd_remarks'];
				$shd_modifiedBy 	= $d_seriesHeader['shd_modifiedBy'];
				$imagesource 		= "../../motormate_hrms/dist/img/temp.png";

				$shd_quantityTemp 	= ($shd_seriesEnd - $shd_seriesStart) + 1;
				$shd_quantity 		= $shd_quantityTemp / 50;
				$totalquantity 		= $totalquantity + $shd_quantity;

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$shd_modifiedBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				$q_accountableForm = "SELECT * FROM masterfile_accountableform WHERE ma_id='$shd_maID'";
				$r_accountableForm = mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
				$d_accountableForm = mysqli_num_rows($r_accountableForm);
				if($d_accountableForm > 0 ){
					while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
						$ma_particular 	= strtoupper($d_accountableForm['ma_particular']);
						$ma_code 		= strtoupper($d_accountableForm['ma_code']);
					}
				}else{
					$ma_particular 	= "Error";
					$ma_code 		= "*";
				}
				if($shd_seriesPrefix === ""){
					$shd_seriesPrefixTemp = "";
				}else{
					$shd_seriesPrefixTemp = " ( ".$shd_seriesPrefix." )";
				}

				$counter = $counter + 1;



				echo '
					<tr>
                        <th class="fw-medium">'.str_pad($counter, 2, '0', STR_PAD_LEFT).'</th>
                        <td width="55%">'.$ma_particular.' ('.$ma_code.')</td>
                        <td class="text-center" width="25%">'.$shd_seriesStart.' • '.$shd_seriesEnd.''.$shd_seriesPrefixTemp.'</td>
                        <td class="text-end" width="15%">'.$shd_quantity.'</td>
                    </tr>

				';
				
			}

		}

		if($counter <= 3){

			for ($i=$counter; $i < 3; $i++) { 
				echo '
					<tr>
	                    <th class="fw-medium">-</th>
	                    <td width="55%"></td>
	                    <td class="text-center" width="25%"></td>
	                    <td class="text-end" width="15%"></td>
	                </tr>

				';
			}

		}
			

		// echo '

        //     <tr class="table-light">
        //         <td colspan="3">Total Stab</td>
        //         <td class="text-end">'.$totalquantity.'</td>
        //     </tr>


		// ';

	}













	include("conn_close.php");
	
 ?>