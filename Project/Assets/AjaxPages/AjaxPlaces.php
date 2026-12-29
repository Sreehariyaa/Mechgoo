<option value="">--SELECT</option>
<?php
include("../Connections/Connection.php");

$selQry="select * from tbl_place where district_id='".$_GET['did']."'";
$row=$conn->query($selQry);
while($data=$row->fetch_assoc())
{
	?>
    <option value="<?php echo $data['place_id']?>"><?php echo $data['place_name']?></option>
    <?php
}

?>