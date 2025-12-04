<?php
$conn = new mysqli("localhost", "root", "", "testdb");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['insert'])) {
    $name = trim($_POST['name']);
    $score = intval($_POST['score']);

    
    if (!empty($name) && preg_match("/^[a-zA-Z]\s+$/", $name) && $score >= 0 && $score <= 100) {
        $stmt = $conn->prepare("INSERT INTO students (name, score) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $score);

        if ($stmt->execute()) {
            $message = "<p class='success'>New student added successfully!</p>";
        } else {
            $message = "<p class='error'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>Invalid input. Name must contain only letters/spaces, and score must be between 0–100.</p>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 0;
        }

        
        .container {
            max-width: 400px;
            margin: 60px auto;
            text-align: center;
        }

        
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }

      
        form {
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: left;
        }

        
        form label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #555;
        }

        
        form input[type="text"],
        form input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border 0.3s;
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus {
            border-color: #007BFF;
            outline: none;
        }

        
        form input[type="submit"] {
            background: #007BFF;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        form input[type="submit"]:hover {
            background: #0056b3;
        }

        
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }

        
        p a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Student</h2>
        <?php if (!empty($message)) echo $message; ?>
        <form method="POST" action="">
            <label for="name">Student Name:</label>
            <input type="text" name="name" required>

            <label for="score">Score:</label>
            <input type="number" name="score" min="0" max="100" required>

            <input type="submit" name="insert" value="Add Student">
        </form>

        
        <p><a href="process.php">Go to Manage Students</a></p>
    </div>
</body>
</html>