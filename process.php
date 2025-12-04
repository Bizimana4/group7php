<?php
$conn = new mysqli("localhost", "root", "", "testdb");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['ids']) && is_array($_POST['ids']) && isset($_POST['update'])) {
    foreach ($_POST['ids'] as $id) {
        $id = intval($id);
        if (isset($_POST['scores'][$id])) {
            $score = intval($_POST['scores'][$id]);
            if ($score >= 0 && $score <= 100) {
                $stmt = $conn->prepare("UPDATE students SET score = ? WHERE id = ?");
                $stmt->bind_param("ii", $score, $id);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
    $message = "<p class='info'>Selected records updated successfully!</p>";
}


if (isset($_POST['ids']) && is_array($_POST['ids']) && isset($_POST['delete'])) {
    $ids = array_map('intval', $_POST['ids']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));

    $stmt = $conn->prepare("DELETE FROM students WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $stmt->close();

    $message = "<p class='error'>Selected records deleted successfully!</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 26px;
        }

        form {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #007BFF;
            color: #fff;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #eef;
        }

        input[type="text"] {
            width: 60px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
        }

        input[type="submit"] {
            background: #007BFF;
            color: #fff;
            padding: 10px 15px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .info {
            color: #007BFF;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Students</h2>
        <?php if (!empty($message)) echo $message; ?>
        <form method="POST" action="">
            <table>
                <tr>
                    <th>Select</th>
                    <th>Name</th>
                    <th>Score</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM students ORDER BY id ASC");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td><input type='checkbox' name='ids[]' value='{$row['id']}'></td>
                            <td>{$row['name']}</td>
                            <td><input type='text' name='scores[{$row['id']}]' value='{$row['score']}'></td>
                          </tr>";
                }
                ?>
            </table>
            <input type="submit" name="update" value="Update Selected">
            <input type="submit" name="delete" value="Delete Selected">
        </form>
        <p><a href="form.php">Go to Add New Student</a></p>
    </div>
</body>
</html>

<?php $conn->close(); ?>