<?php
require_once "config/funcoes.php";

$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;
