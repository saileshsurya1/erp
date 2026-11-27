<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#proid').DataTable();


});
</script> 
<?php if ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '316') { ?>

        <div class="tab-pane fade in" id="tab_default3">
            <div class="col-lg-12 col-md-12">
          <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered tbl" id="proid">
                <thead> 
                    <tr> 
                        <th>Sl. No</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>DR No</th>
                        <th>Name</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Operations</th>  
                    </tr> 
                </thead> 
                <tbody>

                    <?php
                        if($_SESSION['ERP_SESS_ID'] == '16'|| $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '316'){

                            $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`first_stg_apv` = '0' AND y.`secnd_stg_apv` = '0' ORDER BY y.`id` DESC";
                            $result = mysqli_query($con,$test);

                        }elseif($_SESSION['ERP_SESS_ID'] == '1'|| $_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '316'){
                            
                            $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`first_stg_apv` = '1' AND y.`secnd_stg_apv` = '0' ORDER BY y.`id` DESC";
                            $result = mysqli_query($con,$test);
                        }

                        $cnt = 1;
                        while($fetchp=mysqli_fetch_object($result))
                        { 
                    ?>
                    <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td><?php echo $fetchp->dr_no; ?></td>
                        <td><?php echo $fetchp->drawing_name; ?></td>
                        <td>
                            <a href="downloaddrwng.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->draw_attach; ?>"><?php echo $fetchp->draw_attach; ?></a>
                        </td>
                        <td>
                            <?php
                                $fstapv = $fetchp->first_stg_apv;
                                $scndapv = $fetchp->secnd_stg_apv;

                                if($fstapv == '0' && $scndapv == '0'){
                                    echo "<b style='color:red;'>" ."Pending". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '0'){
                                    echo "<b style='color:orange;'>" . "Waiting for 2nd stage approval". "</b>";
                                }else{
                                    echo "<b style='color:green;'>" . "Approved" ."</b>";
                                } 
                            ?>
                        </td>
                        <td nowrap>
                            <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_drwng_apv.php?id=<?php echo $fetchp->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
                        </td>
                    </tr>

                    <?php $cnt++; } ?>
                </tbody>
            </table>
           
 </div>
               </div>

          </div>
<?php } ?>