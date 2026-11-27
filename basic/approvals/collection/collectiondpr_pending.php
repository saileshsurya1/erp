<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php');
error_reporting(0);
$erpid = $_SESSION['ERP_SESS_ID'];
$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
$res = mysqli_fetch_object($qry);
$m_ref = $res->mstr_ref_id;
if($m_ref == 0)
{
 $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
} 
else 
{
 $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
}
$afmstrdata =mysqli_fetch_object($ftchmstrdata);
$get_adminvalue=$user='';
if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==8))
{
 $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
 }
if ($afmstrdata->loc_type=="project")
{
  $user=$_SESSION['ERP_SESS_ID'];
}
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
            xmlhttp.open("GET", "collection/get_colldpr_page.php?q=" + str, true);
            xmlhttp.send();
        }
    }
</script>

 <style type="text/css">
.pagination {
  display: flex;
  justify-content: center;
  list-style: none;
  margin: 20px 0;
  padding: 0;
}

.pagination li {
  margin: 0 10px;
}

.pagination li a {
  color: #333;
  display: block;
  padding: 5px 10px;
  text-decoration: none;
  transition: all 0.3s ease;
}

.pagination li a:hover {
  background-color: #333;
  color: #fff;
}
</style>
    
               <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <?php 
                              $result = mysqli_query($con,"SELECT * FROM `coll_dpr` WHERE `by_Approve_ID`='' AND status='0' GROUP By `dpr_date`,`created_by` ORDER BY `dpr_date` DESC"); 
                              $_SESSION['totalRes'] = $totalRes = mysqli_num_rows($result);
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
                                        <tbody>

                <?php
                 if($_SESSION['ERP_SESS_ID']==$get_adminvalue){
                            $result = mysqli_query($con,"SELECT * FROM `coll_dpr` WHERE `by_Approve_ID`='' AND status='0' GROUP By `dpr_date`,`created_by` ORDER BY `dpr_date` DESC LIMIT 0,10"); 
                            $i=1;    
                             while($fetch=mysqli_fetch_object($result))
                               {
                               $ldate = date("Y-m-d", strtotime($fetch->dpr_date)); 
                ?>
                    <tr>  
                         <td><?php echo $i;?></td> 
                         <td>
                               <?php
                               $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->created_by'AND status='1'");
                               $fetch_name = mysqli_fetch_object($name);
                               echo $fetch_name->fullname;
                               ?>
                         </td>
                         <td><?php echo $fetch->dpr_date;?></td> 
                         <td> <?php
                                $dpr_prj = mysqli_query($con, "SELECT pname FROM `prj_project`  WHERE id='".$fetch->projectID."' ");
                                $fetch_dpr=mysqli_fetch_object($dpr_prj);
                                echo $fetch_dpr->pname;
                              ?> 
                         </td> 
                         <td>
                              <?php
                                $dpr_sprj = mysqli_query($con, "SELECT spname FROM `prj_subproject`  WHERE id='".$fetch->subprojectID."' ");
                                $fetch_dprs=mysqli_fetch_object($dpr_sprj);
                                echo $fetch_dprs->spname;
                              ?> 
                         </td>
                         <td><?php echo $fetch->created_on;?></td> 
                         <td><?php 
                            if($fetch->status == '0')
                              {
                             echo "<i style=color:#FF8C00;>Pending</i> ";
                              }
                         ?>
                         </td>
                         <td> 
                        <a href="../collection/col_dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
                        </td>
                    </tr>
                 <?php 
                  $i++;
                  }            
                  ?>
                                       </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                                 <ul class="pagination">
                                  <li><button type="button" value = '1' onclick="showHint(this.value)">First</button></li>
                                  <?php if($totalPage>4 && $page < 3) { ?>
                                  <li><button type="button" value = '1' onclick="showHint(this.value)">1</button></li>
                                  <li><button type="button" value = '2' onclick="showHint(this.value)">2</button></li>
                                  <li><button type="button" value = '3' onclick="showHint(this.value)">3</button></li>
                                  <?php }else if($page < $totalPage){ ?>
                               <?php if($page != 1){ ?><li><button type="button" value = '1' onclick="showHint(this.value)">1</button></li><?php } ?>
                                    <?php if($page > 3){ ?><li><button type="button" value = ''>...</button></li><?php } ?>
                                    <?php if($page > 2){ ?><li><button type="button" value = '<?php echo $page-1; ?>' onclick="showHint(this.value)"><?php echo $page-1; ?></button></li><?php } ?>
                                    <li><button type="button" value = '<?php echo $page; ?>' onclick="showHint(this.value)"><?php echo $page; ?></button></li>
                                    <li><button type="button" value = '<?php echo $page+1; ?>' onclick="showHint(this.value)"><?php echo $page+1; ?></button></li>
                                  <?php }else if($totalPage>4 && $page == $totalPage){ ?>
                                    <?php if($page != 1){ ?><li><button type="button" value = '1' onclick="showHint(this.value)">1</button></li><?php } ?>
                                    <li><button type="button" value = '...'>...</button></li>
                                    <?php if($page > 2){ ?><li><button type="button" value = '<?php echo $page-1; ?>' onclick="showHint(this.value)"><?php echo $page-1; ?></button></li><?php } ?>
                                    <li><button type="button" value = '<?php echo $page; ?>' onclick="showHint(this.value)"><?php echo $page; ?></button></li>
                                  <?php }
                                   ?>

                                  <li><button type="button" value = '<?php echo $totalPage; ?>' onclick="showHint(this.value)">Last</button></li>
                                </ul>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
<!-- /row ends here -->
<?php }?>

