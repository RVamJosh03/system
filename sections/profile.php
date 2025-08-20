<?php
require_once '../config/databaseConnector.php';
require_once '../user_section/ProfileSection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userId = $_SESSION['user_id'] ?? null;
$profileSection = new ProfileSection($conn, $userId);
echo $profileSection->render();
