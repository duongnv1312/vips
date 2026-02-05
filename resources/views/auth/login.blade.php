<!DOCTYPE html>
<html lang="en">
<head>
  <title>Đăng nhập</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<style>
/* Cấu trúc chung */
body {
    font-family: 'Arial', sans-serif;
    background: #f3f4f7;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

#box_login {
    background-image: url(assets/images/30.jpg);
    background-repeat: no-repeat;
    background-position: bottom;
    width: 100%;
    height: 100%;
    padding: 100px 0 ;
    background-size: cover;
    position: relative;
    background-position: 50% 50%;
	margin-top: 45px;
}
#box_login .overlay_bg {
    mix-blend-mode: normal;
	background-color: rgb(0 0 0 / 55%);
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-position: center center;
    background-repeat: repeat;
    z-index: 0;
}
.box-contact-form{
    max-width: 100%;
    margin: 10% auto 0;
    width: 400px;
    text-align: center;
    background-color: rgb(255 255 255 / 85%);
    padding: 45px;
    border-radius: 5px;
    position: relative;
    z-index: 696969;
}
#box_login .contact-form{
	max-width: 100%;
    margin: 0px auto;

}
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
}

.login-header {
    margin-bottom: 20px;
}

.login-header img {
    width: 150px;
    margin-bottom: 0px;
}

.login-header h2 {
    font-size: 24px;
    color: #333;
}


.form-group input {
    width: 96%;
    padding: 10px 2%;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 16px;
    margin-bottom: 15px;
    transition: border-color 0.3s ease;
    background: #ffffffd1;
}

.form-group input:focus {
    border-color: #007bff;
    outline: none;
}

/* Hiển thị lỗi */
.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 20px;
}

/* Nút Đăng nhập */
.btn-primary {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
}

/* Footer */
.text-end {
    margin-top: 20px;
}

/* Responsive */
@media (max-width: 576px) {
    .login-box {
        width: 90%;
        padding: 30px;
    }
    .login-header h2 {
        font-size: 20px;
    }
}
 .snowflake {
    position: absolute;
    top: -10px;
    color: white;
    font-size: 1em;
    user-select: none;
    pointer-events: none;
    animation-name: fall;
    animation-timing-function: linear;
}

@keyframes fall {
    0% { transform: translateY(0); opacity: 1; }
    100% { transform: translateY(100vh); opacity: 0; }
}
</style>
<div id="box_login" >
	<div class="overlay_bg" ></div>
	<div class="box-contact-form">
        <div class="login-header">
             <img src="{{ isset($settings) && $settings->logo ? asset('storage/' . $settings->logo) : asset('assets/images/logo.png') }}" alt="Logo" >
        </div>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <input type="text" name="name"  class="form-control" value="{{ old('name') }}" required placeholder="Tài khoản hoặc email" >
            </div>

            {{-- Password --}}
            <div class="form-group ">
                <input type="password" name="password" id="password" class="form-control" required placeholder="Nhập mật khẩu" >
            </div>

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Nút login --}}
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Đăng nhập</button>
            </div>
        </form>
    </div>
</div>
<script>
    const snowCount = 50; // số lượng bông tuyết
    for (let i = 0; i < snowCount; i++) {
        let snow = document.createElement("div");
        snow.className = "snowflake";
        snow.innerHTML = "❄";
        snow.style.left = Math.random() * 100 + "vw";
        snow.style.fontSize = (Math.random() * 10 + 10) + "px";
        snow.style.animationDuration = (Math.random() * 5 + 5) + "s";
        snow.style.opacity = Math.random();
        snow.style.animationDelay = Math.random() * 5 + "s";
        document.body.appendChild(snow);
    }
</script>


</body>
</html>

