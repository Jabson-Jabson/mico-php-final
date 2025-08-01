<?php
session_start();
include 'data.php';
include 'components.php';

$error = $_SESSION['appointment_error'] ?? '';
$success = $_SESSION['appointment_success'] ?? '';
unset($_SESSION['appointment_error'], $_SESSION['appointment_success']);

renderAppointmentForm($doctors, $departments, $error, $success);
