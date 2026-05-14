<?php
require_once 'inc/config.php';
session_start();

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $content = $_POST['content'];
    
    if(empty($email) || empty($content)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (email, content, status, created_at) VALUES (:email, :content, 0, NOW())");
        if($stmt->execute(['email' => $email, 'content' => $content])) {
            $success = 'Gửi liên hệ thành công! Chúng tôi sẽ phản hồi sớm nhất.';
            // Clear form
            $_POST = [];
        } else {
            $error = 'Gửi liên hệ thất bại! Vui lòng thử lại.';
        }
    }
}
?>

<?php include 'inc/header.php'; ?>

<main>
    <div class="container">
        <div class="page-title">
            <h2>Liên hệ với chúng tôi</h2>
            <p><a href="index.php">Trang chủ</a> / Liên hệ</p>
        </div>
        
        <div class="contact-wrapper">
            <div class="contact-info-box">
                <div class="contact-info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Địa chỉ</h3>
                    <p>123 Đường ABC, Phường XYZ,<br>Quận 1, TP. Hồ Chí Minh</p>
                </div>
                
                <div class="contact-info-card">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Điện thoại</h3>
                    <p>Hotline: <strong>0123 456 789</strong><br>
                    CSKH: <strong>0987 654 321</strong></p>
                </div>
                
                <div class="contact-info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>Hỗ trợ: <strong>support@shopbandep.com</strong><br>
                    Kinh doanh: <strong>sales@shopbandep.com</strong></p>
                </div>
                
                <div class="contact-info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Giờ làm việc</h3>
                    <p>Thứ 2 - Thứ 6: 8:00 - 21:00<br>
                    Thứ 7 - Chủ nhật: 9:00 - 18:00</p>
                </div>
            </div>
            
            <div class="contact-form-box">
                <div class="contact-form-header">
                    <h3>Gửi tin nhắn cho chúng tôi</h3>
                    <p>Chúng tôi sẽ phản hồi bạn trong vòng 24h</p>
                </div>
                
                <?php if($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email của bạn *</label>
                        <input type="email" name="email" required placeholder="Nhap email cua ban..." value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-pen"></i> Nội dung *</label>
                        <textarea name="content" rows="6" required placeholder="Nhập nội dung liên hệ của bạn..."><?php echo isset($_POST['content']) ? $_POST['content'] : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-send">
                        <i class="fas fa-paper-plane"></i> Gửi liên hệ
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Google Map -->
        <div class="contact-map">
            <h3>Bản đồ đường đi</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.123456789!2d106.629664!3d10.823099!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529d123456789%3A0x123456789abcdef!2zVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5o!5e0!3m2!1svi!2s!4v1234567890123!5m2!1svi!2s" 
                    width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</main>

<style>
.contact-wrapper {
    display: flex;
    gap: 30px;
    margin: 30px 0;
}

.contact-info-box {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.contact-info-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    transition: 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.contact-info-card i {
    font-size: 40px;
    color: #ff6600;
    margin-bottom: 15px;
}

.contact-info-card h3 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #2c3e50;
}

.contact-info-card p {
    color: #666;
    line-height: 1.6;
}

.contact-form-box {
    flex: 1;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.contact-form-header {
    text-align: center;
    margin-bottom: 25px;
}

.contact-form-header h3 {
    font-size: 24px;
    color: #2c3e50;
    margin-bottom: 10px;
}

.contact-form-header p {
    color: #666;
}

.contact-form .form-group {
    margin-bottom: 20px;
}

.contact-form .form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
}

.contact-form .form-group label i {
    color: #ff6600;
    margin-right: 8px;
}

.contact-form .form-group input,
.contact-form .form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.contact-form .form-group input:focus,
.contact-form .form-group textarea:focus {
    outline: none;
    border-color: #ff6600;
    box-shadow: 0 0 0 3px rgba(255,102,0,0.1);
}

.btn-send {
    width: 100%;
    background: #ff6600;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.btn-send:hover {
    background: #e55a00;
    transform: translateY(-2px);
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.contact-map {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin: 30px 0;
}

.contact-map h3 {
    margin-bottom: 15px;
    color: #2c3e50;
}

@media (max-width: 992px) {
    .contact-wrapper {
        flex-direction: column;
    }
    .contact-info-box {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .contact-info-box {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'inc/footer.php'; ?>