
<?php require_once('../../config.php'); ?>


<?php

  if(isset($_POST['cust_id'])) {

    $emp = $_POST['cust_id'];

       $sql = "SELECT x.firm, y.id as `yid`, z.loc as `zloc` from rtl_add_retailer x, rtl_route y, rtl_mid_loc z where x.route= y.unique_id and  x.location = z.id and x.firm_type='Retailer' and x.id=".$emp;

  

    $res = mysqli_query($con, $sql);



      if(mysqli_num_rows($res) > 0) {

        while($row = mysqli_fetch_object($res)) {

          echo $row->yid.'*'.$row->zloc;

        }

    } 

  }



  

?>


