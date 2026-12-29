<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

if(isset($_POST["btn_submit"]))
{
	$content=$_POST['txt_content'];
	$mechshop=$_GET['shid'];
	$inqry="insert into tbl_complaint(complaint_content,complaint_date,mechanicshop_id,user_id) 
	        values('".$content."',curdate(),'".$mechshop."','".$_SESSION['uid']."')";
	if($conn->query($inqry))
	{
		?>
        <script>
		alert("Complaint Sent");
		window.location="Complaint.php";
		</script>
        <?php
	}
}

if(isset($_GET['did']))
{
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id='".$_GET['did']."'";
    if($conn->query($delQry))
    {
        ?>
        <script>
        alert("Deleted");
        window.location="Complaint.php";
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
<title>Complaint</title>
</head>

<body style="font-family:Arial, Helvetica, sans-serif; background-color:#000000; color:#ffffff;">

<form id="form1" name="form1" method="post" action="" 
      style="max-width:600px; margin:40px auto; padding:25px; border:2px solid #FC9D22; border-radius:12px; background:#111111; box-shadow:0px 0px 15px rgba(252,157,34,0.5);">

  <h2 align="center" style="color:#FC9D22; margin-bottom:20px;">Submit Complaint</h2>

  <table width="100%" border="0" cellspacing="12" cellpadding="6">
    <tr>
      <td style="font-weight:bold; color:#FC9D22;">Content</td>
      <td>
        <textarea name="txt_content" id="txt_content" cols="40" rows="5" required="required"
                  style="width:100%; padding:10px; border:1px solid #FC9D22; border-radius:6px; background:#1a1a1a; color:#ffffff;"></textarea>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center" style="padding-top:15px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#FC9D22; color:#000000; font-weight:bold; padding:10px 18px; border:none; border-radius:6px; cursor:pointer;" />
      </td>
    </tr>
  </table>
</form>

<!-- Complaints List -->
<div style="max-width:900px; margin:40px auto; padding:20px; border:2px solid #FC9D22; border-radius:12px; background:#111111; box-shadow:0px 6px 15px rgba(0,0,0,0.6);">
  <h2 align="center" style="color:#FC9D22; margin-bottom:20px;">My Complaints</h2>
  
  <table width="100%" border="1" cellspacing="0" cellpadding="10" 
         style="border-collapse:collapse; border-color:#FC9D22; text-align:center; background:#1a1a1a; color:#ffffff;">
    <tr style="background:#0d0d0d; color:#FC9D22; font-weight:bold;">
      <td width="5%">Sl No</td>
      <td width="30%">Content</td>
      <td width="15%">Date</td>
      <td width="35%">Reply</td>
      <td width="15%">Action</td>
    </tr>
    <?php
      $i=0;
      $select= "SELECT * FROM tbl_complaint WHERE user_id='".$_SESSION['uid']."'";
      $res=$conn->query($select);
      while($data = $res->fetch_assoc())
      {
	      $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td style="text-align:left;"><?php echo $data["complaint_content"]; ?></td>
      <td><?php echo $data["complaint_date"]; ?></td>
      <td style="text-align:left;"><?php echo $data["complaint_reply"]; ?></td>
      <td>
        <a href="Complaint.php?did=<?php echo $data['complaint_id'] ?>" 
           style="text-decoration:none; color:#ffffff; background:#333333; padding:6px 12px; border-radius:6px; border:1px solid #FC9D22;">Delete</a>
      </td>
    </tr> 
    <?php
      }
    ?>
  </table>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
