<?php
include("../Assets/Connections/Connection.php");
session_start();
if(isset($_POST['btn_login']))
{
 $email=$_POST['txt_email'];
 $pass=$_POST['txt_password'];
 $selqrymch="select * from tbl_mechanicshop where mechshop_email='".$email."' and mechshop_password='".$pass."'";
 $resultmch=$conn->query($selqrymch);
 $selqry="select * from tbl_admin where admin_email='".$email."' and admin_password='".$pass."'";
 $result=$conn->query($selqry);
 $selqryusr="select * from tbl_user where user_email='".$email."' and user_password='".$pass."'";
 $resultusr=$conn->query($selqryusr);
 $selqrystf="select * from tbl_staff where staff_email='".$email."' and staff_password='".$pass."'";
 $resultstf=$conn->query($selqrystf);

 if($rowmch=$resultmch->fetch_assoc())
 {   
     if($rowmch['mechshop_status']==1)
     {
	  $_SESSION['mid']=$rowmch['mechshop_id'];
	  $_SESSION['mname']=$rowmch['mechshop_name'];
	  header("location:../MechanicShop/Homepage.php");
	 }
	 else if($rowmch['mechshop_status']==2)
	 {
		  ?>
		  <script>
          alert("Verification Rejected");
          window.location="Login.php";
          </script>
          <?php
	  }
	 else
	 {
		  ?>
		  <script>
          alert("Verification Pending");
          window.location="Login.php";
          </script>
    <?php
	 }
 }
 else if($rowa=$result->fetch_assoc())
 {
	$_SESSION['aid']=$rowa['admin_id'];
	$_SESSION['aname']=$rowa['admin_name'];
    header("location:../Admin/Admindash.php"); 
 }
 else if($rowu=$resultusr->fetch_assoc())
 {
	$_SESSION['uid']=$rowu['user_id'];
	$_SESSION['uname']=$rowu['user_name'];
    header("location:../User/UserDash.php"); 
 }
 else if($rows=$resultstf->fetch_assoc())
	{
		$_SESSION['sid']=$rows["staff_id"];
		$_SESSION['sname']=$rows["staff_name"];
		header("location:../Staff/StaffDash.php");
	}
 else
 {
	?>
     <script>
	 alert("Invalid Login");
	 window.location="Login.php"
	 </script>
	 <?php 
 }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Login</title>
<link rel="shortcut icon" href="../Assets\Templates\Main\images\favicon.png" />
</head>

<body style="font-family:Arial, sans-serif; background-color:#111; margin:0; padding:0; color:#fff;">

<h1 style="text-align:center; color:#fc9d22; margin:30px 0;">Login</h1>

<div style="display:flex; justify-content:center; align-items:center; height:70vh;">
  <form id="form1" name="form1" method="post" action="" 
        style="background:#1a1a1a; padding:30px; border-radius:12px; border:2px solid #fc9d22; width:350px; box-shadow:0 4px 12px #fc9d22;">

    <div style="margin-bottom:20px;">
      <label for="txt_email" style="display:block; margin-bottom:6px; color:#fc9d22; font-weight:bold;">Email</label>
      <input type="email" name="txt_email" id="txt_email" 
             style="width:100%; padding:10px; border:1px solid #fc9d22; border-radius:6px; background:#111; color:#fff;" required />
    </div>

    <div style="margin-bottom:20px;">
      <label for="txt_password" style="display:block; margin-bottom:6px; color:#fc9d22; font-weight:bold;">Password</label>
      <input type="password" name="txt_password" id="txt_password" required
             style="width:100%; padding:10px; border:1px solid #fc9d22; border-radius:6px; background:#111; color:#fff;" />
    </div>

    <div style="text-align:center;">
      <input type="submit" name="btn_login" id="btn_login" value="Login" 
             style="background:#fc9d22; color:#111; border:none; padding:10px 20px; border-radius:6px; font-weight:bold; cursor:pointer; transition:0.3s;" 
             onmouseover="this.style.background='#fff'; this.style.color='#111';" 
             onmouseout="this.style.background='#fc9d22'; this.style.color='#111';" />
    </div>

  </form>
</div>

</body>
</html>
