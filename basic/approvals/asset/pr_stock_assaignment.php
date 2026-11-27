<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');

?>


<script>
    $(document).ready(function() { 
        startclock ();

        $('#sdate, #tdate').datetimepicker({

            format:'YYYY-MM-DD',

            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom'
            }
        });
    });
</script>
<script type="text/javascript">

function getPic()
{
   var select_search = document.getElementById('select_search').value;
   if(select_search == '1')
   {

     // $('#spname').datetimepicker();
     showDate();
   }
   else
   {
   $('#ldt').load('gettxtfld.php').fadeIn('fast');
   }
}







function showDate()
{
    $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });
}
 function closeDate(){
      $('#spname').datepicker({
      format: "YYYY-MM-DD"
    }).on('change', function(){
        $('.datepicker').hide();
    });

 }
</script>
<script type="text/javascript">
$(document).ready(function(){
    
$("#submitdt").click(function(){
    
var sdate = $("#sdate").val();
var tdate = $("#tdate").val();
// var HSN = $("#itemcode").val();
// var select = $('#itemtype').val();
// var desc = $("#itemdesc").val();
// var tname = $("#tname").val();

// Checking for Blank Fields.

if( sdate ==''){
$('#sdate').css("border","2px solid #ec1313");
alert("Please provide from date");
$('#sdate').focus();
return false;
}
if( tdate ==''){
  $('#sdate').css("border","1px solid #D3D3D3");
$('#tdate').css("border","2px solid #ec1313");
alert("Please provide the from date ");
$('#tdate').focus();
return false;
}
// if( HSN ==''){
//    $('#itemname, #itemno').css("border","1px solid #D3D3D3");
// $('#itemcode').css("border","2px solid #ec1313");
// alert("Provide HSN code");
// $('#itemcode').focus();
// return false;
// }
// if( select ==''){
//    $('#itemname, #itemno, #itemcode').css("border","1px solid #D3D3D3");
// $('#itemtype').css("border","2px solid #ec1313");
// alert("Select sub-type");
// $('#itemname').focus();
// return false;
// }
// if( desc ==''){
//      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

// $('#itemdesc').css("border","2px solid #ec1313");
// alert("Provide description ");
// $('#itemdesc').focus();
// return false;
// }

else {
    return true;
}

});
});

</script>
 <script type="text/javascript">
$(document).ready(function(){
    
$("#submitnm").click(function(){
    
var sname = $("#spname").val();
var choose = $("#select_search").val();
// var tdate = $("#tdate").val();
if( choose ==''){
$('#select_search').css("border","2px solid #ec1313");
alert("Please provide field for search");
$('#select_search').focus();
return false;
}

if( sname ==''){
$('#spname').css("border","2px solid #ec1313");
alert("Please provide name for search");
$('#spname').focus();
return false;
}

else {
    return true;
}

});
});

</script>
<!-- <script type="text/javascript">
    
   $("#select_search").change(function(){

 var select = $("#select_search").val();
  if( select == '4'){

   $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });

  }
  else{
    closeDate();
  }

   });
</script> -->



           
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Stock Assignment</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <!--   <div class="row"> -->
                                   
                                   
                            </div>
                                
                           
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="padding:10px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                        <tr> 
                                                 <th>Slno</th>
                                                <th> Asset No</th>
                                                <th>Serial No</th>
                                                <th>Name Of Asset</th>
                                                <th>Date Of Purchase</th>
                                                <th> Current Location</th>
                                                <th> Used By</th>
                                                <th> From Date</th>
                                                <th>Operations</th>
                                                <th>Status</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
// $query = mysqli_query($con, "SELECT COUNT(*) as `num_t`  FROM ( SELECT COUNT(*) as `num` FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status = '1' GROUP BY x.auto_serial) as X ");

$emp_id = $_SESSION['ERP_SESS_ID'];
// for 2nd stage approval by dept head start
$aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
$aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
// for 2nd stage approval by dept head end
$aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Stock Assignment'");
$aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);
$output = array();
if ($emp_id == $aprvl_matrix_first_aprvr->frstgemp) {
    $pend_data_qry = "SELECT COUNT(*) as `num_t`  FROM (SELECT COUNT(*) as `num` FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)) as X";
    $query = mysqli_query($con,$pend_data_qry);
}else {
    // For Sibun sir 2nd stage approval
    
        $pend_data_qry = "SELECT COUNT(*) as `num_t`  FROM (SELECT COUNT(*) as `num` FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial)) as X";
    $query = mysqli_query($con,$pend_data_qry);
    // while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
    //     $output[] = $pending_all_data;
    // }
}

$total_pages = mysqli_fetch_array($query);
$total_pages = $total_pages['num_t'];

$limit = 30;                                 // How many items to show per page


if(isset($_GET['page'])) { 
    $page = $_GET['page'];
} else {
    $page = 0;
}

if($page) 
    $start = ($page - 1) * $limit;          // First item to display on this page
else
    $start = 0;                             // If no page var is given, set start to 


/* Setup page vars for display. */
if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
$prev = $page - 1;                          // Previous page is page - 1

$first_number = $prev+1;                    // Mid Portion 
$showing_limit = $first_number+2;           // Pagination

$next = $showing_limit + 1;                 // Next page is page + 1

$lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
$last_number = $lastpage-2;

$pagination = "";

if($lastpage > 1)
{   
    $pagination .= "<div class=\"pagination\">";
   
    // Previous button
    if ($page > 1) 
     {
        $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
        $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
     }
    else
     {
        $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
        $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

     }
    
    
    if ($page > $last_number)
         {
              for($i = $last_number; $i <= $last_number+2; $i++)
         
            {
              $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
            }
         }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
         
            {
             $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
            }
      }
    
    // Next button
    if ($page < $last_number)
        {
        $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
        }
    else
        {
        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
  
   $pagination.= "</div>\n";       
}
          
             if(isset($_POST['submitnm'])) // For Search
                {
           
            $search = $_POST['select_search'];
            // Prevent SQL-Injection
            if($search == 1)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND auto_serial='$spname' AND y.status = '1' GROUP BY x.auto_serial");
                // $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND auto_serial LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
            }
            else if($search == 2)
                 {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND serial_no LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
            }
            else if($search == 3)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND description LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial ");
            }
            else if($search == 4)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND date_purchase LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
            }
             
            else if($search == 5)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
            }
            else if($search == 6)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial ");
            }
            else if($search == 7)
            {
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.assaign_dt LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
            }
            else if($search == 8)
            {
                // for approval status
                 $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status LIKE '%$spname%'  GROUP BY x.auto_serial");
                // echo '<pre>';print_r("SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status LIKE '%$spname%'  GROUP BY x.auto_serial");
            }
            else{
                $spname = mysqli_real_escape_string($con,$_POST['spname']);
                $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status = '1' GROUP BY x.auto_serial LIKE '%$spname%' "); 
                // if(mysqli_num_rows($result) == 0)
                // {
                //      $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  status = '1' AND auto_serial LIKE '%$spname%'");
            }
        }
        else // For Normal                    
        {
            $emp_id = $_SESSION['ERP_SESS_ID'];
            // for 2nd stage approval by dept head start
            $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
            $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
            // for 2nd stage approval by dept head end

            $aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Stock Assignment'");
            $aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);

            $output = array();
            if ($emp_id == $aprvl_matrix_first_aprvr->frstgemp) {
                $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,y.created_on as Created_date FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,y.created_on as Created_date FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial) ORDER BY Created_date DESC";
                
                $result = mysqli_query($con,$pend_data_qry);
            }else {
                // For Sibun sir 2nd stage approval
                
                 $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,y.created_on as Created_date FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,y.created_on as Created_date FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial) ORDER BY Created_date DESC";
                $result = mysqli_query($con,$pend_data_qry);
                // while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
                //     $output[] = $pending_all_data;
                // }
            }


            // $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status = '1' GROUP BY x.auto_serial ORDER BY x.id ASC limit $start,$limit");  previous query
 
           
        }
$total_results = mysqli_num_rows($result);
if($total_results == 0) // Set For Record Not Found 
{
    $Error_message="NO RECORDS FOUND.";
}

$i=$start; 
         while($fetch=mysqli_fetch_object($result))
        {
          ?>
                              
                                                       
                        <!-- <tr class="bg-org">   -->
                        <tr class="bg-org">  
                       
                        <td><?php echo $i; ?></td> 
                        
                        <td><?php echo $fetch->auto_serial ?></td>
                        
                        <td><?php echo $fetch->serial_no; ?></td>
                        <td><?php echo $fetch->description; ?></td>
                        <td><?php echo $fetch->date_purchase; ?></td>
                       
                        <?php

                        $serial = $fetch->auto_serial;
                        // echo $serial;
                        $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                        // $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                        if(mysqli_num_rows($ass_data) > 0){
                        while($fetch_ass_data = mysqli_fetch_object($ass_data))
                        {


                        ?>
                            <td><?php echo $fetch_ass_data->project_site; ?></td>
                            <td><?php echo $fetch_ass_data->fullname; ?></td>
                            <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                            <td><!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                            <a href="<?php echo SITE_URL;?>/basic/asset/asset_panel/aset_stock_assaign_detail_view.php?aset_no=<?php echo $fetch->asset_no; ?>&pg=pndng" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                             
                <!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                <?php 
                            if ($_SESSION['ERP_SESS_ID'] == 55) {
                            
                            ?>
                            <a href="manage_assaignment.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Manage Assignment</b></a>
                            <?php  }
                            ?>
                        </td>
                        <td><?php 
                        if ($fetch->status == 1) {
                            echo 'Approved';
                        }elseif ($fetch->status == 0) {
                            echo 'Rejected';
                        }else{
                            echo 'Pending';
                        }
                        
                        ?></td>
                        <?php 

                        }
                        } 

                        else 
                        {
                        ?>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td><!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                            <a href="<?php echo SITE_URL;?>/basic/asset/asset_panel/aset_stock_assaign_detail.php?aset_no=<?php echo $fetch->asset_no; ?>&pg=pndng" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                            <!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                            <?php 
                            if ($_SESSION['ERP_SESS_ID'] == 55) {
                            
                            ?>
                            <a href="manage_assaignment.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Manage Assignment</b></a>
                            <?php  }
                            ?>
                        </td>
                        <td><?php echo $fetch->status; ?></td>
                        <?php 
                        }
                        
                        ?>
                  
                     
                       
                    </tr> 
<?php $i++; }
    
?>
   
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
              
            
             


      
