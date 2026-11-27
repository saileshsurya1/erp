<?php include("../config.php"); ?>

<?php
  $id = $_POST['vid'];
    $vlid = $_POST['vlid'];

if(isset($_POST['vid'])) {
   
    $sql =  mysqli_query($con,"SELECT habitatname  FROM `prj_order_add` WHERE  vid = $id AND status='1'");

   
    while($row = mysqli_fetch_object($sql))
    {

      $get_habdata[] = $row->habitatname;
    }

   $sql1 = mysqli_query($con,"SELECT habitatname  FROM  `main_prj_add`  WHERE  vid = $vlid AND status='1'");
          echo "<option value=''>Select Habitat</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_habdata[] = $rows->habitatname;
    }

  foreach($get_habdata as $val)

  {

    echo "<option value='$val'> $val</option>";
  }

  

} 

  

?>
