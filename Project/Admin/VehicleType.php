<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

$vname ="";
$vid="";

if(isset($_POST["btn_submit"]))
{
    $vehicle = $_POST["txt_type"];
    $vid=isset($_POST["vehicle_id"]) ? $_POST["vehicle_id"]:"";	
    
    if(empty($vid))
    {
      $instqry="insert into tbl_vehicletype(vehicle_name) values('".$vehicle."')";
      if($conn->query($instqry))
        {
             ?>
             <script>
                 alert("Inserted");
                 window.location="VehicleType.php";
             </script>
             <?php
        }
    }
    else
    {
        $updqry="update tbl_vehicletype set vehicle_name='".$vehicle."' where vehicle_id='".$vid."'";
        if($conn->query($updqry))
        {
            ?>
            <script>
                alert("Updated");
                window.location="VehicleType.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="delete from tbl_vehicletype where vehicle_id='".$_GET['did']."'";
    if($conn->query($delQry))
    {
        ?>
        <script>
            alert("Deleted");
            window.location="VehicleType.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selqry="select * from tbl_vehicletype where vehicle_id='".$_GET['eid']."'";
    $row=$conn->query($selqry);
    $editdata=$row->fetch_assoc();
    $vname=$editdata['vehicle_name'];
    $vid=$editdata['vehicle_id'];
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Vehicle Type</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #121212;
        margin: 0;
    
        color: white;
    }
    h2 {
        text-align: center;
        color: #fc9d22;
        margin-bottom: 20px;
    }
    form {
        width: 40%;
        margin: auto;
        background: #1e1e1e;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    }
    label {
        font-weight: bold;
        color: #fc9d22;
    }
    input[type="text"] {
        width: 100%;
        padding: 8px;
        margin-top: 6px;
        border: 1px solid #fc9d22;
        border-radius: 6px;
        background: #2a2a2a;
        color: white;
    }
    input[type="submit"] {
        background-color: #fc9d22;
        border: none;
        color: black;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 10px;
    }
    input[type="submit"]:hover {
        background-color: #e88a15;
    }
    table {
        width: 70%;
        margin: 30px auto;
        border-collapse: collapse;
        background: #1e1e1e;
        box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        border-radius: 10px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 15px;
        text-align: center;
    }
    th {
        background-color: #fc9d22;
        color: black;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #2a2a2a;
    }
    tr:nth-child(odd) {
        background-color: #1e1e1e;
    }
    tr:hover {
        background-color: #333333;
    }
    a {
        color: #fc9d22;
        font-weight: bold;
        text-decoration: none;
        margin: 0 5px;
    }
    a:hover {
        color: #ffffff;
    }
</style>
</head>

<body>
    <h2>Manage Vehicle Types</h2>
    <form id="form1" name="form1" method="post" action="">
        <label for="txt_type">Vehicle Type</label>
        <input type="text" name="txt_type" id="txt_type" value="<?php echo $vname ?>" required />
        <input type="hidden" name="vehicle_id" value="<?php echo $vid; ?>" />
        <div style="text-align:center;">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </div>
    </form>

    <table>
        <tr>
            <th>Sl No.</th>
            <th>Vehicle Type</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $select="select * from tbl_vehicletype";
        $res=$conn->query($select);
        while($data=$res->fetch_assoc())
        {
            $i++; 
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $data['vehicle_name']; ?></td>
            <td>
                <a href="VehicleType.php?eid=<?php echo $data["vehicle_id"]?>">Edit</a> | 
                <a href="VehicleType.php?did=<?php echo $data['vehicle_id']?>">Delete</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>

<?php
include('Foot.php');
?>
