<?php include_once('./model/functions.php') ?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カレンダー管理ツール</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>カレンダー管理ツール</h1>
    <ul class="logout">
        <li><a href="./logout.php">ログアウト</a></li>
    </ul>

    <div id="calendar-header">
        <button id="prevMonth" class="month">＜</button>
        <h2 id="calendar-month-year"></h2>
        <button id="nextMonth" class="month">＞</button>
    </div>

    <!-- 曜日の表示 -->
     <div id="calendar-header-weekdays"></div>

    <div id="calendar"></div>

    <!-- イベント追加フォーム -->
    <div id="form-wrop">
        <div id="event-form">
            <h2>イベントを追加</h2>
            <form id="addEventForm">
                <input type="text" id="eventTitle" placeholder="イベントのタイトル" required>
                <label for="startTime">開始時刻:</label>
                <input type="time" id="startTime" name="startTime">
                <label for="endTime">終了時刻</label>
                <input type="time" id="endTime" name="endTime">
                <textarea id="eventDescription" placeholder="詳細"></textarea>
                <input type="hidden" id="userId" name="userId" value="<?php echo $_SESSION['userId'] ?>">
                <button type="submit">追加</button>
                <button class="formclose" type="button">閉じる</button>
            </form>
        </div>

        <!-- <div id="event-update">
            <h2>イベントを追加</h2>
            <form id="addEventForm">
                <input type="text" id="eventTitle" placeholder="イベントのタイトル" required>
                <label for="startTime">開始時刻:</label>
                <input type="time" id="startTime" name="startTime">
                <label for="endTime">終了時刻</label>
                <input type="time" id="endTime" name="endTime">
                <textarea id="eventDescription" placeholder="詳細"></textarea>
                <input type="hidden" id="userId" name="userId" value="<?php echo $_SESSION['userId'] ?>">
                <button type="submit">更新</button>
                <button class="formclose" type="button">削除</button>
            </form>
        </div> -->
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
