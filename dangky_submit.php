<?php
// FILE: api/dangky_submit.php
require_once "../includes/db.php";

header('Content-Type: application/json');
$response = ["status" => "error", "message" => "Lỗi không xác định."];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu JSON từ request body (vì dùng Fetch API)
    $data = json_decode(file_get_contents("php://input"), true);
    
    $username  = $data["username"] ?? null;
    $email     = $data["email"] ?? null;
    $full_name = $data["full_name"] ?? null;
    $password  = $data["password"] ?? null;

    if (empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $response["message"] = "Vui lòng điền đầy đủ thông tin.";
    } else {
        // Mã hóa mật khẩu
        $hashed_password  = password_hash($password, PASSWORD_DEFAULT);

        // 1. Kiểm tra trùng username
        $checkUser = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkUser->bind_param("s", $username);
        $checkUser->execute();
        $resultUser = $checkUser->get_result();

        if ($resultUser->num_rows > 0) {
            $response["message"] = "Tên đăng nhập đã tồn tại!";
        } else {
            // 2. Kiểm tra trùng email
            $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $checkEmail->bind_param("s", $email);
            $checkEmail->execute();
            $resultEmail = $checkEmail->get_result();

            if ($resultEmail->num_rows > 0) {
                $response["message"] = "Email đã được đăng ký!";
            } else {
                // 3. Thêm vào database
                // Mặc định role là user
                $role = 'user';
                $stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $username, $hashed_password, $email, $full_name, $role);

                if ($stmt->execute()) {
                    $response["status"] = "success";
                    $response["message"] = "Đăng ký thành công! Vui lòng đăng nhập.";
                } else {
                    $response["message"] = "Lỗi khi đăng ký: " . $stmt->error;
                }
            }
        }
    }
}

echo json_encode($response);
?>