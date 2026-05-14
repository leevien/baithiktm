</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h4><i class="fas fa-shoe-prints"></i> <?php echo SITE_NAME; ?></h4>
                <p>Chuyên cung cấp các loại dép thời trang, dép thể thao, dép đi biển chất lượng cao.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Liên kết nhanh</h4>
                <ul>
                    <li><a href="index.php">Trang chủ</a></li>
                    <li><a href="sanpham.php">Sản phẩm</a></li>
                    <li><a href="yeuthich.php">Yêu thích</a></li>
                    <li><a href="lienhe.php">Liên hệ</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Hỗ trợ khách hàng</h4>
                <ul>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Hướng dẫn mua hàng</a></li>
                    <li><a href="#">Phương thức thanh toán</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Thông tin liên hệ</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận 1, TP.HCM</li>
                    <li><i class="fas fa-phone"></i> 0123 456 789</li>
                    <li><i class="fas fa-envelope"></i> support@shopbandep.com</li>
                    <li><i class="fas fa-clock"></i> 8:00 - 21:00 (T2-CN)</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 <?php echo SITE_NAME; ?> - All rights reserved. Designed with <i class="fas fa-heart" style="color: #ff6600;"></i></p>
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    document.querySelector('.mobile-menu-btn')?.addEventListener('click', function() {
        document.querySelector('.nav-menu')?.classList.toggle('show');
    });
    
    // Add to cart AJAX
    function addToCart(productId, quantity = 1) {
        fetch('ajax_add_to_cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'product_id=' + productId + '&quantity=' + quantity
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                document.querySelectorAll('.cart-count').forEach(el => {
                    el.textContent = data.cart_count;
                });
                showNotification('Đã thêm vào giỏ hàng!', 'success');
            }
        });
    }
    
    function showNotification(message, type = 'success') {
        const noti = document.createElement('div');
        noti.className = 'flash-message flash-' + type;
        noti.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + message;
        document.body.appendChild(noti);
        setTimeout(() => noti.remove(), 3000);
    }
</script>
</body>
</html>