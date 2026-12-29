<?php
include("../Connections/Connection.php");
 
?>
<style>
table th {
    background: #fc9d22;
    color: #000;
    font-weight: bold;
}
</style>
<table  align="center">
	<tr>
    <th>SL NO</th>
    <th>LOGO</th>
    <th>SHOP NAME</th>
    <th>CONTACT</th>
    <th>ADDRESS</th>
    <th>EMAIL</th>
    <th>DISTRICT</th>
    <th>PLACE</th>
    <th>ACTION</th>
  </tr>
   <?php
   $i=0;
  $select= "SELECT * FROM tbl_mechanicshop m 
  inner join tbl_place p on m.place_id=p.place_id
  inner join tbl_district d on p.district_id=d.district_id where m.place_id='".$_GET['mid']."'";
  $res=$conn->query($select);
  while($data = $res->fetch_assoc())
  {
	  $i++;
  ?>
  <tr id="mechdata">
    <td height="156"><?php echo $i; ?></td>
    <td><img width="150"  height="150" src="../Assets/Files/MechDocs/<?php echo $data["mechshop_logo"]; ?>" /></td>
    <td><?php echo $data["mechshop_name"]; ?></td>
    <td><?php echo $data["mechshop_contact"]; ?></td>
    <td><?php echo $data["mechshop_address"]; ?></td>
    <td><?php echo $data["mechshop_email"]; ?></td>
    <td><?php echo $data["district_name"]; ?></td>
    <td><?php echo $data["place_name"]; ?></td>
    <td><a href="Request.php?mid=<?php echo $data['mechshop_id'];?>" class="btn btn-request">Request</a></td>
  </tr>
  <?php
  }
?>
</table>