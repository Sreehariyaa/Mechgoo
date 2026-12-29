<?php
include("../Assets/Connections/Connection.php");

if(isset($_POST["btn_submit"]))
{
 $logo=$_FILES['file_logo']['name'];
 $temp=$_FILES['file_logo']['tmp_name'];
 move_uploaded_file($temp,"..//Assets/Files/Mechdocs/".$logo);
 $license=$_FILES['file_license']['name'];
 $tmp=$_FILES['file_license']['tmp_name'];
 move_uploaded_file($tmp,"..//Assets/Files/Mechdocs/".$license);

 $mechname=$_POST['txt_name'];
 $mechemail=$_POST['txt_email'];
 $mechcontct=$_POST['txt_contact'];
 $mechaddrs=$_POST['txt_address'];
 $mechpass=$_POST['txt_password'];
 $place=$_POST['sel_place'];

 $SelQryU="select * from tbl_user  where user_email='".$mechemail."' ";
 $resU = $conn->query($SelQryU);

 $SelQry="select * from tbl_mechanicshop  where mechshop_email='".$mechemail."'";
 $res = $conn->query($SelQry);

 if($resU->num_rows>0 || $res->num_rows>0)
 {
	 ?>
        <script>
		   alert("Email Already Exist");
		   window.location="Mechanicshop.php";
		</script>
     <?php
 }
 else
 {
	$instqry="insert into tbl_mechanicshop(mechshop_name,mechshop_email,mechshop_contact,mechshop_address,mechshop_logo,mechshop_license,mechshop_password,place_id) values('".$mechname."','".$mechemail."','".$mechcontct."','".$mechaddrs."','".$logo."','".$license."','".$mechpass."','".$place."')";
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
<meta charset="utf-8">
<title>MechanicShop Registration</title>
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
        width: 450px;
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
    .form-group input, 
    .form-group select {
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
    .form-group input:focus, 
    .form-group select:focus {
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
        <h2>Mechanic Shop Registration</h2>
        <form action="" method="post" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="txt_name">Name</label>
                <input type="text" name="txt_name" id="txt_name" required 
                placeholder=""  
                title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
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
                <label for="txt_address">Address</label>
                <input type="text" name="txt_address" id="txt_address" required/>
            </div>

            <div class="form-group">
                <label for="file_logo">Logo</label>
                <input type="file" name="file_logo" id="file_logo" accept="image/*" required/>
            </div>

            <div class="form-group">
                <label for="file_license">License</label>
                <input type="file" name="file_license" id="file_license" required/>
            </div>

            <div class="form-group">
                <label for="sel_district">District</label>
                <select name="sel_district" id="sel_district" required onchange="getPlace(this.value)">
                    <option value="">Select</option>
                    <?php
                    $select="select * from tbl_district";
                    $res=$conn->query($select);
                    while($data=$res->fetch_assoc())
                    {
                    ?>
                    <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sel_place">Place</label>
                <select name="sel_place" id="sel_place" required>
                    <option value="">Select</option>
                </select>
            </div>

            <div class="form-group">
                <label for="txt_password">Password</label>
                <input type="password" name="txt_password" id="txt_password" required 
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
            </div>

            <button type="submit" name="btn_submit" class="submit-btn">Submit</button>
        </form>
    </div>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
    function getPlace(did) {
        $.ajax({
            url:"../Assets/AjaxPages/AjaxPlaces.php?did="+did,
            success: function(html){
                $("#sel_place").html(html);
            }
        });
    }
</script>
