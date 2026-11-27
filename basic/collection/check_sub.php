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

    $frmdate = date('Y-m-01');
    $todate  = date('Y-m-d');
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
                        <th>SUB PROJECT</th>
                        <th>PENDING BILL</th>
                        <th>BILLING AMOUNT</th>
                        <th>COLLECTED AMOUNT</th>
                        
                        <th>OUTSTANDING</th>
                      </tr> 
                    </thead> 
                        <tbody>
                        	<?php
                        	$i = 1;
                        	$whr = "";
                            $whr1 = "";
                        	 if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                        	 	  $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                  $whr1 .= "AND x.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                  				}
                        	$sql1 = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.sp_id=y.id AND x.orgn='$org_id' $whr GROUP BY x.sp_id");
                            $ftc = mysqli_fetch_object($sql1);
                            $num = mysqli_num_rows($sql1);

                            if($num > 0){
                                $sql = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.sp_id=y.id AND x.orgn='$org_id' $whr GROUP BY x.sp_id");
                            }else{
                                $sql = mysqli_query($con,"SELECT x.*,y.spname,z.* FROM coll_collection x,prj_subproject y, prj_billprint z WHERE x.bill_id= z.id AND z.orgn='$org_id' AND  z.`sp_id` = y.id $whr1 GROUP BY z.sp_id");
                            }
                        	//echo"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.sp_id=y.id AND x.orgn='$org_id' $whr GROUP BY x.sp_id";
                        	while ($fetch = mysqli_fetch_object($sql)) {?>
                        		<tr>
                        		<td><?php echo $i;?></td>
                        		 <td><a href="bill_statement.php?orgn_id=<?php echo $org_id;?>&prj_id=<?php echo $fetch->project_id;?>&sub_prj=<?php echo $fetch->sp_id;?>&frmdate=<?php echo $frmdate;?>&todate=<?php echo $todate;?>" style="text-decoration: none;"><?php echo $fetch->spname;?><a></td>
                        		  	<td>
                                  <?php
                                  $sql_sm_dr = mysqli_query($con,"SELECT SUM(y.`amount`) AS sm_amt,x.`dated` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='$fetch->project_id' AND x.`sp_id`='$fetch->sp_id' AND x.`orgn`='$org_id' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` < '$frmdate'");
                                  $fetch_sm_dr = mysqli_fetch_object($sql_sm_dr);
                                  //echo $fetch_sm_dr->sm_amt;
                                  if(isset($fetch_sm_dr->sm_amt)){
                                 $dr = $fetch_sm_dr->sm_amt;
                                  } else{
                                    $dr = 0;
                                  }
                            $sql_sm_cr = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_cmt,SUM(z.`non_collt_total`) AS sm_non,SUM(z.`collt_total`) AS sm_cll,z.`coll_date` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$fetch->project_id' AND x.`sp_id`='$fetch->sp_id' AND x.`id` = z.`bill_id` AND x.`orgn`='$org_id' AND z.`coll_date` < '$frmdate'");
                          
                                    
                                    $fetch_sm_cr = mysqli_fetch_object($sql_sm_cr);

                                      //echo $fetch_sm_cr->sum_cmt;
                                    if(isset($fetch_sm_cr->sum_cmt)){
                                      $cr = $fetch_sm_cr->sum_cmt ;
                                        //$cr = $fetch_sm_cr->sum_cmt + $fetch_sm_cr->sm_non + $fetch_sm_cr->sm_cll;
                                     

                                      //$cr = $fetch_sm_cr->sum_cmt + $fetch_sm_cr->sm_non + $fetch_sm_cr->sm_cll;
                                    }else{
                                        $cr = 0;
                                    }
                                    
                                    $opening = $dr - $cr;
                                    
                                    echo $opening;
                                    ?>  

                                
                                    </td>
                                    <td>
                                        <?php
                                         $sql_total_dr = mysqli_query($con,"SELECT SUM(y.`amount`) AS sm_amt,x.`dated` FROM prj_billprint x ,prj_amt_details y WHERE x.`project_id`='$fetch->project_id' AND x.`sp_id`='$fetch->sp_id' AND x.`orgn`='$org_id' AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` ='1' AND x.`second_approve_status` ='1' AND x.`dated` BETWEEN '$frmdate' AND '$todate'");

                                            $fetch_total_dr = mysqli_fetch_object($sql_total_dr);
                                            $ttl_debit = $fetch_total_dr->sm_amt;
                                            echo $ttl_debit;
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $sql_total_cr = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_cmt,SUM(z.`non_collt_total`) AS sum_noncllt,SUM(z.`collt_total`) AS sum_cllt,z.`coll_date` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$fetch->project_id' AND x.`sp_id`='$fetch->sp_id' AND x.`id` = z.`bill_id` AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'");
                                        $fetch_total_cr = mysqli_fetch_object($sql_total_cr);
                                        $coll_amt =   $fetch_total_cr->sum_cmt;
                                        $noncllt_amt = $fetch_total_cr->sum_noncllt;
                                        $collt_amt = $fetch_total_cr->sum_cllt;
                                        $total = $coll_amt;
                                         //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                        echo $total;
                
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $outstanding = $opening + $ttl_debit - $total;
                                        echo round($outstanding, 2);
                                        ?>
                                    </td>

                        		</tr>
                        		
                        	<?php $i++;} 
                        	?>

                        </tbody>
                    </table>
                		</div>
           				 </div>

    