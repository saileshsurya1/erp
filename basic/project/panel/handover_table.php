<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_d']) && isset($_POST['p_id']))
{
	$p_id = $_POST['s_d'];
    $sub_prid = $_POST['p_id'];
    
      
       
	?>
    <script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script>




 <!-- <input type="hidden" name="project" id="project" value="<?php echo $p_id; ?>">
    <input type="hidden" name="subproject" id="subproject" value="<?php echo $sub_prid; ?>"> -->
<table class="table table-striped" id="maintain_table">
    <thead> 
        <tr> 
           
            <th><input type="checkbox" name="chkbox_all" id="chkbox_all" class="form-check-input check" ></th>
            <th>SlNo</th>
            <th>Dist</th>
            <th>Block</th>
            <th id="gp" data-toggle="tooltip" title="Gram Panchayat">GP</th>
            <th>Habitat</th>
            <th id="unit" data-toggle="tooltip" title="Total Unit">Unit</th>
            <th id="cu" data-toggle="tooltip" title=" Work Completed">WC</th>
            <th>Raised</th>
            <th>Handovered</th>
            <th>Review</th>
            <th id="ap" data-toggle="tooltip" title="Accept to Pending">Acpt Pending</th>
            <th id="rp" data-toggle="tooltip" title="Pending To Raise">Pending Raise</th>
            <th>Raise Unit</th>
            <th id="tr_start" data-toggle="tooltip" title="Trial Run Start Time">Tr St</th>
            <th id="tr_comp" data-toggle="tooltip" title="Trial Run comp Time">Tr Comp</th>
           
            <th>Comp Cert</th>
            <!-- <th>Status</th>
            <th>View</th> -->

        </tr> 
    </thead>
     <tbody>
       <?php
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_prid' ORDER BY z.id "); 

            $i = 1;
            if(mysqli_num_rows($result) > 0)
{
              
                  while($fetch_id = mysqli_fetch_object($result))
                {
                     
                   
                       
                     ?>
                     <tr>
                       
                     <td><input type="checkbox" name="chkbox_ind[]" id="chkbox_ind[]" class="form-check-input check" value="<?php echo $i; ?>" ></td>
                    <td><?php echo $i; ?></td>
                    <?php
                    $id = $fetch_id->did;
                    $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '$id' AND status='1'");
                    $f_dist_name = mysqli_fetch_object($dist_name);
                    ?>
                    <td><?php echo $f_dist_name->distname; ?> <input type="hidden" name="dist<?php echo $i; ?>" id="dist<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->did;?>"></td>
                    <?php
                    $id = $fetch_id->bid;
                    $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '$id' AND status='1'");
                    $f_block_name = mysqli_fetch_object($block_name);
                    ?>
                     <td><?php echo $f_block_name->blockname; ?> <input type="hidden" name="block<?php echo $i; ?>" id="block<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->bid;?>"></td>
                      <?php
                    $id = $fetch_id->gid;
                    $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '$id' AND status='1'");
                    $f_gp_name = mysqli_fetch_object($gname);
                    ?>
                     <td><?php echo $f_gp_name->gpname;?> <input type="hidden" name="gp<?php echo $i; ?>" id="gp<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->gid;?>"></td>
                     <td><?php echo $fetch_id->habitatname; ?><input type="hidden" name="habitat<?php echo $i; ?>" id="habitat<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->habitatname;?>"></td>
                     <td><?php echo $total_unit = $fetch_id->qty; ?><input type="hidden" name="qty<?php echo $i; ?>" id="qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->qty;?>"></td>
                     <td>
                         <?php
                        $comp = mysqli_query($con, "SELECT SUM(`cmplt_unit`) AS complete_unit FROM  prj_dpr_subwork WHERE `project_name` ='$p_id' AND `sub_prj_id` = '$sub_prid' AND `habitat`= '".$fetch_id->habitatname."' AND status='1'");
                       
                        $comp_fetch = mysqli_fetch_object($comp);
                        if ($comp_fetch->complete_unit !='') {
                       
                        
                        
                        echo $comp_fetch->complete_unit;
                             
                        }
                        else{
                            echo "0";
                        }
                         ?>
                        <input type="hidden" name="comp_unit<?php echo $i; ?>" id="comp_unit<?php echo $i; ?>" class="form-control" value="<?php  if ($comp_fetch->complete_unit !='') {
                       
                        
                        
                        echo $comp_fetch->complete_unit;
                             
                        }
                        else{
                            echo "0";
                        } ?>">
                     </td>
                     <td>
                        <?php
                          $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$sub_prid' AND x.habitat = '$fetch_id->habitatname' GROUP BY x.habitat");
                           if (mysqli_num_rows($raise)>0) {
                            $fetch_raise = mysqli_fetch_object($raise);
                            echo $fetch_raise->sum_raise_unit;
                            $raise_unit = $fetch_raise->sum_raise_unit;
                          }
                      
                          else{
                            echo "0";
                            $raise_unit = 0;
                           
                          }
                          ?>
                     </td>
                     <td>
                        <?php
                         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$sub_prid' AND `habitat` = '$fetch_id->habitatname' AND status='1'");
                         if(mysqli_num_rows($hand_over)>0)
                         {
                            $fetch_handover = mysqli_fetch_object($hand_over);
                            echo $handovered = $fetch_handover->sum_accept;
                         }
                         ?>
                     </td>
                     <td>
                        <?php
                         $review = mysqli_query($con,"SELECT sum(review) as review_sum FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$sub_prid' AND `habitat` = '$fetch_id->habitatname' AND status='1' ");
                         if(mysqli_num_rows($review) > 0)
                         {
                            $fetch_review = mysqli_fetch_object($review);
                            echo $review = $fetch_review->review_sum;
                         }
                         else{
                            echo "0";
                         }
                         ?>
                     </td>
                    
                     <td>
                         <?php
                         echo $acpt_pending = $raise_unit-($handovered+$review);
                        ?>
                     
                     </td>
                                <td>
                         <?php
                         echo $pending_raise = $total_unit - $handovered - $acpt_pending;
                         ?>
                         <input type="hidden" name="pndng" id="pndng<?php echo $i;?>" value="<?php echo $pending_raise; ?>">
                     </td>
                     
                     
                     <td> 
                        <?php
                        // if($comp_fetch->complete_unit != $fetch_handover->sum_accept)
                        // {
                            ?>
                        <input type="text" name="raise_unit<?php echo $i; ?>" id="raise_unit<?php echo $i; ?>" class="form-control raise" value="" autocomplete="off" onkeypress="return validateNumber(event);" style="width: 60px;">
                        <?php
                    // }
                    ?>
                    </td>
                    <td></td>
                    <td></td>
                 
                     
                    <td> 
                         <?php
                        // if($comp_fetch->complete_unit != $fetch_handover->sum_accept)
                        // {
                            ?>
                        <input type="file" name="file_att<?php echo $i;?>[]" id="file_att<?php echo $i; ?>" class="form-control attach" value="" style="width:160px;" autocomplete="off" multiple>
                         <?php
                    // }
                    ?>
                    </td>
                    <!-- td></td>
                    <td><a href="handover_cmc.php?id=<?php echo $fetch_id->xid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a></td> -->
                        </tr>


                      
                        
                     <?php
                    
                    
                //      else{

                //    echo "<tr align='center'><td colspan='12'> No Asset Alloted </td></tr>";
                // }
                    
                
               
                $i++;
             }
         }
        ?>
        
     </tbody>
  </table>
                  
                
                                <div class="row">
                        <div class="col-lg-12" >
                
                  <input type="submit" name="itemsbmt"  id="itemsbmt"
                   value="SUBMIT"   class="btn btn-success mr-2" style="float: right;" >  
                </div> 
                 
                           
                       </div>
                                     
                               <!--          <script type="text/javascript">
                                             $(".check").click(function(){
                                                 if ($(this).is(':checked')) {
                                         $("#chkbox_ind").prop("checked", true);
                                     }
                                     else{
                                           
                                                $("#chkbox_ind").prop("checked", false);
                                       }
                                            });
                                            
                                        </script> -->
                                      <script type="text/javascript">
                                        $('#chkbox_all').click(function() {
                                        if ($(this).is(':checked')) {
                                        $('.check').prop('checked', true);

                                        } else {
                                        $('.check').prop('checked', false);

                                        }
                                        });
                                   
                                        </script>

                                        <script type="text/javascript">
                                             $(document).ready(function(){
                                           $('.raise').hide(); 
                                           $('.attach').hide(); 
                                         $(".check").click(function(){
                                         var sList = "";
$('.check').each(function () {
     var chk = $(this).val();

    if ($(this).is(':checked')) {
         console.log(chk);   
    
    $('#raise_unit'+chk).show();
    $('#file_att'+chk).show();
    
}
else{

    $('#raise_unit'+chk).hide();
    $('#file_att'+chk).hide();
}

});
                                         }); 
                                         });  
                                        </script>
                                         <script type="text/javascript">
                                             $(document).ready(function(){
                                         
                                         $(".check").click(function(){
                                         var sList = "";
                                        $('.check').each(function () {
                                             var chk = $(this).val();

                                           if ($(this).is(':checked')) {
                                            var pending = $('#pndng'+chk).val();
                                             if(pending == '0') 
                                                {
                                                    $('#raise_unit'+chk).prop('disabled', true);
                                                    $('#file_att'+chk).prop('disabled', true);
                                                }
                                                else{

                                                    $('#raise_unit'+chk).prop('disabled', false);
                                                    $('#file_att'+chk).prop('disabled', false);
                                                $('#raise_unit'+chk).blur(function(){
                                                
                                                var raise = $('#raise_unit'+chk).val();

                                               
                                                 if(raise > pending)
                                                 {

                                                    alert("You cannot raise more than "+pending);
                                                    $('#raise_unit'+chk).val(pending);
                                                 }


                                                });
                                            }
                                        }
                                        });
                                         }); 
                                         });  
                                        </script>
                                        <script type="text/javascript">

                                          $("#itemsbmt").click(function(){
                                            var checked = $(".check:checked").length > 0;
                                            if (!checked){
                                                alert("Please check at least one checkbox");
                                                return false;
                                                
                                            }
                                           
                                        });
                                        </script>
                                        <script type="text/javascript">
                                         $("#itemsbmt").click(function(){
                                         var sList = "";
                                            $('.check').each(function () {
                                                 var chk = $(this).val();
                                                if ($(this).is(':checked')) {
                                                   
                                                
                                                $('#raise_unit'+chk).prop('required', true);
                                                $('#file_att'+chk).prop('required', true);
                                                
                                            }
                                            else{

                                                $('#raise_unit'+chk).prop('required', false);
                                                $('#file_att'+chk).prop('required', false);
                                                
                                            }

                                            });                                                         
                                         });   
                                        </script>
                                       <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>

                                        
         <?php
                                 
                                  ?>  
	<?php
}
?>