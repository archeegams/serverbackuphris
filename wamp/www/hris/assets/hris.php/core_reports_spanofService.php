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

	if($master_key === 'idSpanYearStart'){

		// echo '<option value="Select Year">Select Year</option>';
		// $idSpanYear 	= $_POST["idSpanYear"];
		$idSpanYear 	= date('Y');
		$yearsofService = 0;
		for ($x = $idSpanYear-1; $x >= 1991; $x--) {

			$yearsofService = $yearsofService + 1;
			echo '<option value="'.$x.'">'.ordinal($yearsofService).' Year of Service</option>';

		}

	}

	if($master_key === 'idSpanYearEnd'){

		// echo '<option value="Select Year">Select Year</option>';
		// $idSpanYear 	= $_POST["idSpanYear"];
		$idSpanYear 	= date('Y');
		$yearsofService = 0;
		for ($x = $idSpanYear-2; $x >= 1991; $x--) {

			$yearsofService = $yearsofService + 1;
			echo '<option value="'.$x.'">'.ordinal($yearsofService).' Year of Service</option>';

		}

	}

	if($master_key === 'ta_periodStart'){

		// echo '<option value="Select Year">Select Year</option>';
		// $idSpanYear 	= $_POST["idSpanYear"];
		$idSpanYear 	= date('Y', strtotime($_POST['ta_periodStart']));
		$yearsofService = 0;
		for ($x = $idSpanYear-1; $x >= 1991; $x--) {

			$yearsofService = $yearsofService + 1;
			echo '<option value="'.$x.'">'.ordinal($yearsofService).' Year of Service</option>';

		}
		echo '*+*+*';
		$idSpanYear 	= date('Y', strtotime($_POST['ta_periodStart']));
		$yearsofService = 0;
		for ($x = $idSpanYear-2; $x >= 1991; $x--) {

			$yearsofService = $yearsofService + 1;
			echo '<option value="'.$x.'">'.ordinal($yearsofService).' Year of Service</option>';

		}

	}


	if($master_key === 'printYearEndPrint'){

		$idSpanYearStart 					= $_POST["idSpanYearStart"];
		$idSpanYearEnd 						= $_POST["idSpanYearEnd"];
		$listofmasterfilecompany 			= $_POST["listofmasterfilecompany"];
		$_SESSION['SofSidSpanYearStart'] 	= $idSpanYearStart;
		$_SESSION['SofSidSpanYearEnd'] 		= $idSpanYearEnd;
		$_SESSION['idheaderCompany'] 		= $listofmasterfilecompany;

		echo $idSpanYearStart.' '.$idSpanYearEnd.' '.$listofmasterfilecompany;

	}


	if($master_key === 'printYearEndPrintBase'){

		$idSpanYearStart 					= $_POST["idSpanYearStart"];
		$idSpanYearEnd 						= $_POST["idSpanYearEnd"];
		$listofmasterfilecompany 			= $_POST["listofmasterfilecompany"];
		$ta_periodStart 					= date('Y-m-d', strtotime($_POST["ta_periodStart"]));
		$_SESSION['SofSidSpanYearStart'] 	= $idSpanYearStart;
		$_SESSION['SofSidSpanYearEnd'] 		= $idSpanYearEnd;
		$_SESSION['idheaderCompany'] 		= $listofmasterfilecompany;
		$_SESSION['SofSidSpanDate'] 		= $ta_periodStart;

		echo $idSpanYearStart.' '.$idSpanYearEnd.' '.$listofmasterfilecompany.' '.$ta_periodStart;

	}

	include("conn_close.php");
	
 ?>