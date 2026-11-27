<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_REQUEST['cllt_deduct'])){
  $cllt_deduct_id = $_REQUEST['cllt_deduct'];
  $frmdate = $_REQUEST['frmdate'];
  $todate = $_REQUEST['todate'];
  $org_id = $_REQUEST['orgn'];
}
?>

  
                <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                  <th>STATE</th>
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND y.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql = mysqli_query($con,"SELECT x.*,z.amount,y.unique_id FROM prj_billprint x,coll_collection y,coll_non_cllt_deduction z WHERE z.non_collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr");
                  //echo "SELECT x.*,z.amount,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr";
                  while($fetch = mysqli_fetch_object($sql)){ ?>
                    <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <td><a href="coll_view.php?bill_id=<?php echo $fetch->id;?>&unique=<?php echo $fetch->unique_id;?>&frmdt=<?php echo  $frmdate;?>&todt=<?php echo  $todate;?>&orgn=<?php echo $org_id;?>"><?php echo $fetch->id;?></a></td>
                    <td>
                      <?php
                          // $sql = mysqli_query($con,"SELECT x.*,y.pname,z.spname FROM prj_billprint x,prj_project y,prj_subproject z WHERE x.id = '$bill_id' AND x.project_id=y.id AND x.sp_id=z.id");
                          // $fetch = mysqli_fetch_object($sql);

                                            
              if($fetch->bill_type != '3'){

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }else{
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }
              $fetch_total = mysqli_fetch_object($sql_total);
              $total_amt = $fetch_total->sum_amt;
              $total_gst_vlu = $fetch_total->sum_gst_amt;
              $total_basic_vlu = $total_amt - $total_gst_vlu;
              echo $total_amt;
                          ?>
                    </td>
                    <td><?php echo $fetch->client_name;?></td>
                    <td></td>
                    <td><?php  echo $total_amt;?></td>
                    <td><?php echo $fetch->amount;?></td>     
                      </tr>
<?php $i++;}    ?>

                   </tbody>  
        