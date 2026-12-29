<?php
include("../Assets/Connections/Connection.php");
if(isset($_POST['btn_submit']))
{
	$admnname=$_POST["txt_name"];
	$admnemail=$_POST["txt_email"];
	$admnpassword=$_POST["txt_password"];
	$instqry="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$admnname."','".$admnemail."','".$admnpassword."')";
	if($conn->query($instqry))
	{
		?>
        <script>
		alert("inserted");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_admin where admin_id='".$_GET['did']."'";
	if($conn->query($delQry))
	{
		?>
        <script>
		   alert("Deleted")
		   window.location="AdminRegistration.php";
		 </script>
         <?php
	}
	
}
?>





<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td width="68">Name</td>
      <td width="116"><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" required/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" required/></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" required/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table border="1" align="center" >
      <tr>
      <td>Sl No.</td>
      <td>Name</td>
      <td>Email</td>
      <td>Action</td>
      </tr>
   <?php
   $i=0;
   $select="select * from tbl_admin";
   $res=$conn->query($select);
   while($data=$res->fetch_assoc())
   {
	  $i++; 
    ?>
	<tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['admin_name']; ?></td>
      <td><?php echo $data['admin_email']; ?></td>
      <td><a href="AdminRegistration.php?did=<?php echo $data['admin_id']?>">Delete</a></td>
    </tr>	
    <?php
   }
   ?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>