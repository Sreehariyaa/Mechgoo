<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

$SelQry="select * from tbl_staff where staff_id='".$_SESSION['sid']."'";
$res=$conn->query($SelQry);
$data=$res->fetch_assoc();
$currentpass=$data['staff_password'];

if(isset($_POST['btn_change']))
{
	$oldpass=$_POST['txt_pass'];
	$newpass=$_POST['txt_new'];
	$retype=$_POST['txt_retype'];

	if($oldpass==$currentpass)
	{
		if($newpass==$retype)
		{
			$upQry="update tbl_staff set staff_password='".$newpass."' where staff_id='".$_SESSION['sid']."' ";
			if($conn->query($upQry))
			{
				?>
				<script>
				alert("Password Updated");
				window.location="../Guest/Login.php";
				</script>
				<?php
			}
		}
		else
		{
			?>
				<script>
				alert("Password Mismatch");
				window.location="ChangePassword.php";
				</script>
			<?php
		}
	}
	else
	{
		?>
			<script>
			alert("Password Invalid");
			window.location="ChangePassword.php";
			</script>
		<?php
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Change Password</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<style>
    body {
        background-color: #000;
        color: #fff;
    }
    h4 {
        color: #fc9d22;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }
    .card {
        background-color: #111;
        border: 1px solid #fc9d22;
        border-radius: 12px;
        padding: 20px;
        color: #fff;
        max-width: 500px;
        margin: auto;
        margin-top: 50px;
    }
    .form-control {
        background-color: #000;
        border: 1px solid #fc9d22;
        color: #fff;
        border-radius: 8px;
    }
    .form-control:focus {
        outline: none;
        border: 1px solid #e38a1f;
        box-shadow: none;
    }
    label {
        color: #fc9d22;
        font-weight: 500;
    }
    .btn-primary {
        background-color: #fc9d22;
        border: none;
        color: #000;
        font-weight: bold;
        border-radius: 8px;
        padding: 8px 18px;
    }
    .btn-primary:hover {
        background-color: #e38a1f;
    }
    .btn-secondary {
        background-color: #444;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 8px 18px;
    }
    .btn-secondary:hover {
        background-color: #666;
    }
</style>
</head>

<body>
    <div class="container">
        <div class="card shadow-lg">
            <h4>Change Password</h4>
            <form action="" method="post">
                <div class="form-group">
                    <label for="txt_oldpass">Old Password</label>
                    <input type="password" name="txt_pass" id="txt_oldpass" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_newpass">New Password</label>
                    <input type="password" name="txt_new" id="txt_newpass" class="form-control" 
                        required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                        title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" />
                </div>
                <div class="form-group">
                    <label for="txt_retype">Re-type Password</label>
                    <input type="password" name="txt_retype" id="txt_retype" class="form-control"
                        required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                        title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" />
                </div>
                <div class="text-center">
                    <input type="submit" name="btn_change" id="btn_change" value="Change Password" class="btn btn-primary" />
                    <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" class="btn btn-secondary" />
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
include('Foot.php');
?>
