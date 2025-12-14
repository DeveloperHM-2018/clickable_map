<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require 'vendor/autoload.php'; // Load PhpSpreadsheet library
use PhpOffice\PhpSpreadsheet\IOFactory;

$servername = "localhost";
$username = "root";
$password = "";
$database = "state_data";

// Create database connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Load the Excel file
$inputFileName = "doc/details.xlsx";
$spreadsheet = IOFactory::load($inputFileName);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->toArray();

// Loop through each row and insert into the database
foreach ($rows as $index => $row) {
    if ($index == 0) continue; // Skip header row

    $timestamp = $row[0];
    $full_name = $row[1];
    $email = $row[2];
    $contact_no = $row[3];
    $age = $row[4];
    $gender = $row[5];
    $whatsapp_no = $row[6];
    $address = $row[7];
    $city = $row[8];
    $district = $row[9];
    $vidhan_sabha = $row[10];
    $instagram = $row[11];
    $facebook = $row[12];

    $stmt = $conn->prepare("INSERT INTO `users` (`timestamp`, `full_name`, `email`, `contact_no`, `age`, `gender`, `whatsapp_no`, `permanent_address`, `city_village`, `district`, `vidhan_sabha_name`, `instagram_id`, `facebook_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        die("Error in preparing statement: " . $conn->error);
    }

    $stmt->bind_param("sssssssssssss", $timestamp, $full_name, $email, $contact_no, $age, $gender, $whatsapp_no, $address, $city, $district, $vidhan_sabha, $instagram, $facebook);



    if ($stmt->execute()) {
        echo "Record inserted successfully<br>";
    } else {
        echo "Error: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();

echo "Data imported successfully.";
