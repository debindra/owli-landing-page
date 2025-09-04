<?php
session_start();
/*ini_set('display_errors', 1);
error_reporting(E_ALL);*/
date_default_timezone_set('America/New_York');

include_once($_SERVER['DOCUMENT_ROOT']."/includes/definitions.php");
include_once($_SERVER['DOCUMENT_ROOT']."/includes/functions.php");

$query_string = $_SERVER['QUERY_STRING'];

?>