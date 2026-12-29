<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Request</title>
<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #000;
    color: #fff;
    margin: 0;
    
  }

  h1 {
    text-align: center;
    color: #fc9d22;
    margin-bottom: 30px;
  }

  form {
    max-width: 1000px;
    margin: 0 auto;
    background: #19191f;
    border: 2px solid #fc9d22;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.4);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
  }

  table th, table td {
    border: 1px solid #fc9d22;
    padding: 10px;
    text-align: center;
    vertical-align: middle;
  }

  table th {
    background: #fc9d22;
    color: #000;
    font-weight: bold;
  }

  .status {
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 6px;
  }

  .pending { color: #ffcc00; }
  .accepted { color: #00ff7f; }
  .rejected { color: #ff4444; }
  .reached { color: #1e90ff; }
  .completed { color: #aaa; }
  .payment { color: #fc9d22; }

  .btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s ease;
    margin: 4px 0;
  }

  .btn-action {
    background: #fc9d22;
    color: #000;
  }

  .btn-action:hover {
    background: #fff;
    color: #000;
  }
</style>
</head>

<body>
  <h1>My Requests</h1>
  <form id="form1" name="form1" method="post" action="">
    <table>
      <tr>
        <th>Sl.No</th>
        <th>Content</th>
        <th>Vehicle</th>
        <th>Date</th>
        <th>Shop</th>
        <th>Amount</th>
        <th>Action</th>
      </tr>
      <?php
      $i=0;
      $select= "SELECT * FROM tbl_request r
        inner join tbl_vehicletype v on v.vehicle_id=r.vehicletype_id
        inner join tbl_mechanicshop m on m.mechshop_id=r.mechanicshop_id
        inner join tbl_user u on u.user_id=r.user_id 
        where r.user_id='".$_SESSION['uid']."'";
      $res=$conn->query($select);
      while($data = $res->fetch_assoc()) {
        $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $data["req_content"]; ?></td>
        <td><?php echo $data["vehicle_name"]; ?></td>
        <td><?php echo $data["req_date"]; ?></td>
        <td><?php echo $data["mechshop_name"]; ?></td>
        <td>
          <?php 
            if($data['req_amount']=="") {
              echo "<span class='status pending'>Pending</span>";
            } else {
              echo $data['req_amount'];
            }
          ?>
        </td>
        <td>
          <?php
            if($data['req_status']==0) {
              echo "<span class='status pending'>Request Pending</span>";
            } else if($data['req_status']==1) {
              echo "<span class='status accepted'>Accepted</span>";
            } else if($data['req_status']==2) {
              echo "<span class='status rejected'>Rejected</span>";
            } else if($data['req_status']==3) {
              echo "<span class='status reached'>Reached</span>";
            } else if($data['req_status']==4) {
              echo "<span class='status completed'>Completed</span>";
            } else if($data['req_status']==5) {
              echo "<a href='Payment.php?rid=".$data['req_id']."' class='btn btn-action'>Pay Bill</a>";
            } else if($data['req_status']==6) {
              echo "<span class='status payment'>Payment Completed</span><br>";
              echo "<a href='Complaint.php?shid=".$data['mechshop_id']."' class='btn btn-action'>Complaint</a><br>";
              echo "<a href='Rating.php?shid=".$data['mechshop_id']."' class='btn btn-action'>Rate</a>";
            }
          ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </form>
</body>
</html>
<?php
include('Foot.php');
?>
