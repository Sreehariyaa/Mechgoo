<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>User List</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #121212;
        margin: 0;
        
        color: white;
    }
    h2 {
        text-align: center;
        color: #fc9d22;
        margin-bottom: 20px;
    }
    table {
        width: 80%;
        margin: auto;
        border-collapse: collapse;
        background: #1e1e1e;
        box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        border-radius: 10px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 15px;
        text-align: center;
    }
    th {
        background-color: #fc9d22;
        color: black;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #2a2a2a;
    }
    tr:nth-child(odd) {
        background-color: #1e1e1e;
    }
    tr:hover {
        background-color: #333333;
    }
    td img {
        border-radius: 8px;
        border: 2px solid #fc9d22;
    }
</style>
</head>

<body>
    <h2>User List</h2>
    <table>
        <tr>
            <th>Sl No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Photo</th>
        </tr>
        <?php
        $i=0;
        $select="SELECT * FROM tbl_user";
        $res=$conn->query($select);
        while($data=$res->fetch_assoc())
        {
            $i++; 
        ?>
        <tr>
            <td><?php echo $i?></td>
            <td><?php echo $data['user_name']; ?></td>
            <td><?php echo $data['user_email']; ?></td>
            <td><?php echo $data['user_contact']; ?></td>
            <td><img src="../Assets/Files/Mechdocs/<?php echo $data['user_photo']; ?>" width="120" height="120"/></td>
        </tr>
        <?php 
        }  
        ?>
    </table>
</body>
</html>
<?php
include('Foot.php');
?>
