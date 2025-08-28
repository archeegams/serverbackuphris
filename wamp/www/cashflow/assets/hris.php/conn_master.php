<?php

	$conhris 		= mysqli_connect("127.0.0.1","root","MGC1991","hrisdb");
	$conmasterfile 	= mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_masterfile");
	$confinance 	= mysqli_connect("127.0.0.1","root","MGC1991","motormategroup_finance");

	if (mysqli_connect_errno()){
	 	header("Location: ../index.php");
	 	exit();
		mysqli_close($conhris);
		mysqli_close($conmasterfile);
		mysqli_close($confinance);
	}

	$conhris->set_charset('utf8');
	$conmasterfile->set_charset('utf8');
	$confinance->set_charset('utf8');

?>