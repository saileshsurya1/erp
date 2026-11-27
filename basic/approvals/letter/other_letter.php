<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script>
  $(document).ready(function() {
    $('#pro_id').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  } );
</script>
<script>

  function myFunction(str) {
    document.getElementById("myDropdown"+str).classList.toggle("show");
  }

  // Close the dropdown if the user clicks outside of it
  window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
      var dropdowns = document.getElementsByClassName("dropdown-content");
      var i;
      for (i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains('show')) {
          openDropdown.classList.remove('show');
        }
      }
    }
  }
</script>
<style>

  .dropbtn {
    background-color:#75a3a3;
    color: white;
    padding: 5px;
    font-size: 11px;
    border: none;
    cursor: pointer;
  }

  .dropbtn:hover, .dropbtn:focus {
    background-color: #cccc00;
  }

  .dropdown_nw {
    display: inline-block;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f1f1f1;
    min-width: auto;
    overflow: auto;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
  }

  .dropdown-content a {
    color: black;
    padding: 5px 5px;
    text-decoration: none;
    display: block;
  }

  .dropdown_nw a:hover {background-color: #ddd;}

  .show {display: block;}

  p{
    margin: 0 0 1px;
  }
</style>

<div class="col-lg-12" >
  <div class="panel panel-default">
    <div class="panel-heading">

      <?php
          $ltr_typ = "Issued";
          $query= mysqli_query($con,"SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND y.id = x.letter_by AND x.`status`='1' ORDER BY x.`id` DESC");
          //echo "SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND x.`organisation`='$org' AND x.`department`='$dep' AND y.id = x.letter_by AND x.`status`='1'  ORDER BY x.`id` DESC";
          // $fetch=mysqli_fetch_object($query);
          // print_r($fetch);
        
      ?>

      
      <div class="table-responsive">
        <input type="hidden" name="dept" id="dept" value="<?php  echo $dep;?>">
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
              $department = $fetch->department;
            
              $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
              $query_l = mysqli_query($con,$sql_l);
              $count_l = mysqli_num_rows($query_l);
              $flag = 0;
              if($count_l > 0)
              {
                while($fetch_l = mysqli_fetch_object($query_l))
                {
                  $approver_name = $fetch_l->approver_name;
                  if($approver_name == $apprvl_emp)
                  {
                    $flag = $flag+1;
                  }
                  else{
                    $flag = $flag+0;
                  }
                }
              }
              else{
                $flag = 0;
              }
              


              if(($fetch->letter_status == 0 && $flag != 0 ) || ($fetch->letter_status == 1 && $sign == $apprvl_emp )){
              

            ?>

            <tr style="background-color:#f5f0f4;"> 

              <td><?php echo $i; ?></td>
              <td><?php echo $fetch->created_on; ?></td>
              <td><?php echo $fetch->fullname; ?></td>
              <td><?php echo htmlspecialchars_decode($fetch->letter_to); ?></td>
              <td><?php echo $fetch->letter_category_type; ?></td>
              <td>
                <?php 
                if($fetch->modify_confirm == 'NO'){
                  $sql_l   = "SELECT fullname AS ModifiedBy FROM mstr_emp WHERE id = '$fetch->ltr_modify_by'";
                  $query_l = mysqli_query($con,$sql_l);
                  $fetch_l = mysqli_fetch_object($query_l);

                  echo 'Letter modified by <b>'.$fetch_l->ModifiedBy.'</b> 
                  <a href="" data-toggle="modal" data-target="#OtherModal_'.$fetch->id.'" style="font-size:14px;"><i class="fa fa-info-circle" aria-hidden="true"></i></a>';
                }
                else if($fetch->letter_status == '0')
                { 
                  $sql_l   = "SELECT stage_name FROM ltr_issu_appr_stage WHERE stage_id = '$fetch->letter_stage'";
                  $query_l = mysqli_query($con,$sql_l);
                  $fetch_l = mysqli_fetch_object($query_l);
                  $stage_name = $fetch_l->stage_name;

                  $sql_l   = "SELECT fullname as apprver FROM mstr_emp 
                  INNER JOIN ltr_issu_approver ON ltr_issu_approver.approver_name = mstr_emp.ID WHERE ltr_issu_approver.approver_stage = '$fetch->letter_stage'";
                  $query_l = mysqli_query($con,$sql_l);

                  $text =  $stage_name.' Stage Approval Pending at ';
        
                  while($fetch_l = mysqli_fetch_object($query_l)){
                    $text =$text.$fetch_l->apprver.',';
                  }
                  echo $text = rtrim($text,',');
                } 
                else if($fetch->letter_status == '1') { echo 'Signing Authority Approval Pending';} else if($fetch->letter_status == '3') { echo 'Reject By Stage Approver';} else if($fetch->letter_status == '4') { echo 'Reject By Signing Authority';}else{ echo 'Approved';}
                ?>
              </td><!-- <td>
              <?php $adminID //= array("1", "2", "24","219","215","216","42"); ?>
              </td> -->
              <td nowrap="">
                <?php if($fetch->letter_category_type != 'Uploaded Letter'){ ?>
                <a href="../letter/panel/vw_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php }else{?>
                <a href="../letter/panel/vw_otr_letr_upload.php?id=<?php echo $fetch->id; ?>&referer=pendingapprovals.php" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php } ?>
                <?php if($fetch->letter_status != '2'){?> 
                  <?php if($fetch->letter_category_type != 'Uploaded Letter'){ ?>
                  <a href="../letter/panel/modify_letter.php?id=<?php echo $fetch->id; ?>&dept=<?php  echo $fetch->department;?>&referer=pendingapprovals.php" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Modify</b></a>
                  <?php }else{?>
                  <a href="../letter/panel/modify_upld_letter.php?id=<?php echo $fetch->id; ?>&dept=<?php  echo $fetch->department;?>&referer=pendingapprovals.php" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Modify</b></a>
                  <?php } ?>
                <?php }?>
                <?php if($fetch->letter_status == '3' || $fetch->letter_status == '4'){?> 
                  <a href="mng_letter.php?otr_ltr_id=<?php echo $fetch->id; ?>&otr_ltr_st=0">
                    <button type="button" class="btn btn-warning btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Re-Assign?');">Re-Assign</button>
                  </a> 
                <?php }?>
                <div class="dropdown_nw" >
                  <?php if ($fetch->letter_status == '2' ){?>
                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php echo $i; ?>);" type="button">Download <span class="caret"></span></button>
                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content" >                                                       
                      <a href="../letter/panel/snd_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download with head</b></a>
                      <a href="../letter/panel/dwnld_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download without head</b></a>
                    </div>
                  <?php }  ?>
                </div> 
              </td>

              <td>      
                <?php if($fetch->letter_status == '0' && $fetch->modify_confirm == 'YES') {?> 
                  <a href="../letter/panel/mng_letter.php?otr_ltr_id2=<?php echo $fetch->id; ?>&otr_ltr_st=0&ltr_stage=<?=$fetch->letter_stage?>&ltr_dept=<?=$department?>">
                    <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                  </a> 
                  <a href="../letter/panel/mng_letter.php?otr_ltr_id2=<?php echo $fetch->id; ?>&otr_ltr_st=3">
                    <button type="button" class="btn btn-warning btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Reject?');">Reject</button>
                  </a> 
                <?php } else if($_SESSION['ERP_SESS_ID'] == $fetch->signing_auth && $fetch->letter_status == '1' && $fetch->modify_confirm == 'YES'){?>
                  <a href="../letter/panel/mng_letter.php?otr_ltr_id2=<?php echo $fetch->id; ?>&otr_ltr_st=2">
                    <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                  </a>
                  <a href="../letter/panel/mng_letter.php?otr_ltr_id2=<?php echo $fetch->id; ?>&otr_ltr_st=4">
                    <button type="button" class="btn btn-warning btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Reject?');">Reject</button>
                  </a> 
                <?php } ?> 
              </td>
            </tr> 

            <!-- Modal -->
              <div id="OtherModal_<?=$fetch->id?>" class="modal fade" role="dialog">
                <div class="modal-dialog">

                  <!-- Modal content-->
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Modification History</h4>
                    </div>
                    <div class="modal-body">
                     
                      <ol>
                        <?php
                          $sql2 = "SELECT ltr_modify_hist.*,mstr_emp.fullname AS modify_by_hist
                          FROM ltr_modify_hist INNER JOIN mstr_emp ON ltr_modify_hist.modify_hist_by=mstr_emp.id 
                          WHERE ltr_modify_hist.modify_hist_ltr = '$fetch->id' AND 
                          ltr_modify_hist.modify_hist_ltr_type = 'Other Letter' ORDER BY ltr_modify_hist.modify_hist_date 
                          DESC";
                      
                          $query_modify_hist = mysqli_query($con,$sql2);
                          while($fetch_hist = mysqli_fetch_object($query_modify_hist))
                          {
                        ?>
                        <li style="border-bottom: .3px solid;font-size: 13px; padding: 11px;"> 
                          <b><?= $fetch_hist->modify_by_hist ?></b> Modified this letter at <b><?= $fetch_hist->modify_hist_date ?> </b>.
                        </li>
                        <?php } ?>
                      </ol>          
                     
                    </div>
                  </div>

                </div>
              </div>
            <?php $i++; } } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>