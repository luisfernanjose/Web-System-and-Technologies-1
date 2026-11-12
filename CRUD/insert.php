<?php
include 'db.php';

$firstname  = trim($_POST['firstname'] ?? '');
$lastname   = trim($_POST['lastname'] ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$birthdate  = trim($_POST['birthdate'] ?? '');
$gender     = trim($_POST['gender'] ?? '');
$email      = trim($_POST['email'] ?? '');
$course_id  = trim($_POST['course_id'] ?? '');

$firstname_e  = mysqli_real_escape_string($mysqli, $firstname);
$lastname_e   = mysqli_real_escape_string($mysqli, $lastname);
$middlename_e = mysqli_real_escape_string($mysqli, $middlename);
$birthdate_e  = mysqli_real_escape_string($mysqli, $birthdate);
$gender_e     = mysqli_real_escape_string($mysqli, $gender);
$email_e      = mysqli_real_escape_string($mysqli, $email);
$course_id_e  = mysqli_real_escape_string($mysqli, $course_id);
$date_created = date('Y-m-d H:i:s'); 

$check_sql = "SELECT user_ID FROM User WHERE Email = '$email_e'";
$check_result = mysqli_query($mysqli, $check_sql);

if(mysqli_num_rows($check_result) > 0) {
    die("Error: This email already exists. Please go back and use a different email.");
}

$sql = "INSERT INTO User (user_ID, Firstname, Lastname, Middlename, Birthdate, Gender, Email, Date_Created) 
        VALUES (NULL, '$firstname_e', '$lastname_e', '$middlename_e', '$birthdate_e', '$gender_e', '$email_e', '$date_created')";

if (mysqli_query($mysqli, $sql)) {
    $new_user_id = mysqli_insert_id($mysqli);

    if (!empty($course_id_e)) {
        $sql_course = "INSERT INTO User_Course (user_ID, course_ID) VALUES ('$new_user_id', '$course_id_e')";
        mysqli_query($mysqli, $sql_course);
    }

    header("Location: index.php");
    exit();
} else {
    echo "Error inserting record: " . mysqli_error($mysqli);
}
?>