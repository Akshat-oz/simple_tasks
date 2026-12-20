/* ==========================================================
   MessMate - complaint-data.js
   Dummy complaint records shared by:
     complaint-management.js and reports.js
   Load this file BEFORE those scripts.
   FRONTEND DEMO: later PHP + MySQL (complaints table) replaces it.
   ========================================================== */

var MessMateComplaints = (function () {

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

    // One object = one row of the "complaints" table (joined with the student)
    var items = [
        { id: 'C-1031', student: 'Rahul Sharma',  studentId: '2512105201', hostel: 'Boys Hostel A, Room 204', phone: '9876543210',
          category: 'Food Temperature', meal: 'Lunch',     date: dateFromToday(-1), status: 'Pending',     hasImage: true,
          description: 'Rice and dal were served cold during lunch.', response: '' },
        { id: 'C-1030', student: 'Priya Singh',   studentId: '2512105203', hostel: 'Girls Hostel, Room 305', phone: '9811122233',
          category: 'Hygiene',          meal: 'Dinner',    date: dateFromToday(-1), status: 'In Progress', hasImage: true,
          description: 'Plates had oil stains and were not washed properly.',
          response: 'We have informed the kitchen staff and are checking the dishwashing process.' },
        { id: 'C-1029', student: 'Aman Verma',    studentId: '2512105202', hostel: 'Boys Hostel A, Room 112', phone: '9876501234',
          category: 'Quantity',         meal: 'Dinner',    date: dateFromToday(-2), status: 'Pending',     hasImage: false,
          description: 'Only one roti per student was given.', response: '' },
        { id: 'C-1028', student: 'Neha Gupta',    studentId: '2512105204', hostel: 'Girls Hostel, Room 210', phone: '9899900011',
          category: 'Taste',            meal: 'Breakfast', date: dateFromToday(-2), status: 'Resolved',    hasImage: false,
          description: 'Poha was very bland.',
          response: 'The cook has been told to follow the standard recipe.' },
        { id: 'C-1026', student: 'Karan Mehta',   studentId: '2512105205', hostel: 'Boys Hostel B, Room 118', phone: '9955512345',
          category: 'Foreign Object',   meal: 'Lunch',     date: dateFromToday(-3), status: 'Resolved',    hasImage: true,
          description: 'Found a small stone in the rice.',
          response: 'Rice is now cleaned and checked before cooking.' },
        { id: 'C-1025', student: 'Sneha Yadav',   studentId: '2512105206', hostel: 'Girls Hostel, Room 402', phone: '9810098100',
          category: 'Quality',          meal: 'Dinner',    date: dateFromToday(-4), status: 'Pending',     hasImage: true,
          description: 'Vegetables looked old and not fresh.', response: '' },
        { id: 'C-1024', student: 'Vikas Tiwari',  studentId: '2512105207', hostel: 'Boys Hostel B, Room 231', phone: '9712345678',
          category: 'Hygiene',          meal: 'Lunch',     date: dateFromToday(-5), status: 'In Progress', hasImage: true,
          description: 'A fly was found in the dal.',
          response: 'We are checking the food covers and kitchen hygiene.' },
        { id: 'C-1022', student: 'Pooja Mishra',  studentId: '2512105208', hostel: 'Girls Hostel, Room 117', phone: '9654321098',
          category: 'Taste',            meal: 'Lunch',     date: dateFromToday(-6), status: 'Resolved',    hasImage: false,
          description: 'Dal was too watery.',
          response: 'The dal consistency has been fixed.' }
    ];

    return { items: items };
})();
