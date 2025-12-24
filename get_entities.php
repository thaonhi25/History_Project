<?php
header('Content-Type: application/json; charset=utf-8');
require_once('../includes/db.php');

// Lấy tham số lọc nếu có (theo tỉnh hoặc theo loại)
$province_id = isset($_GET['province_id']) ? (int)$_GET['province_id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT hs.*, p.name as province_name 
        FROM historical_sites hs 
        LEFT JOIN provinces p ON hs.province_id = p.id 
        WHERE 1=1";

if ($province_id > 0) $sql .= " AND hs.province_id = $province_id";
if ($type != '') $sql .= " AND hs.type = '$type'";

$result = $conn->query($sql);
$data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
?>