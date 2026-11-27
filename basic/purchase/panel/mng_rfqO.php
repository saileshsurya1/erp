<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage RFQ Details : Suryam Group</title>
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
<style type="text/css">.popover{ word-wrap:break-word; }</style>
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
                        <h4 class="page-header">Manage RFQ Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                
                             <span><button onClick='javascript:location.href="add_rfq_mnl.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD RFQ</button>

                </span>

                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                             <th>Sl. No</th>
                            <th>RFQ No.</th>
                            <th>RFQ Date</th>
							<th>Project Type</th>
                            <th>Project</th>							
                            <th>Placed By</th>
                            <th>No. Of Quotes</th>
                            <th>Operations</th>
                            
                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

<?php




                $result = mysqli_query($con,"SELECT x.*,y.`pname`,a.`prj_type`,z.`fullname` FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` =y.`id` AND x.`prj_type`= a.`id` AND x.`status`='1' AND x.`maker_id`= z.`id` AND x.`rfq_type`='MANUAL' ");


                        $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                ?>

                <tr><td><?php echo $i; ?></td>
                  <td><?php echo $fetch->rfq_no; ?></td>
                  <td><?php $date = $fetch->created_on;
                    $dt = new DateTime($date); 
                    echo $dt->format('Y-m-d');
                    ?></td>
					<td><?php echo $fetch->prj_type; ?></td>
                  <td><?php echo $fetch->pname; ?></td>
				   
                  <td><?php echo $fetch->fullname; ?></td>
                  <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation_original` where `rfq_no` =".$fetch->rfq_no);

                  $cntftch = mysqli_fetch_object($cntqry);
                  echo $cntftch->num; ?></td>
                  <td><!-- <a href="resend_mnl.php?rfq_no=<?php //echo $fetch->rfq_no; ?>& uniq_id =<?php //echo $fetch->unique_id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Resend</b></a> -->
                    
                   <a onClick="window.open('resend_mnl_rfq.php?rfq_no=<?php echo $fetch->rfq_no; ?>&uniq_id=<?php echo $fetch->unique_id;?>', '_blank','width=700,height=500')" style="text-decoration:none;" class="btn btn-primary btn-xs"   ><b>Resend</b></a>
                   <a href="javascript:void(0)" class="btn btn-info btn-xs" data-toggle="popover" data-placement="left" data-content="" id="datacontent<?php echo $fetch->id;?>" onClick="getId('<?php echo $fetch->id;?>', '<?php echo $fetch->rfq_no;?>', '<?php echo $fetch->unique_id;?>')"> Show Link </a>
                   <a href="view_rfq_mnl.php?rfq_no=<?php echo $fetch->rfq_no;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                 

                </tr>

                <?php $i++; } ?>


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
        <script>
        function getId(mid, rfq, unique) {
            var content = "http://erpsurya.co.in/basic/purchase/panel/rfq_quote_mnl.php?rfq_no="+rfq+"&unique_id="+unique;

            $('#datacontent'+mid).attr('data-content', content);
            $('[data-toggle="popover"]').popover();
        }
</script>
        

    </body>
</html>
