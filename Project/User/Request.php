<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

if(isset($_POST['txt_Request']))
{
	$location=$_POST['txt_Location'];
    $content=$_POST['txt_content'];
	$vid=$_POST['Vehicletype'];
	$inqry="insert into tbl_request(req_content,vehicletype_id,mechanicshop_id,req_date,user_id,req_location) values('".$content."','".$vid."','".$_GET['mid']."',curdate(),'".$_SESSION['uid']."','".$location."')";
	if($conn->query($inqry))
	{
		?>
        <script>
		alert("Requested");
		window.location="MyRequest.php";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Request</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<style>
    body {
        background-color: #000;
        color: #fff;
    }
    h4 {
        color: #fc9d22;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }
    .card {
        background-color: #111;
        border: 1px solid #fc9d22;
        border-radius: 12px;
        padding: 20px;
        color: #fff;
        max-width: 600px;
        margin: auto;
        margin-top: 40px;
    }
    .form-control, select, textarea {
        background-color: #000;
        border: 1px solid #fc9d22;
        color: #fff;
        border-radius: 8px;
    }
    .form-control:focus, select:focus, textarea:focus {
        outline: none;
        border: 1px solid #e38a1f;
        box-shadow: none;
    }
    label {
        color: #fc9d22;
        font-weight: 500;
    }
    .btn-primary {
        background-color: #fc9d22;
        border: none;
        color: #000;
        font-weight: bold;
        border-radius: 8px;
        padding: 8px 18px;
    }
    .btn-primary:hover {
        background-color: #e38a1f;
    }
</style>
</head>

<body>
    <div class="container">
        <div class="card shadow-lg">
            <h4>Send Request</h4>
            <form method="post" action="">
                <div class="form-group">
                    <label for="txt_Location">Location </label>
                    <textarea name="txt_Location" id="txt_Location" class="form-control" rows="5" placeholder="eg:nearest landmark,street no.,nearest bldg.no.,etc..." required></textarea>
                </div>
                <div class="form-group">
                    <label for="txt_content">Content </label>
                    <textarea name="txt_content" id="txt_content" class="form-control" rows="5" placeholder="Enter your request..." required></textarea>
                </div>
                <div class="form-group">
                    <label for="Vehicletype">Vehicle Type</label>
                    <select name="Vehicletype" id="Vehicletype" class="form-control" required>
                        <option value="" selected disabled>Select</option>
                        <?php
                        $select="select * from tbl_vehicletype";
                        $res=$conn->query($select);
                        while($data=$res->fetch_assoc())
                        {
                        ?>
                        <option value="<?php echo $data['vehicle_id'] ?>"><?php echo $data['vehicle_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="text-center">
                    <input type="submit" name="txt_Request" id="txt_Request" value="Request" class="btn btn-primary" />
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
include('Foot.php');
?>
