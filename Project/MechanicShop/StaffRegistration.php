<?php
include("../Assets/Connections/Connection.php");
$id="";
include('Head.php');

if(isset($_POST['btn_submit']))
{		
    $photo=$_FILES['img_photo']['name'];
    $temp=$_FILES['img_photo']['tmp_name'];
    move_uploaded_file($temp,"../Assets/Files/MechDocs/".$photo);

    $staff_name=$_POST['txt_name'];
    $staff_email=$_POST['txt_email'];
    $staff_contact=$_POST['txt_contact'];
    $staff_password=$_POST['txt_password'];

    $insqry="insert into tbl_staff(staff_name,staff_email,staff_contact,
    staff_photo,staff_password,mechshop_id) 
    values('".$staff_name."','".$staff_email."','".$staff_contact."','".$photo."','".$staff_password."','".$_SESSION['mid']."')";
    
    if($conn->query($insqry))
    {
        ?>
        <script>
        alert("Inserted");
        window.location="StaffRegistration.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Staff Registration</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f4f6f9; margin:0; ">

<!-- Form Container -->
<div style="max-width:600px; margin:30px auto; background:#111; padding:30px; 
            border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.15); 
            border-top:5px solid black; border:2px solid #fc9d22">

  <h2 style="text-align:center; color:#fc9d22; margin-bottom:25px;">STAFF REGISTRATION</h2>

  <form action="" method="post" enctype="multipart/form-data">

    <div style="margin-bottom:15px;">
      <label style="display:block; font-weight:bold; color:#fc9d22;">Name</label>
      <input type="text" name="txt_name" id="txt_name" required placeholder="Enter Your Name" 
             pattern="^[A-Z]+[a-zA-Z ]*$"
             title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
             style="width:100%; padding:10px; border:1px solid ##fc9d22; border-radius:6px;">
    </div>

    <div style="margin-bottom:15px;">
      <label style="display:block; font-weight:bold; color:#fc9d22;">Email</label>
      <input type="email" name="txt_email" id="txt_email" required
             style="width:100%; padding:10px; border:1px solid #fc9d22; border-radius:6px;">
    </div>

    <div style="margin-bottom:15px;">
      <label style="display:block; font-weight:bold; color:#fc9d22;">Contact</label>
      <input type="text" name="txt_contact" id="txt_contact" required 
             pattern="[6-9]{1}[0-9]{9}" 
             title="Phone number with 6-9 and remaing 9 digit with 0-9"
             style="width:100%; padding:10px; border:1px solid #fc9d22; border-radius:6px;">
    </div>

    <div style="margin-bottom:15px;">
      <label style="display:block; font-weight:bold; color:#fc9d22;">Photo</label>
      <input type="file" name="img_photo" id="img_photo" required
             style="width:100%; padding:8px; border:1px solid #fc9d22; border-radius:6px; background:#fafafa;">
    </div>

    <div style="margin-bottom:20px;">
      <label style="display:block; font-weight:bold; color:#fc9d22;">Password</label>
      <input type="password" name="txt_password" id="txt_password" required
             pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
             title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
             style="width:100%; padding:10px; border:1px solid #fc9d22; border-radius:6px;">
    </div>

    <div style="text-align:center;">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit"
             style="background:#fc9d22; color:#ffffff; border:none; padding:10px 20px; 
                    border-radius:6px; font-size:16px; cursor:pointer; transition:0.3s;"
             onmouseover="this.style.background='#000000ff'; this.style.color=' #fc9d22';" 
             onmouseout="this.style.background='#fc9d22'; this.style.color='#000000ff';"/>
    </div>
  </form>
</div>

<!-- Staff List -->
<div style="max-width:900px; margin:40px auto; background:#111; padding:20px; border-radius:10px; 
            box-shadow:0 4px 12px rgba(0,0,0,0.15); border:1px solid #fc9d22">

  <h2 style="text-align:center; color:#fc9d22; margin-bottom:20px;">Registered Staff</h2>
  <table style="width:100%; border-collapse:collapse; text-align:center;">
    <tr style="background:#fc9d22; color:#000;">
      <th style="padding:10px; border:1px solid #ddd;">SL NO</th>
      <th style="padding:10px; border:1px solid #ddd;">Name</th>
      <th style="padding:10px; border:1px solid #ddd;">Email</th>
      <th style="padding:10px; border:1px solid #ddd;">Contact</th>
      <th style="padding:10px; border:1px solid #ddd;">Photo</th>
      <th style="padding:10px; border:1px solid #ddd;">Action</th>
    </tr>
    <?php
    $i=1;
    $select= "SELECT * FROM tbl_staff where mechshop_id='".$_SESSION['mid']."'";
    $res=$conn->query($select);
    while($data = $res->fetch_assoc())
    {
    ?>
    <tr style="background:#111; color:#ffffff;">
      <td style="padding:10px; border:1px solid #ddd;"><?php echo $i++ ?></td>
      <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["staff_name"]; ?></td>
      <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["staff_email"]; ?></td>
      <td style="padding:10px; border:1px solid #ddd;"><?php echo $data["staff_contact"]; ?></td>
      <td style="padding:10px; border:1px solid #ddd;">
        <img width="80" height="80" style="border-radius:50%; border:2px solid black;"
             src="../Assets/Files/MechDocs/<?php echo $data["staff_photo"]; ?>" />
      </td>
      <td style="padding:10px; border:1px solid #ddd; color:black;">—</td>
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
