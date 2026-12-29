<?php 
include("../Assets/Connections/Connection.php");
include('Head.php');
$selQry="select * from tbl_user where user_id='".$_SESSION['uid']."' ";
$result=$conn->query($selQry);
$row=$result->fetch_assoc();
$currentpass=$row['user_password'];
if(isset($_POST['btn_changepass']))
{
	$oldpass=$_POST['txt_old'];
	$newpass=$_POST['txt_new'];
	$retype=$_POST['txt_re'];
	if($oldpass==$currentpass)
	{
		if($newpass==$retype)
		{
			$upQry="update tbl_user set user_password='".$newpass."' where user_id='".$_SESSION['uid']."' ";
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
				window.location="Changepassword.php";
				</script>
                <?php
		}
	}
	else
	{
		?>
                <script>
				alert("Password Invalid");
				window.location="Changepassword.php";
				</script>
                <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
</head>

<body style="font-family:Arial, Helvetica, sans-serif; background-color:#000000; color:#ffffff;">

<form id="form1" name="form1" method="post" action="" 
      style="max-width:400px; margin:60px auto; padding:25px; border:2px solid #FC9D22; border-radius:12px; background:#111111; box-shadow:0px 0px 15px rgba(252,157,34,0.5);">

  <h2 align="center" style="color:#FC9D22; margin-bottom:25px; letter-spacing:1px;">Change Password</h2>

  <table width="100%" border="0" cellspacing="12" cellpadding="6" 
         style="color:#ffffff; font-size:14px;">
    
    <tr>
      <td width="45%" style="font-weight:bold; color:#FC9D22;">Old Password</td>
      <td width="55%">
        <input type="password" name="txt_old" id="txt_old" required="required" 
               style="width:100%; padding:8px; border:1px solid #FC9D22; border-radius:6px; background:#1a1a1a; color:#ffffff;" />
      </td>
    </tr>

    <tr>
      <td style="font-weight:bold; color:#FC9D22;">New Password</td>
      <td>
        <input type="password" name="txt_new" id="txt_new" required="required" 
               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
               style="width:100%; padding:8px; border:1px solid #FC9D22; border-radius:6px; background:#1a1a1a; color:#ffffff;" />
      </td>
    </tr>

    <tr>
      <td style="font-weight:bold; color:#FC9D22;">Re-Type Password</td>
      <td>
        <input type="password" name="txt_re" id="txt_re" required="required" 
               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
               style="width:100%; padding:8px; border:1px solid #FC9D22; border-radius:6px; background:#1a1a1a; color:#ffffff;" />
      </td>
    </tr>

    <tr>
      <td colspan="2" align="center" style="padding-top:20px;">
        <input type="submit" name="btn_changepass" id="btn_changepass" value="Change Password" 
               style="background:#FC9D22; color:#000000; font-weight:bold; padding:10px 18px; border:none; border-radius:6px; cursor:pointer; margin-right:10px;" />

        <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" 
               style="background:#333333; color:#ffffff; font-weight:bold; padding:10px 18px; border:1px solid #FC9D22; border-radius:6px; cursor:pointer;" />
      </td>
    </tr>
  </table>
</form>

</body>
</html>

<?php
include('Foot.php');
?>
