<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$i=1;

if(isset($_GET['aid']))
{
  $Accept= "UPDATE tbl_request SET req_status=1 WHERE req_id=".$_GET['aid'];
  if($conn->query($Accept))
  {
    ?>
    <script>
      alert("Request Accepted");
      window.location="AssignStaff.php";
    </script>
    <?php
  }
}

if(isset($_GET['rjid']))
{
  $reject= "UPDATE tbl_request SET req_status=2 WHERE req_id=".$_GET['rjid'];
  if($conn->query($reject))
  {
    ?>
    <script>
      alert("Request Rejected");
      window.location="ViewRequest.php";
    </script>
    <?php
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>View Requests</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f4f6f9; margin:0; ">

<!-- Requests Card -->
<div style="max-width:1100px; margin:20px auto; background:#111; padding:30px; border-radius:10px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.1); border:1px solid #fc9d22">
  <h2 style="text-align:center; color:#fc9d22; margin-bottom:20px;">View Requests</h2>

  <form action="" method="post">
    <table style="width:100%; border-collapse:collapse; text-align:center; ">
      <tr style="background:#fc9d22; color:#000;">
        <th style="padding:12px; border:1px solid #ddd;">SL NO</th>
        <th style="padding:12px; border:1px solid #ddd;">Content</th>
        <th style="padding:12px; border:1px solid #ddd;">Location</th>
        <th style="padding:12px; border:1px solid #ddd;">Vehicle Type</th>
        <th style="padding:12px; border:1px solid #ddd;">User</th>
        <th style="padding:12px; border:1px solid #ddd;">Date</th>
        <th style="padding:12px; border:1px solid #ddd;">Amount</th>
        <th style="padding:12px; border:1px solid #ddd;">Action</th>
      </tr>

      <?php
      $select = "SELECT * FROM tbl_request r 
                  INNER JOIN tbl_user u ON u.user_id=r.user_id
                  INNER JOIN tbl_vehicletype v ON v.vehicle_id=r.vehicletype_id
                  WHERE mechanicshop_id='".$_SESSION['mid']."'";
      $res = $conn->query($select);
      while($data = $res->fetch_assoc())
      {	
      ?>
      <tr style="background:#111; color:#fff  ; transition:0.3s;">
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $i++?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["req_content"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["req_location"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["vehicle_name"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["user_name"]; ?></td>
        <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["req_date"]; ?></td>
        
        <td style="padding:10px; border:1px solid #ddd;">
          <?php
          if($data['req_status']<5)
          {
           ?>
           <a href="Amount.php?payid=<?php echo $data['req_id'];?>" 
             style="background:#fc9d22; color:#000; text-decoration:none; padding:6px 12px; 
                    border-radius:6px; font-size:14px; font-weight:bold; transition:0.3s;"
             onmouseover="this.style.background='#000000ff'; this.style.color='#fc9d22';"
             onmouseout="this.style.background='#fc9d22'; this.style.color='#000';">
             Bill Amount
          </a>
          <?php
          }
          else
          {
          ?>
          <?php echo $data['req_amount'];
          }
          ?>
        </td>
        <td style="padding:10px; border:1px solid #ddd;">
          <?php
          if($data['req_status']==0)
          {
          ?>
            <a href="AssignStaff.php?rid=<?php echo $data['req_id'];?>" 
               style="background:#fc9d22; color:#000; text-decoration:none; padding:6px 12px; 
                      border-radius:6px; font-size:14px; font-weight:bold; margin-right:5px; transition:0.3s;"
               onmouseover="this.style.background='#000000ff'; this.style.color='#fc9d22';"
             onmouseout="this.style.background='#fc9d22'; this.style.color='#000';">
               Accept
            </a>
            <a href="ViewRequest.php?rjid=<?php echo $data['req_id'];?>" 
               style="background:#fc9d22; color:#000; text-decoration:none; padding:6px 12px; 
                      border-radius:6px; font-size:14px; font-weight:bold; transition:0.3s;"
               onmouseover="this.style.background='#000000ff'; this.style.color='#fc9d22';"
             onmouseout="this.style.background='#fc9d22'; this.style.color='#000';">
               Reject
            </a>
          <?php
          }
          else if($data['req_status']==1) { echo "<span style='color:green; font-weight:bold;'>Accepted</span>"; }
          else if($data['req_status']==2) { echo "<span style='color:red; font-weight:bold;'>Rejected</span>"; }
          else if($data['req_status']==3) { echo "<span style='color:#555; font-weight:bold;'>Reached</span>"; }
          else if($data['req_status']==4) { echo "<span style='color:#555; font-weight:bold;'>Work Completed</span>"; }
          else if($data['req_status']==5) { echo "<span style='color:#fc9d22; font-weight:bold;'>Payment Pending</span>"; }
          else if($data['req_status']==6) { echo "<span style='color:green; font-weight:bold;'>Payment Completed</span>"; }
          ?>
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
