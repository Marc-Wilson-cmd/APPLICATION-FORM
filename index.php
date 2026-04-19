<?php
require_once 'core/models.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    insertApplication($pdo, $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['testing_type'], $_POST['years_experience'], $_POST['preferred_tools']);
    header("Location: index.php");
    exit();
}

$applications = getAllApplications($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QA Tester Application Form</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2faf3; /* Bg */
            color: #060e07; /* Text */
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            width: 100%;
            max-width: 900px;
        }
        h2, h3 {
            color: #77957a; /* Primary */
            text-align: center;
        }
        form {
            background-color: #b4c4bf; /* Secondary */
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #93aba6; /* Accent */
            margin: 0 auto 30px auto;
            max-width: 500px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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
            color: #f2faf3; /* Bg used for button text */
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #93aba6; /* Accent */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #b4c4bf; /* Secondary */
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #93aba6; /* Accent */
        }
        th {
            background-color: #77957a; /* Primary */
            color: #f2faf3; /* Bg */
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.85em;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: rgba(147, 171, 166, 0.3); /* Accent with opacity */
        }
        a {
            color: #77957a; /* Primary */
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #060e07; /* Text */
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Apply for QA Tester (Manual/Automation)</h2>
    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" required>
        
        <label>Last Name:</label>
        <input type="text" name="last_name" required>
        
        <label>Email:</label>
        <input type="email" name="email" required>
        
        <label>Testing Type:</label>
        <select name="testing_type" required>
            <option value="Manual">Manual</option>
            <option value="Automation">Automation</option>
            <option value="Both">Both</option>
        </select>
        
        <label>Years of Experience:</label>
        <input type="number" name="years_experience" required>
        
        <label>Preferred Tools (e.g., Selenium, Postman):</label>
        <input type="text" name="preferred_tools" required>
        
        <button type="submit">Submit Application</button>
    </form>

    <h3>Application Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Type</th>
            <th>Experience</th>
            <th>Tools</th>
            <th>Date Applied</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($applications as $app): ?>
        <tr>
            <td><?= htmlspecialchars($app['id']) ?></td>
            <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
            <td><?= htmlspecialchars($app['email']) ?></td>
            <td><?= htmlspecialchars($app['testing_type']) ?></td>
            <td><?= htmlspecialchars($app['years_experience']) ?> years</td>
            <td><?= htmlspecialchars($app['preferred_tools']) ?></td>
            <td><?= htmlspecialchars($app['date_added']) ?></td>
            <td>
                <a href="edit.php?id=<?= $app['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $app['id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
