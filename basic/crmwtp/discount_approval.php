<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['submit'])){
   
   $request_date = $_POST['date'];
   $product_category = mysqli_escape_string($con, $_POST['product_category']);
   $requested_by = $_SESSION['ERP_SESS_ID'];
   $request_no=generateRequestNo($con);
   
    $customer_type = $_POST['customer_type'];
    $customer_name = $_POST['customer_name'];
    $order_amount = $_POST['order_amount'];
    $transaction_amount = $_POST['transaction_amount'];
    $transportation = $_POST['transportation'];
    $distance = $_POST['distance'];
    $dis_per = $_POST['dis_per'];
    $valid_upto = $_POST['valid_upto'];


$insqry = "INSERT INTO `crmwtp_discount_list`(`request_no`, `request_date`, `category_id`, `requested_by`, `request_status`, `status`,`customer_type`,`customer_id`,`order_amount`,`transaction_amount`,`transportation`,`shipping_distance`,`discount`,`valid_upto`) VALUES ('$request_no', '$request_date', '$product_category', '$requested_by', '1', '1','$customer_type','$customer_name','$order_amount','$transaction_amount','$transportation','$distance','$dis_per','$valid_upto')";

$sql = mysqli_query($con,$insqry);
if($sql){

$discount_request_id=mysqli_insert_id($con);

      if(isset($_POST['product_id'])){

      $nm = count($_POST['check']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $product_id=$_POST['product_id'][$i];
         $uom=mysqli_real_escape_string($con,$_POST['uom'][$i]);
         $rate=$_POST['rate'][$i];
         $qty=$_POST['qty'][$i];


         $discount=$_POST['discount'][$i];
         $discount_rate=$_POST['discount_rate'][$i];
         $before_discount_wogst=$_POST['before_discount_wogst'][$i];
         $after_discount_wogst=$_POST['after_discount_wogst'][$i];
         $total_discount_wogst=$_POST['total_discount_wogst'][$i];

         $gst=$_POST['gst'][$i];

         $before_discount_wgst=$_POST['before_discount_wgst'][$i];
         $after_discount_wgst=$_POST['after_discount_wgst'][$i];
         $total_discount_wgst=$_POST['total_discount_wgst'][$i];
         

          if($rate!='' and $qty!='')
          {
        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_discount_list_details`(`discount_request_id`, `material_id`,  `uom`, `qty`,`rate`,`discount`,`discount_rate`, `before_discount_wog`,`after_discount_wog`,`total_discount_wog`,`gst`, `before_discount_wg`,`after_discount_wg`,`total_discount_wg`,`created_by`, `status`) VALUES ('$discount_request_id', '$product_id','$uom','$qty', '$rate', '$discount','$discount_rate','$before_discount_wogst','$after_discount_wogst','$total_discount_wogst','$gst','$before_discount_wgst','$after_discount_wgst','$total_discount_wgst', '$requested_by', '1')");
        }
      }
    }
}

if ($sql){

     $msg = "Discount Request List Added Successfully.";
    header("Location:discount_approval.php?msg=".$msg);
}
else{

    $msg = "Discount Request list Already Added.";
    header("Location:discount_approval.php?msg=".$msg);
}

}
function generateRequestNo($con)
{
    $sql="Select * from `crmwtp_discount_list` ORDER BY id DESC LIMIT 1";
    $res = mysqli_query($con , $sql);
    $row=mysqli_fetch_object($res);
    $id=$row->id+1;
    return 'SID0000'.$id;
}

 ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Discount Approval: Suryam Group</title>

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
/*.sidebar{
  display: none;
}
#page-wrapper {
  margin-left: 0px;
  }*/
</style>
</head>
<body>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
          <form action="" method="post" enctype="multipart/form-data" >
          <div class="row">
              
                    <div class="col-lg-12">
                        <h4 class="page-header">
                          <button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
                              <i class="fa fa-arrow-left"></i>
                            </button>
                             <button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
                              <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </button>
                          Manage Discount Approval
                          <span style="float:right;">
                            

                            <a href="discountlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                        </h4>
                        
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button type="button" onClick='javascript:location.href="discount_approval.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Request</button> 
                        <button type="button" onClick='javascript:location.href="approval_discountlist.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Pending</button>
                        <button type="button" onClick='javascript:location.href="discount_summary_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Discount list</button> 
                       <!--  <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button>  -->
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Customer Type</label>
                            <select name="customer_type" id="customer_type"  class="form-control" onchange="getcustomer(this.value);">

                              <option value="">--Select--</option>
                              <option value="1">Existing</option>
                              <!-- <option value="2">New</option> -->
                             
                              </select>
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group" id="cnew">
                              <label for="customer_id">Customer Name</label>
                                <select name="customer_name" id="customer_name"  class="form-control" >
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
                            <input type="text" name="order_amount" class="form-control">
                              
                          </div>
                      </div>

                    </div>
                     <div class="col-lg-12">
                     
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Transaction Amount</label>
                            <input type="text" name="transaction_amount" class="form-control" readonly="">
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Transportation</label>
                            <select name="transportation" id="transportation"   class="form-control " onchange="changeprice();">
                              <option value="">--Select--</option>
                              <option value="1">FOR</option>
                              <option value="2" >Ex-price</option>
                            </select>
                              
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Shipping Distance</label>
                             <input type="number" name="distance" id="distance" placeholder=""  class="form-control " autocomplete="off" onblur="changeprice();" onkeypress="ValidateNumberOnly();" >
                              
                          </div>
                      </div>
                      
                      
                      


                    </div>
                     <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                            <label for="product_category">Prduct Category</label>
                              <select name="product_category" id="product_category"  class="form-control">

                               
                            <option value="">--Select--</option>
                             <?php
                            
                                        $qry = "SELECT * FROM `crmwtp_subprdct` x WHERE x.`status`='1' order by sub_prdct_nme  ";
                                        $res = mysqli_query($con,$qry );
                                        while ($restat = mysqli_fetch_object($res))
                                        {
                                            echo '<option value="'. $restat->id .'">'. $restat->sub_prdct_nme .'</option> ';
                                        }
                                    ?>
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Date</label>
                          <div class='input-group date' id='datetimepicker2'>
                                <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"   class="form-control datepicker" autocomplete="off" readonly >
                                <span class="input-group-addon">
                                   <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                          </div>                                  
                            </div>
                      </div>

                      <div class="col-lg-4">
                          <div class="form-group">
                              <label for="customer_type">Discount req</label>
                              <div class="input-group">
                              <input type="text" name="dis_per" id="discount" class="form-control">
                              <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                            </div>
                          </div>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Valid upto</label>
                          <div class='input-group date' id='datetimepicker1'>
                                <input type="text" name="valid_upto" id="valid_upto" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"   class="form-control datepicker" autocomplete="off"  >
                                <span class="input-group-addon">
                                   <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                          </div>                                  
                            </div>
                      </div>
                    </div>
                      
                    <!-- /.col-lg-12 -->
                    <div class="row">
                      <?php if(isset($_GET['msg'])) { echo "<i style=color:#5cb85c;>".$_GET['msg']."</i>"; } ?>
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
                        <td colspan="8"></td>
                        <td colspan="3" align="center" style="border-left: 1px solid black;">TOTAL AMOUNT WO GST</td>
                        <td colspan="4" align="center" style="border-left: 1px solid black;border-right: 1px solid black;">TOTAL AMOUNT WITH GST</td>
                      </tr>
                      <tr> 
                        <th><input type="checkbox" name="checksel" class="checkall"></th> 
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
                          echo "<tr align='center'><td colspan='17'> $Error_message </td></tr>";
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
     $("#product_category").change(function() { 

        var sub = $(this).val();
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_discountdata.php",
            data:{su_id:sub,str:'add'},
            type:'POST',
            beforeSend: function() {
                 $('#product_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#product_list").html(resp);
               $('.datetimepicker2').datetimepicker({

                           format:'YYYY-MM-DD',
                      
                      widgetPositioning:{
                        horizontal: 'auto',
                        vertical: 'bottom'
                       
                    }
                    });
               changeprice();
             
            }
          });
        } 
        else{
          $("#product_list").html('');
        }
    });

   
    $("#discount").on("keyup blur", function() { 

        getValues();
    });
    
      
      $(".checkall").click(function () {
          $(".checkbtn").prop('checked', $(this).prop('checked'));
          //$('.qtt').attr('readonly', false);
      });
</script>
<script>
       
  function getValues() {
 
    var discount=document.getElementById('discount').value;
    var obj = document.getElementsByTagName("*");
    //var objsel = document.getElementsByTagName("select");
    
    for(var i=0; i<obj.length; i++) {

       if(obj[i].name == "rate[]"){
        var rate = obj[i].value;

       } 
       if(obj[i].name == "qty[]"){
        var qty = obj[i].value;

       }
       if(obj[i].name == "gst[]"){
        var gst = obj[i].value;

       }

       if(obj[i].name == "discount[]"){
        var dis;
        if(rate>0 && qty>=0 && discount!='')
        {
         
          dis=(rate*discount/100);
           obj[i].value=dis.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "discount_rate[]"){
        var disrate;
        if(rate>0 && qty>=0 && discount!='')
        {
         
          disrate=parseFloat(rate)-(rate*discount/100);
           obj[i].value=disrate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "before_discount_wogst[]"){
        var diswobrate;
        if(rate>0 && qty>=0 && discount!='')
        {
         
          diswobrate=parseFloat(qty*rate);
           obj[i].value=diswobrate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "after_discount_wogst[]"){
        var diswoarate;
        if(rate>0 && qty>=0 && discount!='')
        {
         
          diswoarate=parseFloat(qty*disrate);
           obj[i].value=diswoarate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "total_discount_wogst[]"){
        var totalwodis;
        if(rate>0 && qty>=0 && discount!='')
        {
         
          totalwodis=parseFloat(qty*dis);
           obj[i].value=totalwodis.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       } 
       if(obj[i].name == "before_discount_wgst[]"){
        var diswgbrate;
        if(rate>0 && qty>=0 && gst!='' && discount!='')
        {
         
          diswgbrate=diswobrate+parseFloat(diswobrate*gst)/100;
           obj[i].value=diswgbrate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "after_discount_wgst[]"){
        var diswgarate;
        if(rate>0 && qty>=0 && gst!='' && discount!='')
        {
         
          diswgarate=diswoarate+parseFloat(diswoarate*gst)/100;
           obj[i].value=diswgarate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "total_discount_wgst[]"){
        var totalwgdis;
        if(rate>0 && qty>=0 && gst!='' && discount!='')
        {
         
          totalwgdis=parseFloat(diswgbrate-diswgarate);
           obj[i].value=totalwgdis.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       
      


    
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
  function changeprice()
          {
            var transpt= $('#transportation').val();
             var distns= $('#distance').val();
             if(transpt==1)
             {
              $('#distance').prop('readonly',false);
             }
             else{
              $('#distance').prop('readonly',true);
             }

            $( ".matsel" ).each(function() {
              var matid= $(this).val();
              var wrwp=$(this);
              if(matid!=''){
                  $.ajax({
                      url:"getmaterialdetails.php",
                      data:{matid:matid,transpt:transpt,distns:distns},
                      type:'POST',

                      success:function(response) {

                        var resp = JSON.parse($.trim(response));

                         $(wrwp).closest('#append').find('#uom').val(resp['uom']);
                         $(wrwp).closest('#append').find('#rate').val(resp['minrate']);
                         //$(wrwp).closest('#append').find('#minrate').val(resp['minrate']);

                         getValues();
                      }

                    });
                  
                  
                }

              });

          }
  function getcustomer(val)
    {
      if(val==1)
      { 
  $('#cnew').html('<label for="customer_id">Customer Name</label> <select name="customer_name" id="customer_name"  class="form-control"><option value="">--Select--</option> <?php $orgn = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `status` = '1'  and cust_status='1' ");  while ($rowadd = mysqli_fetch_object($orgn)) { $select=''; ?><option value="<?php echo $rowadd->id; ?>" <?php echo $select; ?>><?php echo mysqli_real_escape_string($con, $rowadd->companynm); ?></option> <?php  } ?> </select>');
      }
      else{
        $('#cnew').html('<label for="customer_id">Customer Name</label> <input type="text" name="customer_name" id="customer_name" placeholder="" value=""  class="form-control " autocomplete="off" >');
         
      }
    }
    function ValidateNumberOnly()
    {
    if ((event.keyCode < 48 || event.keyCode > 57)) 
    {
       event.returnValue = false;
    }
    }
</script> 
 <!-- Metis Menu Plugin JavaScript -->
<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>
</body>
</html>

