<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>View Complaint</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f4f6f9; margin:0; ">

<!-- Complaints Card -->
<div style="max-width:1000px; margin:20px auto; background:#111; padding:30px; border-radius:10px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.1); border:1px solid #fc9d22">
  <h2 style="text-align:center; color:#fc9d22; margin-bottom:20px;">View Complaints</h2>

  <form id="form1" name="form1" method="post" action="">
    <table style="width:100%; border-collapse:collapse; text-align:center;">
      <tr style="background:#fc9d22; color:#000;">
        <th style="padding:12px; border:1px solid #ddd;">SL NO</th>
        <th style="padding:12px; border:1px solid #ddd;">User</th>
        <th style="padding:12px; border:1px solid #ddd;">Content</th>
        <th style="padding:12px; border:1px solid #ddd;">Date</th>
        <th style="padding:12px; border:1px solid #ddd;">Reply</th>
        <th style="padding:12px; border:1px solid #ddd;">Action</th>
      </tr>
      <?php
      $i=1;
      $select= "SELECT * FROM tbl_complaint c
                INNER JOIN tbl_user u ON u.user_id=c.user_id";
      $res=$conn->query($select);
      while($data = $res->fetch_assoc())
      {
      ?>
      <tr style="background:#111; color:#fff; transition:0.3s;" ">
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $i++ ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["user_name"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["complaint_content"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["complaint_date"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd; "><?php echo $data["complaint_reply"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;">
          <a href="Reply.php?rid=<?php echo $data['complaint_id'] ?>" 
             style="background:#fc9d22; color:#000; text-decoration:none; padding:6px 12px; 
                    border-radius:6px; font-size:14px; font-weight:bold; transition:0.3s;"
             onmouseover="this.style.background='#000'; this.style.color='#fc9d22';"
             onmouseout="this.style.background='#fc9d22'; this.style.color='#000000ff';">
             Reply
          </a>
        </td>
      </tr>
      <?php
      }
      ?>
    </table>
  </form>
</div>

</body>
</html>
<?php
include('Foot.php');
?>
