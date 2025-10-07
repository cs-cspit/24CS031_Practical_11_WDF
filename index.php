<?php
    $conn = new mysqli("localhost", "root", "");
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }

    $conn->query("CREATE DATABASE IF NOT EXISTS student_db");
    $conn->select_db("student_db");

    $conn->query("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        course VARCHAR(100) NOT NULL
    )");

    $msg = "";
    $msgClass = "";

    if (isset($_POST['add'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $age = intval($_POST['age']);
        $course = $conn->real_escape_string($_POST['course']);
        if ($conn->query("INSERT INTO students (name, age, course) VALUES ('$name', $age, '$course')")) {
            $msg = "✅ Student Added Successfully!";
            $msgClass = "success";
        } else {
            $msg = "❌ Error adding student!";
            $msgClass = "error";
        }
    }

    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        if ($conn->query("DELETE FROM students WHERE id=$id")) {
            $msg = "🗑️ Student Deleted Successfully!";
            $msgClass = "delete";
        } else {
            $msg = "❌ Error deleting student!";
            $msgClass = "error";
        }
    }

    $search = "";
    if (!empty($_GET['search'])) {
        $search = $conn->real_escape_string($_GET['search']);
        $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
    } else {
        $sql = "SELECT * FROM students";
    }
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Data Portal</title>
    <style>
        body {
            background: linear-gradient(135deg, #a2d2ff, #cdb4db);
            font-family: "Poppins", cursive;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #ffffff;
            color: #333;
            width: 420px;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            border: 3px solid #457b9d;
        }
        h2 {
            text-align: center;
            color: #1d3557;
            margin-bottom: 10px;
        }
        input, button {
            width: 95%;
            padding: 10px;
            margin: 7px 0;
            border-radius: 8px;
            border: 2px solid #a8dadc;
            font-size: 16px;
            font-family: "Poppins", cursive;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus {
            border-color: #457b9d;
        }
        ::placeholder {
            color: #999;
        }
        button {
            width: 99.5%;
            background: #457b9d;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        button:hover {
            background: #1d3557;
            box-shadow: 0 0 8px #1d3557;
        }
        .msg {
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 0;
            text-align: center;
        }
        .success {
            background: #e9fbe9;
            color: #2e7d32;
            border: 2px solid #a5d6a7;
        }
        .error {
            background: #fdecea;
            color: #c62828;
            border: 2px solid #ef9a9a;
        }
        .delete {
            background: #fff4e6;
            color: #ef6c00;
            border: 2px solid #ffb74d;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #f8f9fa;
            color: #333;
            margin: 7px 0;
            padding: 8px 5px;
            border-radius: 7px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #ddd;
        }
        .delete-btn {
            background: #e63946;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 5px 13px;
            margin-left: 15px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }
        .delete-btn:hover {
            background: #b71c1c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Data Portal</h2>
        <?php if($msg) echo "<div class='msg $msgClass'>$msg</div>"; ?>

        <form method="post">
            <input type="text" name="name" placeholder="Enter Student Name" required>
            <input type="number" name="age" placeholder="Enter Age" required min="1">
            <input type="text" name="course" placeholder="Enter Course Name" required>
            <button type="submit" name="add">Add Student</button>
        </form>

        <form method="get">
            <input type="text" name="search" placeholder="Search by Name" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>

        <ul>
            <?php
                if ($result && $result->num_rows > 0) {
                    echo "<li><b>Total Students: " . $result->num_rows . "</b></li>";
                    while($row = $result->fetch_assoc()) {
                        echo "<li><span><b>".
                            htmlspecialchars($row['name'])."</b> | Age: ".
                            htmlspecialchars($row['age'])." | Course: ".
                            htmlspecialchars($row['course'])."</span>
                            <a href='?delete=".$row['id']."' class='delete-btn' onclick='return confirm(\"Delete student?\")'>Delete</a></li>";
                    }
                } else {
                    echo "<li>No students found</li>";
                }
            ?>
        </ul>
    </div>
</body>
</html>
