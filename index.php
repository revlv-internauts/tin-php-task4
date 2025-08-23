<?php
require_once 'student_db.php';

$pdo->exec("
    CREATE TABLE IF NOT EXISTS students (
        id SERIAL PRIMARY KEY,
        first_name VARCHAR(255) NOT NULL,
        middle_name VARCHAR(255),
        last_name VARCHAR(255) NOT NULL,
        age INTEGER NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
");


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $pdo->prepare("
        INSERT INTO students (first_name, middle_name, last_name, age, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $_POST['first_name'],
        $_POST['middle_name'],
        $_POST['last_name'],
        (int)$_POST['age']
    ]);
    header("Location: index.php");
    exit;
}


$students = [];
try {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    <style>
        body { 
            font-family: Montserrat, sans-serif; 
            padding: 20px; 
        }
        .formcont { 
            display: flex;
            flex-direction: column;
            border: 1px solid skyblue; 
            padding: 30px; 
            margin: auto; 
            width: 95%; 
        }
        h1{
            font-size: 30px;
            line-height: 2;
            color: skyblue;
            text-align: center;
        }
        h2{
            font-size: 25px;
            color: #9fb9f8;
            text-align: center;
        }
        .inputform{
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input { 
            margin: 5px; 
            padding: 8px; 
            width: 200px; 
            border:2px solid lightblue;
            border-radius: 5px;
        }
        .submit, .delete-btn {
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .submit { 
            margin: 10px;
            background-color: #47a993;
            color: white; 
        }
        .delete-btn { 
            background-color: red; 
        }
        .student-row{ 
            display: inline-flex; 
            flex-direction: row;
            align-items: center;
            flex-wrap: wrap; 
            margin-top: 10px; 
            border-top: 1px solid lightblue; 
            padding-top: 10px; 
        }
        .updated{
            padding: 8px; 
            width: 290px; 
            border:2px solid #9fb9f8;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="formcont">
        <h1>Add Student:</h1>
        <form class="inputform" method="post" action="index.php">
            <input type="hidden" name="action" value="add">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="number" name="age" placeholder="Age" required>
            <button class="submit" type="submit">Add Student</button>
        </form>

        <h2>All Students:</h2>
        <?php foreach ($students as $student): ?>
            <div class="student-row">
                
                <form method="post" action="update.php">
                    <input class="updated" type="hidden" name="id" value="<?= $student['id'] ?>">
                    <input class="updated" type="text" name="first_name" value="<?= ($student['first_name']) ?>" required>
                    <input class="updated" type="text" name="middle_name" value="<?= ($student['middle_name']) ?>" required>
                    <input class="updated" type="text" name="last_name" value="<?= ($student['last_name']) ?>" required>
                    <input class="updated" type="number" name="age" value="<?= $student['age'] ?>" required>
                </form>

                <form method="post" action="delete.php" onsubmit="return confirm('Are You Sure to Delete This?');">
                    <input type="hidden" name="id" value="<?= $student['id'] ?>">
                    <button class="delete-btn" type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
