<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
$dname="";
$did="";
if(isset($_POST["btn_submit"]))
{
	$Districtname=$_POST["txt_name"];
	$did = $_POST['txt_id'];
	if($did == "")
	{
		$instqry="insert into tbl_district(district_name) values('".$Districtname."')";
		if($conn->query($instqry))
		{
			?>
			<script>
			   alert("Inserted");
			   window.location="District.php";
			 </script>
			 <?php
		}
	}
	else
	{
		$UpQry="update tbl_district set district_name='".$Districtname."' where district_id='".$did."'";
		if($conn->query($UpQry))
		{
			?>
			<script>
			   alert("Updated");
			   window.location="District.php";
			 </script>
			 <?php
		}
	}
}

if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where district_id='".$_GET['did']."' ";
	if($conn->query($delQry))
	{
		?>
		<script>
		   alert("Deleted");
		   window.location="District.php";
		 </script>
		 <?php
	}
}

if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_district where district_id='".$_GET['eid']."'";
	$row=$conn->query($SelQry);
	$editdata=$row->fetch_assoc();
	$dname=$editdata['district_name'];
	$did=$editdata['district_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>District Management</title>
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
        width: 70%;
        margin: 30px auto;
        background: #1a1a1a;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }
    form {
        margin-bottom: 30px;
    }
    label {
        font-weight: bold;
        color: #fc9d22;
    }
    input[type="text"] {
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
    <h2>District Management</h2>
    <div class="container">
        <form method="post" action="">
            <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>"/>
            <label for="txt_name">District Name</label><br>
            <input type="text" name="txt_name" id="txt_name" required value="<?php echo $dname?>"/><br>
            <input type="submit" name="btn_submit" value="Submit"/>
        </form>

        <table border="1">
            <tr>
                <th>Sl No.</th>
                <th>District</th>
                <th>Action</th>
            </tr>
            <?php
            $i=0;
            $select="select * from tbl_district";
            $res=$conn->query($select);
            while($data=$res->fetch_assoc())
            {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td>
                        <a href="District.php?did=<?php echo $data['district_id']?>">Delete</a> | 
                        <a href="District.php?eid=<?php echo $data['district_id']?>">Edit</a>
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
