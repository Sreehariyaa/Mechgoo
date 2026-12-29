<?php
include("../Assets/Connections/Connection.php");
include('Head.php');

$SelQry="select * from tbl_staff where staff_id='".$_SESSION['sid']."'";
$res=$conn->query($SelQry);
$data=$res->fetch_assoc();

if(isset($_POST['btn_update']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];

	$photo=$_FILES['img_photo']['name'];
	$temp=$_FILES['img_photo']['tmp_name'];

	if($photo!="") {
		move_uploaded_file($temp,"../Assets/Files/MechDocs/".$photo);
		$UpQry="update tbl_staff set staff_name='".$name."',staff_email='".$email."',staff_contact='".$contact."',staff_photo='".$photo."' where staff_id='".$_SESSION['sid']."'";
	} else {
		$UpQry="update tbl_staff set staff_name='".$name."',staff_email='".$email."',staff_contact='".$contact."' where staff_id='".$_SESSION['sid']."'";
	}

	if($conn->query($UpQry))
	{
		?>
		<script>
		alert("Profile Updated");
		window.location="MyProfile.php";
		</script>
		<?php
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Edit Profile</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<style>
    body {
        background-color: #000;
        color: #fff;
    }
    h3 {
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
        max-width: 550px;
        margin: auto;
        margin-top: 50px;
    }
    label {
        color: #fc9d22;
        font-weight: 500;
    }
    .form-control {
        background-color: #000;
        border: 1px solid #fc9d22;
        color: #fff;
        border-radius: 8px;
    }
    .form-control:focus {
        border-color: #e38a1f;
        box-shadow: none;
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
            <h3>Edit Profile</h3>
            <form action="" method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="txt_name">Name</label>&nbsp;&nbsp;&nbsp;
                    <input type="text" name="txt_name" id="txt_name" 
                           class="form-control"
                           required 
                           placeholder="Enter Your Name"
                           title="Name allows only alphabets, spaces, and must start with a capital letter" 
                           pattern="^[A-Z]+[a-zA-Z ]*$"
                           value="<?php echo $data['staff_name'];?>" />
                </div>

                <div class="form-group">
                    <label for="txt_email">Email</label>&nbsp;&nbsp;&nbsp;
                    <input type="email" name="txt_email" id="txt_email" 
                           class="form-control" 
                           required 
                           value="<?php echo $data['staff_email'];?>" />
                </div>

                <div class="form-group">
                    <label for="txt_contact">Contact</label>&nbsp;&nbsp;&nbsp;
                    <input type="text" name="txt_contact" id="txt_contact" 
                           class="form-control"
                           required 
                           pattern="[6-9]{1}[0-9]{9}" 
                           title="Phone number must start with 6-9 and be 10 digits long"
                           value="<?php echo $data['staff_contact'];?>" />
                </div>

                <div class="form-group">
                    <label for="img_photo">Photo</label>&nbsp;&nbsp;&nbsp;<br>
                    <!--<img src="../Assets/Files/MechDocs/<?php echo $data['staff_photo'];?>" 
                         alt="Profile Photo" width="100"  height="100" class="mb-2 rounded"  >-->
                    <input type="file" name="img_photo" id="img_photo" class="form-control" />
                </div>

                <div class="text-center">
                    <input type="submit" name="btn_update" id="btn_update" value="Update" class="btn btn-primary" />
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
include('Foot.php');
?>
