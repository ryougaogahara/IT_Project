<?php
include_once('./model/functions.php');

// POSt通信が発生したときにPOSTの値を取得
if($_POST) {

    // DBに接続
    $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
    // // POSTの出力
    // var_dump($_POST);

    // 取得したデータを各変数に代入
    $name = $_POST['userName'];
    $email = $_POST['userEmail']; 
    $password = password_hash($_POST['userPassword'], PASSWORD_DEFAULT);//パスワードのハッシュ化
    var_dump($password);
    $userKey =  hash( "sha256", $_POST['userEmail']);//userを認識するためのキーとして利用する

    // user テーブルに同じemailが存在するか確認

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

    // 登録

    // DBに接続
    $bbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
    // ユーザー登録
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

    if(count($data) < 1){
        //登録
        try {
            //ユーザーの登録
            $sql = "
            INSERT INTO `users`
            (`id`, `userName`, `userEmail`, `userPassword`, `userKey`)
            VALUES (:id,:name,:email,:pass,:key)";
            $stmt = $dbh->prepare($sql);
           
            //バインド
            $stmt->bindValue(':id', null, PDO::PARAM_NULL);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':pass', $password);
            $stmt->bindValue(':key', $userKey);


            //クエリの実行
            $result = $stmt->execute();
            if($result){
                //成功の場合
                header("Location: {$dir}index.php");
                exit();
            }else{
                echo '登録に失敗しました';
            }
        } catch (Exception $e) {
            var_dump($e->getMessage());
        }
        //DBの切断
        $dbh = null;
    }else{
        //Emailが存在する場合：エラー処理
        $error_signin[] = "すでに登録されています。";
    }


}

include_once('view/signin-view.php');
