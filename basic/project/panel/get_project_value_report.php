
<?php require_once('../../config.php'); ?>



<?php if((isset($_POST['prid'])) && (!isset($_POST['to_dt']))){ ?>

  <?php
if(isset($_POST['prid'])){
          $p_id=$_POST['prid'];
          $ftqry = mysqli_fetch_query($con,"SELECT x.* FROM prj_valuation x, prj_project y, prj_subproject z WHERE x.`project_id`=y.`id` AND x.`subprj_id`=z.`id` GROUP BY x.`project_id`");
          $ftobj = mysqli_fetch_object($ftqry);
          
        }

?>