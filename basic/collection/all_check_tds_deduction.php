<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['org_id'])){

    $org_id = $_POST['org_id'];
    
}
if(isset($_POST['frmdate']) || isset($_POST['todate']) ){
$frmdate = $_POST['frmdate'];
$todate = $_POST['todate'];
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
                        <th>Organisation</th>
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
                                }else{
                                $whr = "";
                                }
                            $sql = mysqli_query($con,"SELECT y.subtypenm,x.collt_deduction,x.id FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='5' AND y.id='59' $whr group by x.collt_deduction");

                        while ($fetch = mysqli_fetch_object($sql)) {
                        
                        $collt_deduction=$fetch->collt_deduction;
                        $sq1="SELECT x.org_id,z.unique_id,z.EI_invoice_no,z.type,y.subtypenm,x.collt_deduction,x.id FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND x.collt_deduction='".$collt_deduction."' AND z.collection_approve='5' AND y.id='59' $whr group by x.org_id";
                        $sql1 = mysqli_query($con,$sq1);

                        while ($fetch1 = mysqli_fetch_object($sql1)) {
                        $inv_no=$fetch1->EI_invoice_no;
                        $organisation=$fetch1->org_id;
                        
                        $sql_deduction="SELECT SUM(x.amount) AS amt FROM coll_cllt_deduction x,coll_collection z WHERE x.unique_id=z.unique_id AND z.collection_approve='5' AND x.collt_deduction='".$collt_deduction."' AND x.org_id='".$organisation."' $whr";
                        $sql_deduct=mysqli_query($con,$sql_deduction);
                        $fetch2 = mysqli_fetch_object($sql_deduct);

                        

                        $sql_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='".$organisation."'");
                            $fetch3 = mysqli_fetch_object($sql_org);
                        $cllt_name=$fetch1->subtypenm;
                        ?>
                        <tr>
                            <td><?php echo $i++;;?></td>
                            <td><?php echo $fetch3->organisation;?></td>
                            <td><a href="deduction_tds_followup.php?cllt_deduct=<?php echo $fetch->collt_deduction;?>&cllt_name=<?php echo $cllt_name;?>&frm_dt=<?php if(isset($frmdate)){echo $frmdate;}?>&to_dt=<?php if(isset($todate)){echo $todate;} ?>&orgn=<?php if(isset($organisation)){ echo $organisation;}?>" style="text-decoration: none;"><?php echo $fetch->subtypenm;?><a></td>
                            <?php
                           
                            ?>
                            <td><?php echo $fetch2->amt;?></td>

                        </tr>

                        <?php }}
                        ?>

                        </tbody>
                    </table>
                        </div>
                         </div>

    