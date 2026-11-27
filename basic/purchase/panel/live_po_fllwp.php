<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['sbmtflwp'])){

$po_tbl_id = $_POST['po_id'];
$follw_dte = $_POST['follw_dte'];
$follow_msg =mysqli_real_escape_string($con,$_POST['follow_msg']);
//$flwp_stats = $_POST['flwp_stats'];
$nxt_flw_up_dte = $_POST['nxt_flw_up_dte'];
$followup_by_id =$_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');

$ins_qry = mysqli_query($con,"INSERT INTO `prj_po_followup`(`po_tbl_id`, `follw_dte`, `follow_msg`, `nxt_flw_up_dte`, `followup_by_id`, `created_on`, `status`) VALUES ('$po_tbl_id', '$follw_dte', '$follow_msg', '$nxt_flw_up_dte', '$followup_by_id', '$created_on', '1')");

$last_id = mysqli_insert_id($con);
if($ins_qry){

  $up_qry = mysqli_query($con,"UPDATE `prj_po_order` SET `followup_dte`='$follw_dte',`nxt_fllwp_dte`='$nxt_flw_up_dte' WHERE `id`=".$po_tbl_id);
} 

if($ins_qry){
include_once('tlgrm_po_fllwp_ntfcn.php'); 
  $msg = "PO Follow Up Added Successfully.";
}
}


if(isset($_POST['canlpo'])){
$po_tbl_id = $_POST['po_id'];
$feth_qry = mysqli_query($con,"SELECT `follow_up_status` FROM `prj_po_order` WHERE `id`=".$po_tbl_id);
$ftch=mysqli_fetch_object($feth_qry);
if($ftch->follow_up_status == '7'){$flwp_stats = '4';} if($ftch->follow_up_status == '3'){$flwp_stats = '8';}

$follw_dte = date('Y-m-d');
$cancl_msg =mysqli_real_escape_string($con,$_POST['cancl_msg']);

$followup_by_id =$_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');

$ins_qry = mysqli_query($con,"INSERT INTO `prj_po_followup`(`po_tbl_id`, `follw_dte`, `follow_msg`,  `followup_by_id`, `created_on`, `status`) VALUES ('$po_tbl_id', '$follw_dte', '$cancl_msg', '$followup_by_id', '$created_on', '1')");


if($ins_qry){


  $canc_qry = mysqli_query($con,"UPDATE `prj_po_order` SET `follow_up_status`='$flwp_stats',`followup_dte`='$follw_dte',`status` = 0 WHERE `id`=".$po_tbl_id);




  $msg = "PO Follow Up Cancelled Successfully.";
}
}
?>


<?php
if(isset($_POST['sbmtacptnce'])){
$po_acc_id =$_POST['po_acc_id'];

$ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);

    $pic_name = time().rand(1000,9999).'.'.$ext;

    $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'po_acceptance_attachment/'.$pic_name);

  $accqry = mysqli_query($con,"UPDATE `prj_po_order` SET `po_attachment`='$pic_name' WHERE `id`=".$po_acc_id);
if($accqry){

  $msg = "PO Acceptance Added Successfully.";
}
}


 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PO Details : Suryam Group</title>
  <!-- Bootstrap Core CSS -->

    
    <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <script src="../../js/bootstrap.min.js"></script> 


       
    

        <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

          <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->


<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

             <script>
$(document).ready(function() {
   
   
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
<style type="text/css">
 .modal-body {
  overflow-y: auto;
}


</style>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
<!-- <script>
    // data table search for each field...
    $(document).ready(function() {
        // Setup - add a text input to each footer cell
        $('#pro_id thead tr').clone(true).appendTo( '#pro_id thead' );
        $('#pro_id thead tr:eq(1) th').each( function (i) {
            var title = $(this).text();
            $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
     
            $( 'input', this ).on( 'keyup change', function () {
                if ( table.column(i).search() !== this.value ) {
                    table
                    .column(i)
                    .search(this.value)
                    .draw();
                }
            } );
        } );
     
        var table = $('#pro_id').DataTable( {
            orderCellsTop: true,
            fixedHeader: true
        } );
    } );
</script>  --> 
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">PO Details</h4>
                         <a href="mng_po_fllwp.php" class="btn btn-info btn-xs">ALL PO</a> 
						 <a href="live_po_fllwp.php" class="btn btn-default btn-md active">LIVE PO</a>
                            <a href="compltd_po_fllwp.php" class="btn btn-info btn-xs">CAN/CLS/COM</a>
                            <a href="todays_po_fllwp.php" class="btn btn-info btn-xs">FOLLOWUP SCHEDULE</a>   
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
  
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" >
                                <form method="post" class="form-inline" style="text-align:right;" action="livepolistdetailsdownld_reprt.php"> 
                                    
                                    <input type="submit" name="podetaildown_freport" value="Download Details of PO" class="btn btn-warning btn-xs"> 
                                
                                </form>
<p id="msging"><?php if(isset($msg)) { ?>
  <script>
$(document).ready(function(){
    $("#msging").fadeOut(3000);
});
</script>
<?php echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }?></p>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#b49d12a3;"> 

                                      <th>Sl.no</th>
                                     
                                      <th>PO No</th>
                                      <th>PO Date</th>
                                      <th>Organisation</th>
                                      <th>Project</th> 
                                      <th>Supplier Name</th>
                                      <th>Contact</th>
                                      <th>Attach</th>
                                       <th>Status</th>
                                      <th>Operations</th>
                                           </tr> 

                                        </thead> 

                                         <tbody>

                                            
<?php


$dte  = date('Y-m-d');                     
        //echo $sdept;
        $result1 = mysqli_query($con,"SELECT emp_name FROM hr_employee_service_register WHERE department_id= '10' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
		while($prfq=mysqli_fetch_object($result1)){
$pr_no_ref[] = $prfq->emp_name;


		}		

if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

		{
                $result = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname` FROM `prj_po_order` y, `prj_project` z,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`mstr_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'  ORDER BY y.`id` DESC");

                  

                  

                 



                        $i=1;

                    while($fetchp=mysqli_fetch_object($result))



                        {



                ?>


                                        <tr> 

                               
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetchp->po_no; ?></td>
                        <td><?php echo $fetchp->apprv_date; ?> </td>
                         <td><?php echo $fetchp->organisation; ?></td>
                       <td style="width:250px;"><?php echo $fetchp->pname; ?></td>
                       
                        <td><?php echo $fetchp->supplier_name; ?></td>
                        <td><?php echo $fetchp->supl_contact; ?></td>
                       
                       
                        <td>
                          <a href="dwld_po_accptnc.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->po_attachment; ?>"><?php echo $fetchp->po_attachment; ?></a>
                        </td>
                        <td><?php echo $fetchp->sname; ?></td>
                
                        <td nowrap>
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalfollowup<?php echo $i; ?>">Follow Up</button>


                          <?php if($fetchp->po_attachment == '') {?>

                             <button type="button" class="btn btn-success" data-toggle="modal"  data-target="#Acceptancemodal<?php echo $i; ?>">Acceptance</button>

                          <?php } ?>  


<!--         <form>               
                                        <script>
$('#modalfollowup<?php //echo $i; ?>').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Button that triggered the modal
  var recipient = button.data('whatever') // Extract info from data-* attributes
  var modal = $(this)
  modal.find('.modal-body #image').attr('src',recipient)
})


                          </script>    -->  


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Follow Up</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">
<?php $stats = array("4", "5", "8"); 
if(!in_array($fetchp->follow_up_status , $stats)) {?>
       <form name="myflwp" method="post" id="myflwp<?php echo $i; ?>">
        <div class="form-group col-lg-6 col-md-6">
          <label for="follw_dte">Follow Up Date</label>
<input type="text" name="follw_dte" id="follw_dte<?php echo $i; ?>" value="<?php echo date('Y-m-d'); ?>" readonly class="form-control" >

<input type="hidden" name="po_id" value="<?php echo $fetchp->id; ?>">
 
        </div>
                <div class="form-group col-lg-6 col-md-6">
          <label for="follow_msg">Message</label>

<textarea name="follow_msg" id="follow_msg" class="form-control" placeholder="Message" required></textarea>
        </div>
		
    
       
<!--   
                               <script type="text/javascript">
  $('#modalfollowup<?php //echo $i; ?>').on('shown.bs.modal', function () {
    $(this).find('.modal-dialog').css({width:'auto',
                               height:'auto', 
                              'max-height':'100%'});
});
</script> -->

<!-- <script type="text/javascript">
  $(document).ready(function(){
  $("#a<?php //echo $i; ?>").click(function(){

$('#modalfollowup<?php //echo $i; ?>').modal('hide');
//$("#emp_id").html('');
$('#modalfollowup<?php //echo $i; ?>').on('hidden.bs.modal', function () {
  $(this).find("#yo<?php //echo $i; ?>").val('');
       location.reload();

});

  })

})
</script> -->
    

     <script>

   $(function () {

    $('#datetimepicker<?php echo $i; ?>').datetimepicker({

      format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
      

    });

  });

</script>


          <!--<div class="form-group col-lg-6 col-md-6">
          <label for="flwp_stats">Status</label>
         <select id="flwp_stats" class="form-control" name="flwp_stats" required>
            <option value="">--Select--</option>
                   <?php

                                                $query = "SELECT * FROM mstr_status WHERE status='1'";

                                                $resw = mysqli_query($con,$query);

                                                while ($resul = mysqli_fetch_object($resw))

                                                {

                                                    echo '<option value="'. $resul->id .'">'. $resul->sname .'</option> ';

                                                }

                                            ?>
          
          </select>
        </div>-->

                        <div class="form-group col-lg-6 col-md-6">
          <label for="nxt_flw_up_dte">Next Follow Up Date</label>

                <div class='input-group date' id='datetimepicker<?php echo $i; ?>'>
                  <input type="text" class="form-control" name="nxt_flw_up_dte" id="nxt_flw_up_dte<?php echo $i; ?>" autocomplete="off"  placeholder="Next Follow Up Date" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
  
  </div>


<div class="form-group col-lg-6 col-md-6">
          
                
                <input type="submit" name="sbmtflwp" value="ADD" class="btn btn-success" id="sbmtflwp">
<!--   <script type="text/javascript">
    
    $(document).ready(function(){

      $("#sbmtflwp").click(function(){

        alert("Po Follow Up Added Successfully.");
      })
    })
  </script> -->
  </div>
  <div class="col-lg-12">
  <input type="button"  onClick="if(confirm('Do you want to cancel the PO?')){ document.getElementById('myflwp<?php echo $i; ?>').style.display = 'none'; document.getElementById('cancl_msg<?php echo $i; ?>').style.display = 'block';}" value="CANCEL" class="btn btn-danger" id="canlpo<?php echo $i; ?>">
		</div>

 </form>
 <div  id="cancl_msg<?php echo $i; ?>" style="display:none;">
 <form method="post">
 <div class="form-group">
          <label for="follow_msg">Reason for Cancel</label>
<input type="hidden" name="po_id" value="<?php echo $fetchp->id; ?>">
<textarea name="cancl_msg"  class="form-control" placeholder="Cancel Reason" required></textarea>
</div>
<input type="submit" name="canlpo" value="SUBMIT" class="btn btn-success">	<input type="button" name="back_btn" value="BACK" class="btn btn-warning"  onClick="document.getElementById('myflwp<?php echo $i; ?>').style.display = 'block'; document.getElementById('cancl_msg<?php echo $i; ?>').style.display = 'none';">	
</form>
        </div>
	
 
 
<?php } else{?>

  <p style="font-size: 20px;color: #fc8403;"> Follow Up Completed</p>
<?php } ?>
        </div>
<!--  <p style="padding-top: 160px;">&nbsp;</p>  -->    
        <div class="modal-footer">
       
      <!-- only for reference, not in use -->

  </div>
  <div class="modal-body">

     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                      <th>Sl.no</th>
                                     
                                      <th>Date</th>
                                      <th>Message</th>
                                      <th>Next Follow Up</th>
                                      <th>Follow Up By</th> 
                 
                                           </tr> 

                                        </thead> 
                                        <tbody>
<?php $ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_po_followup` x,`mstr_emp` y WHERE x.`followup_by_id` = y.`id` AND x.`po_tbl_id`=".$fetchp->id." ORDER BY `id` DESC");

$k =1;
while($ftch = mysqli_fetch_object($ft_qry)) {?>
                                         
                                          <tr>
                                            
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo $ftch->follw_dte; ?></td>
                                            <td ><?php $str = $ftch->follow_msg; 
                                            echo wordwrap($str,50,"<br>\n");?></td>
                                           
                                            <td><?php echo $ftch->nxt_flw_up_dte; ?></td>
                                            <td><?php echo $ftch->fullname; ?></td>
                                          </tr>
                                         
                                         <?php $k++;}?>
                                         </tbody>

                                       </table>
									   <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
									   
									   <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th>Sl. No.</th>
									   <th>Material</th>
									   <th>UOM</th>
									   <th>Qty. Ordered</th>
									   <th>Dispatched</th>
									   <th>Pending</th>
									   </tr>
									   

                                        </thead> 
                                       
									   
									   <?php 
									   $k = 1; 
									   $po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND y.`status`='1' AND x.`po_no`='".$fetchp->po_no."'");

$ft_po = mysqli_fetch_object($po_qry_in);


 if(mysqli_num_rows($po_qry_in) > 0){
									   
									   ?>
									    <tbody>
										<?php $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,sum(x.`dispatched_qty`) as k,x.`ordr_qty`as l,x.`pending`,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='".$fetchp->po_no."' GROUP BY x.`modl_id`"); 
                    while($roww = mysqli_fetch_object($po_qry)) {?>
					<tr>
					<td> <?php echo $k; ?></td>
					
					<td><?php echo $roww->material_name; ?></td>
					<td><?php echo $roww->uom; ?></td>
					<td><?php echo $roww->l; ?></td>
					<td><?php echo $roww->k; ?></td>
					<td><?php echo $roww->l - $roww->k; ?></td>
					</tr>
					 <?php $k++; }?>
										</tbody>
										<?php $pr_qry_in = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_dispatch_initial_po_material` x,`prj_dispatch_initial_pr_material` y,`prj_dispatch` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id` = z.`unique_id` AND z.`status`='1' AND x.`po_no`='".$fetchp->po_no."' AND x.`status`='1' AND y.`status`='1' ");



       if(mysqli_num_rows($pr_qry_in) > 0) {
 
while($row_pr = mysqli_fetch_object($pr_qry_in)) { ?>

                                        									
										<?php
  



                             $pr_nw_qry = mysqli_query($con, "SELECT x.`matrl_id_pr`,x.`uom_pr`,x.`ordr_qty_pr`,sum(x.`dispatched_qty_pr`) as `ttl_disp`,y.`material_name` FROM `prj_dispatch_initial_pr_material` x,`prj_material` y,`prj_dispatch` z  WHERE x.`matrl_id_pr`=y.`id` AND x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no`  AND x.`ref_po_no`='".$fetchp->po_no."' AND x.`status`='1' AND z.`status`='1' AND x.`pr_no`='".$row_pr->pr_no."' GROUP BY x.`matrl_id_pr`") ;
							 if(mysqli_num_rows( $pr_nw_qry) > 0){?>
							 <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th colspan="6">PR: <?php echo $row_pr->pr_no;?></th>
									   </tr>
									   

                                        </thead>
<tbody>	
							 <?php   
                       $k=1;
                       while($row1 = mysqli_fetch_object($pr_nw_qry))  {  

?>

                                         

                                               <tr>
                       
                             <td> <?php echo $k; ?></td>
                       <td><?php echo $row1->material_name; ?></td>
                        
                      <td><?php echo $row1->uom_pr;  ?></td> 
                      <td><?php echo $row1->ordr_qty_pr;  ?></td>

                      <td><?php echo $row1->ttl_disp;  ?></td>
                      <td><?php echo $row1->ordr_qty_pr - $row1->ttl_disp;  ?></td>  




            </tr>

							 <?php  $k++; }} ?> 
                                           
                                        
										</tbody>
<?php }}?>
                                      
 <?php }  else {?><tbody>
<?php
                                  $po_qry = mysqli_query($con, "SELECT x.`po_no`,y.*,z.`material_name` FROM `prj_po_order` x,`prj_quotation_material` y,`prj_material` z WHERE x.`unique_id`=y.`unique_id` AND z.`id`=y.`matid` AND x.`po_no`='".$fetchp->po_no."' AND y.`status`='1'");
$j=1;
      if(mysqli_num_rows($po_qry) > 0) {
		  while($roww = mysqli_fetch_object($po_qry)) {
                      ?>             

                                         

                                               <tr>
                             
                             <td> <?php echo $j; ?></td>
                      <td><?php echo $roww->material_name; ?></td>
                      <td><?php echo $roww->uom; ?></td>
                      <td><?php echo $roww->qty; ?></td>

                     

                      <td>0</td>
                      <td><?php echo $roww->qty; ?></td>
            
			</tr>
	  <?php  $j++;} ?>
                   </tbody>
				   
 
 

 <?php $pr_qry = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_po_order` x,`prj_quote_material_vitual_table` y WHERE x.`unique_id`=y.`unique_id` AND x.`po_no`='".$fetchp->po_no."'");

       if(mysqli_num_rows($pr_qry) > 0) {


while($row_pr = mysqli_fetch_object($pr_qry)) {;


     
 ?> <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                       <th colspan="6">PR: <?php echo $row_pr->pr_no;?></th>
									   </tr>
									   

                                        </thead>
<tbody>										       

                           <?php

                           $nw_pr =  $row_pr->pr_no;

                              $pr_nw_qry = mysqli_query($con, "SELECT x.*,z.`material_name`,z.`uom` FROM `prj_quote_material_vitual_table` x,`prj_material` z,`prj_po_order` a  WHERE x.`material_id` =z.`id` AND a.`status`='1' AND a.`po_no` = '".$fetchp->po_no."' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '".$row_pr->pr_no."' ") ;

$k=1;
      while($row1 = mysqli_fetch_object($pr_nw_qry))  {  ?> 
                                               <tr>
                       
                             <td> <?php echo $k; ?></td>
                       <td><?php echo $row1->material_name; ?></td>                       
                      <td><?php echo $row1->uom;  ?></td> 
                      <td><?php echo $row1->qty;  ?></td>
                      <td>0</td>
                      <td><?php echo $row1->qty;  ?></td>  
					  </tr>
					  <?php  $k++; }?> 
					  </tbody>
 <?php  }}}}  ?>

                                            </table>
  </div>
</div>
</div>
</div>     
<!-- Modal -->
<div class="modal fade" id="Acceptancemodal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="accptncmodl" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h5 class="modal-title" id="accptncmodl"><p style="color: darkred;font-size:25px;">Acceptance</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">

       <form name="myflwp" method="post" enctype="multipart/form-data">
        <div class="form-group col-lg-6 col-md-6">
          <label for="file_attchmnt">Attach File</label>
<input type="file" name="file_attchmnt" id="file_attchmnt" value=""  class="form-control" required>
<input type="hidden" name="po_acc_id" value="<?php echo $fetchp->id; ?>">

 
        </div>
 

        </div>

        <div class="modal-footer">
       
     <input type="submit" name="sbmtacptnce" value="SUBMIT" class="btn btn-success" id="sbmtacptnce">  

  </div>
</form>
</div>
</div>
</div> 
                        </td>
                    </tr>


		<?php $i++; }} ?>




                                        </tbody>

                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
