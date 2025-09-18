<?php
// Set dummy cookies for userid and useremail
setcookie('userid', 'test_user_id', time() + 3600, '/');
setcookie('useremail', 'test@example.com', time() + 3600, '/');

$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [
    'ap-date' => '2025-10-27',
    'ap-time' => '10-11 am',
    'deparment-name' => 'Computer Science',
    'mobile-no' => '1234567890',
    'booker-name' => 'Test Booker',
    'reason' => 'Testing mail function'
];

// Include the bookingForm1.php to trigger the mail sending logic
include 'bookingForm1.php';
?>
