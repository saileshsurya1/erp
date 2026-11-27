<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CS Pending Approval Details : Suryam Group</title>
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
                        <h4 class="page-header" style="color: brown;">CS Pending Approval Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                                        <script>
$(document).ready(function(){
    $("#msging").fadeOut(3000);
});
</script>
           <p id="msging"> <?php 
                if(isset($_GET['msg'])) { echo "<b style=color:green;>".$_GET['msg']."</b>";echo "<br>"; }
            ?>
</p>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                     <a href="comparison_statement_rqst.php" class="btn btn-info btn-xs" >All Request</a>  
                                      <a href="cs_initiate_pending_reqst.php" class="btn btn-info btn-xs">Pending Request</a>
                                      <a href="recheck_cs_rqst.php" class="btn btn-info btn-xs">Recheck Request</a> 
                                     <a href="pnding_cs_stmnt_rqst.php" class="btn btn-default btn-md active">Pending Approval</a>
                                     <a href="all_comparison_statement.php" class="btn btn-info btn-xs">CS Details</a>
                                     <a href="canceled_cs.php" class="btn btn-info btn-xs">Reopened CS</a>
                                        

                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                             <th>Sl. No</th>
                            <th>CS No</th>
                            <th>CS Date</th>
                            <th>No. Of Quote</th>
							<th>Project Type</th>
                            <th>Project</th>
                            <th>RFQ No.</th>
                            <th>Status</th>
                             <th>Date</th>
                              <th>Operations</th>
                                                 
                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

<?php




                $result = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC");


                        $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
        if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 82 || $_SESSION['ERP_SESS_ID']==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID'] == 6 || $_SESSION['ERP_SESS_ID'] == 202 || $_SESSION['ERP_SESS_ID']==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12 || $_SESSION['ERP_SESS_ID']==74) ) )    { ?>

                <tr><td><?php echo $i; ?></td>
                  <td><?php echo $fetch->id; ?></td>
                  <td><?php  $date = $fetch->created_on;
                             $dt = new DateTime($date);
                               
                       echo $dt->format('Y-m-d');?></td>
                  <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                  $cntftch = mysqli_fetch_object($cntqry);
                  echo $cntftch->num; ?></td>
				  <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                  $rfqftch = mysqli_fetch_object($rfqqry);
				  $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                  $ptypeftch = mysqli_fetch_object($ptypeqry);
                  echo $ptypeftch->prj_type; ?></td>
                  <td><?php echo $fetch->pname; ?></td>
                  <td><?php echo $fetch->rfq_no; ?></td>
                  <td><?php   if($fetch->canceled_flag != '0'){

                    echo 'CANCELED';
                  }
else{
    if($fetch->apprval_flag == '1'){

      echo 'INITIATED';

    }
    else if($fetch->apprval_flag == '2'){
      echo 'CHECKED';
    }
    else if($fetch->apprval_flag == '3'){
      echo 'PASSED';
    }
    else{
      echo 'APPROVED';
    } }?></td>
                  <td><?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?></td>
                  <td><a href="view_pending_cs.php?rfq_no=<?php echo $fetch->rfq_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a></td>

                </tr>
            <?php $i++;} ?>

                <?php  } ?>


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
