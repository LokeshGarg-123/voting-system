<?php
session_start();
include("connect.php");

$mobile = $_POST['mobile'];
$password = $_POST['password'];
$role = $_POST['role'];

// Check user in database
$check = mysqli_query($connect, "SELECT * FROM user WHERE mobile='$mobile' AND password='$password' AND role='$role' ");

if(mysqli_num_rows($check) > 0){
    $userdata = mysqli_fetch_array($check);
    
    // Sabhi Groups/Candidates ko fetch karna taaki dashboard pe dikha sakein
    $groups = mysqli_query($connect, "SELECT * FROM user WHERE role=1");
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

    $_SESSION['userdata'] = $userdata;
    $_SESSION['groupsdata'] = $groupsdata;

    echo '
        <script>
            window.location = "../routes/dashboard.php";
        </script>
    ';
}
else{
    echo '
        <script>
            alert("Invalid Credentials or User not found!");
            window.location = "../";
        </script>
    ';
}
?>