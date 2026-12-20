/* ==========================================================
   MessMate - feedback-data.js
   Dummy feedback records shared by:
     feedback-management.js and reports.js
   Load this file BEFORE those scripts.
   FRONTEND DEMO: later PHP + MySQL (feedback table) replaces it.
   ========================================================== */

var MessMateFeedback = (function () {

    function toISO(date) {                         // Date -> "yyyy-mm-dd" (local time)
        var m = String(date.getMonth() + 1).padStart(2, '0');
        var d = String(date.getDate()).padStart(2, '0');
        return date.getFullYear() + '-' + m + '-' + d;
    }
    function dateFromToday(offsetDays) {           // today + N days
        var d = new Date();
        d.setDate(d.getDate() + offsetDays);
        return toISO(d);
    }

    // One object = one row of the "feedback" table
    var items = [
        { id: 1,  student: 'Rahul Sharma',    meal: 'Dinner',    date: dateFromToday(-1), taste: 4, quality: 4, hygiene: 5, quantity: 3, rating: 4, comment: 'Paneer was good but the roti was a bit hard.' },
        { id: 2,  student: 'Aman Verma',      meal: 'Lunch',     date: dateFromToday(-1), taste: 3, quality: 3, hygiene: 4, quantity: 3, rating: 3, comment: 'Dal was too salty today.' },
        { id: 3,  student: 'Priya Singh',     meal: 'Breakfast', date: dateFromToday(-2), taste: 5, quality: 5, hygiene: 5, quantity: 4, rating: 5, comment: 'Poha was fresh and hot.' },
        { id: 4,  student: 'Neha Gupta',      meal: 'Dinner',    date: dateFromToday(-2), taste: 2, quality: 3, hygiene: 2, quantity: 3, rating: 2, comment: 'Food was cold when served.' },
        { id: 5,  student: 'Karan Mehta',     meal: 'Lunch',     date: dateFromToday(-2), taste: 4, quality: 4, hygiene: 4, quantity: 5, rating: 4, comment: 'Good meal. Rice was well cooked.' },
        { id: 6,  student: 'Sneha Yadav',     meal: 'Breakfast', date: dateFromToday(-3), taste: 3, quality: 3, hygiene: 3, quantity: 2, rating: 3, comment: 'Quantity was less, the paratha was small.' },
        { id: 7,  student: 'Vikas Tiwari',    meal: 'Dinner',    date: dateFromToday(-3), taste: 5, quality: 4, hygiene: 4, quantity: 4, rating: 4, comment: 'Kheer was really nice.' },
        { id: 8,  student: 'Pooja Mishra',    meal: 'Lunch',     date: dateFromToday(-4), taste: 2, quality: 2, hygiene: 3, quantity: 3, rating: 2, comment: 'Vegetables looked old and tasteless.' },
        { id: 9,  student: 'Ankit Pandey',    meal: 'Dinner',    date: dateFromToday(-5), taste: 4, quality: 4, hygiene: 3, quantity: 4, rating: 4, comment: 'Overall fine.' },
        { id: 10, student: 'Ritu Srivastava', meal: 'Breakfast', date: dateFromToday(-6), taste: 5, quality: 4, hygiene: 5, quantity: 5, rating: 5, comment: 'Idli and sambar were perfect.' }
    ];

    return { items: items };
})();
