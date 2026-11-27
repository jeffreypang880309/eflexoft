<?php
if(!empty($_POST["send"])) {
	$name = $_POST["userName"];
    $company = $_POST["userCompany"];
	$email = $_POST["userEmail"];
	$contact = $_POST["contact"];

	$toEmail = "contactus@eflexoft.com";
	$mailHeaders = "From: " . $name . "<". $email .">\r\n";
	if(mail($toEmail, $contact, $content, $mailHeaders)) {
	    $message = "Your contact information is received successfully.";
	    $type = "success";
	}
}
require_once "index.html";
?>