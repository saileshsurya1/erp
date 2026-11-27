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


<!-- /.panel-heading -->
<div class="panel-body" id="">
                <table class="table table-striped table-bordered" id='pro_id'>
                  <thead> 
                    <tr> 
                      <th>Sl. No.</th>
                      <th>Department</th>
                      <th>Details</th>
                    </tr> 
                  </thead> 
                  <tbody >  
                    <?php
                      $sql ="SELECT hr_department.id,hr_department.dept_name FROM hr_department INNER JOIN ltr_issu_appr_stage 
                      ON hr_department.id = ltr_issu_appr_stage.stage_dep GROUP BY ltr_issu_appr_stage.stage_dep";
                      $i=0;
                      $query = mysqli_query($con,$sql);
                      while($fetch=mysqli_fetch_object($query)){ $i++;
                    ?>
                      <tr > 
                        <td><?=$i?></td>
                        <td><?=$fetch->dept_name?></td>
                        <td>
                          <table class="table table-striped table-bordered">
                            <thead> 
                              <tr> 
                                <th>Stage Name</th>
                                <th>Stage Position</th>
                                <th>Stage Approvers Details</th>
                              </tr> 
                            </thead> 
                            <tbody>
                            <?php
                              $sql1 = "SELECT * FROM ltr_issu_appr_stage WHERE stage_dep = '$fetch->id' ORDER BY stage_position DESC";
                              $query1 = mysqli_query($con,$sql1);$j=0;
                              while($fetch2=mysqli_fetch_object($query1)){ $j++;
                                echo '<tr><td>'.$fetch2->stage_name.'</td>';
                                echo '<td>'.$fetch2->stage_position.'</td>';
                              ?>
                                <td>
                                  <table class="table table-striped table-bordered">
                                    <tr>
                                      <th>Approver Name</th>
                                      <th>Created On</th>
                                      <th>Created By</th>
                                      <th>Status</th>
                                      <th>Action</th>
                                    </tr>
                                    <?php
                                      $sql2 = "SELECT ltr_issu_approver.*,mstr_emp.fullname,(SELECT mstr_emp.fullname FROM mstr_emp WHERE mstr_emp.id=ltr_issu_approver.approver_CreatedBy) as createdby  FROM ltr_issu_approver INNER JOIN mstr_emp 
                                      ON ltr_issu_approver.approver_name = mstr_emp.id WHERE approver_stage = '$fetch2->stage_id' AND approver_stat=0 ";
                                      $query2 = mysqli_query($con,$sql2);$k=0;
                                      while($fetch3=mysqli_fetch_object($query2)){ $k++; if($_SESSION['ERP_SESS_ID'] == 605 || $_SESSION['ERP_SESS_ID'] == 1){?>
                                        <tr><td><?=$fetch3->fullname?></td>
                                        <td><?=$fetch3->approver_CreatedAt?></td>
                                        <td><?=$fetch3->createdby?></td>
                                        <td>
                                          <?php if($fetch3->approver_stat == 0){echo "Pending";}
                                          elseif($fetch3->approver_stat == 2){echo "Rejected";}
                                          else{echo "Approved";}?>
                                        </td>
                                        <td>
                                        <?php 
                                          if($_SESSION['ERP_SESS_ID'] == 605 || $_SESSION['ERP_SESS_ID'] == 1){// Approval allowed for KK Sir
                                            if($fetch3->approver_stat == 0)
                                            {echo "<a href='../master-ltr/ltr-issue-approver.php?id2=".$fetch3->approver_id."&stat=1'><button>Approve</button></a> 
                                                   <a href='../master-ltr/ltr-issue-approver.php?id2=".$fetch3->approver_id."&stat=2'><button>Reject</button></a> ";}
                                            else if($fetch3->approver_stat == 1)
                                            {echo "<a href='../master-ltr/ltr-issue-approver.php?id2=".$fetch3->approver_id."&stat=2'><button>Reject</button></a>";}
                                            else
                                            {echo "<a href='../master-ltr/ltr-issue-approver.php?id2=".$fetch3->approver_id."&stat=1'><button>Approve</button></a>";}
                                            
                                             echo "<a href='../master-ltr/ltr-issue-approver.php?dlt2=".$fetch3->approver_id."'><button>Delete</button></a>";
                                          }    
                                        ?>
                                        </td></tr>
                                    <?php } } ?>
                                  </table>
                                </td>
                              <?php  
                                }
                              ?>
                            </tbody>
                          </table>
                        </td>
                        
                      </tr>

                      


                    <?php } ?>
                  </tbody>
                </table>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->