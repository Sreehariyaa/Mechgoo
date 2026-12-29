<?php
include("../Assets/Connections/Connection.php");
include('Head.php');
if(isset($_POST['btn_submit'])) {
    $Amount=$_POST['txt_amount'];
    $upqry="UPDATE tbl_request SET req_status=5, req_amount='".$Amount."' WHERE req_id='".$_GET['payid']."'";
    if($conn->query($upqry)) {
        ?>
        <script>
        alert("Amount updated");
        window.location="ViewRequest.php";
        </script>
        <?php
    }
}
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #000;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        color: #fc9d22;
        margin: 20px 0;
    }

    table {
        width: 450px;
        margin: 20px auto;
        border: 2px solid #fc9d22;
        border-collapse: collapse;
        background: #111;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.7);
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #333;
    }

    td.label {
        font-weight: bold;
        color: #fc9d22;
        width: 40%;
    }

    td.value {
        text-align: left;
    }

    input[type="text"] {
        width: 95%;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #fc9d22;
        outline: none;
        background: #222;
        color: #fff;
    }

    input[type="text"]:focus {
        border-color: #fff;
    }

    .btn {
        background: #fc9d22;
        color: #111;
        font-weight: bold;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #fff;
        color: #111;
    }

    .btn-row {
        text-align: center;
        background: #1a1a1a;
    }
</style>

<h1>Update Amount</h1>

<form id="form1" name="form1" method="post" action="">
  <table>
    <?php
    $select="SELECT * FROM tbl_request r
       INNER JOIN tbl_user u ON u.user_id=r.user_id
       INNER JOIN tbl_vehicletype v ON v.vehicle_id=r.vehicletype_id
       INNER JOIN tbl_staff s ON s.staff_id=r.staff_id
       WHERE req_id='".$_GET['payid']."'";
    $res=$conn->query($select);
    $data=$res->fetch_assoc();
    ?>
    <tr>
      <td class="label">Name</td>
      <td class="value"><?php echo $data['user_name']?></td>
    </tr>
    <tr>
      <td class="label">Content</td>
      <td class="value"><?php echo $data['req_content'] ?></td>
    </tr>
    <tr>
      <td class="label">Type</td>
      <td class="value"><?php echo $data['vehicle_name'] ?></td>
    </tr>
    <tr>
      <td class="label">Staff</td>
      <td class="value"><?php echo $data['staff_name'] ?></td>
    </tr>
    <tr>
      <td class="label">Amount</td>
      <td class="value">
        <input type="text" name="txt_amount" id="txt_amount" required />
      </td>
    </tr>
    <tr class="btn-row">
      <td colspan="2">
        <input type="submit" name="btn_submit" id="btn_submit" class="btn" value="Submit" />
      </td>
    </tr>
  </table>
</form>

<?php
include('Foot.php');
?>
