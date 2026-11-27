<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['po'])){

$last_id_qry = mysqli_query($con,"SELECT so_no  FROM rtl_dolist order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >0) {
$get_last_row = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_row->so_no; 

$get_last = explode("/", $q_no);

$inc_id= $get_last[3]+1;

} 
else {

$inc_id= 1;

}
                          
 if (date('m') > 3) 
  { $year = date('Y')."-".(date('y') +1); } 
else { $year = (date('Y')-1)."-".date('y'); } 
 



$cmpny_nme = mysqli_real_escape_string($con,$_POST['cmpny_nme']);
$compny_addrss = mysqli_real_escape_string($con, $_POST['compny_addrss']);
$customer_id = $_POST['customer_id'];
$date=date('Y-m-d');
$po_no=$_POST['po_no'];
$so_date=$_POST['so_date'];
$factory=$_POST['factory'];
$factory_contact=$_POST['factory_contact'];
$factory_cell=$_POST['factory_cell'];
$factory=$_POST['factory'];
$delivery_schedule=mysqli_real_escape_string($con, $_POST['delivery_schedule']);
$status = '1';
$so_no='SI/'.$year.'/R_DO/'.$inc_id;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];
$po_id=$_POST['po_id'];


$query = "INSERT INTO `rtl_dolist`( `date` ,`po_id`,`so_no`, `so_date`,`customer_id`,`po_no`, `factory`,`factory_contact`,`factory_cell`,`delivery_schdl`,`created_by`,`created_at`, `status`) VALUES ('$date','$po_id','$so_no','$so_date','$customer_id','$po_no','$factory','$factory_contact', '$factory_cell', '$delivery_schedule','$created_by','$created_on', '$status')";

$sql = mysqli_query($con, $query);



if($sql){
$inser_id=mysqli_insert_id($con);

      $nm = count($_POST['material']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
       /* if($material=='transport' || $material=='insurance' || $material=='others'){
          $material_type=2;
        }
        else{
           $material_type=1;
        }
        if($material=='others')
        { 
          $material = $_POST['other_name'];
        }*/
       
        $qty_appv = $_POST["qty_appv"][$i];
        $qty_ord = $_POST["qty_ord"][$i];
        $qty_issue = $_POST["qty_issue"][$i];
        $qty_pend = $_POST["qty_pend"][$i];
        $balance=$qty_pend-$qty_appv;
        if($qty_appv!='')
        {

        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_doitems`(`so_id`,`po_no`, `material_id`,`qty_ord`,`so_issue`,`qty_pend`, `qty_apprv`,`qty_balance`) VALUES ('$inser_id','$po_no','$material','$qty_ord','$qty_issue','$qty_pend', '$qty_appv','$balance')");
        }
      }
   
}

if($sql){

    //Telegram Notifacation for DO Entry
  //require_once('TelegramNotification.php');
  //doEntryNotification($con,$inser_id);

  $msg = "DO Added Successfully.";
  header("Location: add_soform.php?msg=$msg");
}
else{

  $msg = "DO  Add failed ";
  header("Location: add_soform.php?msg=$msg");
}
}



 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update  DO Details :"; } else { echo "Add DO Dettails :" ;} ?> : Suryam Group</title>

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
<script src="../../js/clock.js" type="text/javascript"></script>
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
              
            $("#po").click(function(){
             
            var factory = $("#factory").val();
            var customer_id =   $("#customer_id").val();
            var po_no = $("#po_no").val();
            var so_date = $("#datetimepicker1").val();
            var delivery_schedule = $("#delivery_schedule").val();
            var organisation = $("#organisation").val();

            
            if( customer_id ==''){

            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }
             else if( po_no ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#po_no').css("border","2px solid #ec1313");
            alert("Select PO Number.");
            $('#po_no').focus();
            return false;
            }
            else if( factory ==''){
            $('#customer_id,#po_no').css("border","1px solid #D3D3D3");

            $('#factory').css("border","2px solid #ec1313");
            alert("Select Factory Name.");
            $('#factory').focus();
            return false;
            }
            else if( so_date ==''){
            $('#customer_id,#factory,#po_no').css("border","1px solid #D3D3D3");

            $('#datetimepicker1').css("border","2px solid #ec1313");
            alert("Enter SO Date.");
            $('#datetimepicker1').focus();
            return false;
            }
            else if( organisation ==''){
            $('#customer_id,#factory,#po_no,#datetimepicker1').css("border","1px solid #D3D3D3");

            $('#organisation').css("border","2px solid #ec1313");
            alert("Enter Organisation.");
            $('#organisation').focus();
            return false;
            }
            
            else if( delivery_schedule ==''){
          $('#customer_id,#factory,#po_no,#so_date,#organisation').css("border","1px solid #D3D3D3");


            $('#delivery_schedule').css("border","2px solid #ec1313");
            alert("Enter Delivery Schedule.");
            $('#delivery_schedule').focus();
            return false;
            }
             else if($('input[type=checkbox]:checked').length == 0)
            {
                alert ( "Please select at least one  Material" );
                return false;
            }
           
            

            else {
              return true;
            }

            });
            });

          </script>

<script>

  $(document).ready(function() {
   

    $("#po_no").change(function() { 
      var po_no = $(this).val();
      var customer = $('#customer_id').val();
      alert(po_no);

      if(po_no != "") {
        $.ajax({
          url:"getpodetails.php",
          data:{po_no:po_no,customer:customer},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#po_contact').val(resp['po_contact']);
            $('#po_cell').val(resp['po_cell']);
            $('#organisation').val(resp['po_org']);
            $('#po_id').val(resp['po_id']);

            getPoItems();

          }

        });

      } 
      else if(po_no ==''){
         getPoItems();
         $('#po_contact').val('');
         $('#po_cell').val('');
         $('#organisation').val('');
         $('#po_id').val('');
      }

    });
  $("#factory").change(function() { //To get the contact and cell of a particular factory
      var factory = $(this).val();

      if(factory != "") {
        $.ajax({
          url:"getfactorydetails.php",
          data:{factory:factory},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#factory_contact').val(resp['factory_contact']);
            $('#factory_cell').val(resp['factory_cell']);


          }

        });

      } 
      else if(factory ==''){
         
         $('#factory_contact').val('');
         $('#factory_cell').val('');

      }

    });

  });
function getPoItems()
{
  var po_no = $('#po_no').val();
  var customer = $('#customer_id').val();
  if(po_no != "") {
        $.ajax({
          url:"get_poitems.php",
          data:{po_no:po_no,customer:customer},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#poitem_list').html(resp);


          }

        });

      } 
      else if(po_no ==''){
         
         $('#poitem_list').html('');

      }
  
}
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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update DO Details :"; } else { echo "Add DO Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while entering the details.</span>
               <span style="float:right;">
                            <a href="sodetails_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>DO Entry</u></h3></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                              
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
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
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">SO No</label>
                                     <select name="po_no" id="po_no"  class="form-control">
                                        <option value="">--Select--</option>
                                       </select>

                                    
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
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Date</label>

                                       <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>


                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_contact">Contact</label>
                                        <input type="text" name="po_contact" id="po_contact"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_contact">Contact</label>
                                        <input type="text" name="factory_contact" id="factory_contact"  value=""  class="form-control" autocomplete="off"  readonly="">

                                    
                                </div>
                            </div>
                            
                             
                            
                            
                          </div>
                          <div class="col-lg-12">
                          
                            <div class="col-lg-4">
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
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_cell">Cell</label>
                                        <input type="text" name="po_cell" id="po_cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_cell">Cell</label>
                                        <input type="text" name="factory_cell" id="factory_cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div>
                          <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="so_date">DO Date</label>
                                       <input type="text" name="so_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="organisation">Organisation</label>
                                        <input type="text" name="organisation" id="organisation"  value=""  class="form-control" autocomplete="off" readonly="" >
                                        <input type="hidden" name="po_id" id="po_id"  value=""  class="form-control"  >

                                    
                                </div>
                            </div>
                           
                          </div>
                          
                         
                            
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                        <thead> 

                                          <tr> 
                                              <th><input type="checkbox" name="selectall" class="checkall cursor" value="all"></th>
                                              <th>SlNo</th>
                                              <th>Material</th>
                                               <th>HSN</th>
                                              <th>UOM</th>
                                             <th>Qty Ord</th>
                                              <th>DO Issued</th>
                                              <th>Qty Pend</th>
                                              <th>Qty Required</th>
                                              <th>Balance</th>
                                              

                                          </tr> 

                                          

                                      </thead> 


                                      <tbody id="poitem_list">
                                      </tbody>
                                    </table>

                                    </div>

                                  </div> 
                            
                            
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule" autocomplete="off">
                                    
                                </div>
                            </div>
                            </div>
                            
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppo"; } else { echo "po" ;} ?>" id="po"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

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
        <script type="text/javascript">
          $(document).ready(function () {
           
                $("#customer_id").change(function() { // To get the SO No on selecting the particular Customer
                 getcollection_po();

                });
            $(".checkall").click(function () {
                $(".checkbtntt").prop('checked', $(this).prop('checked'));
                //$('.qtt').attr('readonly', false);
            });
            
          });

          
           function getcollection_po()
               {
                   var customer = $('#customer_id').val();

                  if(customer != "") {
                    $.ajax({
                      url:"getcollection_polist.php",
                      data:{socustmr_id:customer},
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#po_no').html(resp);


                      }

                    });

                  } 
                  else if(customer ==''){
                     
                     $('#po_no').html('');

                  }
               }
            function getbalance(str)
            {
              var qty=$('#qty_appv'+str).val();
              var qty_pend=$('#qty_pend'+str).val();
              if(Number(qty)>Number(qty_pend)){
                alert('Qty Approve should not grater than qty pending ');
                $('#qty_appv'+str).val('');
                $('#bal'+str).html('');
              }
              else{
                var bal=qty_pend-qty;
              $('#bal'+str).html(bal);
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
    </body>
</html>
