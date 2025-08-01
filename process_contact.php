<?php




session_start();

$fields = ['full_name', 'email', 'phone', 'message'];
$valid = true;

foreach ($fields as $field) {
  if (empty($_POST[$field])) {
    $valid = false;
    break;
  }
}

if (!$valid) {
  $_SESSION['contact_error'] = 'All fields are required';
} else {
  $_SESSION['contact_success'] = 'Your message has been sent successfully';
}

// დაბრუნება იმავე გვერდზე
header('Location: contact.php');
exit;
