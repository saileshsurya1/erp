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

 <div class="col-md-12">
              <table class="table table-striped">
                <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                 
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  <th>PANDING</th>
                  <th>FOLLOW UP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND y.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql = mysqli_query($con,"SELECT x.*,z.amount,z.id as dedid,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id AND z.app_status!= '1' $whr");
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
                  
                    <td><?php  echo $total_amt;?></td>
                    <td><?php echo $fetch->amount;$f_amt=$fetch->amount;?></td>

                     <?php 
                     $get_pendamount = mysqli_query($con,"SELECT SUM(amount) as collet_amount from coll_gst_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid' and approve_status!='2'");
                   // echo "SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid' and approve_status!='2'";exit;

                     $get_coll_amount = mysqli_fetch_object($get_pendamount);

                       if($get_coll_amount!=''){
                        $colamount=$get_coll_amount->collet_amount;
                         $pend_amount=$fetch->amount-$colamount;

                       }else{
                        $pend_amount=$fetch->amount;

                       }
                       ?>
                     <td> <?php  echo $pend_amount;?></td>
                      <input type="hidden" name="pending_amount" id="pending_amount<?php echo $i?>" value="<?=$pend_amount?>">
                    <td><button id="follow_up<?php echo $i;?>" class="btn btn-success btn-xs" type="button"><strong>Follow Up</strong></button>
                      <?php 
                      $sql_comp = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id'  AND   deduct_id='$fetch->dedid' ORDER BY id DESC LIMIT 1");
                      //echo "SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC LIMIT 1";
                      $fetch_com = mysqli_fetch_object($sql_comp);
                      if(isset($fetch_com->status)){
                         $fcm = $fetch_com->status;
                      }else{
                           $fcm = "";
                      }
                       $sql_dmt = mysqli_query($con,"SELECT SUM(amount) AS dsum FROM coll_gst_collection_deduction WHERE bill_id='$fetch->id' AND cllt_deduc='$cllt_deduct_id' And deduct_id='$fetch->dedid' and approve_status!='2'");
                      // echo "SELECT SUM(amount) AS dsum FROM coll_collection_deduction WHERE bill_id='$fetch->id' AND cllt_deduc='$cllt_deduct_id' And deduct_id='$fetch->dedid' and approve_status!='2'";
                        $fetch_dmt = mysqli_fetch_object($sql_dmt);
                         if(isset($fetch_dmt->dsum)){
                        $de_sum = $fetch_dmt->dsum;
                      }else{
                           $de_sum ="";
                      }                                
                     
                      if($fcm =='complete'){?>
                      <button id="coll<?php echo $i;?>" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#m<?php echo $i;?>"><strong>Collection</strong></button>
                         <?php } ?>
                      <div class="modal fade" id="m<?php echo $i;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Deduction Of Collection</h4>
        </div>
        <div class="modal-body">
         <?php if($fcm == 'complete' AND $de_sum!= $f_amt){?>
         <div class="col-lg-12">
          <form method="POST">
          <div class="col-lg-4">
            <input type="hidden" name="bill_id1" value="<?php echo $fetch->id;?>">
             <input type="hidden" name="deduction_id" value="<?php echo $fetch->dedid;?>">
            <div class="form-group">
                        <label for="amount">DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker2' > 
                    <input type="text" name="cd_date" id="cd_date" placeholder="Date" class="form-control" autocomplete="off" required>  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
          </div>
           <div class="col-lg-4">
                <div class="form-group">
            <label for="cd_amount">AMOUNT</label>
            <input type="text" name="cd_amount" autocomplete="off" class="form-control" id="cd_amount<?php echo $i;?>" placeholder="Amount" onkeypress="return isNumberKey(event)" value="" required>
          </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label for=""></label>
              <input type="submit" name="cd_submit" class="btn btn-success">
            </div>
          </div>
        </form>
        <?php }?>
             <table class="table table-striped">
            <thead>
              <tr>
              <th>SlNo.</th>
              <th>Date</th>
              <th>AMOUNT</th>
              <th>Status</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $j=1;
              $get_details=mysqli_query($con,"SELECT *  FROM coll_gst_collection_deduction where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid'");
              while($fetch_dedutamount = mysqli_fetch_object($get_details)){   
              ?>
            <tr>
              <td><?=$j?></td>
              <td><?=$fetch_dedutamount->cd_date;?></td>
              <td><?=$fetch_dedutamount->amount;?></td>
              <td>
                  <?php 
                 if($fetch_dedutamount->approve_status==0){
                  echo "Panding";
                  }
                  else if($fetch_dedutamount->approve_status==2){
                  echo "<p style='color:red;'>Cancel</p>";
                  }else{
                    echo "Approve";
                  }
                  ?>

                </td>
            </tr>

              <?php 
              $j++;

               } 

           ?>
            </tbody>
          </table>
         </div>
        </div>
             <?php if($fcm == 'complete' AND $de_sum != $f_amt){?>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      <?php }?>
      </div>
      
    </div>
  </div>
   </td>
   </tr>
    <script>
  $(document).ready(function(){

    $("#cd_amount<?php echo $i;?>").on('keyup',function(){

     var a =$("#cd_amount<?php echo $i;?>").val();

     var b =$("#pending_amount<?php echo $i;?>").val();

    if(Number(a)>Number(b)){
    alert("Amount to be collected should not be greater than the pending value");
    $("#cd_amount<?php echo $i;?>").val('');


    }

   
    });

  });

</script>

 <script>
        function isNumberKey(evt)
            {

          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
         }
        </script>

<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

  $("#showdetail<?php echo $i; ?>").hide();
    $("#follow_up<?php echo $i; ?>").click(function(){
        $("#showdetail<?php echo $i; ?>").slideDown();
    });

    $("#close<?php echo $i; ?>").click(function(){

        $("#showdetail<?php echo $i; ?>").fadeOut();

    
});
    });

</script>

                      <tr>
                        <td colspan="12">
                         <table class="table table-striped" id="showdetail<?php echo $i;?>"style="border: 3px double darkred;">
                            <tr>
                  <td colspan="10">
                     <!--<span><button onClick='javascript:location.href="#"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE LETTER</button>
                      <button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW AND EDIT</button>-->

                       <button id="close<?php echo $i; ?>" class="btn btn-danger btn-xs" style="float:right;" type="button"><strong>Close</strong></button>
                </span>
                  </td> 
                  </tr>
                  <tr>
                    <td colspan="12">
                      <?php 
                      $sql_complete = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id'  AND  deduct_id='$fetch->dedid' ORDER BY id DESC LIMIT 1");
                      //echo "SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC LIMIT 1";
                      $fetch_complete = mysqli_fetch_object($sql_complete);
                      if(isset($fetch_complete->status)){
                        $fc = $fetch_complete->status;
                      }else{
                           $fc = '';
                      }
                      if($fc != 'complete'){
                      ?>
                      <form method="POST" name="bill_followup">
                        <div class="col-lg-12">
                          <div class="col-lg-3">
                            <div class="form-group"> 
                            <input type="hidden" name="bill_app_id" value="<?php echo $fetch->id;?>"> 
                             <input type="hidden" name="deduction_id" value="<?php echo $fetch->dedid;?>">  
                             <label for="remark">REMARKS</label>
              <textarea name="remark" id="remark" class="form-control" required="required"></textarea>
                
              
          </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="actiontaken">ACTION TAKEN</label>
                           <textarea name="action_taken" id="action_taken" class="form-control"></textarea>
                
                            
                            </div>
                          </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="sts"></label>
                <select name="status" id="status" class="form-control">
                  <option value="">Choose Status</option>
                    <option value="complete">Complete</option>
                    <option value="pending">Pending</option>
                </select>
              </div>
            </div>
                          
                        
                      <input type="submit" name="sbmtenqry" id="sbmtenqry<?php echo $i;?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                      </form>
                    <?php } ?>
                    </td>
                  </tr>
                    <tr>
                      <td colspan="12">
                        <table id="ss<?php echo $i;?>"class="table table-striped" style="border: 3px double cadetblue;">
                          <tr>
                            <th>SL. No</th>
                            <th>DATE</th>
                          <th>REAMRK</th>
                          <th>ACTION TAKEN</th>
                          </tr>
                          <tr>
                            <?php
                            $sql_fetch_followup = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_followup = mysqli_fetch_object($sql_fetch_followup)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_followup->followup_date;?></td>
                        <td><?php echo $fetch_followup->remark;?></td>
                        <td><?php echo $fetch_followup->action_taken;?></td>   
                          </tr>
                          <?php $e++; }?>
                        </tr>
                        </table>
                      </td>
                    </tr>
                </table>
                        </td>
                      </tr>
                <?php $i++;}

                  ?>
                </tbody>
       
              </table>

           
               </div>