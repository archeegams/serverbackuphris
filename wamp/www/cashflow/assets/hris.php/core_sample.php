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

	if($master_key === 'current_periodcover'){


		// for ($x = 0; $x <= 10; $x++) {
		//   	echo '<option id="'.$x.'">'.$x.'</option>';
		// }
		$q_covered 	= "SELECT * from timekeeping_covered order by tkc_id desc limit 0,2";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_date_covered 	= $d_covered['tkc_date_covered'];
				$periodcovertemp 	= (explode(" ",$tkc_date_covered));
				$periodstart 		= $periodcovertemp[0];
				$periodend 			= $periodcovertemp[1];

				echo '<option id="'.$tkc_id.'*+*+*'.$periodstart.'*+*+*'.$periodend.'">'.$tkc_date_covered.'</option>';

	    	}

		}


	}




	include("conn_close.php");
	
 ?>