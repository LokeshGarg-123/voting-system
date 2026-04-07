<?php
    session_start();
    include('../api/connect.php');

    // Saare candidates ka data fetch karna unke votes ke hisaab se (Highest first)
    $query = mysqli_query($connect, "SELECT name, votes, photo FROM user WHERE role=1 ORDER BY votes DESC");
    $candidates = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<html>
<head>
    <title>Online Voting System - Results</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        #resultTable {
            background-color: white;
            width: 70%;
            margin-top: 30px;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <center>
        <div id="headerSection">
            <a href="dashboard.php"><button id="backbtn">Back to Dashboard</button></a>
            <h1>Election Results </h1>
        </div>
        <hr>

        <div id="resultTable">
            <h2>Current Standings</h2>
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Candidate/Group Name</th>
                        <th>Total Votes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach($candidates as $c){
                            ?>
                            <tr>
                                <td><img src="../uploads/<?php echo $c['photo']; ?>" height="50" width="50" style="border-radius: 50%;"></td>
                                <td><?php echo $c['name']; ?></td>
                                <td><b><?php echo $c['votes']; ?></b></td>
                            </tr>
                            <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </center>
</body>
</html>