<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php //include('../conditionsformatrix.php'); 

error_reporting(0);
$erpid = $_SESSION['ERP_SESS_ID'];
$data_forpm = mysqli_query($con, "SELECT d.fullname, p.project_manager AS pmID, r.* FROM mstr_emp d, prj_project a, prj_subproject c, prj_manpower p, prj_order q, prj_dpr r WHERE p.prj_id = q.id AND p.project_manager = d.id AND q.project_name = a.id AND p.project_manager = '".$_SESSION['ERP_SESS_ID']."' AND a.id = r.projectID AND r.status = '0' GROUP BY r.created_by, r.dpr_date, p.project_manager");

$get_pm_data = array();
while ($rows_pmdata = mysqli_fetch_object($data_forpm)) {
    $get_pm_data[] = $rows_pmdata->pmID;
}    

// Fetch data for employees
$ftchmstrdata = mysqli_query($con, "SELECT y.id AS empID, y.fullname AS name, z.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status = '1' AND x.department_id = '6' AND x.location_id = z.id AND z.loc_type = 'office' UNION SELECT y.id AS empID, x.emp_name AS name, z.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status = '1' AND x.department_id = '6' AND x.location_id = z.id AND z.loc_type = 'office'");

$get_data = array();
while ($rows = mysqli_fetch_object($ftchmstrdata)) {
    $get_data[] = $rows->empID;
}

// Combine data from database and predefined values
$exploded_data = explode(',', '489,826,682,829,769');
$get_data = array_merge($get_data, $exploded_data);
 ?>
<script>
$(document).ready(function() {  
  $('#maintain_table').DataTable();
});
</script>
<script>
      $(document).ready(function() { 
        startclock ();
      });
    function showHint(str) {
        if (str.length == 0) {
            document.getElementById("txtHint").innerHTML = "";
            return;
        } else {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("txtHint").innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", "project/getdprpage.php?q=" + str, true);
            xmlhttp.send();
        }
    }
</script>

 <style type="text/css">
.pagination {
  margin-top: 20px;
  text-align: center;
}

.pagination ul {
  display: inline-block;
  margin: 0;
  padding: 0;
}

.pagination li {
  display: inline-block;
  margin-right: 5px;
}

.pagination li button {
  display: block;
  padding: 5px 10px;
  border: 1px solid #ccc;
  background-color: #f2f2f2;
  color: #333;
}

.pagination li.active button {
  background-color: #4CAF50;
  color: white;
  border-color: #4CAF50;
}
</style>
    
               <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <?php 

                              if (in_array($_SESSION['ERP_SESS_ID'], $get_pm_data)) {
                                    $result_pm = mysqli_query($con, "SELECT d.fullname, p.project_manager AS pmID,r.* FROM mstr_emp d, prj_project a, prj_subproject c ,prj_manpower p, prj_order q,prj_dpr r  WHERE p.prj_id = q.id  AND p.project_manager = d.id AND q.project_name = a.id AND p.project_manager='".$_SESSION['ERP_SESS_ID']."' AND a.id=r.projectID AND r.status='0' GROUP BY r.created_by,r.dpr_date,p.project_manager ORDER BY r.id DESC LIMIT 0,10");


                                    $result_pm_count = mysqli_query($con,"SELECT r.id FROM mstr_emp d, prj_project a, prj_subproject c ,prj_manpower p, prj_order q,prj_dpr r  WHERE p.prj_id = q.id  AND p.project_manager = d.id AND q.project_name = a.id AND p.project_manager='".$_SESSION['ERP_SESS_ID']."' AND a.id=r.projectID AND r.status='0' GROUP BY r.created_by,r.dpr_date,p.project_manager ORDER BY r.id DESC");
                                }
                                if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
                                $result_emp = mysqli_query($con, "SELECT * FROM `prj_dpr` WHERE `approve_reason_1ststg` != '' AND `status` = '4' GROUP BY `dpr_date`, `created_by` ORDER BY `id` DESC LIMIT 0,10");
                                 $result_emp_count = mysqli_query($con, "SELECT id FROM `prj_dpr` WHERE `approve_reason_1ststg` != '' AND `status` = '4' GROUP BY `dpr_date`, `created_by` ORDER BY `id` DESC ");
                                 }
                                $total_results_pm = mysqli_num_rows($result_pm_count);
                                $total_results_emp = mysqli_num_rows($result_emp_count);
                              $_SESSION['totalRes'] = $totalRes = $total_results_pm + $total_results_emp;
                               $_SESSION['totalPage'] =  $totalPage = ceil($totalRes/10);
                              ?>
                             </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" id="txtHint">
                                <div class="table-responsive">
                                   <table class="table table-striped" >
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>DPR By</th>
                                                <th>DPR Date</th>
                                                <th>Project</th>
                                                <th>Subproject</th>
                                                <th>DPR Submitted On</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>  <?php
                            $i = 1;
                            if ($total_results_pm > 0 && in_array($_SESSION['ERP_SESS_ID'], $get_pm_data)) {
                                while ($fetch_pm = mysqli_fetch_object($result_pm)) {
                                    $ldate_pm = date("Y-m-d", strtotime($fetch_pm->dpr_date)); 
                            ?>
                            <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                    <?php
                                    $name_pm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_pm->created_by'AND status='1'");
                                    $fetch_name_pm = mysqli_fetch_object($name_pm);
                                    echo $fetch_name_pm->fullname;
                                    ?>
                                </td>
                                <td><?php echo $fetch_pm->dpr_date;?></td> 
                                <td> 
                                    <?php
                                    $dpr_prj_pm = mysqli_query($con, "SELECT pname FROM `prj_project`  WHERE id='".$fetch_pm->projectID."' ");
                                    $fetch_dpr_pm=mysqli_fetch_object($dpr_prj_pm);
                                    echo $fetch_dpr_pm->pname;
                                    ?> 
                                </td> 
                                <td>
                                    <?php
                                    $dpr_sprj_pm = mysqli_query($con, "SELECT spname FROM `prj_subproject`  WHERE id='".$fetch_pm->subprojectID."' ");
                                    $fetch_dprs_pm=mysqli_fetch_object($dpr_sprj_pm);
                                    echo $fetch_dprs_pm->spname;
                                    ?> 
                                </td>
                                <td><?php echo $fetch_pm->created_on;?></td> 
                                <td><?php 
                                    if($fetch_pm->status == '0') {
                                        echo "<i style=color:#a13b24;><b>Pending For 1st Stage Approval</b></i> ";
                                    }
                                    ?>
                                </td>
                                <td> 
                                    <a href="../project/panel/prj_dpr_approve.php?id=<?php echo $fetch_pm->id; ?>&pdate=<?php echo $fetch_pm->dpr_date; ?>&created_by=<?php echo $fetch_pm->created_by; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
                                </td>
                            </tr>
                            <?php 
                            $i++;
                            }
                            } if ($total_results_emp > 0 && in_array($_SESSION['ERP_SESS_ID'], $get_data)) { 
                                while ($fetch_emp = mysqli_fetch_object($result_emp)) {
                                    $ldate_emp = date("Y-m-d", strtotime($fetch_emp->dpr_date)); 
                            ?>
                            <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                    <?php
                                    $name_emp = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_emp->created_by'AND status='1'");
                                    $fetch_name_emp = mysqli_fetch_object($name_emp);
                                    echo $fetch_name_emp->fullname;
                                    ?>
                                </td>
                                <td><?php echo $fetch_emp->dpr_date;?></td> 
                                <td> 
                                    <?php
                                    $dpr_prj_emp = mysqli_query($con, "SELECT pname FROM `prj_project`  WHERE id='".$fetch_emp->projectID."' ");
                                    $fetch_dpr_emp=mysqli_fetch_object($dpr_prj_emp);
                                    echo $fetch_dpr_emp->pname;
                                    ?> 
                                </td> 
                                <td>
                                    <?php
                                    $dpr_sprj_emp = mysqli_query($con, "SELECT spname FROM `prj_subproject`  WHERE id='".$fetch_emp->subprojectID."' ");
                                    $fetch_dprs_emp=mysqli_fetch_object($dpr_sprj_emp);
                                    echo $fetch_dprs_emp->spname;
                                    ?> 
                                </td>
                                <td><?php echo $fetch_emp->created_on;?></td> 
                                <td><?php 
                                    if($fetch_emp->status == '4') {
                                        echo "<i style=color: #711210;;><b>Pending For 2nd Stage Approval</b></i> ";
                                    }
                                    ?>
                                </td>
                                <td> 
                                    <a href="../project/panel/prj_dpr_approve.php?id=<?php echo $fetch_emp->id; ?>&pdate=<?php echo $fetch_emp->dpr_date; ?>&created_by=<?php echo $fetch_emp->created_by; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
                                </td>
                            </tr>
                            <?php 
                            $i++;
                            } 
                            } ?>
                                        </tbody>
                                    </table>
                                </div>
<?php $page = 1; ?>
                                <!-- /.table-responsive -->
                                  <ul class="pagination">
                                  <li><button type="button" value = '1' onclick="showHint(this.value)">First</button></li>
                                  <li><button type="button" value = '1' onclick="showHint(this.value)">1</button></li>
                                  
                                  <?php if($page < $totalPage){ ?>

                                    <?php if($page > 3){ ?>
                                     <li><button type="button" >...</button></li>
                                    <?php } ?>
                                    <?php if($page > 2){ ?>
                                      <li><button type="button" value = '<?=($page-1)?>' onclick="showHint(this.value)"><?=($page-1)?></button></li>
                                    <?php } ?>
                                    <?php if($page > 1){ ?>
                                    <li><button type="button" value = '<?=$page?>' onclick="showHint(this.value)"><?php echo $page; ?></button></li>
                                      <!-- <a class="active" href="<?=BASE_URL?>/admin/generic-medicine/page/<?=$page?>"><?php echo $page; ?></a> -->
                                    <?php } ?>
                                    <?php if(($totalPage-$page) > 1){ ?>
                                        <li><button type="button" value = '<?=($page+1)?>' onclick="showHint(this.value)"><?php echo $page+1; ?></button></li>
                                      <!-- <a href="<?=BASE_URL?>/admin/generic-medicine/page/<?=($page+1)?>"><?php echo $page+1; ?></a> -->
                                    <?php } ?>

                                  <?php } else if($page == $totalPage) { ?>

                                    <?php if(($totalPage-1) > 2){ ?>
                                      <a href="" style="pointer-events: none;">...</a>
                                    <?php } ?>
                                    <?php if(($totalPage-1) > 1){ ?>
                                    <li><button type="button" value = '<?=($totalPage - 1)?>"' onclick="showHint(this.value)"><?php echo $totalPage-1; ?></button></li>

                                      <!-- <a href="<?=BASE_URL?>/admin/generic-medicine/page/<?=($totalPage - 1)?>"> <?php echo $totalPage-1; ?> </a> -->
                                    <?php } ?>

                                  <?php } ?>


                                  <?php if(($totalPage-$page) > 2){ ?>
                                     <li><button type="button" >...</button></li>
                                    <!-- <a href="" style="pointer-events: none;">...</a> -->
                                  <?php } ?>

                                  <?php if(($totalPage-$page) > 1 || $totalPage > 1){ ?>
                                  <li><button type="button" value = '<?=$totalPage?>' onclick="showHint(this.value)"> <?php echo $totalPage; ?></button></li>
 
                                    <!-- <a <?= ($page==$totalPage)?'class="active"':''; ?> href="<?=BASE_URL?>/admin/generic-medicine/page/<?=$totalPage?>">
                                      <?php echo $totalPage; ?>
                                    </a> -->
                                  <?php } ?>

                                  <li><button type="button" value = '<?php echo $totalPage; ?>' onclick="showHint(this.value)">Last</button></li>
                                </ul>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>

