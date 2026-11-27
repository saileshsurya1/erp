<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['pnm'])) {
  $nm = $_POST['pnm'];
  $projctid = mysqli_query($con, "SELECT `id` FROM `prj_project` WHERE pname='$nm'");
  $prjid = mysqli_fetch_object($projctid);
  $sql = "SELECT * from prj_subproject where `pid`=".$prjid->id;
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {?>
     <option value=''>--SELECT SUB PROJECT--</option>
   <?php while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->spname."'>".$row->spname."</option>";
    }
  }
} 
?>