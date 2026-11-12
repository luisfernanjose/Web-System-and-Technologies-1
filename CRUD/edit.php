<?php
include 'db.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($mysqli, $_GET['id']) : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id_e    = mysqli_real_escape_string($mysqli, $_POST['user_id']);
    $firstname_e  = mysqli_real_escape_string($mysqli, trim($_POST['firstname']));
    $lastname_e   = mysqli_real_escape_string($mysqli, trim($_POST['lastname']));
    $middlename_e = mysqli_real_escape_string($mysqli, trim($_POST['middlename']));
    $birthdate_e  = mysqli_real_escape_string($mysqli, trim($_POST['birthdate']));
    $gender_e     = mysqli_real_escape_string($mysqli, trim($_POST['gender']));
    $email_e      = mysqli_real_escape_string($mysqli, trim($_POST['email']));
    $course_id_e  = mysqli_real_escape_string($mysqli, trim($_POST['course_id']));

    $check = mysqli_query($mysqli, "SELECT user_ID FROM User WHERE Email = '$email_e' AND user_ID != '$user_id_e'");
    if (mysqli_num_rows($check) > 0) {
        die("Error: Email already used by another user.");
    }

    $update_sql = "UPDATE User SET Firstname='$firstname_e', Lastname='$lastname_e', Middlename='$middlename_e', 
                   Birthdate='$birthdate_e', Gender='$gender_e', Email='$email_e' WHERE user_ID='$user_id_e'";
    
    if (mysqli_query($mysqli, $update_sql)) {
        mysqli_query($mysqli, "DELETE FROM User_Course WHERE user_ID='$user_id_e'");
        if (!empty($course_id_e)) {
            mysqli_query($mysqli, "INSERT INTO User_Course (user_ID, course_ID) VALUES ('$user_id_e', '$course_id_e')");
        }
        header("Location: index.php");
        exit();
    }
}

$user_sql = "SELECT u.*, uc.course_ID FROM User u LEFT JOIN User_Course uc ON u.user_ID = uc.user_ID WHERE u.user_ID = '$id'";
$user_result = mysqli_query($mysqli, $user_sql);
$user = mysqli_fetch_assoc($user_result);

$courses_result = mysqli_query($mysqli, "SELECT * FROM Course");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .form-container { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="date"], select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background: #ffc107; color: #000; font-weight: bold; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit User</h2>
        <form action="edit.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user['user_ID']; ?>">
            
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($user['Firstname']); ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lastname" value="<?php echo htmlspecialchars($user['Lastname']); ?>" required>
            </div>
            <div class="form-group">
                <label>Middle Name:</label>
                <input type="text" name="middlename" value="<?php echo htmlspecialchars($user['Middlename']); ?>">
            </div>
            <div class="form-group">
                <label>Birthdate:</label>
                <input type="date" name="birthdate" value="<?php echo htmlspecialchars($user['Birthdate']); ?>" required>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <select name="gender" required>
                    <option value="Male" <?php if($user['Gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($user['Gender']=='Female') echo 'selected'; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Assign Course:</label>
                <select name="course_id">
                    <option value="">-- None --</option>
                    <?php while($c = mysqli_fetch_assoc($courses_result)) { ?>
                        <option value="<?php echo $c['Course_ID']; ?>" <?php if($user['course_ID'] == $c['Course_ID']) echo 'selected'; ?>>
                            <?php echo $c['course_code']; ?> - <?php echo $c['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <input type="submit" value="Update User" class="btn">
        </form>
    </div>
</body>
</html>