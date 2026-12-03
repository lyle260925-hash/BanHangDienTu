<?php
    if(isset($_POST['dangky'])) {
        $tenkhachhang = $_POST['hovaten'];
        $email = $_POST['email'];
        $dienthoai = $_POST['dienthoai'];
        $diachi = $_POST['diachi'];
        $matkhau = md5($_POST['matkhau']);
        $sql_dangky = mysqli_query($mysqli,"INSERT INTO tbl_dangky(tenkhachhang,email,diachi,matkhau,dienthoai) 
        VALUES('".$tenkhachhang."','".$email."','".$diachi."','".$matkhau."','".$dienthoai."')");
        if($sql_dangky){
            echo '<p style="color:green">Bạn đã đăng ký thành công</p>';

            $_SESSION['dangky'] = $tenkhachhang;
            
            $_SESSION['id_khachhang'] = mysqli_insert_id($mysqli);
             header('Location:index.php?quanly=giohang');
        }
    }
?>
<div class="register-wrapper">
    <h3>Đăng ký thành viên</h3>

    <form action="" method="POST">
        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="hovaten" placeholder="Nhập đầy đủ họ và tên">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Ví dụ: name@gmail.com">
        </div>

        <div class="form-group">
            <label>Điện thoại</label>
            <input type="text" name="dienthoai" placeholder="Nhập số điện thoại của bạn">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="diachi" placeholder="Địa chỉ nhận hàng chi tiết">
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="matkhau" placeholder="Tối thiểu 6 ký tự">
        </div>

        <button type="submit" name="dangky" class="btn-submit">ĐĂNG KÝ NGAY</button>
        
        <a href="index.php?quanly=dangnhap" class="login-redirect">
            Bạn đã có tài khoản? Đăng nhập tại đây
        </a>
    </form>
</div>