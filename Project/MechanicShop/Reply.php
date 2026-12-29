<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
if(isset($_POST['btn_Submit']))
{
    $reply=$_POST['txt_reply'];
    $upqry="update tbl_complaint set complaint_reply='".$reply."',complaint_status=1 where complaint_id='".$_GET['rid']."' ";
    if($conn->query($upqry))
    {
        ?>
        <script>
        alert("Updated");
        window.location="ViewComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Reply</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f9; margin:0; ;">

<form id="form1" name="form1" method="post" action="" 
      style="max-width:500px; margin:50px auto; background:#111; border-radius:10px;
             box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:30px; border: 2px solid #fc9d22;">

  <h2 style="text-align:center; color:#fc9d22; margin-bottom:20px; font-weight:bold;">Reply to Complaint</h2>

  <div style="margin-bottom:20px;">
    <label for="txt_reply" style="font-weight:bold; color:#fff; display:block; margin-bottom:8px;">Your Reply</label>
    <textarea name="txt_reply" id="txt_reply" rows="6" required 
              style="width:100%; padding:12px; border: 2px solid #fc9d22; border-radius:6px; 
                     resize:none; font-size:14px; color:#333; background:#fafafa ;"></textarea>
  </div>

  <div style="text-align:center;">
    <input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" 
           style="background:#fc9d22; color:#000000; border:none; padding:10px 20px; 
                  border-radius:6px; font-size:16px; cursor:pointer; transition:0.3s;" 
           onmouseover="this.style.background='#eef0f3ff'" 
           onmouseout="this.style.background='#fc9d22'"/>
  </div>

</form>

</body>
</html>
<?php
include('Foot.php');
?>
