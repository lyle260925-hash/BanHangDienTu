 <?php
    if(isset($_POST['dangnhap'])){
        $email = $_POST['email'];
        $matkhau = md5($_POST['password']);
        $sql = "SELECT * FROM tbl_dangky WHERE email='".$email."' AND matkhau ='".$matkhau."' LIMIT 1";
        $row = mysqli_query($mysqli,$sql);
        $count = mysqli_num_rows($row);
        if($count>0){
            $row_data= mysqli_fetch_array($row);
           $_SESSION['dangky'] = $row_data['tenkhachhang'];
            $_SESSION['id_khachhang'] = $row_data['id_dangky'];
          echo '<script type="text/javascript">window.location.href="index.php?quanly=giohang";</script>';
        }else{
           echo '<p style="color:red">Mật khẩu hoặc Email sai,vui lòng nhập lại.</p>';
        }
    }
?>
 
<div class="wrapper-login">
    <form action="" autocomplete="off" method="POST" class="form-login">
        <h3>ĐĂNG NHẬP KHÁCH HÀNG</h3>
        
        <div class="form-group">
            <label>Tài khoản</label>
            <input type="text" name="email" placeholder="Email...">
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" placeholder="Mật khẩu...">
        </div>

        <input type="submit" name="dangnhap" class="btn-submit" value="ĐĂNG NHẬP">
        <a href="index.php?quanly=dangky" class="login-redirect">
            Bạn chưa có tài khoản? Đăng kí tại đây
    </form>
</div>