<?php
	session_start();
	if(!isset($_SESSION['usuario'])){	
		header("Location: login.php?redirigido=true");
	}else{	
		session_destroy();
		setcookie(session_name(), 123, time() - 1000);
		header("Location: login.php");
	}