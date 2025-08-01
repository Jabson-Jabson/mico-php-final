<?php



session_start();

$required_fields = ['patient_name', 'doctor_name', 'department_name', 'phone', 'symptoms', 'date'];
$valid = true;

foreach ($required_fields as $field) {
  if (empty($_POST[$field])) {
    $valid = false;
    break;
  }
}

if (!$valid) {
  $_SESSION['appointment_error'] = 'ყველა ველის შევსება სავალდებულოა';
} else {
  $_SESSION['appointment_success'] = 'თქვენი ჯავშანი წარმატებით განხორციელდა';
}

// დაბრუნება form-ის გვერდზე
header('Location: appointment.php');
exit;
