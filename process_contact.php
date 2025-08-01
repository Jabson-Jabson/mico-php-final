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
  $_SESSION['contact_error'] = 'ყველა ველის შევსება სავალდებულოა';
} else {
  $_SESSION['contact_success'] = 'თქვენი წერილი წარმატებით გაიგზავნა';
}

// დაბრუნება იმავე გვერდზე
header('Location: contact.php');
exit;
