<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="center">
        <h1>新規登録</h1>
        <form action="" method="post">
            <div class="text">
                <input type="text" name="userName" id="" required>
                <span></span>
                <label>ユーザー名</label>
            </div>
            <div class="text">
                <input type="email" name="userEmail" id="" required>
                <span></span>
                <label>メールアドレス</label>
            </div>
            <div class="text">
                <input type="password" name="userPassword" id="textPassword" required>
                <span id="buttonEye" class="fa fa-eye" onclick="pushButton()"></span>
                <span></span>
                <label>パスワード</label>
            </div>
            <input type="submit" value="登録">   
            <div class="login">
                すでにありますか?<a href="index.php">ログイン</a>
            </div>
            <div id='error_signin'>
                <?php error_signin($error_signin) ?>
            </div>
        </form>
    </div>
        
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: montserrat;
                background: linear-gradient(240deg, #2980b9, #8e44ad);
            height: 100vh;
            overflow: hidden;
        }
        .center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            background: white;
            border-radius: 10px;
        }

        .center h1 {
            text-align: center;
            padding: 0 0 20px 0;
            border-bottom: 1px solid silver;
        }

        .center form {
            padding: 0 40px;
            box-sizing: border-box;
        }

        form .text {
            position: relative;
            border-bottom: 2px solid #adadad;
            margin: 30px 0;
        }

        .text input {
            width: 100%;
            padding: 0 5px;
            height: 40px;
            font-size: 16px;
            border: none;
            background: none;
            outline: none;
        }

        .text label {
            position: absolute;
            top: 50%;
            left: 5px;
            color: #adadad;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
            transition: .5s;
        }

        .text span::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 0;
            width: 0%;
            height: 2px;
            background: #2691d9;
            transition: .5s;
        }
        .text input:focus ~ label,
        .text input:valid ~ label {
            top: -5px;
            color: #2691d9;
        }

        .text input:focus ~ span::before,
        .text input:valid ~ span::before {
            width: 100%;
        }


        input[type="submit"] {
            width: 100%;
            height: 50px;
            border: 1px solid;
            background: #2691d9;
            border-radius: 25px;
            font-size: 18px;
            color: #e9f4fb;
            font-weight: 700;
            cursor: pointer;
            outline: none;
        }

        input[type="submit"]:hover {
            border-color: #2691d9;
            transition: .5s;
        }

        .login {
            margin: 30px 0;
            text-align: center;
            font-size: 16px;
            color: #666;
        }

        .login  a {
            color: #2691d9;
            text-decoration: none;
        }

        .login a:hover {
            text-decoration: underline;
        }

        #error_signin {
            color: #ff0000;
        }
    </style>

    <script language="javascript">
        function pushButton() {
            var txtPass = document.getElementById("textPassword");
            var btnEye = document.getElementById("buttonEye");
            if (txtPass.type === "text") {
            txtPass.type = "password";
            btnEye.className = "fa fa-eye";
            } else {
            txtPass.type = "text";
            btnEye.className = "fa fa-eye-slash";
            }
        }
    </script>

</body>
</html>