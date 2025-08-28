<?php 

	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime  			= date('Y/m/d H:i:s');
	$master_key 			= $_POST["master_key"];
	$closeTransactionUrl 	= $_SESSION['closeTransactionUrl'];

	if($master_key === 'idNotification'){

		echo $closeTransactionUrl;
		if($closeTransactionUrl === "close"){
			$_SESSION['closeTransactionUrl'] = "open";
		}

	}

	include("conn_close.php");
	
?>