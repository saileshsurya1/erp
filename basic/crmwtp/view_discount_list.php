<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$sql22=mysqli_query($con,"SELECT * FROM crmwtp_discount_list WHERE id='".$_GET['id']."'");
$res22=mysqli_fetch_object($sql22);
 $catid=$res22->category_id;

 ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Discount list: Suryam Group</title>

           <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->


 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({

           format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
  });
</script>
<style type="text/css">
  label{
    text-align: center;
}
.glyphicon{
    line-height: 0 !important;
}
.cursor{
    pointer-events: none;
    opacity: 0.7;
  }
</style>
</head>
<body>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
          <form action="" method="post" enctype="multiart/form-data" >
          <div class="row">
              
                    <div class="col-lg-12">
                        <h4 class="page-header">
                          <button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
                              <i class="fa fa-arrow-left"></i>
                            </button>
                             <button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
                              <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </button>
                          Manage Discount list
                          <span style="float:right;">
                            <a href="discountlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                        </h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button type="button" onClick='javascript:location.href="discount_approval.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Request</button>
                        <button type="button" onClick='javascript:location.href="approval_discountlist.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Pending</button>
                        <button type="button" onClick='javascript:location.href="discount_summary_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Discount list</button> 
                        <!-- <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button> --> 
                    </div>
                     <div class="col-lg-12">
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Customer Type</label>
                            <select name="customer_type" id="customer_type"  class="form-control cursor" onchange="getcustomer(this.value);">

                              <option value="">--Select--</option>
                              <option value="1" <?php if($res22->customer_type=='1'){ echo 'selected';} ?>>Existing</option>
                              <!-- <option value="2">New</option> -->
                             
                              </select>
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group" id="cnew">
                              <label for="customer_id">Customer Name</label>
                                <select name="customer_name" id="customer_name"  class="form-control cursor" >
                                  <option value="">--Select--</option>
                                   <?php $orgn = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `status` = '1'  and cust_status='1' "); 
                                    while ($rowadd = mysqli_fetch_object($orgn)) { 
                                    $select='';
                                    if($res22->customer_id==$rowadd->id){ $select='selected';} ?>
                                    <option value="<?php echo $rowadd->id; ?>" <?php echo $select; ?>><?php echo mysqli_real_escape_string($con, $rowadd->companynm); ?></option>
                                     <?php  } ?> 
                                   </select>
                              
                          </div>
                      </div>
                       <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Order Amount</label>
                            <input type="text" name="order_amount" class="form-control" value="<?php echo $res22->order_amount; ?>" readonly>
                              
                          </div>
                      </div>

                    </div>
                     <div class="col-lg-12">
                     
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Transaction Amount</label>
                            <input type="text" name="transaction_amount" class="form-control" readonly="" value="<?php echo $res22->transaction_amount; ?>" >
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Transportation</label>
                            <select name="transportation" id="transportation"   class="form-control cursor" onchange="changeprice();">
                              <option value="">--Select--</option>
                              <option value="1" <?php if($res22->transportation=='1'){ echo 'selected';}  ?>>FOR</option>
                              <option value="2" <?php if($res22->transportation=='2'){ echo 'selected';}  ?>>Ex-price</option>
                            </select>
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Shipping Distance</label>
                             <input type="number" name="distance" id="distance" placeholder=""  class="form-control " autocomplete="off" onblur="changeprice();" value="<?php echo $res22->shipping_distance; ?>" readonly>
                              
                          </div>
                      </div>
                      
                      
                      


                    </div>
                     <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                            <label for="product_category">Prduct Category</label>
                              <select name="product_category" id="product_category"  class="form-control cursor">

                               
                            <option value="">--Select--</option>
                             <?php
                            
                                        $qry = "SELECT * FROM `crmwtp_subprdct` x WHERE x.`status`='1' order by sub_prdct_nme  ";
                                        $res = mysqli_query($con,$qry );
                                        while ($restat = mysqli_fetch_object($res))
                                        {
                                          $select='';
                                    if($res22->category_id==$restat->id){ $select='selected';}
                                            echo '<option value="'. $restat->id .'"'.$select.'>'. $restat->sub_prdct_nme .'</option> ';
                                        }
                                    ?>
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Date</label>
                          <div class='input-group date' id='datetimepicker1'>
                                <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo $res22->request_date; ?>"   class="form-control datepicker" autocomplete="off" readonly >
                                <span class="input-group-addon">
                                   <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                          </div>                                  
                            </div>
                      </div>

                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Discount req</label>
                            <input type="text" name="dis_per" id="discount" class="form-control" value="<?php echo $res22->discount; ?>" readonly>
                              
                          </div>
                      </div>
                    </div>
                      
                    <!-- /.col-lg-12 -->
                    <div class="row">
                      <?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>
                      <div class="col-lg-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                <span>&nbsp;
                </span>
                
               
              </div>
              <!-- panel heading ends-->
              <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped">
                    <thead> 
                      <tr>
                        <td colspan="7"></td>
                        <td colspan="3">TOTAL AMOUNT WO GST</td>
                        <td></td>
                        <td colspan="3">TOTAL AMOUNT WITH GST</td>
                      </tr>
                      <tr> 
                        <th>#</th>
                        <th>Material</th>
                        <th>Uom</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Discount</th>
                        <th>Discount Rate</th>
                        <th>B Discount</th>
                        <th>A Discount</th>
                        <th>Total Discount</th>
                        <th>GST</th>
                        <th>B Discount</th>
                        <th>A Discount</th>
                        <th>Total</th>
                      </tr> 
                    </thead> 
                     <tbody id="product_list">
                      
<?php 
          
        $Error_message="NO RECORDS FOUND.";

        ?>
                 
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>




                     


                 </div>
                <!-- /.table-responsive -->
                
              </div>
              <!-- panel body ends-->

 

                     </div>

                </div>



                    </div>
            </div>
          </form>




     </div>
        <!-- /#page-wrapper -->

<?php require_once('../footer.php'); ?>

   </div>
<!-- /#wrapper -->

<script type="text/javascript">
  var sub = <?php echo $_GET['id'];?>;
   getPriceList(sub);
     $("#product_category").change(function() { 
      var sub = $(this).val();
      getPriceList(sub);
       
    });
     function getPriceList(sub)
     {
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_discountdata.php",
            data:{su_id:sub,str:'view'},
            type:'POST',
            beforeSend: function() {
                 $('#product_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#product_list").html(resp);
             
            }
          });
        } 
     }
     function fullscreen()
  {
    $('.sidebar').hide();
    $('#page-wrapper').css("margin-left","0px");
    $('#maxim').hide();
    $('#minim').show();
  } 
  function miniscreen()
  {
    $('.sidebar').show();
    $('#page-wrapper').css("margin-left","200px");
    $('#minim').hide();
    $('#maxim').show();
  }
</script>
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>