<?php

$adminRequired = true;
require_once __DIR__ . '/../resources/permissions.php';

require_once __DIR__ . '/../resources/csrf.php';
csrf_verify();

if ($_SERVER["REQUEST_METHOD"] == "POST") {}
else {
  header("Location: /go/dashboard.php?status=500&detail=notPOST");
  exit;
}