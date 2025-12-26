<?php

// seesiomの発行
session_start();


//ディレクトリ
const DIR = '/it_ryouga/';



//データの登録
//DB接続情報の定義
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DSN', 'mysql:host=localhost; dbname=calendar_app; charset=utf8');

//error処理
$error = [];
function error($error){
    if(count($error) > 0 ){
        echo '<p class="error">';
        foreach($error as $mes){
            echo $mes . '<br>';
        }
        echo '</p>';
    }
}

$error_signin = [];
function error_signin($error_signin){
    if(count($error_signin) > 0 ){
        echo '<p class="error_signin">';
        foreach($error_signin as $messege){
            echo $messege . '<br>';
        }
        echo '</p>';
    }
}