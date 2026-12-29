<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

if(isset($_GET['sid'])) {	
	$upqr="UPDATE tbl_request SET staff_id='".$_GET['sid']."' WHERE req_id=".$_GET['rid'];
	if($conn->query($upqr)) {
		$Accept= "UPDATE tbl_request SET req_status=1 WHERE req_id=".$_GET['rid'];
		$conn->query($Accept);
		?>
		<script>
		alert("Staff Assigned");
		window.location="ViewRequest.php?rid=<?php echo $_GET['rid']?>";
		</script>
		<?php
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Staff</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000; /* Primary */
        color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        color: #fc9d22; /* Secondary */
        margin: 20px 0;
    }

    .staff-card {
        width: 95%;
        max-width: 1100px;
        margin: 20px auto;
        border: 2px solid #fc9d22;
        border-radius: 12px;
        background: #111;
        box-shadow: 0 4px 12px rgba(0,0,0,0.7);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 14px;
        border-bottom: 1px solid #333;
        text-align: center;
    }

    th {
        background: #fc9d22;
        color: #111;
        font-weight: bold;
    }

    tr:hover {
        background: #1c1c1c;
    }

    img {
        width: 100px;
        height: 100px;
        border-radius: 8px;
        border: 2px solid #fc9d22;
    }

    .btn {
        display: inline-block;
        background: #fc9d22;
        color: #111;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 6px;
        transition: 0.3s;
        font-weight: bold;
    }

    .btn:hover {
        background: #fff;
        color: #111;
    }
</style>
</head>
<body>

<h1>Assign Staff</h1>

<div class="staff-card">
    <table>
        <tr>
            <th>SL NO</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>CONTACT</th>
            <th>PHOTO</th>
            <th>ACTION</th>
        </tr>
        <?php
        $i=1;
        $select= "SELECT * FROM tbl_staff WHERE mechshop_id='".$_SESSION['mid']."'";
        $res=$conn->query($select);
        while($data = $res->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $i++ ?></td>
            <td><?php echo $data["staff_name"]; ?></td>
            <td><?php echo $data["staff_email"]; ?></td>
            <td><?php echo $data["staff_contact"]; ?></td>
            <td>
                <img src="../Assets/Files/MechDocs/<?php echo $data["staff_photo"];?>" alt="Staff Photo">
            </td>
            <td>
                <a class="btn" href="AssignStaff.php?sid=<?php echo $data['staff_id']?>&rid=<?php echo $_GET['rid']?>">Assign</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
