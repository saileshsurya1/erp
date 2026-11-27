<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script>
  $(document).ready(function() {
    $('#pro_id').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>



      <?php
        
          $ltr_typ = "Issued";
          // $letter_by = $_SESSION['ERP_SESS_ID'];
          $query= mysqli_query($con,"SELECT x.*, y.fullname as lettr_to_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.letter_by) as letr_by_nm FROM ltr_details x,mstr_emp y  WHERE y.id = x.letter_to AND x.`letter_type`='$ltr_typ'  AND x.`status`='1' AND x.department='11' AND x.`letter_by`='".$_SESSION['ERP_SESS_ID']."' ORDER BY x.`id` DESC");
          // echo "SELECT x.*, y.fullname as lettr_to_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.letter_by) as letr_by_nm FROM ltr_details x,mstr_emp y  WHERE y.id = x.letter_to AND x.`letter_type`='$ltr_typ' AND x.`organisation`='$org'  AND x.`letter_status`='1' AND x.`status`='1' AND x.department='11' ORDER BY x.`id` DESC";
          // $fetch=mysqli_fetch_object($query);
          // print_r($fetch);
          // $query= mysqli_query($con,"SELECT x.*, y.fullname as lettr_to_nm FROM ltr_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' and x.`organisation`='$org' and y.id = x.letter_by and x.`status`='1' AND x.department='11' ORDER BY x.`id` DESC");
        
      ?>




      <div class="table-responsive">
        <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
          <thead> 
            <tr style="background-color:#a2fc8b;"> 
              <th>Sl. No.</th>
              <th>Date</th>
              <th>Issued By</th>
              <th>Issued To</th>
              <th>letter category</th>
              <th>Status</th>
              <th>Operation</th>
              <th>Approval</th>
            </tr> 
          </thead> 
          <tbody >                                       
            <?php
              $i=1;
              //echo $query;
              while($fetch=mysqli_fetch_object($query)){
              $dept_hd = $fetch->dept_head;
              $apprvl_emp = $_SESSION['ERP_SESS_ID'];
              $sign = $fetch->signing_auth;

              if(($fetch->letter_status == 0 && $dept_hd == $apprvl_emp ) || ($fetch->letter_status == 1 && $sign == $apprvl_emp )){
            ?>

            <tr style="background-color:#f5f0f4;" > 

              <td><?php echo $i; ?></td>
              <td><?php echo $fetch->created_on; ?></td>
              <td><?php echo $fetch->letr_by_nm; ?></td>
              <td><?php echo $fetch->lettr_to_nm; ?></td>
              <td><?php echo $fetch->letter_category_type; ?></td>
              <td><?php if(  $fetch->letter_status == '0' ){ echo 'Pending';} else if($fetch->letter_status == '1') { echo '1st Stage';}else{ echo 'Approved';}?></td>
              <!-- <td>
              <?php $adminID //= array("1", "2", "24","219","215","216","42"); ?>
              </td> -->
              <td nowrap="">
                <a href="../letter/panel/vw_letr_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->letter_status == '0'){?> <a href="../letter/panel/add_letter.php?id=<?php echo $fetch->id; ?>&dept=<?php  echo $fetch->department;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Edit</b></a>
                <?php }?>
                <div class="dropdown_nw"> 
                  <?php if ($fetch->letter_status == '2' ){?>
                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php echo $i; ?>);" type="button">Download<span class="caret"></span></button>
                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content" >                                                       

                      <?php if($fetch->letter_category_type == 'Others'){?>
                        <a href="../letter/panel/snd_hr_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>Download with head</b></a>  
                        <a href="../letter/panel/dwnld_hr_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>Download without head</b></a> 
                      <?php } else {?>
                        <a href="../letter/panel/vw_snd_letr_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download with head</b></a>
                        <a href="../letter/panel/dwnld_hr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download without head</b></a>
                      <?php  }?>
                    </div>
                  <?php }  ?>
                </div>
              </td>
              <td>      
                <?php if($_SESSION['ERP_SESS_ID'] == $fetch->dept_head && $fetch->letter_status == '0') {?> <a href="../letter/panel/mng_letter.php?ltr_id2=<?php echo $fetch->id; ?>&ltr_st=1">
                  <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button></a> 
                <?php } else if($_SESSION['ERP_SESS_ID'] == $fetch->signing_auth && $fetch->letter_status == '1'){?><a href="../letter/panel/mng_letter.php?ltr_id2=<?php echo $fetch->id; ?>&ltr_st=2">
                  <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button></a>
                <?php } ?> 
              </td>


            </tr> 
            <?php $i++; } } ?>
          </tbody>
        </table>
      </div>
    
