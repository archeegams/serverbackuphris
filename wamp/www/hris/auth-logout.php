<?php

	session_start();
	session_unset();

	if (isset($_SESSION)){ 

		$_SESSION = array();
		session_destroy();
		header("Location: index.php");

	}

?>