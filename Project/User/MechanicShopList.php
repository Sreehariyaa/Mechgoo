<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MechanicShop List</title>
<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #000;
    color: #fff;
    margin: 0;
  }

  h1 {
    text-align: center;
    color: #fc9d22;
    margin-bottom: 30px;
  }

  form {
    max-width: 1000px;
    margin: 0 auto;
    background: #19191f;
    border: 2px solid #fc9d22;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.4);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
  }

  table th, table td {
    border: 1px solid #fc9d22;
    padding: 10px;
    text-align: center;
    vertical-align: middle;
  }

  table th {
    background: #fc9d22;
    color: #000;
    font-weight: bold;
  }

  select {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #fc9d22;
    background: #000;
    color: #fff;
    width: 180px;
  }

  select:focus {
    outline: none;
    border-color: #fff;
  }

  img {
    border-radius: 8px;
    border: 2px solid #fc9d22;
  }

  .btn {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s ease;
  }

  .btn-request {
    background: #fc9d22;
    color: #000;
  }

  .btn-request:hover {
    background: #fff;
    color: #000;
  }

</style>
</head>

<body>
  <h1>Mechanic Shop List</h1>
  <form action="" method="post">

    <!-- Filter Section -->
    <table>
      <tr>
        <th>DISTRICT</th>
        <td>
          <select name="district" id="district" onChange="getPlace(this.value)">
            <option selected="selected">Select</option>
            <?php
              $select="select * from tbl_district";
              $res=$conn->query($select);
              while($data=$res->fetch_assoc()) {
            ?>
              <option value="<?php echo $data['district_id'] ?>">
                <?php echo $data['district_name'] ?>
              </option>
            <?php } ?>
          </select>
        </td>
        <th>PLACE</th>
        <td>
          <select name="place" id="place" onChange="getmech(this.value)">
            <option value="">Select</option>
          </select>
        </td>
      </tr>
    </table>

    <!-- Mechanic Shops -->
    <table id="mechdata">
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
        inner join tbl_district d on p.district_id=d.district_id 
        where mechshop_status=1";
      $res=$conn->query($select);
      while($data = $res->fetch_assoc()) {
        $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td>
          <img width="120" height="120" src="../Assets/Files/MechDocs/<?php echo $data["mechshop_logo"]; ?>" />
        </td>
        <td><?php echo $data["mechshop_name"]; ?></td>
        <td><?php echo $data["mechshop_contact"]; ?></td>
        <td><?php echo $data["mechshop_address"]; ?></td>
        <td><?php echo $data["mechshop_email"]; ?></td>
        <td><?php echo $data["district_name"]; ?></td>
        <td><?php echo $data["place_name"]; ?></td>
        <td>
          <a href="Request.php?mid=<?php echo $data['mechshop_id'];?>" class="btn btn-request">Request</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </form>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
    function getPlace(did) {
        $.ajax({
            url:"../Assets/AjaxPages/AjaxPlaces.php?did="+did,
            success: function(html){
                $("#place").html(html);
            }
        });
    }
    function getmech(mid) {
        $.ajax({
            url:"../Assets/AjaxPages/AjaxMech.php?mid="+mid,
            success: function(html){
                $("#mechdata").html(html);
            }
        });
    }
</script>
</body>
<?php
include('Foot.php');
?>
