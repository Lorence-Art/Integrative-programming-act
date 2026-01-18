<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$home_urlLdbt = "http://localhost/is301-bsis2x-ldbt/module5-files/api-ldbt/";
$pageLdbt = isset($_GET['page']) ? $_GET['page'] : 1;
$records_per_pageLdbt = 5;
$from_record_numLdbt = ($records_per_pageLdbt * $pageLdbt) - $records_per_pageLdbt;
?>