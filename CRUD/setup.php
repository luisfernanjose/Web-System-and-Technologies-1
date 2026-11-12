<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup</title>
    <style>
        body { 
            font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f7f6; 
            color: #333;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .setup-box { 
            background: white; 
            padding: 30px 40px; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .log-window {
            background: #e9ecef;
            padding: 15px;
            border-radius: 6px;
            text-align: left;
            font-size: 14px;
            line-height: 1.6;
            margin: 20px 0;
            border: 1px solid #dee2e6;
        }
        .success { color: #198754; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .btn { 
            display: inline-block; 
            padding: 12px 20px; 
            background: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            font-weight: bold;
            width: 100%;
            box-sizing: border-box;
            transition: background 0.2s;
        }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="setup-box">
    <h2>Database Setup</h2>
    <p style="color: #666; font-size: 14px; margin-top: -10px;">Initializing database and tables...</p>
    
    <div class="log-window">
        <?php
        $DB_HOST = 'localhost';
        $DB_USER = 'root';
        $DB_PASS = ''; 

        $mysqli = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);
        if (!$mysqli) {
            die('<span class="error">✖ Database connection failed: ' . mysqli_connect_error() . '</span>');
        }

        $DB_NAME = 'school_system';
        $sql_db = "CREATE DATABASE IF NOT EXISTS $DB_NAME";
        if (mysqli_query($mysqli, $sql_db)) {
            echo "<span class='success'>✔ Database ready.</span><br>";
        } else {
            die("<span class='error'>✖ Error creating database: " . mysqli_error($mysqli) . "</span><br>");
        }

        mysqli_select_db($mysqli, $DB_NAME);

        $sql_user = "CREATE TABLE IF NOT EXISTS User (
            user_ID INT AUTO_INCREMENT PRIMARY KEY,
            Firstname VARCHAR(50) NOT NULL,
            Lastname VARCHAR(50) NOT NULL,
            Middlename VARCHAR(50),
            Birthdate DATE,
            Gender ENUM('Male', 'Female', 'Other'),
            Email VARCHAR(100) UNIQUE NOT NULL,
            Date_Created DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        if (mysqli_query($mysqli, $sql_user)) {
            echo "<span class='success'>✔ User table created.</span><br>";
        } else {
            echo "<span class='error'>✖ User table error.</span><br>";
        }

        $sql_course = "CREATE TABLE IF NOT EXISTS Course (
            Course_ID INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            course_code VARCHAR(50),
            status ENUM('on', 'off') DEFAULT 'on',
            date_created DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        if (mysqli_query($mysqli, $sql_course)) {
            echo "<span class='success'>✔ Course table created.</span><br>";
        } else {
            echo "<span class='error'>✖ Course table error.</span><br>";
        }

        $sql_user_course = "CREATE TABLE IF NOT EXISTS User_Course (
            user_ID INT,
            course_ID INT,
            PRIMARY KEY (user_ID, course_ID),
            FOREIGN KEY (user_ID) REFERENCES User(user_ID) ON DELETE CASCADE,
            FOREIGN KEY (course_ID) REFERENCES Course(Course_ID) ON DELETE CASCADE
        )";
        if (mysqli_query($mysqli, $sql_user_course)) {
            echo "<span class='success'>✔ Linked table created.</span><br>";
        } else {
            echo "<span class='error'>✖ Linked table error.</span><br>";
        }

        $check_courses = mysqli_query($mysqli, "SELECT COUNT(*) AS count FROM Course");
        $row = mysqli_fetch_assoc($check_courses);
        if ($row['count'] == 0) {
            $insert_courses = "INSERT INTO Course (name, description, course_code, status) VALUES 
                ('Web Systems and Technologies', 'Introduction to web development', 'IT101', 'on'),
                ('Mobile Applications Development', 'Flutter and Dart development', 'IT102', 'on'),
                ('Information Management', 'Introduction to data management and system', 'IT103', 'on')";
            mysqli_query($mysqli, $insert_courses);
            echo "<span class='success'>✔ Courses inserted.</span><br>";
        }
        ?>
    </div>

    <a href="index.php" class="btn">Go to User Directory</a>
</div>

</body>
</html>