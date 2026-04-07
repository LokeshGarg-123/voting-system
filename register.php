<?php
    include("connect.php");

    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $pass = $_POST['password'];
    $cpass = $_POST['cpassword'];
    $add = $_POST['address'];
    $image = $_FILES['photo']['name'];
    $tmp_name = $_FILES['photo']['tmp_name'];
    $role = $_POST['role'];

    if($pass == $cpass){
        move_uploaded_file($tmp_name, "../uploads/$image");
        $insert = mysqli_query($connect, "INSERT INTO user (name, mobile, password, address, photo, role, status, votes) VALUES ('$name', '$mobile', '$pass', '$add', '$image', '$role', 0, 0)");
        if($insert){
            echo '<script>
                    alert("Registration Successful!");
                    window.location = "../index.html";
                </script>';
        }
    }
    else{
        echo '<script>
                alert("Password and Confirm Password do not match!");
                window.location = "../routes/register.html";
            </script>';
    }
?>