<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['org_id'])){

    $org_id = $_POST['org_id'];
    
}
if(isset($_POST['frmdate']) || isset($_POST['todate']) ){
$frmdate = $_POST['frmdate'];
$todate = $_POST['todate'];
}else{

    $frmdate = "";
    $todate  = "";
} 
?>
<script>
$(document).ready(function() { 
  startclock ();
  $('#tblid').DataTable();
})
</script>
<!-- <span style="float:right; padding-right:10px;">
                            <form method="post" class="form-inline" action="download_report.php"> 
  
                                    <input type="hidden" name="orgn" value="<?php echo $org_id;?>">
                                    <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 

                                </form> 

                </span> -->
                
                               

<div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped"  id="tblid">
                                        <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>TYPE</th>
                        <th>VALUE</th>
                        <!-- <th>DETAILS</th> -->
                      </tr> 
                    </thead> 
                        <tbody>
                            <?php
                            $i = 1;
                            $whr = "";
                             if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                                  $whr .= "AND z.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                                }
                            $sql = mysqli_query($con,"SELECT y.subtypenm,x.collt_deduction,x.id,SUM(x.amount) AS amt FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z,prj_billprint p WHERE x.collt_deduction=y.id AND x.unique_id=z.unique_id AND z.bill_id=p.id AND p.orgn='$org_id' AND p.coll_status ='1'AND y.id NOT IN('10','59') $whr GROUP BY x.collt_deduction");
                           // echo"SELECT y.subtypenm,x.collt_deduction,x.id,SUM(x.amount) AS amt FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z,prj_billprint p WHERE x.collt_deduction=y.id AND x.unique_id=z.unique_id AND z.bill_id=p.id AND p.orgn='$org_id' AND p.coll_status ='1'AND y.id !='10' AND y.id !='59' $whr GROUP BY x.collt_deduction";exit;
                            while ($fetch = mysqli_fetch_object($sql)) {?>
                                <tr>
                                <td><?php echo $i;?></td>
                                 <td><a href="deduction_followup.php?cllt_id=<?php echo $fetch->id;?>&cllt_deduct=<?php echo $fetch->collt_deduction;?>&cllt_name=<?php echo $fetch->subtypenm;?>&frm_dt=<?php echo $frmdate;?>&to_dt=<?php echo $todate;?>&orgn=<?php echo $org_id;?>" style="text-decoration: none;"><?php echo $fetch->subtypenm;?><a></td>

                                    <?php
                                    $get_balance=mysqli_query($con,"SELECT sum(amount) AS pendingbalance FROM coll_collection_deduction where cllt_deduc='$fetch->collt_deduction' and  approve_status!='2'");

                                  
                                     $balance = mysqli_fetch_object($get_balance);
                                    ?>
                                    <td><?php $total = $fetch->amt-$balance->pendingbalance;

                                        echo $total;

                                    ?>
                                    </td>
                                    
                                
                                 
                                </tr>
                                
                            <?php $i++;}
                            ?>

                        </tbody>
                    </table>
                        </div>
                         </div>

    