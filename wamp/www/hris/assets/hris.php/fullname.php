<?php 

	
	$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
	$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
	$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
	if($middlename === ""){
		$employeeName = $firstname.' '.$lastname;
	}else{
		$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
	}
	$employeeName 	= str_replace("-", " - ", $employeeName);
	$employeeName 	= str_replace(" - ", "-", $employeeName);


 ?>