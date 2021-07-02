<?php
if ($_SESSION['LIBELLE_ROLE'] == "") {
  redirect('login');
} 

if (isset($_SESSION['LOGIN_USER'])) {
	session_destroy();
	redirect('login');
}