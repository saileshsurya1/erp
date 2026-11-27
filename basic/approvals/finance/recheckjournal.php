<?php 
//include("../config.php");
require_once('../../auth.php');
require_once('../../config.php');
include('../conditionsformatrix.php');
include('../functions.php');
//session_start();
?>
<script>
    $(document).ready(function(){
        $('#dlrtbl').DataTable({
            "pagingType": "simple_numbers"
        });
    });
</script>

<div class="table-responsive">
    <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
        <thead>
            <tr> 
              <th>Slno</th>
              <th>Ref No.</th> 
              <th>Expense date</th>
              <th>Expense Sheet Number</th>             
              <th>Expense For</th>
              <th>Total Amount</th>
              <th>Status</th>
              <th>Created By</th>
              <th>Created On</th>
              <th>Operations</th>
            </tr>
        </thead>
        <tbody>
                                <?php            
                                $enteredid=$_SESSION['ERP_SESS_ID'];
                               
                                $result = mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `finl_aprvl`='3' AND `status`='1'  and `entered_by`='$enteredid' ORDER BY `id` desc");
                                $total_results = mysqli_num_rows($result); 
                                $st=1;
                                while($fetch=mysqli_fetch_object($result))  
                                {
                                ?>
                                  <tr> 
                                    <td><?php  echo $st; ?></td>                                
                                    <?php 
                                    $empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                                    $fetchempname=mysqli_fetch_object($empname);  ?>
                                    <td><?php echo $fetch->ref_no; ?></td>
                                    <td><?php $dt = $fetch->dt; echo $dt; ?></td>
                                    <td><?php echo $fetch->shtno; ?></td>
                                    <?php
                                    $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                                    $res = mysqli_fetch_object($qry);
                                    if(mysqli_num_rows($qry) > 0){
                                      //$prj_co = "mstr_emp";  
                                      $prj_co = $res->fullname;
                                    }else{
                                      $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                                      $res = mysqli_fetch_object($qry);
                                      $prj_co = $res->emp_name;
                                    }
                          
                                  ?>
                                    <td><?php echo $prj_co; ?></td>
                                    <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                                    <td>
                                    <?php    
                                    if($fetch->apprvl_stg=='1'){
                                    echo '<span style="color:red"><b>Pending</b>(Project Coordinator)</span>'; 
                                    }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
                                    echo '<span style="color:red"><b>Pending</b>(Department Head)';
                                    }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
                                    echo '<span style="color:red"><b>Pending</b>(Commercial Employee)</span>';
                                    }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
                                    echo '<span style="color:red"><b>Pending</b>(Commercial Head)<span>';
                                    }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
                                    echo '<span style="color:red"><b>Pending</b>(Financial Employee)<span>';
                                    }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
                                    echo '<span style="color:red"><b>Pending</b>(Financial Head)';
                                    }else if($fetch->finl_aprvl=='1'){
                                    echo '<span style="color:green"><b>Approved</b></span';
                                    }else if($fetch->finl_aprvl=='2'){
                                    echo '<span style="color:red"><b>Cancelled</b></span';
                                    }else if($fetch->finl_aprvl=='3'){
                                    echo '<span style="color:red"><b>Rechecked</b></span';
                                    }  ?>
                                    </td>
                                    <td><?php echo $fetchempname->fullname; ?></td>                                
                                    <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>
                                    <th>
                                    <a href="../expense/panel/viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    <?php   
                                    $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id' AND `pro_co_status`='0'");
                                     $cnt=mysqli_num_rows($sql);

                                    if($fetch->apprvl_stg=='1' || ($fetch->apprvl_stg=='2' && $prj_co==0) || $fetch->finl_aprvl=='3'){ ?>    
                                    <a href="../expense/panel/journalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                    <?php } ?>                          
                                    </th>
                                  </tr>
                                <?php $st++; } ?>
                              </tbody>
    </table>

</div