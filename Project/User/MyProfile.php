<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$selqry="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$result=$conn->query($selqry);
$data=$result->fetch_assoc()
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
</head>

<body style="font-family:Arial, Helvetica, sans-serif; background-color:#000000; color:#ffffff;">

<form id="form1" name="form1" method="post" action="" 
      style="max-width:450px; margin:50px auto; padding:25px; border:2px solid #FC9D22; border-radius:12px; background:#111111; box-shadow:0px 0px 15px rgba(252,157,34,0.5);">

  <h1 align="center" style="color:#FC9D22; margin-bottom:25px; letter-spacing:1px;">My Profile</h1>

  <table width="100%" border="1" cellspacing="0" cellpadding="12" 
         style="border-collapse:collapse; border-color:#FC9D22; text-align:left; background-color:#1a1a1a;">
    
    <tr>
      <td colspan="2" align="center" height="220px" style="padding:20px; border-color:#FC9D22; background:#0d0d0d;">
        <img src="../Assets/Files/Mechdocs/<?php echo $data['user_photo']; ?>" 
             width="220px" height="260px" 
             style="border-radius:12px; border:3px solid #FC9D22; box-shadow:0px 4px 10px rgba(0,0,0,0.7);"/>
      </td>
    </tr>

    <tr>
      <td width="40%" style="font-weight:bold; color:#FC9D22; border-color:#FC9D22; background:#0d0d0d;">Name</td>
      <td width="60%" style="border-color:#FC9D22; background:#1a1a1a;"><?php echo $data["user_name"]?></td>
    </tr>

    <tr>
      <td style="font-weight:bold; color:#FC9D22; border-color:#FC9D22; background:#0d0d0d;">Email</td>
      <td style="border-color:#FC9D22; background:#1a1a1a;"><?php echo $data["user_email"]?></td>
    </tr>

    <tr>
      <td style="font-weight:bold; color:#FC9D22; border-color:#FC9D22; background:#0d0d0d;">Contact</td>
      <td style="border-color:#FC9D22; background:#1a1a1a;"><?php echo $data["user_contact"]?></td>
    </tr>

    <tr>
      <td colspan="2" align="center" style="padding:15px; border-color:#FC9D22; background:#0d0d0d;">
        <a href="Editprofile.php" 
           style="margin-right:15px; text-decoration:none; color:#000000; background:#FC9D22; padding:10px 18px; border-radius:6px; font-weight:bold;">Edit Profile</a>
        
        <a href="Changepassword.php" 
           style="text-decoration:none; color:#ffffff; background:#333333; padding:10px 18px; border-radius:6px; font-weight:bold; border:1px solid #FC9D22;">Change Password</a>
      </td>
    </tr>
  </table>
</form>

</body>
</html>

<?php
include('Foot.php');
?>
