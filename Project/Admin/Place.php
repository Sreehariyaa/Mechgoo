<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$id="";
if(isset($_POST['btn_sub']))
{
	$placename=$_POST['txt_place'];
	$districtid=$_POST['sel_district'];
	$id=$_POST['txt_id'];
	if($id=="")
	{
		$insqry="insert into tbl_place(place_name,district_id) values('".$placename."','".$districtid."')";
		if($conn->query($insqry))
		{
			?>
			<script>
				alert("Inserted");
				window.location="Place.php";
			</script>
			<?php
		}
	}
	else
	{
		$UpQry="update tbl_place set place_name='".$placename."',district_id='".$districtid."' where place_id='".$id."'";
		if($conn->query($UpQry))
		{
			?>
			<script>
				alert("Updated");
				window.location="Place.php";
			</script>
			<?php
		}
	}
}

if(isset($_GET['id']))
{
	$delQry="delete from tbl_place where place_id='".$_GET['id']."'";
	if($conn->query($delQry))
	{
		?>
		<script>
			alert("Deleted");
			window.location="Place.php";
		</script>
		<?php
	}	
}

$pname="";
$pid="";
$disid="";
if(isset($_GET['eid']))
{
	$selqry="select * from tbl_place where place_id='".$_GET['eid']."'";
	$row=$conn->query($selqry);
	$editdata=$row->fetch_assoc();
	$pname=$editdata['place_name'];
	$pid=$editdata['place_id'];
	$disid=$editdata['district_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Place Management</title>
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
        width: 75%;
        margin: 30px auto;
        background: #1a1a1a;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }
    label {
        font-weight: bold;
        color: #fc9d22;
    }
    select, input[type="text"] {
        width: 90%;
        padding: 10px;
        border: 1px solid #fc9d22;
        border-radius: 6px;
        background: #111;
        color: white;
        margin-top: 5px;
    }
    input[type="submit"] {
        background: #fc9d22;
        color: black;
        border: none;
        padding: 10px 20px;
        margin-top: 15px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }
    input[type="submit"]:hover {
        background: white;
        color: #fc9d22;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #222;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }
    table th, table td {
        padding: 12px;
        text-align: center;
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
    table td a {
        color: #fc9d22;
        text-decoration: none;
        font-weight: bold;
        margin: 0 5px;
    }
    table td a:hover {
        color: white;
    }
</style>
</head>
<body>
    <h2>Place Management</h2>
    <div class="container">
        <form method="post" action="">
            <input type="hidden" name="txt_id" value="<?php echo $pid?>"/>

            <label for="sel_district">District</label><br>
            <select name="sel_district" id="sel_district" required>
                <option value="">-- Select District --</option>
                <?php
                $select="select * from tbl_district";
                $res=$conn->query($select);
                while($data=$res->fetch_assoc())
                {
                ?>
                <option value="<?php echo $data['district_id']?>" 
                <?php if($disid==$data['district_id']) { echo "selected"; } ?>>
                    <?php echo $data['district_name']?>
                </option>
                <?php
                }
                ?>
            </select><br><br>

            <label for="txt_place">Place</label><br>
            <input type="text" name="txt_place" id="txt_place" value="<?php echo $pname?>" required/><br>

            <input type="submit" name="btn_sub" value="Submit"/>
        </form>

        <table>
            <tr>
                <th>Sl No.</th>
                <th>District</th>
                <th>Place</th>
                <th>Action</th>
            </tr>
            <?php
            $i=0;
            $select="select * from tbl_place p, tbl_district d where p.district_id=d.district_id";
            $res=$conn->query($select);
            while($data=$res->fetch_assoc())
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $data['district_name'];?></td>
                <td><?php echo $data['place_name'];?></td>
                <td>
                    <a href="Place.php?id=<?php echo $data['place_id']?>">Delete</a> | 
                    <a href="Place.php?eid=<?php echo $data['place_id']?>">Edit</a>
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
