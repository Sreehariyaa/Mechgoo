<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$selqry="select * from tbl_staff where staff_id='".$_SESSION['sid']."' ";
$res=$conn->query($selqry);
$data=$res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000; /* Primary color */
        margin: 0;
        padding: 0;
        color: #fff;
    }

    h1 {
        text-align: center;
        color: #fc9d22; /* Secondary color */
        margin: 20px 0;
    }

    table {
        width: 450px;
        margin: 20px auto;
        border: 2px solid #fc9d22;
        border-collapse: separate;  /* Important for border-radius */
        border-spacing: 0;          /* Removes gaps */
        background: #111;
        box-shadow: 0 4px 12px rgba(0,0,0,0.7);
        border-radius: 15px;        /* Curvy corners */
        overflow: hidden;           /* Ensures inner cells follow the curve */
    }

    th, td {
        padding: 15px;
        border-bottom: 1px solid #333; /* only horizontal borders */
        text-align: center;
    }

    th {
        background: #fc9d22;
        color: #111;
        font-size: 18px;
        letter-spacing: 1px;
    }

    td.label {
        font-weight: bold;
        color: #fc9d22;
        width: 40%;
        text-align: left;
    }

    td.value {
        text-align: left;
    }

    img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 3px solid #fc9d22;
    }

    .btn {
        display: inline-block;
        background: #fc9d22;
        color: #111;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 6px;
        transition: 0.3s;
        font-weight: bold;
        margin: 5px;
    }

    .btn:hover {
        background: #fff;
        color: #111;
    }

    .btn-row {
        text-align: center;
        background: #1a1a1a;
    }
</style>

</head>
<body>

<h1>My Profile</h1>

<table>
    <tr>
        <th colspan="2">Profile Details</th>
    </tr>
    <tr>
        <td colspan="2" align="center">
            <img src="../Assets/Files/MechDocs/<?php echo $data["staff_photo"]; ?>" alt="Profile Photo">
        </td>
    </tr>
    <tr>
        <td class="label">Name</td>
        <td class="value"><?php echo $data['staff_name']; ?></td>
    </tr>
    <tr>
        <td class="label">Contact</td>
        <td class="value"><?php echo $data['staff_contact']; ?></td>
    </tr>
    <tr>
        <td class="label">Email</td>
        <td class="value"><?php echo $data['staff_email']; ?></td>
    </tr>
    <tr class="btn-row">
        <td colspan="2">
            <a href="EditProfile.php" class="btn">Edit Profile</a>
            <a href="ChangePassword.php" class="btn">Change Password</a>
        </td>
    </tr>
</table>

</body>
</html>
<?php
include('Foot.php');
?>
