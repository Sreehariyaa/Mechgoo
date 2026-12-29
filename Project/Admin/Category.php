<?php
include("../Assets/Connections/Connection.php");
if(isset($_POST['btn_submit']))
{
	$categoryname=$_POST["txt_category"];
	$instqry="insert into tbl_category(category_name) values('".$categoryname."')";
	if($conn->query($instqry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Category.php";
		</script>
		<?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; dcharset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="3" align="center">
    <tr>
      <td>Category</td>
      <td><label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit"/></td>
    </tr>
  </table>
  <p>&nbsp;<p>
  <table width="200" border="1" align="center">
    <tr>
      <td>Sl No.</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$select="select * from tbl_category";
	$res=$conn->query($select);
	while($data=$res->fetch_assoc())
	{
		$i++;
    ?>
	<tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data["category_name"];?></td>
      <td><a href="Category.php"</td>
    </tr>
    <?php
    }
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>