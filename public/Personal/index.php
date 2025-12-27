<?php
require_once __DIR__ . "/../include_parts/header.php";

if (!empty($_SESSION) && $_SESSION["IS_AUTHORIZED"])
{
	require_once __DIR__ . "/cabinet.php";
	die();

}
require_once __DIR__ . "/auth/login.php";


require_once __DIR__ . "/../include_parts/footer.php";


