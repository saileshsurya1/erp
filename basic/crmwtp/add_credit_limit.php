<?php require_once('../auth.php');
require_once('../config.php'); ?>

<?php 
   session_start();
   if(isset($_POST['add_credit_lmt']))
   {
     $entered_by = $_SESSION['ERP_SESS_ID'];
     $credit_for=mysqli_real_escape_string($con,$_POST['credit_for']);
     $new_cust=mysqli_real_escape_string($con,$_POST['new_cust']);
     $cust=mysqli_real_escape_string($con,$_POST['cust']);
     $MOA=$_POST['MOA'];
     $exist_trans_amt=$_POST['exist_trans_amt'];
     $HCL_new=$_POST['HCL_new'];
     $HCL_Existing=$_POST['HCL_Existing'];
     $t_amount=$_POST['t_amount'];
     $t_area=$_POST['t_area'];
     $d_ate= date("Y-m-d H:i:s");
     $unique_id = date('Ymdhis');
   
   
     
   
      $query=mysqli_query($con,"INSERT INTO crmwtp_credit_limit(entered_by,credit_for, new_cust, cust, MOA_Minimum_Order_Amount, exist_trans_amt,HCL_new,HCL_Existing, t_amount,t_area, d_ate, unique_id, status) values ('$entered_by','$credit_for','$new_cust','$cust','$MOA','$exist_trans_amt','$HCL_new','$HCL_Existing','$t_amount','$t_area','$d_ate','$unique_id','1')");
   
   
     if($query){
     
     $cnd = count($_POST['terms']);
      for($i=0; $i<$cnd; $i++)
      {
        $terms = $_POST['terms'][$i];
       $amount = mysqli_real_escape_string($con,$_POST['amount'][$i]);
       $days = mysqli_real_escape_string($con,$_POST['days'][$i]);
       
   
   
       $query1 = mysqli_query($con, "INSERT INTO crmwtp_cred_limit_terms(terms,amount,days,unique_id,status) VALUES('$terms','$amount','$days','$unique_id','1')");
      }
   
    }
   
           if($query)
           {
               $msg= "Data entered successfully";
           }
   
   
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Add New Credit Limit : Suryam Group</title>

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
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!--<script src="../../js/bootstrap.min.js"></script> -->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script type="text/javascript">
         if(window.history.replaceState){
           history.replaceState(null, null, window.location.href);
         }
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
          $("#add_credit_lmt").click(function(){
         
         var enter_by = $("#enter_by").val();
         //var titleExp = /^[a-zA-Z\s]*$/;
         var credit_for = $("#credit_for").val();
         var new_cust =$("#new_cust").val();
         var MOA = $("#MOA").val();
         //var HCL_new = $("#HCL_new").val();
         var cust=  $("#cust").val();
         var exist_trans_amt=$("#exist_trans_amt").val();
         //var HCL_Existing=$("#HCL_Existing").val();
         var terms=$("#HCL_Existing").val();
         var days=$("#HCL_Existing").val();
         var amount=$("#HCL_Existing").val();
         
             
         
           if( enter_by ==''){
                     $('#enter_by').css("border","2px solid #ec1313");
                     alert("Select Data Entered By");
                     $('#enter_by').focus();
                     return false;
                     }
            // else if( !titleExp.test(enter_by)){
            //          $('#enter_by').css("border","2px solid #ec1313");
            //          alert("Only alphabets are allowed.");
            //          $('#enter_by').focus();
            //          return false;
            //          }
             else if( credit_for ==''){
                    $('#enter_by').css("border","1px solid #D3D3D3");
                    $('#credit_for').css("border","2px solid #ec1313");
                     alert("Enter Crdit For.");
                     $('#credit_for').focus();
                     return false;
                     }
            else  if(credit_for=='New Customer')
                  {
                    if( new_cust ==''){
                    $('#enter_by, #credit_for').css("border","1px solid #D3D3D3");
         
                     $('#new_cust').css("border","2px solid #ec1313");
                     alert("Enter New Customer Name .");
                     $('#new_cust').focus();
                     return false;
                     } 
                     else if( MOA ==''){
                    $('#enter_by, #credit_for,#new_cust').css("border","1px solid #D3D3D3");
         
                     $('#MOA').css("border","2px solid #ec1313");
                     alert("Enter MOA.");
                     $('#MOA').focus();
                     return false;
                     }
                    //  else if( HCL_new ==''){
                    // $('#enter_by, #credit_for,#new_cust, #MOA').css("border","1px solid #D3D3D3");
         
                    //  $('#HCL_new').css("border","2px solid #ec1313");
                    //  alert("Enter New highest Credit Limit.");
                    //  $('#HCL_new').focus();
                    //  return false;
                    //  }
                  } 
              else if(credit_for=='Existing Customer')
                  {
                    if( cust ==''){
                    $('#enter_by, #credit_for').css("border","1px solid #D3D3D3");
         
                     $('#cust').css("border","2px solid #ec1313");
                     alert("Enter New Customer Name .");
                     $('#cust').focus();
                     return false;
                     } 
                    //  else if( exist_trans_amt ==''){
                    // $('#enter_by, #credit_for,#cust').css("border","1px solid #D3D3D3");
         
                    //  $('#exist_trans_amt').css("border","2px solid #ec1313");
                    //  alert("Enter Transaction Amount.");
                    //  $('#exist_trans_amt').focus();
                    //  return false;
                    //  }
                    //  else if( HCL_Existing ==''){
                    // $('#enter_by, #credit_for,#cust, #exist_trans_amt').css("border","1px solid #D3D3D3");
         
                    //  $('#HCL_Existing').css("border","2px solid #ec1313");
                    //  alert("Enter New highest Credit Limit.");
                    //  $('#HCL_Existing').focus();
                    //  return false;
                    //  }
                  }
              else if( terms ==''){
                    $('#enter_by, #credit_for,#new_cust, #MOA, #cust').css("border","1px solid #D3D3D3");
                    $('#terms').css("border","2px solid #ec1313");
                     alert("Enter Terms.");
                     $('#terms').focus();
                     return false;
                     } 
             else if( amount ==''){
                    $('#enter_by, #credit_for,#new_cust, #MOA, #cust,  #terms').css("border","1px solid #D3D3D3");
                    $('#amount').css("border","2px solid #ec1313");
                     alert("Enter Amount.");
                     $('#amount').focus();
                     return false;
                     } 
              else if( days ==''){
                    $('#enter_by, #credit_for,#new_cust, #MOA, #cust, #terms,#amount').css("border","1px solid #D3D3D3");
                    $('#days').css("border","2px solid #ec1313");
                     alert("Enter no of days.");
                     $('#days').focus();
                     return false;
                     } 

               else
               {
         
                 return true;
               }            
         
          })
         
         });
         
          function ValidateNumberOnly()
            {
            if ((event.keyCode < 48 || event.keyCode > 57)) 
            {
               event.returnValue = false;
            }
            }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">
                      Credit Limit Details : 
                     </h4>
                  </div>
              </div>

               <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <h6 class="fw-bolder text-danger">* Kindly don't refresh the page while submitting the form.</h6>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <div class="text-right">
                        <button onClick='javascript:location.href="mng_cred_lim_list.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     </div>
                  </div>
               </div>

           
               <div class="row">
                  
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5><b>Details:</b></h5>
                  </div>
                

                  <?php 
                     if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                     ?>
                  <form name="form" method="post" class="forms-sample" >

                      <div class="form-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="enter_by">Entered By</label>
                              <select name="enter_by" id="enter_by"  class="form-control">
                              <?php
                                 $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                                 $efq=mysqli_query($con,$eq); 
                                 
                                 while ($egq = mysqli_fetch_object($efq))
                                     { 
                                   echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                     }
                                 ?>
                              </select>
                           </div>
                        </div>
                     </div> 
                     <div class="form-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="retailer">Credit For </label>
                              <select name="credit_for" id="credit_for" class="form-control">
                                 <option value="">--Select Customer Type--</option>
                                 <option value="New Customer">New Customer</option>
                                 <option value="Existing Customer">Existing Customer</option>
                              </select>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="new_cust1" style="display:none">
                           <div class="form-group">
                              <label for="retailer">Enter New Customer </label>
                              <input type="text" class="form-control" name="new_cust" id="new_cust" value="" placeholder="Enter Customer Name" autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="cust1"  style="display:none">
                           <div class="form-group">
                              <label for="enter_by">Select Customer</label>
                              <select name="cust" id="cust"  class="form-control">
                              <?php
                                 $sql = "SELECT * FROM `fin_customers`  WHERE `status` = '1' AND `cust_status`='1'  AND `group_type`='5' and `group_subtype` = '11' ";
                                 $res = mysqli_query($con, $sql);
                                  echo "<option value=''>--Select--</option>";
                                       if(mysqli_num_rows($res) > 0)
                                        {
                                   while($row = mysqli_fetch_object($res)) {
                                 
                                            echo "<option value='".$row->id."'>".$row->companynm."</option>"; 
                                 
                                       }
                                   } 
                                 ?>
                              </select>
                           </div>
                        </div>
                     </div>
                     <div class="form-row" id="MOA1" style="display:none">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" >
                              <div class="form-group">
                                 <label for="retailer">Enter Minimum Order Amount </label>
                                 <input type="text" class="form-control" name="MOA" id="MOA" value="" placeholder="Enter Minimum Order Amount" autocomplete="off"  onkeypress="ValidateNumberOnly();">
                              </div>
                           </div>
                     </div>
                     <div class="form-row" id="exist_trans_amt1" style="display:none">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" >
                           <div class="form-group">
                              <label for="retailer">Transaction Amt </label>
                              <input type="text" class="form-control" name="exist_trans_amt" id="exist_trans_amt" value="" placeholder="Existing Transaction Amount" readonly>
                           </div>
                        </div>
                     </div>
                     <div class="form-row" id="HCL_new1" style="display:none">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="new_cust1">
                           <div class="form-group">
                              <label for="retailer">Highest Credit Limit </label>
                              <input type="text" class="form-control" name="HCL_new" id="HCL_new" value="" placeholder="Enter Highest Credit Limit" readonly>
                           </div>
                        </div>
                     </div>
                     <div class="form-row"  id="HCL_Existing1" style="display:none">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="new_cust1">
                           <div class="form-group">
                              <label for="retailer">Highest Credit Limit  </label>
                              <input type="text" class="form-control" name="HCL_Existing" id="HCL_Existing" value="" readonly>
                           </div>
                        </div>
                     </div>
                     <script>
                        $(document).ready(function(){
                        
                        $("#credit_for").change(function()
                        {
                          val1=$('#credit_for').val();
                        if(val1=="New Customer")
                        {
                          $("#new_cust1").show();
                          $("#MOA1").show();
                          $("#HCL_new1").show();
                          $("#cust1").hide();
                          $("#exist_trans_amt1").hide();
                          $("#HCL_Existing1").hide();
                        }
                        else
                        {
                          $("#new_cust1").hide();
                           $("#MOA1").hide();
                           $("#HCL_new1").hide();
                          $("#cust1").show();
                          $("#exist_trans_amt1").show();
                          $("#HCL_Existing1").show();
                        }
                           
                        });
                                 
                        
                        
                        
                        });
                                  
                     </script>
                     <div class="sushmita">
                        <div class="form-row">
                           <!-- for update purpose -->
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="terms">Terms</label>
                                 <select name="terms[]" id="terms" class="form-control">
                                    <option>--Select--</option>
                                    <option>PDC Cheque</option>
                                    <option>Sec Cheque</option>
                                    <option>BG</option>
                                    <option>LC</option>
                                    <option>Agmt</option>
                                    <option>Cash Credit</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="distance">Amount</label>
                                 <input type="text" name="amount[]" id="amount" placeholder="Enter Amount" class="form-control dis amount"  autocomplete="off"  onkeypress="ValidateNumberOnly()";>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="sl">Days</label>
                                 <input type="text" name="days[]" id="days" placeholder="Enter no Of days"  class="form-control order_no" autocomplete="off"  onkeypress="ValidateNumberOnly();">
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <button type="button" class="btn btn-primary btn-xs add_field_button">+</button>
                              </div>
                           </div>
                        </div>
                     </div>
                        <script>
                           $(document).ready(function(){
                             var lim  = 15;
                             var wrap = $(".sushmita");
                            // var add= $(".add_field_button");
                              var x = 1; 
                           
                           
                             $(".add_field_button").click(function(){ 
                           
                           //alert("ggg");
                              
                                 if(x<lim)
                                 {
                                   x++;
                                   $(wrap).append('<div class="col-lg-12" id="dd">  <div class="col-lg-3">  <div class="form-group"><label for="terms">Terms</label><select name="terms[]" id="terms" class="form-control"><option>--Select--</option><option>PDC Cheque</option><option>Sec Cheque</option><option>BG</option><option>LC</option><option>Agmt</option> <option>Cash Credit</option></select></div></div> <div class="col-lg-3">  <div class="form-group"> <label for="distance">Amount</label><input type="text" name="amount[]" id="amount" placeholder="Enter Amount" class="form-control amount" autocomplete="off"  onkeypress="ValidateNumberOnly();"></div></div> <div class="col-lg-3">  <div class="form-group"><label for="sl">Days</label> <input type="text" name="days[]" id="days" placeholder="Enter no Of days"  class="form-control order_no" autocomplete="off" required  onkeypress="ValidateNumberOnly();"> </div> </div><button class="btn btn-danger btn-xs subtract" style="margin-top:3px;">X</button></div>');
                           
                                 }
                                 else
                                 {
                                   alert('Maximum 15 appends can be done');
                                 }
                           
                               });
                           
                            $(wrap).on("click",".subtract",function(e){
                           
                               e.preventDefault();
                               $(this).parent('#dd').remove(); x--;
                             });
                           
                           });
                        </script>
                        <script>
                           $(document).on("keyup", "input[type='text']", function() { 
                           
                                   var dist = 0;
                               
                                 $(".amount").each(function(){
                           
                                       dist = dist + +$(this).val();
                           
                                   });
                                  
                           
                                   $(".t_amount").val(dist);
                           
                                });   
                        </script> 
                     <div class="form-row">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">  
                           <label for="sl">Total Amount</label>          
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <input type="text" name="t_amount" id="t_amount" placeholder=""  class="form-control t_amount" autocomplete="off" readonly>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="sl">Remarks</label>          
                              <textarea type="text" name="t_area" id="t_area" placeholder=""  class="form-control t_area" autocomplete="off" ></textarea>
                           </div>
                        </div>
                     </div>

                     <div class="col-lg-12 text-right">
                        <input type="submit" name="add_credit_lmt" id="add_credit_lmt" value="ADD CREDIT LIMIT"  class="btn btn-success mr-2">
                     </div>
                  </form>
                  <p style="padding-top:20px;">&nbsp;</p>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Retail Module <Module name for which is it used>
   # Page Name: add_credit_limit.php <self page name>
   # About Page: This page is used for adding credit limit for existing customers s wella s new customers.
           
   # Creation By: Sushmita Bhadra <who created the page>
   # Creation Date: 2021-10(oct)-11 <page creation date>
   
   # Modification By: <who recently modified this page>
   # Modification Date: <page modification date>
   
   # Linked Page(s): mng_cred_lim_list.php<pages name that link with this page>
   # Database Tables: rtl_credit_limit, rtl_cred_limit_terms <tables name that link with this page>
   
   -->