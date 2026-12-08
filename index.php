<?php

session_start();

// Import process file
require 'FileProcess.php';

// Process form data
$result = processForm();

// Get result
$mode = $result["mode"];
$data = $result["data"];
$records = $result["records"];
$message = $result["message"];

// Display interface
require 'borang.view.php';

?>