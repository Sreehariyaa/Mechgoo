<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$i=1;

// Status updates
if(isset($_GET['rchid'])) {
    $Reach= "Update tbl_request set req_status=3 where req_id=".$_GET['rchid'];
    if($conn->query($Reach)) {
        echo "<script>alert('Reached'); window.location='StaffViewRequest.php';</script>";
    }
}

if(isset($_GET['cid'])) {
    $complete= "Update tbl_request set req_status=4 where req_id=".$_GET['cid'];
    if($conn->query($complete)) {
        echo "<script>alert('Completed'); window.location='StaffViewRequest.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Requests</title>
</head>
<body style="font-family:Arial, sans-serif; background-color:#111; margin:0; padding:0; color:#fff;">

<h1 style="text-align:center; color:#fc9d22; margin:20px 0;">My Assigned Requests</h1>

<div style="display:flex; justify-content:center; padding:20px;">
    <div style="width:90%; max-width:1000px; background:#1a1a1a; border:2px solid #fc9d22; border-radius:12px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.6);">
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">SL NO</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">Content</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">Location</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">Vehicle Type</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">User</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">Date</th>
                <th style="padding:12px; border-bottom:1px solid #444; text-align:center; background-color:#fc9d22; color:#111; font-weight:bold;">Action</th>
            </tr>
            <?php
            $select = "SELECT * FROM tbl_request r 
            INNER JOIN tbl_user u ON r.user_id=u.user_id
            INNER JOIN tbl_vehicletype v ON r.vehicletype_id=v.vehicle_id
            WHERE staff_id='".$_SESSION['sid']."'";
            $res = $conn->query($select);

            while($data = $res->fetch_assoc()) {
            ?>
            <tr style="text-align:center;" onmouseover="this.style.backgroundColor='#222';" onmouseout="this.style.backgroundColor='transparent';">
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $i++ ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $data["req_content"]; ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $data["req_location"]; ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $data["vehicle_name"]; ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $data["user_name"]; ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;"><?php echo $data["req_date"]; ?></td>
                <td style="padding:12px; border-bottom:1px solid #444;">
                    <?php
                    if($data['req_status']==1) {
                        echo '<a href="StaffViewRequest.php?rchid='.$data['req_id'].'" style="display:inline-block; background:#fc9d22; color:#111; text-decoration:none; padding:6px 14px; border-radius:6px; font-weight:bold;">Reached</a>';
                    } else if($data['req_status']==2) {
                        echo '<span style="font-weight:bold; color:#fc9d22;">Rejected</span>';
                    } else if($data['req_status']==3) {
                        echo '<a href="StaffViewRequest.php?cid='.$data['req_id'].'" style="display:inline-block; background:#fc9d22; color:#111; text-decoration:none; padding:6px 14px; border-radius:6px; font-weight:bold;">Completed</a>';
                    } else if($data['req_status']==4) {
                        echo '<span style="font-weight:bold; color:#fc9d22;">Completed</span>';
                    } else if($data['req_status']==5) {
                        echo '<span style="font-weight:bold; color:#fc9d22;">Payment Pending</span>';
                    }
                    ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>

<?php
include('Foot.php');
?>
