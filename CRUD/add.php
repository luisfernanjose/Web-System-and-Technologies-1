<?php
include 'db.php';

$courses_sql = "SELECT * FROM Course";
$courses_result = mysqli_query($mysqli, $courses_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .form-container { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="date"], select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New User</h2>
        <form action="insert.php" method="POST">
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="firstname" required>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lastname" required>
            </div>
            <div class="form-group">
                <label>Middle Name:</label>
                <input type="text" name="middlename">
            </div>
            <div class="form-group">
                <label>Birthdate:</label>
                <input type="date" name="birthdate" required>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <select name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Assign Course:</label>
                <select name="course_id">
                    <option value="">-- None --</option>
                    <?php while($c = mysqli_fetch_assoc($courses_result)) { ?>
                        <option value="<?php echo $c['Course_ID']; ?>"><?php echo $c['course_code']; ?> - <?php echo $c['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <input type="submit" value="Save User" class="btn">
        </form>
    </div>
</body>
</html>