<?php
// admin_stats.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Kết nối database
$host = 'localhost';
$dbname = 'vietnam_history';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit();
}

// Hàm lấy số lượng bản ghi từ bảng
function getCount($pdo, $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
    } catch(Exception $e) {
        return 0;
    }
}

// Hàm lấy người dùng mới nhất
function getRecentUsers($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("SELECT username, email, full_name, created_at FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Hàm lấy tài liệu mới nhất
function getRecentDocuments($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("SELECT title, category, created_at FROM documents ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Hàm lấy danh sách tỉnh thành có dữ liệu
function getProvincesWithData($pdo) {
    try {
        $query = "SELECT 
                    p.name,
                    COUNT(ps.id) as sections
                  FROM provinces p
                  LEFT JOIN province_sections ps ON p.id = ps.province_id
                  GROUP BY p.id
                  ORDER BY sections DESC
                  LIMIT 5";
        $stmt = $pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Hàm lấy thống kê theo thời gian
function getTimeStats($pdo, $table, $timeColumn = 'created_at', $days = 30) {
    try {
        $query = "SELECT 
                    DATE($timeColumn) as date,
                    COUNT(*) as count
                  FROM $table
                  WHERE $timeColumn >= DATE_SUB(NOW(), INTERVAL ? DAY)
                  GROUP BY DATE($timeColumn)
                  ORDER BY date ASC";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(1, $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Hàm lấy thống kê phân loại tài liệu
function getDocumentStats($pdo) {
    try {
        $query = "SELECT 
                    category,
                    COUNT(*) as count
                  FROM documents
                  GROUP BY category
                  ORDER BY count DESC";
        
        $stmt = $pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Hàm lấy thống kê loại người dùng
function getUserRoleStats($pdo) {
    try {
        $query = "SELECT 
                    role,
                    COUNT(*) as count
                  FROM users
                  GROUP BY role
                  ORDER BY count DESC";
        
        $stmt = $pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        return [];
    }
}

// Xử lý yêu cầu
$action = $_GET['action'] ?? 'dashboard';

try {
    switch($action) {
        case 'dashboard':
            $stats = [
                'users' => getCount($pdo, 'users'),
                'provinces' => getCount($pdo, 'provinces'),
                'historical_sites' => getCount($pdo, 'historical_sites'),
                'historical_periods' => getCount($pdo, 'historical_periods'),
                'documents' => getCount($pdo, 'documents'),
                'province_sections' => getCount($pdo, 'province_sections'),
                'exams' => getCount($pdo, 'exams'),
                'recent_users' => getRecentUsers($pdo, 5),
                'recent_documents' => getRecentDocuments($pdo, 5),
                'provinces_list' => getProvincesWithData($pdo),
                'document_stats' => getDocumentStats($pdo),
                'user_role_stats' => getUserRoleStats($pdo)
            ];
            break;
        
        case 'users_timeline':
            $stats = getTimeStats($pdo, 'users', 'created_at', 90);
            break;
        
        case 'documents_timeline':
            $stats = getTimeStats($pdo, 'documents', 'created_at', 90);
            break;
        
        default:
            $stats = ['error' => 'Invalid action'];
            break;
    }
    
    echo json_encode($stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>