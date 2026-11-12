<?php
include 'db.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($mysqli, $_GET['keyword']) : '';
$gender = isset($_GET['gender']) ? mysqli_real_escape_string($mysqli, $_GET['gender']) : '';
$date_created = isset($_GET['date_created']) ? mysqli_real_escape_string($mysqli, $_GET['date_created']) : '';

$sql = "SELECT u.user_ID, u.Firstname, u.Lastname, u.Middlename, u.Birthdate, u.Gender, u.Email, u.Date_Created,
               c.name AS course_name, c.description, c.course_code 
        FROM User u
        LEFT JOIN User_Course uc ON u.user_ID = uc.user_ID
        LEFT JOIN Course c ON uc.course_ID = c.Course_ID
        WHERE 1=1";

if (!empty($keyword)) {
    $sql .= " AND (u.Firstname LIKE '%$keyword%' OR u.Lastname LIKE '%$keyword%' OR u.Middlename LIKE '%$keyword%' OR c.description LIKE '%$keyword%' OR c.course_code LIKE '%$keyword%')";
}
if (!empty($gender)) {
    $sql .= " AND u.Gender = '$gender'";
}
if (!empty($date_created)) {
    $sql .= " AND DATE(u.Date_Created) = '$date_created'";
}

$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <style>
        body { font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 20px; color: #333; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 15px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; color: white; }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; padding: 5px 10px; font-size: 12px; }
        .btn-warning { background: #ffc107; padding: 5px 10px; font-size: 12px; color: #000; }
        .form-row { display: flex; gap: 10px; margin-bottom: 20px; background: #e9ecef; padding: 15px; border-radius: 6px; }
        input[type="text"], input[type="date"], select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #343a40; color: white; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-bar">
            <h2>User & Course Records</h2>
            <a href="add.php" class="btn btn-primary">Add New User</a>
        </div>

        <form method="GET" action="index.php" class="form-row">
            <input type="text" name="keyword" placeholder="Search keywords..." value="<?php echo htmlspecialchars($keyword); ?>">
            <select name="gender">
                <option value="">All Genders</option>
                <option value="Male" <?php if($gender == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($gender == 'Female') echo 'selected'; ?>>Female</option>
            </select>
            <input type="date" name="date_created" value="<?php echo htmlspecialchars($date_created); ?>">
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <?php if(mysqli_num_rows($result) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Birthdate</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row["Lastname"] . ", " . $row["Firstname"] . " " . $row["Middlename"]; ?></td>
                            <td><?php echo $row["Birthdate"]; ?></td>
                            <td><?php echo $row["Gender"]; ?></td>
                            <td><?php echo $row["Email"]; ?></td>
                            <td>
                                <?php echo $row["course_code"] ? $row["course_code"] . ' - ' . $row["course_name"] : 'None'; ?>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($row["Date_Created"])); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['user_ID']; ?>" class="btn btn-warning">Edit</a>
                                <a href="delete.php?id=<?php echo $row['user_ID']; ?>" class="btn btn-danger" onclick="return confirm('Delete this record?');">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p style="text-align:center;">No records found.</p>
        <?php } ?>
    </div>
</body>
</html>