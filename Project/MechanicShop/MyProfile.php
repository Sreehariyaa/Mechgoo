<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

$selqry="SELECT * FROM tbl_mechanicshop m 
          INNER JOIN tbl_place p ON p.place_id=m.place_id 
          INNER JOIN tbl_district d ON d.district_id=p.district_id 
          WHERE mechshop_id='".$_SESSION['mid']."' ";
$result=$conn->query($selqry);
$data=$result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000; /* Primary */
        color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        color: #fc9d22; /* Secondary */
        margin: 30px 0;
    }

    .profile-card {
        width: 90%;
        max-width: 550px;
        margin: 0 auto;
        background: #111;
        border: 2px solid #fc9d22;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.7);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 12px;
        font-size: 15px;
        border-bottom: 1px solid #333;
    }

    td.label {
        font-weight: bold;
        color: #fc9d22;
        width: 35%;
    }

    .profile-pic {
        text-align: center;
        padding: 15px 0;
    }

    .profile-pic img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 3px solid #fc9d22;
    }

    .btn-row {
        text-align: center;
        padding-top: 15px;
    }

    .btn {
        display: inline-block;
        background: #fc9d22;
        color: #111;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
        margin: 5px;
    }

    .btn:hover {
        background: #fff;
        color: #000;
    }
</style>
</head>
<body>

<h1>My Profile</h1>

<div class="profile-card">
    <div class="profile-pic">
        <img src="../Assets/Files/Mechdocs/<?php echo $data['mechshop_logo']; ?>" alt="Shop Logo">
    </div>
    <table>
        <tr>
            <td class="label">Name</td>
            <td><?php echo $data["mechshop_name"]?></td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td><?php echo $data["mechshop_email"]?></td>
        </tr>
        <tr>
            <td class="label">Contact</td>
            <td><?php echo $data["mechshop_contact"]?></td>
        </tr>
        <tr>
            <td class="label">Address</td>
            <td><?php echo $data["mechshop_address"]?></td>
        </tr>
        <tr>
            <td class="label">District</td>
            <td><?php echo $data["district_name"]?></td>
        </tr>
        <tr>
            <td class="label">Place</td>
            <td><?php echo $data["place_name"]?></td>
        </tr>
    </table>

    <div class="btn-row">
        <a class="btn" href="Editprofile.php">Edit Profile</a>
        <a class="btn" href="Changepassword.php">Change Password</a>
    </div>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
