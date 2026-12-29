<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

$selqry="SELECT * FROM tbl_mechanicshop WHERE mechshop_id='".$_SESSION['mid']."' ";
$result=$conn->query($selqry);
$data=$result->fetch_assoc();

if(isset($_POST['txt_update'])) {
    $name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $contact=$_POST['txt_contact'];
    $address=$_POST['txt_address'];
    
    $upqry="UPDATE tbl_mechanicshop SET 
                mechshop_name='".$name."', 
                mechshop_email='".$email."', 
                mechshop_contact='".$contact."', 
                mechshop_address='".$address."' 
            WHERE mechshop_id='".$_SESSION['mid']."' ";
    if($conn->query($upqry)) {
        ?>
        <script>
        alert("Profile Updated");
        window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000; /* Primary color */
        color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        color: #fc9d22; /* Secondary color */
        margin: 30px 0;
    }

    .form-card {
        width: 90%;
        max-width: 600px;
        margin: 0 auto;
        background: #111;
        border: 2px solid #fc9d22;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.7);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 12px 10px;
        vertical-align: top;
        font-size: 15px;
    }

    td.label {
        font-weight: bold;
        color: #fc9d22;
        width: 30%;
    }

    input[type="text"], textarea {
        width: 95%;
        padding: 10px;
        border: 2px solid #fc9d22;
        border-radius: 6px;
        background: #000;
        color: #fff;
        font-size: 14px;
        resize: none;
    }

    input[type="text"]:focus, textarea:focus {
        outline: none;
        border-color: #fff;
    }

    .btn-container {
        text-align: center;
        margin-top: 20px;
    }

    .btn {
        background: #fc9d22;
        color: #111;
        border: none;
        padding: 10px 25px;
        font-size: 15px;
        border-radius: 6px;
        margin: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn:hover {
        background: #fff;
        color: #000;
    }
</style>
</head>
<body>

<h1>Edit Profile</h1>

<div class="form-card">
    <form method="post" action="">
        <table>
            <tr>
                <td class="label">Name</td>
                <td><input type="text" name="txt_name" id="txt_name" required 
                           value="<?php echo $data['mechshop_name']; ?>"></td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td><input type="text" name="txt_email" id="txt_email" required 
                           value="<?php echo $data['mechshop_email']; ?>"></td>
            </tr>
            <tr>
                <td class="label">Contact</td>
                <td><input type="text" name="txt_contact" id="txt_contact" required 
                           value="<?php echo $data['mechshop_contact']; ?>"></td>
            </tr>
            <tr>
                <td class="label">Address</td>
                <td>
                    <textarea name="txt_address" id="txt_address" rows="4" required><?php echo $data['mechshop_address']; ?></textarea>
                </td>
            </tr>
        </table>

        <div class="btn-container">
            <input class="btn" type="submit" name="txt_update" value="Update">
            <input class="btn" type="reset" value="Cancel">
        </div>
    </form>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
