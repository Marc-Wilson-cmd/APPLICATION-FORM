<?php
require_once 'core/models.php';

$id = $_GET['id'];
$app = getApplicationById($pdo, $id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    updateApplication($pdo, $id, $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['testing_type'], $_POST['years_experience'], $_POST['preferred_tools']);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Application</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2faf3; /* Bg */
            color: #060e07; /* Text */
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2 {
            color: #77957a; /* Primary */
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            background-color: #b4c4bf; /* Secondary */
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #93aba6; /* Accent */
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #060e07; /* Text */
            font-size: 0.9em;
        }
        input, select {
            width: 100%;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f2faf3; /* Bg */
            color: #060e07; /* Text */
            border: 1px solid #93aba6; /* Accent */
            border-radius: 4px;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #77957a; /* Primary */
            box-shadow: 0 0 5px rgba(119, 149, 122, 0.4);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #77957a; /* Primary */
            color: #f2faf3; /* Bg used for text */
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-bottom: 10px;
        }
        button:hover {
            background-color: #93aba6; /* Accent */
        }
        .cancel-btn {
            display: block;
            text-align: center;
            width: 100%;
            padding: 10px;
            background-color: transparent;
            color: #77957a; /* Primary */
            border: 1px solid #77957a; /* Primary */
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        .cancel-btn:hover {
            background-color: rgba(119, 149, 122, 0.1);
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h2>Edit QA Application</h2>
    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($app['first_name']) ?>" required>
        
        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($app['last_name']) ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($app['email']) ?>" required>
        
        <label>Testing Type:</label>
        <select name="testing_type" required>
            <option value="Manual" <?= $app['testing_type'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
            <option value="Automation" <?= $app['testing_type'] == 'Automation' ? 'selected' : '' ?>>Automation</option>
            <option value="Both" <?= $app['testing_type'] == 'Both' ? 'selected' : '' ?>>Both</option>
        </select>
        
        <label>Years of Experience:</label>
        <input type="number" name="years_experience" value="<?= htmlspecialchars($app['years_experience']) ?>" required>
        
        <label>Preferred Tools:</label>
        <input type="text" name="preferred_tools" value="<?= htmlspecialchars($app['preferred_tools']) ?>" required>
        
        <button type="submit">Update Record</button>
        <a href="index.php" class="cancel-btn">Cancel</a>
    </form>

</body>
</html>
