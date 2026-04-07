<?php
    session_start();
    if(!isset($_SESSION['userdata'])){
        header("location: ../");
    }
    $userdata = $_SESSION['userdata'];
    $groupsdata = $_SESSION['groupsdata'];

    if($_SESSION['userdata']['status']==0){
        $status = '<b id="status_notvoted">Not Voted</b>';
    }
    else{
        $status = '<b id="status_voted">Voted</b>';
    }
?>

<html>
<head>
    <title>Online Voting System - Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    
    <div id="mainSection">
        <center>
            <div id="headerSection">
            <a href="../"><button id="backbtn">Back</button></a>
            <a href="logout.php"><button id="logoutbtn">Logout</button></a>
            <a href="results.php"><button id="backbtn" style="background-color: #e67e22;">View Results</button></a>
            <h1>Online Voting System</h1>  
            </div>
        </center>
        <hr>

        <div id="mainpanel">
            <div id="Profile">
                <center><img src="../uploads/<?php echo $userdata['photo'] ?>" height="100" width="100"></center><br><br>
                <b>Name: </b><?php echo $userdata['name'] ?><br><br>
                <b>Mobile: </b><?php echo $userdata['mobile'] ?><br><br>
                <b>Address: </b><?php echo $userdata['address'] ?><br><br>
                <b>Status: </b><?php echo $status ?><br><br>
            </div>

            <div id="Group">
                <?php
                    if($_SESSION['groupsdata']){
                        for($i=0; $i<count($groupsdata); $i++){
                            ?>
                            <div id="candidate_info">
                                <img style="float: right" src="../uploads/<?php echo $groupsdata[$i]['photo'] ?>" height="80" width="80">
                                <b>Group Name: </b><?php echo $groupsdata[$i]['name'] ?><br>
                                <b>Votes: </b><?php echo $groupsdata[$i]['votes'] ?><br><br>
                                <form action="../api/vote.php" method="POST">
                                    <input type="hidden" name="gvotes" value="<?php echo $groupsdata[$i]['votes'] ?>">
                                    <input type="hidden" name="gid" value="<?php echo $groupsdata[$i]['id'] ?>">
                                    <?php
                                        if($_SESSION['userdata']['status']==0){
                                            ?>
                                            <button type="submit" id="votebtn">Vote</button>
                                            <?php
                                        }
                                        else{
                                            ?>
                                            <button disabled type="button" id="voted">Voted</button>
                                            <?php
                                        }
                                    ?>
                                </form>
                            </div>
                            <hr>
                            <?php
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>