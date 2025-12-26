<?php
include_once('./model/functions.php');


    //PSOTの取得
    if($_POST){
        //取得したデータを各変数に代入
        $name = $_POST['userName'];
        $email = $_POST['userEmail'];
        $password = $_POST['userPassword'];

        //入力値のエラーチェック
        if(trim($name) === '' || trim($email) === '' || trim($password) === ''){
                //TOPに遷移
                $error[] = '不適切な値です。';
        }else{

            //Emailで存在確認
            $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
            $sql = 'SELECT * FROM `users` WHERE `userEmail` = :mail';
            $stmt = $dbh->prepare($sql);
            $stmt->bindValue(':mail', $email);
            //クエリの実行
            $stmt->execute();
            //実行結果を取得
            $data = []; //結果一覧の配列を用意
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                $data[] = $row;
            }

            if(count($data) !== 1){
                $error[] = 'ユーザが存在しません';
            }
            //存在した場合
            if(count($data) === 1){
                //ユーザー名：パスワードが同じか確認
                if(
                    password_verify( $password , $data[0]['userPassword'])
                    &&
                    $data[0]['userName'] = $name
                ){
                    //同じ場合：セッションに userName と userKeyを登録
                    $_SESSION['userName'] = $data[0]['userName'];
                    $_SESSION['userKey'] = $data[0]['userKey'];
                    $_SESSION['userId'] = $data[0]['id'];
                    //TOPに遷移
                    header("Location: {$dir}calendar.php");
                    exit();
                }
            }
        }


    }


include_once('./view/index-view.php');