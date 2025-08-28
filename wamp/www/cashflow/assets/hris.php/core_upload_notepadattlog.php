<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$atCounter  	= 0;

	if($_FILES["file"]["name"] != ''){

		$filename 	= $_FILES['file']['name'];
		$filesize 	= $_FILES['file']['size'];
		$filetemp 	= $_FILES['file']['tmp_name'];

		$file 		= explode(".", $filename);
		$file_exten = end($file);
		$extension 	= array("txt", "dat", "bat");
		if(in_array($file_exten, $extension)){
			// echo $filetemp;
			$file 	= fopen($filetemp,"r");

			while(!feof($file)){

			  	$n = trim(fgets($file));

			  	if(trim($n) === ''){

			  	}else{

				  	$divididintwo 	= explode(" ", trim($n));
				  	$getstart 		= strlen($divididintwo[0]) - 10;
				  	$tk_date 		= substr($divididintwo[0], $getstart);
				  	$tk_emp_id 		= trim(substr($divididintwo[0], 0, strlen($divididintwo[0]) - 10));

				  	$timetrapp	 	= substr($divididintwo[1], 0, strlen($divididintwo[1]) - 8);
				  	$tk_time  		= trim(substr($timetrapp, 0, 8));
				  	$gettotal    	= strlen($divididintwo[1]) - 9;
				  	$tk_bionumber 	= substr($divididintwo[1], 9, $gettotal - 6);

				    $atCounter 	= $atCounter + 1;
				    $q_count 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_emp_id='$tk_emp_id' 
				    			and tk_bionumber='$tk_bionumber' and tk_date='$tk_date' and 
				    			tk_time='$tk_time'";
				    $r_count 	= mysqli_query($conhris,$q_count) or die(mysql_error());
				    $d_count 	= mysqli_fetch_row($r_count);
				    $atTracker 	= $d_count[0];

				    if($atTracker == 0){

				    	date_default_timezone_set("Asia/Manila");
				        $idDateTime 	= date('Y-m-d H:i:s');
				        $tk_serial 		= strtoupper(substr(uniqid(), 0, 13));
				        $q_timekeeping  = "INSERT INTO timekeepingcurrent VALUES(null,'$tk_serial',
				        				'$tk_emp_id','$tk_bionumber','$tk_date','$tk_time',0,'attlog',
				        				'active','$hris_EmpID','$idDateTime','$hris_EmpID','$idDateTime')";
				        $r_timekeeping 	= mysqli_query($conhris,$q_timekeeping) or die(mysql_error());

				    }
			  	}
			}

			if($atCounter == 0){

				echo "No Data Found!";

			}else{

				echo 'Successfully Uploaded!';

			}

			fclose($file);

		}else{

			echo "Sorry wrong directory!";
			
		}

	}



	include("conn_close.php");
	
 ?>