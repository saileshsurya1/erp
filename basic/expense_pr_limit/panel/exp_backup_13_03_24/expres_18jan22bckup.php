
<?php require_once('../../config.php'); ?>

<?php
  if(isset($_POST['exp'])) {

    $exp = $_POST['exp'];

    $sql = mysqli_query($con,"SELECT lnkwith,col_nm from fin_grouping_subtype where `id`='$exp'");

    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
   if($col_nm!='')
    {
       $qury=mysqli_query($con,"select id,$col_nm from $lnkwith");
       ?>
      <option value=''>--SELECT--</option>";
      <?php  while($row = mysqli_fetch_object($qury)) 
       {
          echo "<option value='".$row->id."'>".$row->$col_nm."</option>";
       }
    }else
    {
      echo "<option value='0'>NA</option>";
    }
  }
?>