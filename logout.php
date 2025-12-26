<?php
//modelの読み込み
include_once('./model/functions.php');




//セッション情報を空にする
$_SESSION = [];

//セッションを削除
session_destroy();



//TOPに遷移
header("Location: {$dir}index.php");
exit();