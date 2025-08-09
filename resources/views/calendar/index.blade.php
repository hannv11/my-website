@extends('layouts.app')
@section('title', 'Lịch của tôi')
@section('content')
<div class="calendar-container">
    <div id="calendar"></div>
</div>
<!-- FullCalendar CSS & JS CDN -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },
        events: [
            // Thêm sự kiện mẫu nếu muốn
            { title: 'Sự kiện 1', date: '2025-07-20' },
            { title: 'Sự kiện 2', date: '2025-07-25' }
        ]
    });
    calendar.render();
});
</script>
<style>
.calendar-container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 2px 12px #0001;
    padding: 32px 24px 32px 24px;
}
#calendar {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
}
</style>
@endsection