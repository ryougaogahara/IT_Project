$(document).ready(function() {
    let currentMonth = new Date().getMonth(); // 現在の月 (0〜11)
    let currentYear = new Date().getFullYear(); // 現在の年

    // 月と年を表示
    function updateMonthYear() {
        const monthNames = ["1月", "2月", "3月", "4月", "5月", "6月", "7月", "8月", "9月", "10月", "11月", "12月"];
        $("#calendar-month-year").text(`${monthNames[currentMonth]} ${currentYear}`);
    }

    // 曜日ヘッダーを作成
    function createWeekdayHeader() {
        const weekdays = ["日", "月", "火", "水", "木", "金", "土"];
        let weekdayHTML = weekdays.map((day,index) => {
            // 日曜日と土曜日に特定のクラスを追加
            if (index === 0) {
                return `<div class="weekday sunday">${day}</div>`; // 日曜日
            }else if (index === 6) {
                return `<div class="weekday saturday">${day}</div>`; // 土曜日
            }else {
                return `<div class="weekday">${day}</div>`; 
            }
        })
        $('#calendar-header-weekdays').html(weekdayHTML);
    }

    // カレンダーの日付を作成
    function createCalendar() {
        const firstDay = new Date(currentYear, currentMonth, 1);
        const lastDay = new Date(currentYear, currentMonth + 1, 0);
        const numDays = lastDay.getDate();
        const firstDayOfWeek = firstDay.getDay(); // 月初の曜日を取得 (0:日曜日, 1:月曜日, ..., 6:土曜日)
        
        let calendarHTML = [];

        // 1行目：曜日のヘッダー
        createWeekdayHeader(); // 曜日をカレンダーのヘッダーに追加

        // 空のセルを追加（前の月の最後の日から始まる場合）
        for (let i = 0; i < firstDayOfWeek; i++) {
            calendarHTML.push('<div class="empty"></div>'); // 空白の日付
        }

        // 1日から月末までの日付を作成
        for (let day = 1; day <= numDays; day++) {
            let showDay = day;
            if(day < 10){
                showDay = '0'+ day
            }
             
            let showCurrentMonth = currentMonth + 1;
            if(currentMonth < 10){
                showCurrentMonth = '0' + showCurrentMonth;
            }
            
            
            calendarHTML.push(`<div class="day" data-date="${currentYear}-${showCurrentMonth}-${showDay}">${showDay}</div>`);
            
            
        }

        // カレンダーを表示
        $('#calendar').html(calendarHTML.join(''));
    }

    // イベントをカレンダーに表示
    function loadEvents() {
        $.get('get_events.php', function(events) {
            events = JSON.parse(events);
            console.log(events);
            events.forEach(event => {
                const eventDate = new Date(event.start_datetime).toISOString().split('T')[0];
                console.log(eventDate);
                $(`.day[data-date="${eventDate}"]`).append(`<div class="event">${event.title}</div>`);
            });
        });
    }

    // 前月ボタンがクリックされたとき
    $('#prevMonth').click(function() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        updateMonthYear();
        createCalendar();
        loadEvents();
        formEvent();
    });

    // 次月ボタンがクリックされたとき
    $('#nextMonth').click(function() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        updateMonthYear();
        createCalendar();
        loadEvents();
        formEvent();
    });

    // イベント追加
    $('#addEventForm').submit(function(e) {
        e.preventDefault();

        const title = $('#eventTitle').val();
        const startTime = $('#startTime').val();
        const endTime = $('#endTime').val();
        const description = $('#eventDescription').val();
        const tagetDate =  $('#inputDate').val();
        const userId =  $('#userId').val();

        console.log(tagetDate + ' ' + startTime);

        console.log(userId)

        $('.inputDate').remove();//日付非表示
        $('#form-wrop').hide(); //フォーム閉じる

        $.post('add_event.php', {
            title: title,
            start_datetime: tagetDate + ' ' + startTime + ':00',
            end_datetime: tagetDate + ' ' + endTime + ':00',
            description: description,
            userId:userId
        }, function(response) {
            alert(response);
            createCalendar(); // カレンダーを更新
            loadEvents(); // イベントを再読み込み
        });
    });



    // 初期表示
    updateMonthYear();
    createCalendar();
    loadEvents();
    formEvent();

});


function formEvent(){
    console.log('formEvent()')
    $('#form-wrop').hide();//非表示
    //フォームイベント
    $('#calendar').on('click' , '.day',function(e){
        $('#form-wrop').show(); //表示
        console.log($('#addEventForm').hasClass('inputDate'))
        if(!$('#addEventForm').hasClass('inputDate')){
            let setDateInput = `<input type='hidden' id='inputDate' class="inputDate" name="date" value='${$(this).data('date')}'>`;
            $('#addEventForm').append(setDateInput);
        }else{
            $('.inputDate').remove();
        }
    })
    
    $('#form-wrop').on('click','.formclose',function(e){
        console.log('formclose');
        $('#form-wrop').hide(); //表示
        $('.inputDate').remove();

    })
}

// イベント編集
function event() {
    $(document).on('click', '.event', function(e) {
        const eventDate = $(this).closest('.day').data('date'); // イベントの日付を取得
        const eventTitle = $(this).text(); // イベントタイトルを取得
        const eventDiv = $(this); // イベントの要素を取得
        
        // 編集フォームを表示
        $('#form-wrop').show();
        
        // フォームに既存のイベントデータを入力
        $('#eventTitle').val(eventTitle);
        $('#startTime').val(eventDate); // 仮の時間データを設定、後で正確な時間を入れる
        $('#endTime').val(eventDate);   // 同上
        
        // 編集したい場合はさらに詳細な情報も追加する（例えば、イベントIDをhiddenフィールドとして送信）
        $('#eventForm').data('eventDiv', eventDiv); // 編集対象のイベントを保存
    });
}

$('#deleteEventBtn').click(function() {
    const eventId = $('#eventId').val();
    
    $.post('delete.php', { eventId: eventId }, function(response) {
        alert('イベントが削除されました');
        $('#form-wrop').hide(); // フォームを非表示
        $('.inputDate').remove();
        
        // カレンダーを再描画
        createCalendar();
        loadEvents();
    });
});



