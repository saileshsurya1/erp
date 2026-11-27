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
                        <h4 class="page-header">Asset Recovery</h4>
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
                                            <th>Asset No</th>
                                            <th>Recovery Date</th>
                                            <th>Present Location</th> 
                                            <th>Asset Name</th>
                                            <th>Recovered From</th>
                                            <th>Quality</th>
                                            <th>Reason</th>
                                            <th>Operations</th>
                                            <th>Status</th>
                                        </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
$query =  mysqli_query($con, "SELECT COUNT(*) as `num` From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id ");
$total_pages = mysqli_fetch_array($query);
$total_pages = $total_pages['num'];

$total_pages = mysqli_fetch_array($query);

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
          
if(isset($_GET['spname'])) // For Search
{
$search = $_GET['select_search'];
if($search == 1)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "x.auto_serial = '$spname'";
}
else if($search == 2)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "y.recovery_date = '$spname'";
}
else if($search == 3)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "y.location LIKE '%$spname%'";
}
else if($search == 4)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "x.description LIKE '%$spname%'";
}
else if($search == 5)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "z.fullname LIKE '%$spname%'";
}
else if($search == 6)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "y.quality LIKE '%$spname%'";
}
else if($search == 7)
{
 $spname = mysqli_real_escape_string($con,$_GET['spname']);
$qut = "y.reson LIKE '%$spname%'";
}
// Prevent SQL-Injection
$result = mysqli_query($con,"SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id AND $qut ORDER BY y.recovery_date DESC"); 
}
else // For Normal
{
    
    $emp_id = $_SESSION['ERP_SESS_ID'];
    // for 2nd stage approval by dept head start
    $aprvr_dept_qry = mysqli_query($con,"SELECT department_id,dept_head FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
    $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
    // for 2nd stage approval by dept head end
    $aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Recovery'");
    $aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);
    $output = array();
    if ($emp_id == '55') {
        $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial)";
        // echo $pend_data_qry;
        $result = mysqli_query($con,$pend_data_qry);
    }elseif($aprvr_dept_id->dept_head == $emp_id) {
         $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.recovered_from = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.recovered_from = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
         // echo $pend_data_qry;
         $result = mysqli_query($con,$pend_data_qry);
        }
         
    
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
                        
                        <td><?php echo $fetch->recovery_date; ?></td>
                        <td><?php echo $fetch->location; ?></td>
                        <td><?php echo $fetch->description; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->quality; ?></td>
                        <td><?php echo $fetch->reson; ?></td>
                        <td><button id="sts_chnge" data-deptstatus="<?php echo $fetch->status;?>" data-recfrom="<?php echo $fetch->recovered_from;?>" data-asetno="<?php echo $fetch->auto_serial;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >Approve</button></td>
                        <td>Pending</td>
                        
                       
                        
                             
             
                       
                            
                  
                     
                       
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

<script>
    $('#sts_chnge').on("click", function(){
          
            var aset_no =  $(this).data('asetno');           
            var recfrom =  $(this).data('recfrom');           
            var deptstatus =  $(this).data('deptstatus');
            $.ajax({
                type:"POST",
                url:"asset/aset_recovery_detail_ajx.php",
                data:{aset_no:aset_no,recfrom:recfrom,deptstatus:deptstatus},
                dataType:"JSON",
                success:function(result){
                    if (result.success == 'Approved successfully.') {
                        alert(result.success);
                    window.location.reload();
                }
                    
                }
            });
            });
</script>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
              
            
             


      
