<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['collct'])){

$customer_id = $_POST['customer_id'];
$date=$_POST['date'];
$utr_no=$_POST['utr_no'];
$coll_date=$_POST['coll_date'];
$enter_by=$_POST['enter_by'];
$total_amount=$_POST['total_amount'];
$grandtotal_amnt=$_POST['grandtotal_amnt'];
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];
$unique_code=date('YmdHis');
$attach_coll = $_FILES['collattachment']['name'];
$factory=$_POST['factory'];

$quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_collection_list`(`date`, `po_id`,`po_no`,`utr_no`,`coll_date`, `customer_id`,  `collected_amount`,`created_by`,`created_at`,`status`,`unique_code`,`attachment`,`factory`) VALUES ('$date','$po_id','$po_no','$utr_no','$coll_date','$customer_id','$total_amount','$created_by','$created_on','1','$unique_code','$attach_coll','$factory')");

if($quote_qry){
    move_uploaded_file($_FILES['collattachment']['tmp_name'], 'upload/coll_attachment/'.$attach_coll);
    //Collection entry notification for approval
     require_once('TelegramNotification.php');
    collectionEntryNotification($con,$unique_code);

  $msg = "Add collection Successfully.";
  header("Location: add_collection.php?msg=$msg");
}
else{

  $msg = "Collection Entry failed ";
  header("Location: add_collection.php?msg=$msg");
}
}
 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Collection Details :"; } else { echo "Add Collection :" ;} ?> : Suryam Group</title>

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
   

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
        <!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({

           format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
  });
</script>

<script>

            $(document).ready(function(){
              
            $("#collct").click(function(){
             
            var total_amount = $("#total_amount").val();
            var datetimepicker1 = $("#datetimepicker1").val();
            var customer_id =   $("#customer_id").val();
            var grandtotal_amnt =   $("#grandtotal_amnt").val();
            var factory =   $("#factory").val();

            

            if( total_amount ==''){
            $('#total_amount').css("border","2px solid #ec1313");
            alert("Enter Total Amount.");
            $('#total_amount').focus();
            return false;
            }

            else if( datetimepicker1 ==''){
           $('#total_amount').css("border","1px solid #D3D3D3");

            $('#datetimepicker1').css("border","2px solid #ec1313");
            alert("Enter Collection Date");
            $('#datetimepicker1').focus();
            return false;
            } 
             else if( customer_id ==''){
            $('#total_amount,#datetimepicker1').css("border","1px solid #D3D3D3");

            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name");
            $('#customer_id').focus();
            return false;
            }
            else if( factory ==''){
            $('#total_amount,#datetimepicker1,#customer_id').css("border","1px solid #D3D3D3");

            $('#factory').css("border","2px solid #ec1313");
            alert("Select factory name.");
            $('#factory').focus();
            return false;
            }
           /* else if( grandtotal_amnt != total_amount){
              $('#total_amount,#datetimepicker1,#customer_id,#utr_no').css("border","1px solid #D3D3D3");
            $('#total_amount').css("border","2px solid #ec1313");
            alert("Total amount should be same as sum of total amount.");
            $('#total_amount').focus();
            return false;
            }*/
          
            

            else {
              return true;
            }

            });
            });

          </script>




<style type="text/css">
  .cursor{
    pointer-events: none;
    opacity: 0.4;
  }
</style>
    </head>
    <body>

  <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Collection :"; } else { echo "Add Collection :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="collection_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->      
                <?php if(isset($_GET['msg'])) { $msg = $_GET['msg']; echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>


                            <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><u> Entry Collection</u></h3></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                              
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="enter_by">Enter By</label>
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
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="date">Date</label>

                                       <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>


                                </div>
                            </div>
                           
                           <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    <?php 
                                      $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  ";
                                        $res = mysqli_query($con, $sql);
                                          if(mysqli_num_rows($res) > 0) {
                                            while($row = mysqli_fetch_object($res)) {

                                              echo "<option value='".$row->id."'>".$row->companynm."</option>"; 

                                            }
                                        } 
                                     ?>
                                    
                                    </select>
                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="total_amount">Total Amount</label>
                                        <input type="text" name="total_amount" id="total_amount"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="coll_date">Coll. Date</label>
                                       <input type="text" name="coll_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="utr_no">UTR No</label>
                                        <input type="text" name="utr_no" id="utr_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                           
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="attachment">Attachment</label>
                                        <input type="file" name="collattachment" id="collattachment"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="factory">Factory</label>

                                       <select name="factory" id="factory"  class="form-control">
                                        <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `status` = '1'  ");
                                        
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                             
                                               echo "<option value='" . $rowadd->id ."'>" . $rowadd->factory_name."</option>";
                                            } ?>
                                    
                                   
                                     
                                    </select>


                                </div>
                            </div>
                             
                            
                            
                          </div>

                         
                            <!-- <div class="col-lg-8  col-md-offset-2">

                                 <div class="table-responsive">
                                   <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;float: right;"><i class="fa fa-plus fa-fw"></i></button>
                                    <table class="table table-bordered">
                                      <thead> 

                                            <tr> 

                                                <th>SlNo</th>
                                                <th>Amount</th>
                                                <th>SO</th>
                                                <th>del</th>
                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>

                                        <tr id="append">
                                           <td>1</td>
                                           <td><input type="text" name="amount[]" id="amount"  value=""  class="form-control amnt " autocomplete="off" required ></td>
                                           <td>
                                            <select name="po_no[]" id="po_no1" class="form-control chkpo cursor" required>
                                                <option value="">Select</option>
                                                 
                                            </select>
                                            
                                            <input type="hidden" name="po_id[]" id="po_id" class="form-control poid">
                                           </td>
                                           <td></td>
                                          
                                          
                                     </tr>
                                      
                                     <tr  class="input_fields_wrap">
                                        <td ><span style="float: right;">TOTAL</span>   </td>
                                        <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off"  readonly=""></td>
                                        <td></td>
                                     </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>  -->
                            
                           
                           
                           
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      
                                  </div>
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppo"; } else { echo "collct" ;} ?>" id="collct"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

    		

<script>

  $(document).on("keyup change", function() { //input type added due to multiple field key up......

         getTotal();


      });
function getTotal()
{
   var totalamt = 0;
    $(".amnt").each(function(){

        totalamt += +$(this).val();

    });
   
   

    $(".grandtotal_amnt").val(totalamt);
}
</script>
   <script type="text/javascript">
    $(document).ready(function() {
        var max_fields      = 7; //Maximum input boxes allowed
        var wrapper         = $(".input_fields_wrap"); //Fields wrapper
        var add_button      = $(".add_field_button"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
               $(wrapper).before('<tr id="append">      <td>'+x+'</td>    <td><input type="text" name="amount[]" id="amount"  value=""  class="form-control amnt " autocomplete="off" required ></td> <td><select name="po_no[]" id="po_no'+x+'" class="form-control chkpo cursor" required>    <option value="">Select</option>    </select> <input type="hidden" name="po_id[]" id="po_id" class="form-control poid"></td><td><span> <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></span></td>  </tr>'); //add input box
               getcollection_po(x);
        } 
        
        
        });
       
        $(document).on("click",".remove_field", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).closest('#append').remove();
            getTotal();
             x--;
        })
        
    });
    </script>   


					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
          $(document).ready(function () {
            $('.tcc').attr('readonly',true);
            $(document).on("keyup blur ",".amnt", function(e){
              $(this).closest('#append').find(".chkpo").val('').addClass('cursor');
              if($(this).val()!=''){
                $(this).closest('#append').find(".chkpo").removeClass('cursor');
              }
                
             
              
            });

             $(document).on("change ",".chkpo", function(e){ //user click on remove text
               var po_no = $(this).val();
               var amount = $(this).closest('#append').find(".amnt").val();
               var wrp=$(this);

                  if(po_no != "" && po_no !='unlisted') {
                    $.ajax({
                      url:"chk_ponumber.php",
                      data:{po_no:po_no,amount:amount},
                      type:'POST',

                      success:function(response) {

                        var resp = JSON.parse($.trim(response));
                        //alert(resp['chk_po']);
                        if(resp['chk_po']>0)
                        {
                          if(resp['msg']=='')
                          {
                            $(wrp).closest('#append').find(".poid").val(resp['po_id']);
                          }
                          else{
                            $(wrp).closest('#append').find('.chkpo').val('').addClass('cursor');
                            $(wrp).closest('#append').find('.amnt').val('');
                            $(wrp).closest('#append').find(".poid").val('');
                            alert(resp['msg']);
                          
                          }
                          //$('#add_resp').html(resp);
                        }
                        else{
                          $(wrp).closest('#append').find('.chkpo').val('').addClass('cursor');
                          $(wrp).closest('#append').find(".poid").val('');
                          alert(resp['msg']);
                          
                        }

                      }

                    });

                  } 
                  else if(po_no ==''){
                      alert('PO No Should not be Blank.');

                  }
              });

               $("#customer_id").change(function() { 
                var str=1;
                 getcollection_po(str);

                });
               
          });
          function getcollection_po(str)
               {
                   var customer = $('#customer_id').val();

                  if(customer != "") {
                    $.ajax({
                      url:"getcollection_polist.php",
                      data:{custmr_id:customer},
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#po_no'+str).html(resp);


                      }

                    });

                  } 
                  else if(customer ==''){
                     
                     $('#po_no'+str).html('');

                  }
               }
        </script> 
    </body>
</html>
