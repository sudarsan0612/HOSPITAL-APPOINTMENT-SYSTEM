<?php
include 'db.php';

if (isset($_POST['doctor']) && isset($_POST['specialization']) && isset($_POST['patient']) && isset($_POST['date']) && isset($_POST['time'])) {
  $doctor = $_POST['doctor'];
  $specialization = $_POST['specialization'];
  $patient = $_POST['patient'];
  $date = $_POST['date'];
  $time = $_POST['time'];

  $sql = "INSERT INTO appointments (doctor, specialization, patient, date, time)
          VALUES ('$doctor', '$specialization', '$patient', '$date', '$time')";

  if ($conn->query($sql)) {
    echo "success";
  } else {
    echo "error";
  }
}
?>
