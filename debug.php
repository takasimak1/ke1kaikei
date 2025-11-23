<?php

use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';

include 'fm_setting.php';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true), $fmExternalSource);

// Get useful information about specific layout, including fields on the layout, portals,...
$result = $fm->getLayoutMetadata();
if(!$fm->isError($result)){
    echo "Request succeeded: ";
} else {
    echo "Request Failed: ";
}

$response = $fm->getResponse($result);
echo "<pre>";
print_r($response);
echo "</pre>";
exit();
