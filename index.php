<?php

$servername = "localhost";
$username = "root";       
$password = "";           
$dbname = "university_db"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $group_name = $_POST['group_name'];
    $hobby = $_POST['hobby'];
    
    
    if (isset($_POST['langs'])) {
        $langs = implode(", ", $_POST['langs']);
    } else {
        $langs = "Не вказано";
    }

    
    $sql = "INSERT INTO students (first_name, last_name, group_name, hobby, programming_languages)
            VALUES ('$first_name', '$last_name', '$group_name', '$hobby', '$langs')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); 
        exit();
    } else {
        echo "Помилка: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота: БД</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { display: flex; gap: 50px; }
        form { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h1>Система обліку студентів</h1>

<div class="container">
    
    <div style="width: 30%;">
        <h3>Додати нового студента</h3>
        <form method="post" action="">
            <label>Ім'я:</label><br>
            <input type="text" name="first_name" required style="width: 100%"><br><br>

            <label>Прізвище:</label><br>
            <input type="text" name="last_name" required style="width: 100%"><br><br>

            <label>Група:</label><br>
            <input type="text" name="group_name" required style="width: 100%"><br><br>

            <label>Хобі:</label><br>
            <textarea name="hobby" style="width: 100%"></textarea><br><br>

            <label>Мови програмування:</label><br>
            <input type="checkbox" name="langs[]" value="PHP"> PHP<br>
            <input type="checkbox" name="langs[]" value="Python"> Python<br>
            <input type="checkbox" name="langs[]" value="C++"> C++<br>
            <input type="checkbox" name="langs[]" value="Java"> Java<br>
            <input type="checkbox" name="langs[]" value="JS"> JavaScript<br><br>

            <input type="submit" value="Додати студента" style="background: #4CAF50; color: white; border: 0; padding: 10px 20px; cursor: pointer;">
        </form>
    </div>

    <div style="width: 65%;">
        <h3>Список студентів</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Ім'я</th>
                <th>Прізвище</th>
                <th>Група</th>
                <th>Хобі</th>
                <th>Мови</th>
            </tr>
            
            <?php
            $sql_select = "SELECT * FROM students ORDER BY id DESC";
            $result = $conn->query($sql_select);

            if ($result->num_rows > 0) {
                // Виводимо кожен рядок даних
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["first_name"] . "</td>
                            <td>" . $row["last_name"] . "</td>
                            <td>" . $row["group_name"] . "</td>
                            <td>" . $row["hobby"] . "</td>
                            <td>" . $row["programming_languages"] . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center'>Поки що студентів немає</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</div>

</body>
</html>