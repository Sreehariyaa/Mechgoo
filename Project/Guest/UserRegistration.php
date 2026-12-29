<?php
include("../Assets/Connections/Connection.php");

if(isset($_POST['btn_submit']))
{
	$usrname=$_POST['txt_name'];
	$usremail=$_POST['txt_email'];
	$usrcontact=$_POST['txt_contact'];
	$usrpassword=$_POST['txt_password'];
	$usrphoto=$_FILES['file_photo']['name'];
	$tmp=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tmp,"..//Assets/Files/Mechdocs/".$usrphoto);
	
	$SelQryU="select * from tbl_user where user_email='".$usremail."' ";
    $resU = $conn->query($SelQryU);

    $SelQry="select * from tbl_mechanicshop where mechshop_email='".$usremail."'";
    $res = $conn->query($SelQry);

    if($resU->num_rows>0 || $res->num_rows>0)
    {
		?>
        <script>
		   alert("Email Already Exists");
		   window.location="UserRegistration.php";
		</script>
        <?php
    }
    else
    {
		$instqry="insert into tbl_user(user_name,user_email,user_contact,user_photo,user_password) values('".$usrname."','".$usremail."','".$usrcontact."','".$usrphoto."','".$usrpassword."')";
		if($conn->query($instqry))
		{
			?>
			<script>
				alert("Inserted");
				window.location="../index.php";
			</script>
			<?php
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>User Registration</title>
<link rel="shortcut icon" href="../Assets\Templates\Main\images\favicon.png" />
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000000;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }
    .form-container {
        background: #111;
        padding: 30px;
        border-radius: 12px;
        width: 420px;
        box-shadow: 0 0 15px rgba(252, 157, 34, 0.8);
    }
    .form-container h2 {
        text-align: center;
        color: #fc9d22;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #fc9d22;
    }
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #fc9d22;
        border-radius: 6px;
        background: #222;
        color: white;
    }
    .form-group input[type="file"] {
        padding: 5px;
    }
    .form-group input:focus {
        outline: none;
        border-color: #ffffff;
    }
    .submit-btn {
        width: 100%;
        background: #fc9d22;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        color: black;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .submit-btn:hover {
        background: white;
        color: #000;
    }
</style>
</head>
<body>
    <div class="form-container">
        <h2>User Registration</h2>
        <form action="" method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label for="txt_name">Name</label>
                <input type="text" name="txt_name" id="txt_name" required
                placeholder="Enter Your Name"  
                title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" 
                pattern="^[A-Z]+[a-zA-Z ]*$"/>
            </div>

            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" name="txt_email" id="txt_email" required/>
            </div>

            <div class="form-group">
                <label for="txt_contact">Contact</label>
                <input type="text" name="txt_contact" id="txt_contact" required
                pattern="[6-9]{1}[0-9]{9}" 
                title="Phone number with 6-9 and remaining 9 digit with 0-9"/>
            </div>

            <div class="form-group">
                <label for="file_photo">Photo</label>
                <input type="file" name="file_photo" id="file_photo" required/>
            </div>

            <div class="form-group">
                <label for="txt_password">Password</label>
                <input type="password" name="txt_password" id="txt_password" required
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"/>
            </div>

            <button type="submit" name="btn_submit" class="submit-btn">Submit</button>
        </form>
    </div>
</body>
</html>
