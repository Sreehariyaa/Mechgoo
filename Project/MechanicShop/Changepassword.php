<?php 
include("../Assets/Connections/Connection.php");
include('Head.php');

$selQry="SELECT * FROM tbl_mechanicshop WHERE mechshop_id='".$_SESSION['mid']."' ";
$result=$conn->query($selQry);
$row=$result->fetch_assoc();
$currentpass=$row['mechshop_password'];

if(isset($_POST['btn_changepass'])) {
    $oldpass=$_POST['txt_old'];
    $newpass=$_POST['txt_new'];
    $retype=$_POST['txt_re'];

    if($oldpass==$currentpass) {
        if($newpass==$retype) {
            $upQry="UPDATE tbl_mechanicshop SET mechshop_password='".$newpass."' WHERE mechshop_id='".$_SESSION['mid']."' ";
            if($conn->query($upQry)) {
                ?>
                <script>
                alert("Password Updated");
                window.location="../Guest/Login.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
            alert("Password Mismatch");
            window.location="Changepassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
        alert("Password Invalid");
        window.location="Changepassword.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>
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

    .form-card {
        width: 90%;
        max-width: 500px;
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
        padding: 12px 8px;
        color: #fff;
    }

    input[type="password"] {
        width: 95%;
        padding: 10px;
        border: 2px solid #fc9d22;
        border-radius: 6px;
        background: #000;
        color: #fff;
        font-size: 14px;
    }

    input[type="password"]:focus {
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
        padding: 10px 20px;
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

<h1>Change Password</h1>

<div class="form-card">
    <form method="post" action="">
        <table>
            <tr>
                <td>Old Password</td>
                <td><input type="password" name="txt_old" id="txt_old" required></td>
            </tr>
            <tr>
                <td>New Password</td>
                <td>
                    <input type="password" name="txt_new" id="txt_new" 
                        required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                        title="Must contain at least one number, one uppercase and lowercase letter, and 8+ characters">
                </td>
            </tr>
            <tr>
                <td>Re-Type Password</td>
                <td>
                    <input type="password" name="txt_re" id="txt_re" 
                        required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                        title="Must contain at least one number, one uppercase and lowercase letter, and 8+ characters">
                </td>
            </tr>
        </table>

        <div class="btn-container">
            <input class="btn" type="submit" name="btn_changepass" value="Change Password">
            <input class="btn" type="reset" value="Cancel">
        </div>
    </form>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
