<?php

	$conmasterfile 	= mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_masterfile");
	$conhris 		= mysqli_connect("127.0.0.1","root","MGC1991","hrisdb");
	$conaccountform = mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_accountableform");
	$confinance 	= mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_finance");
	// $mgcservice 	= mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_servicetsd");

	if (mysqli_connect_errno()){
	 	header("Location: ../index.php");
	 	exit();
		mysqli_close($conmasterfile);
		mysqli_close($conhris);
		mysqli_close($conaccountform);
		mysqli_close($confinance);
		// mysqli_close($mgcservice);
	}

	$conmasterfile->set_charset("utf8");
	$conhris->set_charset("utf8");
	$conaccountform->set_charset("utf8");
	$confinance->set_charset("utf8");
	// $mgcservice->set_charset("utf8");

?>