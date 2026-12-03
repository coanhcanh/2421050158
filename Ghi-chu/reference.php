<?php
/*
 * PHP minh họa xử lý form và MySQLi theo phong cách an toàn hơn.
 * Hãy cấu hình database/table phù hợp với dự án thực tế.
 */

// Bắt đầu session trước khi xuất bất kỳ HTML nào nếu cần dùng session.
// session_start();

// Kết nối MySQL cục bộ Laragon. Đổi database name theo môi trường của bạn.
$conn = new mysqli('localhost', 'root', '', 'netflix');

// Kiểm tra lỗi kết nối; không nên in chi tiết lỗi DB ra production.
if ($conn->connect_error) {
    die('Không thể kết nối cơ sở dữ liệu.');
}

// Chọn charset hỗ trợ đầy đủ tiếng Việt.
$conn->set_charset('utf8mb4');

/**
 * Escape dữ liệu trước khi đưa vào HTML.
 * Prepared statement bảo vệ SQL, còn htmlspecialchars bảo vệ output HTML.
 */
function escapeHtml(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Xử lý khi form gửi bằng POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu; không mặc định tin tưởng input do client gửi lên.
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validate cơ bản phía server.
    if ($fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        $message = 'Dữ liệu không hợp lệ.';
    } else {
        /*
         * Ví dụ minh họa prepared statement.
         * Thay bảng/cột theo schema thật; đoạn này giả định bảng nguoi_dung
         * có các cột ho_ten và email.
         */
        $stmt = $conn->prepare(
            'INSERT INTO nguoi_dung (ho_ten, email) VALUES (?, ?)'
        );

        if ($stmt) {
            // s,s biểu thị hai tham số chuỗi; không nối trực tiếp vào SQL.
            $stmt->bind_param('ss', $fullname, $email);

            if ($stmt->execute()) {
                $message = 'Đã lưu thông tin.';
            } else {
                $message = 'Không thể lưu dữ liệu.';
            }

            $stmt->close();
        } else {
            $message = 'Không thể chuẩn bị truy vấn.';
        }
    }

    // Hiển thị thông báo đã escape để tránh HTML injection.
    echo '<p>' . escapeHtml($message) . '</p>';
}

// Đóng kết nối khi hoàn tất script.
$conn->close();
?>
