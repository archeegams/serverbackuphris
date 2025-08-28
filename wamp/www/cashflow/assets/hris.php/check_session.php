<?php 

	session_start();
	include("conn_master.php");
	$master_key	= $_POST["master_key"];

	if($master_key === 'check_session'){
		if(isset($_SESSION['auth_secretkey'])){
			echo $_SESSION['auth_secretkey'];
		}else{
			session_destroy();
			echo 'expired';
		}
	}

	include("conn_close.php");

?>