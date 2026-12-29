<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$selqry="select * from tbl_user where user_id='".$_SESSION['uid']."' ";
$result=$conn->query($selqry);
$data=$result->fetch_assoc();
if(isset($_POST['txt_update']))
{
	$name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $contact=$_POST['txt_contact'];

	$upqry="update tbl_user set user_name='".$name."',user_email='".$email."',user_contact='".$contact."' where user_id='".$_SESSION['uid']."' ";
  if($conn->query($upqry))
	{
		?>
        <script>
		alert("Updated");
		window.location="MyProfile.php";
        </script>
        <?php
	}
	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
</head>

<body style="font-family:Arial, sans-serif; background-color:#000; color:#fff; margin:0; padding:0;">

<h2 align="center" style="color:#fc9d22; margin-top:30px;">✦ Edit Profile ✦</h2>

<form id="form1" name="form1" method="post" action="" 
      style="max-width:500px; margin:30px auto; background:#111; padding:25px; 
             border-radius:10px; box-shadow:0 0 15px rgba(252,157,34,0.5);">

  <table border="0" width="100%" cellpadding="10" style="color:#fff; font-size:15px;">
    <tr>
      <td style="width:30%; color:#fc9d22; font-weight:bold;">Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name2" required 
               placeholder="Enter Your Name"
               title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
               pattern="^[A-Z]+[a-zA-Z ]*$" 
               value="<?php echo $data['user_name']?>"
               style="width:95%; padding:8px; border:1px solid #fc9d22; border-radius:5px; background:#222; color:#fff;" />
      </td>
    </tr>
    <tr>
      <td style="color:#fc9d22; font-weight:bold;">Email</td>
      <td>
        <input type="text" name="txt_email" id="txt_email" 
               value="<?php echo $data['user_email']?>"
               style="width:95%; padding:8px; border:1px solid #fc9d22; border-radius:5px; background:#222; color:#fff;" />
      </td>
    </tr>
    <tr>
      <td style="color:#fc9d22; font-weight:bold;">Contact</td>
      <td>
        <input type="text" name="txt_contact" id="txt_contact" required 
               pattern="[6-9]{1}[0-9]{9}" 
               title="Phone number with 6-9 and remaining 9 digit with 0-9" 
               value="<?php echo $data['user_contact']?>"
               style="width:95%; padding:8px; border:1px solid #fc9d22; border-radius:5px; background:#222; color:#fff;" />
      </td>
    </tr>
  
    <tr>
      <td colspan="2" align="center" style="padding-top:20px;">
        <input type="submit" name="txt_update" id="txt_update" value="Update" 
               style="background:#fc9d22; color:#000; padding:10px 20px; 
                      border:none; border-radius:5px; font-weight:bold; cursor:pointer;" 
               onmouseover="this.style.background='#fff'; this.style.color='#000';" 
               onmouseout="this.style.background='#fc9d22'; this.style.color='#000';" />
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php
include('Foot.php');
?>
