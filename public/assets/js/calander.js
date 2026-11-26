$(document).ready(function () {
    $("#calendar-doctor").simpleCalendar({
        fixedStartDay: 0, disableEmptyDetails: true,
        events: allEvents
    });
});









// document.addEventListener('DOMContentLoaded', function () {
//     var currentDate = new Date().toISOString().split('T')[0];

//     // document.getElementById('start_date').min = currentDate;

//     // document.getElementById('start_date').addEventListener('keydown', function (e) {
//     //     e.preventDefault();
//     // });

//     // document.getElementById('end_date').addEventListener('keydown', function (e) {
//     //     e.preventDefault();
//     // });

//     // // Prevent manual entry for time fields
//     // document.getElementById('start_time').addEventListener('keydown', function (e) {
//     //     e.preventDefault();
//     // });

//     // document.getElementById('end_time').addEventListener('keydown', function (e) {
//     //     e.preventDefault();
//     // });

//     // document.getElementById('goToCalendar').addEventListener('click', function () {
//     //     // var todayEventsContainer = document.getElementById('todayEventsContainer');
//     //     // todayEventsContainer.innerHTML = '<p>Dynamic Today\'s Events Data</p>';

//     //     // document.getElementById('todayEventsSection').style.display = 'block';
//     // });
// });

