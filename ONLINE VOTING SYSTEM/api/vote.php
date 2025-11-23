<?php
session_start();
include("connect.php");

$votes = $_POST['votes'];
$gid = $_POST['gid'];
$uid = $_SESSION['userdata']['id'];

$total_votes = $votes + 1;


$update_votes = mysqli_query($connect,
    "UPDATE user SET votes = '$total_votes' WHERE id = '$gid' ");


$update_status = mysqli_query($connect,
    "UPDATE user SET status = 1 WHERE id = '$uid' ");

if ($update_votes and  $update_status) {

    
    $groups = mysqli_query($connect, "SELECT * FROM user WHERE roll = 2");
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

    $_SESSION['userdata']['status'] = 1;
    $_SESSION['groupsdata'] = $groupsdata;

    echo "
    <script>
        alert('Voting Successful!');
        window.location = '../routes/dashboard.php';
    </script>
    ";
}
else {
    echo "
    <script>
        alert('Something went wrong!');
        window.location = '../routes/dashboard.php';
    </script>
    ";
}
?>
