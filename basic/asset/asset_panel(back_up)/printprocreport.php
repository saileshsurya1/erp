<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
   $(document).ready(function () {
     window.print();
   });
</script>
<div class="panel-body">
<div class="table-responsive">
   <table class="table table-striped">
      <thead>
         <tr>
            <th>Slno</th>
            <th>Asset PR No</th>
            <th>Date</th>
            <th>Placed By</th>
            <th>Cost Center</th>
            <th>Location</th>
            <th>Position</th>
            <th>Status</th>
            <th>Stdate</th>
            <th>Operation</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $assetID = array("2","74","316","215","1","55","12");
        if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
            $query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM (SELECT COUNT(*) as `num` FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id GROUP BY x.aset_pr_no ORDER BY x.created_on DESC) X");
        } else { 
            $emp_id = $_SESSION['ERP_SESS_ID'];
            $query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM (SELECT COUNT(*) as `num` FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.status = '0' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC) X");
        }  

        $total_pages = mysqli_fetch_array($query);
        $total_pages = $total_pages['num_t'];
        $limit = 30;
        if(isset($_GET['page'])) { 
            $page = $_GET['page'];
        } else {
            $page = 0;
        }
        if($page) 
        $start = ($page - 1) * $limit;
        else
        $start = 0;
        if ($page == 0) $page = 1;
        $prev = $page - 1;
        $first_number = $prev+1;
        $showing_limit = $first_number+2;
        $next = $showing_limit + 1;
        $lastpage = ceil($total_pages/$limit);
        $last_number = $lastpage-2;
        $pagination = "";
        if($lastpage > 1) {   
            $pagination .= "<div class=\"pagination\">";
            if ($page > 1) {
                $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;";
                $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
            } else {
                $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
            }
            if ($page > $last_number) {
                for($i = $last_number; $i <= $last_number+2; $i++) {
                    $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
            } else {
                for($i = $first_number; $i <= $showing_limit; $i++) {
                    $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
            }
            if ($page < $last_number) {
                $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
            } else {
                $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
            $pagination.= "</div>\n";       
        }
        //$assetID = array("2","74","316","215","1");
        if($_GET['empid'])  {
              $user_id = $_GET['empid'];
              $assetID = array("2","74","316","215","1","55","330");
                if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                 // if(isset($_GET['spname']))  {
                    if($_GET['spname'] !="")  {
                $search = $_GET['select_search'];
                if($search == 1) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 3) { 
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);                           
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id  AND u.req_to = z.id AND x.project = v.id  AND z.fullname LIKE '%$spname%' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY u.pr_id DESC");
                } else if($search == 6) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.created_on = '$spname' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC ");
                } else if($search == 7) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.godown LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 8) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND v.pname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 9) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);

                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND z.fullname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 10) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    if($spname == 'approved') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '1' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    } else if($spname == 'rejected') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '2' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '0' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    }
                } else if($search == 11) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id  AND u.req_to = z.id AND x.project = v.id  AND u.date=' $spname' AND u.status = '0' GROUP BY x.aset_pr_noORDER BY x.created_on DESC");
                } else {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC "); 
                }
            } else {
                $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id  GROUP BY x.aset_pr_no ORDER BY x.id DESC limit $start,$limit"); 
            }
            $total_results = mysqli_num_rows($result);
            if($total_results == 0) {
                $Error_message="NO RECORDS FOUND.";
            }
            $i=$start;
            while($fetch=mysqli_fetch_object($result)) {
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->aset_pr_no; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <?php
                $id = $fetch->xid;
                $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                $fetch_name = mysqli_fetch_object( $query1);
            ?>
            <td><?php echo $fetch_name->fullname; ?></td>
            <td><?php echo $fetch->pname;?></td>
            <td><?php echo $fetch->godown; ?></td>
            <?php
                $id = $fetch->xid;
                $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                $fetch_position = mysqli_fetch_object( $query);
            ?>
            <td><?php echo $fetch_position->fullname; ?></td>
            <?php if($fetch->xstatus == '2') { ?>
            <td><?php echo "rejected";?></td>
            <?php } else if($fetch->xstatus == '1') { ?>
            <td><?php echo "approved";?></td>
            <?php } else { ?>
            <td><?php echo "pending";?></td>
            <?php } ?>
            <td><?php echo $fetch_position->date; ?></td>
            <td><a href="vwpg_pr_data.php?id=<?php echo $fetch->xid; ?>"
                    style="text-decoration:none;"
                    class="btn btn-primary btn-xs"><b>view</b></a></td>
        </tr>
        <?php $i++; } ?>
         <?php  }  else{
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.* FROM aset_pr x,aset_pr_req_to y WHERE x.id = y.pr_id AND x.req_by = '$emp_id'  OR y.req_to = '$emp_id'");
        $query_array =  array();
        $x =1;
        while($query_ftch = mysqli_fetch_object($query)) {
            $id =$query_ftch->req_to;
            if($_GET['spname'] !="")  {
                $search = $_GET['select_search'];
                if($search == 1) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.aset_pr_no = '$spname'  GROUP BY x.aset_pr_no  ASC");
                } else if($search == 3) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND z.fullname LIKE '$spname' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 6) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.created_on = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC ");
                } else if($search == 7) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.godown LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 8) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND v.pname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 9) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND z.fullname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 10) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    if($spname == 'approved') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.status = '1' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    } else if($spname == 'rejected') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.status = '2' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.status = '0' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    }
                } else if($search == 11) {

                    $spname = mysqli_real_escape_string($con,$_GET['spname']);

                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND u.date=' $spname' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY u.pr_id DESC");
                } else {

                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC ");
                }

            } else {

                $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')   GROUP BY x.aset_pr_no ORDER BY x.id DESC limit $start,$limit");
            }
            $i=$start; 
            while($fetch=mysqli_fetch_object($result)) {
                $x++;
            ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->aset_pr_no; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <?php
                $id = $fetch->xid;
                $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id ");
                $fetch_name = mysqli_fetch_object( $query1);
            ?>
            <td><?php echo $fetch_name->fullname; ?></td>
            <td><?php echo $fetch->pname;?></td>
            <td><?php echo $fetch->godown; ?></td>
            <?php
                $id = $fetch->xid;
                $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                $fetch_position = mysqli_fetch_object( $query);
            ?>
            <td><?php echo $fetch_position->fullname; ?></td>
            <?php if($fetch->xstatus == '2') { ?>
            <td><?php echo "rejected";?></td>
            <?php } else if($fetch->xstatus == '1') { ?>
            <td><?php echo "approved";?></td>
            <?php } else { ?>
            <td><?php echo "pending";?></td>
            <?php } ?>
            <td><?php echo $fetch_position->date; ?></td>
            <td>
                <a href="vwpg_pr_data.php?id=<?php echo $fetch->xid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a>
            </td>
        </tr>
        <?php $i++; 
        } 
        } if($x==1) {
            $Error_message="NO RECORDS FOUND.";
        }
    

    if(isset($Error_message)) {
        echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
    ?>
    </tbody>
</table>
   <?php
    if(!isset($_GET['spname'])) {
        echo $pagination;
    } 
    ?>
</div>
<?php
}
}
?>

<!-- /.table-responsive -->