<?php
require_once 'inc/config.php';

// Nếu đã đăng nhập thì chuyển về trang chủ
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';
$old_data = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Lưu lại dữ liệu cũ
    $old_data = [
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'address' => $address
    ];
    
    // Validation
    $errors = [];
    
    // Kiểm tra họ tên
    if(empty($fullname)) {
        $errors[] = "Họ tên không được để trống!";
    } elseif(strlen($fullname) < 3) {
        $errors[] = "Họ tên phải có ít nhất 3 ký tự!";
    }
    
    // Kiểm tra email
    if(empty($email)) {
        $errors[] = "Email không được để trống!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không đúng định dạng!";
    } else {
        // Kiểm tra email đã tồn tại
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0) {
            $errors[] = "Email này đã được đăng ký! Vui lòng chọn email khác.";
        }
    }
    
    // Kiểm tra số điện thoại
    if(!empty($phone) && !preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = "Số điện thoại không hợp lệ! (10-11 số)";
    }
    
    // Kiểm tra mật khẩu
    if(empty($password)) {
        $errors[] = "Mật khẩu không được để trống!";
    } elseif(strlen($password) < 6) {
        $errors[] = "Mật khẩu phải có ít nhất 6 ký tự!";
    } elseif($password != $confirm_password) {
        $errors[] = "Mật khẩu xác nhận không khớp!";
    }
    
    // Nếu không có lỗi thì đăng ký
    if(empty($errors)) {
        $hashed_password = md5($password);
        
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, address, password, role, created_at) 
                                VALUES (?, ?, ?, ?, ?, 0, NOW())");
        
        if($stmt->execute([$fullname, $email, $phone, $address, $hashed_password])) {
            $_SESSION['register_success'] = "Đăng ký thành công! Vui lòng đăng nhập.";
            header("Location: dangnhap.php");
            exit();
        } else {
            $error = "Đăng ký thất bại! Vui lòng thử lại sau.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Shop Bán Dép</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .register-container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .register-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .register-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .register-header h1 i {
            color: #ff6600;
            margin-right: 8px;
        }
        
        .register-header p {
            opacity: 0.8;
            font-size: 14px;
        }
        
        .register-body {
            padding: 35px;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }
        
        .form-group label i {
            color: #ff6600;
            margin-right: 6px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff6600;
            box-shadow: 0 0 0 3px rgba(255,102,0,0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        
        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #ff6600, #ff9933);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255,102,0,0.4);
        }
        
        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #dc2626;
        }
        
        .error-message i {
            margin-right: 8px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .login-link a {
            color: #ff6600;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .back-home {
            text-align: center;
            margin-top: 15px;
        }
        
        .back-home a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-home a:hover {
            color: #ff6600;
        }
        
        /* Hiệu ứng show/hide password */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: #999;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .register-body {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1><i class="fas fa-shoe-prints"></i> Shop Bán Dép</h1>
            <p>Tạo tài khoản để trải nghiệm mua sắm tốt hơn</p>
        </div>
        
        <div class="register-body">
            <?php if($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Họ và tên *</label>
                    <input type="text" name="fullname" placeholder="Nhập họ tên đầy đủ" 
                           value="<?php echo htmlspecialchars($old_data['fullname'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" placeholder="example@gmail.com" 
                           value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Số điện thoại</label>
                    <input type="tel" name="phone" placeholder="0123456789" 
                           value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
                    <textarea name="address" placeholder="Số nhà, đường, quận/huyện, thành phố"><?php echo htmlspecialchars($old_data['address'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Mật khẩu *</label>
                    <input type="password" name="password" id="password" placeholder="Ít nhất 6 ký tự" required>
                    <span class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye-slash"></i>
                    </span>
                    <div class="password-hint">
                        <i class="fas fa-info-circle"></i> Mật khẩu phải có ít nhất 6 ký tự
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Xác nhận mật khẩu *</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Nhập lại mật khẩu" required>
                    <span class="password-toggle" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye-slash"></i>
                    </span>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Đăng ký ngay
                </button>
            </form>
            
            <div class="login-link">
                <p>Đã có tài khoản? <a href="dangnhap.php">Đăng nhập ngay</a></p>
            </div>
            
            <div class="back-home">
                <a href="index.php"><i class="fas fa-home"></i> Về trang chủ</a>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle show/hide password
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            
            if(field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
        
        // Client-side validation trước khi submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if(password !== confirm) {
                e.preventDefault();
                alert('Mật khẩu xác nhận không khớp!');
                return false;
            }
            
            if(password.length < 6) {
                e.preventDefault();
                alert('Mật khẩu phải có ít nhất 6 ký tự!');
                return false;
            }
        });
    </script>
</body>
</html>