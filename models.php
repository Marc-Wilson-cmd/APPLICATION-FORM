<?php
require_once 'dbConfig.php';

// CREATE
function insertApplication($pdo, $first_name, $last_name, $email, $testing_type, $years_experience, $preferred_tools) {
    $sql = "INSERT INTO qa_applications (first_name, last_name, email, testing_type, years_experience, preferred_tools) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$first_name, $last_name, $email, $testing_type, $years_experience, $preferred_tools]);
}

// READ
function getAllApplications($pdo) {
    $sql = "SELECT * FROM qa_applications ORDER BY date_added DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getApplicationById($pdo, $id) {
    $sql = "SELECT * FROM qa_applications WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// UPDATE
function updateApplication($pdo, $id, $first_name, $last_name, $email, $testing_type, $years_experience, $preferred_tools) {
    $sql = "UPDATE qa_applications SET first_name = ?, last_name = ?, email = ?, testing_type = ?, years_experience = ?, preferred_tools = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$first_name, $last_name, $email, $testing_type, $years_experience, $preferred_tools, $id]);
}

// DELETE
function deleteApplication($pdo, $id) {
    $sql = "DELETE FROM qa_applications WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>
