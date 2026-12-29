<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

if(isset($_GET['aid']))
{
	$update="update tbl_mechanicshop set mechshop_status=1 where mechshop_id='".$_GET['aid']."'";
	if($row = $conn->query($update))
	{
     ?>
    <script>
	alert("Request Accepted");
	window.location="Mechaniclist.php";
	</script>
    <?php
	}
}

if(isset($_GET['rid']))
{
	$reject="update tbl_mechanicshop set mechshop_status=2 where mechshop_id='".$_GET['rid']."'";
	if($conn->query($reject))
	{
	?>
    <script>
	alert("Request Rejected");
	window.location="Mechaniclist.php";
	</script>
    <?php
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mechanic Shop Requests</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #111;
        margin: 0;
        padding: 0;
        color: white;
    }
    h2 {
        text-align: center;
        margin-top: 20px;
        color: #fc9d22;
    }
    .container {
        width: 90%;
        margin: 30px auto;
        background: #1a1a1a;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.6);
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #222;
        border-radius: 8px;
        overflow: hidden;
    }
    table th, table td {
        padding: 12px;
        text-align: center;
        vertical-align: middle;
    }
    table th {
        background: #fc9d22;
        color: black;
    }
    table tr:nth-child(even) {
        background: #2a2a2a;
    }
    table tr:nth-child(odd) {
        background: #1a1a1a;
    }
    img {
        border-radius: 6px;
        object-fit: cover;
    }
    .btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        margin: 2px;
        display: inline-block;
        transition: 0.3s;
    }
    .accept {
        background: #28a745;
        color: white;
    }
    .accept:hover {
        background: #218838;
    }
    .reject {
        background: #dc3545;
        color: white;
    }
    .reject:hover {
        background: #c82333;
    }
</style>
</head>
<body>
    <h2>Mechanic Shop Requests</h2>
    <div class="container">
        <form method="post" action="">
            <table>
                <tr>
                    <th>Sl No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Logo</th>
                    <th>License</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Status / Action</th>
                </tr>
                <?php
                $i=0;
                $select="SELECT * FROM tbl_mechanicshop m 
                INNER JOIN tbl_place p ON m.place_id=p.place_id
                INNER JOIN tbl_district d ON p.district_id=d.district_id";
                $res=$conn->query($select);
                while($data=$res->fetch_assoc())
                {
                    $i++; 
                ?>
                <tr>
                    <td><?php echo $i?></td>
                    <td><?php echo $data['mechshop_name']; ?></td>
                    <td><?php echo $data['mechshop_email']; ?></td>
                    <td><?php echo $data['mechshop_contact']; ?></td>
                    <td><?php echo $data['mechshop_address']; ?></td>
                    <td><img src="../Assets/Files/Mechdocs/<?php echo $data['mechshop_logo']; ?>" width="120" height="120"/></td>
                    <td><img src="../Assets/Files/Mechdocs/<?php echo $data['mechshop_license']; ?>" width="120" height="120"/></td>
                    <td><?php echo $data["district_name"];?></td>
                    <td><?php echo $data["place_name"];?></td>
                    <td>
                        <?php
                        if($data['mechshop_status']==0)
                        {
                        ?>
                            <a href="Mechaniclist.php?aid=<?php echo $data['mechshop_id'];?>" class="btn accept">Accept</a>
                            <a href="Mechaniclist.php?rid=<?php echo $data['mechshop_id'];?>" class="btn reject">Reject</a>
                        <?php
                        }
                        else if($data['mechshop_status']==1)
                        {
                            echo "<span style='color:#28a745;font-weight:bold;'>Accepted</span>";
                        }
                        else if($data['mechshop_status']==2)
                        {
                            echo "<span style='color:#dc3545;font-weight:bold;'>Rejected</span>";
                        }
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
