<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: dispatch_warranty_pending.php <self page name>
# About Page: This page is used for viewing the details of items  to be dispatched for returning purpose
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-30 <page creation date>

# Modification By: <who recently modified this page>
# Modification Date: <page modification date>

# Linked Page(s): dispatch_warranty.php , get_return_item_entry_temp.php, getcust_state.php  ,  <pages name that link with this page>
# Database Tables: rtl_dispatch_warranty, rtl_dispatch_item_invoice, rtl_dispatch_item_temp<tables name that link with this page>

-->

<?php
if(isset($_POST['return_submit'])){
  $created_on = date('Y-m-d H:i:s');
  $created_by=$_SESSION['ERP_SESS_ID'];
  $cmpny_nme=$_POST['cmpny_nme'];
  $return_id=$_POST['return_id'];
  $return_item_id=$_POST['return_item_id'];

      $nm = count($_POST['material']);
      
    
      for ($i=0; $i <$nm ; $i++) {

        $challan_no = $_POST['challan_no'][$i];
        $material = $_POST['material'][$i];
        $uom = $_POST["uom"][$i];
        $hsn = $_POST["hsn"][$i];
        $disp_qty = $_POST["disp_qty"][$i];
        $return = $_POST["return"][$i];
        $w_status = $_POST["w_status"][$i];
        $valid_upto = $_POST["valid_upto"][$i];
        
        if($return!='')
        {

        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_return_item`(`return_id`,`return_item_id`, `organisation_id`,`challan_no`,`material_id`,`uom`,`hsn`,`disp_qty`,`return_qty`,`w_status`,`valid_upto`,`created_by`,`created_on`,`status`) VALUES ('$return_id','$return_item_id','$cmpny_nme','$challan_no','$material','$uom','$hsn','$disp_qty','$return','$w_status','$valid_upto','$created_by','$created_on','1')");
         //original:  $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_return_item`(`return_id`,`return_item_id`, `organisation_id`,`challan_no`,`material_id`,`uom`,`hsn`,`disp_qty`,`return_qty`,`w_status`,`valid_upto`,`created_by`,`created_on`,`status`) VALUES ('$return_id','$return_item_id','$cmpny_nme','$challan_no','$material','$uom','$hsn','$disp_qty','$return','$w_status','$valid_upto','$created_by','$created_on','1')");
        
        }
      }
   

if($quote_qry){
  $qry1=mysqli_query($con,"SELECT * FROM `rtl_return_inward_return_item` WHERE return_item_id='$return_item_id' group by `return_item_id`");
  $num1=mysqli_num_rows($qry1);

  $qry2=mysqli_query($con,"SELECT * FROM `rtl_return_inward_items` WHERE return_id='$return_id'  ");
 $num2=mysqli_num_rows($qry2);

 if($num1==$num2)
  {
  $id = $return_id;
  $apprv_id = $_SESSION['ERP_SESS_ID'];
    $del="UPDATE `rtl_return_inward` SET `approved_by`='$apprv_id',`return_status`='1' WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
  }


  $msg = "Dispatch warranty  Added Successfully.";
  header("Location: view_dispatch_warranty_list.php?id=$dispatch_id&msg=$msg");
}
else{

  $msg = "Dispatch warranty  Added failed ";
  header("Location: view_dispatch_warranty_list.php?id=$dispatch_id&msg=$msg");
}
}


if(isset($_POST['submit'])){
$dispatch_id=$_POST['dispatch_id'];
  $reject_reason=$_POST['reject_reason'];
  $apprv_id = $_SESSION['ERP_SESS_ID'];

  $del="UPDATE `rtl_dispatch_warranty` SET `approved_by`='$apprv_id',`reject_message`='$reject_reason',`dispatch_status`='2' WHERE `id`=".$dispatch_id;
    $delsql = mysqli_query($con , $del);
    if($delsql)
    {
      $msg = "Dispatch warranty  Rejected Successfully.";
      header("Location: view_dispatch_warranty_list.php?id=$dispatch_id&msg=$msg");
    }



}


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "View dispatch warranty details :"; } else { echo "Add dispatch warranty details  :" ;} ?> : Suryam Group</title>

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
    
        <link rel="shortcut icon" href="images/favicon.png" />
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
<style type="text/css">
   .table-responsive
  {
    overflow: unset;
  }
  .cursor{
    pointer-events: none;
    opacity: 0.4;
  }
</style>


    </head>
    <body>
<?php 
$id=$_GET['id'];
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,f.`factory_name`,f.`email` FROM `rtl_dispatch_warranty` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id`  and x.`id`='$id' and x.`factory`=f.`id`");
  $row=mysqli_fetch_object($result);
 ?>
  <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View DO against warranty details :"; } else { echo "Add DO against warranty details :" ;} ?> <span style="float:right;">
                            <a onclick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                          </h4>
                        
               
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php  if(isset($_GET['msg'])) { $msg= $_GET['msg']; echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                           <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">DO warranty No : </label>
                                      <?php echo $row->dispatch_no; ?>
                                    
                                </div>
                            </div>
                             
                            
                           <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">Date : </label>
                                       <?php echo $row->date; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Organisation : </label>

                                       <?php echo getCompanyName($con,$row->organasation_id); ?>


                                </div>
                            </div>
                            
                            
                            
                            
                          </div>
                          <div class="col-lg-12">
                            
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name : </label>
                                     <?php echo $row->companynm; ?>
                                     <input type="hidden" name="customer_id" id="customer_id" value="<?php echo $row->customer_id; ?>">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Factory Name : </label>
                                      <?php echo $row->factory_name; ?>
                                    
                                </div>
                            </div>
                          
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">Doc Type : </label>
                                      <?php echo getDocName($con,$row->doc_type); ?>
                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          
                         
                          
                          
                          
                         
                         
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                               <th>SlNo</th>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>Qty </th>
                                              <th>Rate </th>
                                              <th>Amount </th>
                                       
                                           
                                              

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                         
                                          $cusid=$row->customer_id;
                                         $result = mysqli_query($con,"SELECT c.*,m.`model_name` FROM `rtl_dispatch_warranty` x,rtl_dispatch_warranty_items c,crmwtp_product_details m   WHERE   x.`status`='1'  AND c.`dispatch_warranty_id`=x.`id` AND c.`material_id`=m.`id`  AND x.`customer_id`='$cusid' and c.`dispatch_warranty_id`='$id'   ORDER BY x.`id` DESC ");
                                        $i=1;
                                         while ($row3=mysqli_fetch_object($result)) {

                                        $matid=$row3->material_id;
                                            

                                          

                                        ?>


                                        <tr>
                                            <td><?php echo $i; ?></td>

                                             <td> 
                                              <?php echo $row3->model_name ?>
                                             </td>
                                             
                                             <td><?php echo $row3->uom ?></td>
                                             <td><?php echo $row3->qty ?></td>
                                             <td><?php echo $row3->rate ?></td>
                                             <td><?php echo $row3->amount ?></td>
                                            
                                       

                                            
                                           

                                        </tr>
                                        <?php 
                                        $i++; } ?>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div> 
                            
                            
                            <div class="col-lg-12">
                              <div class="col-lg-10">
                                <div class="form-group">
                                    <label for="customer_id">Message:  </label>
                                    <?php echo  $row->comments; ?>
                                </div>
                            </div>
                            
                            </div>
                            <?php if($row->reject_message) { ?>
                            <div class="col-lg-12">
                              <div class="col-lg-10">
                                <div class="form-group">
                                    <label for="customer_id">Reject Reason:  </label>
                                    <?php echo  $row->reject_message; ?>
                                </div>
                            </div>
                            
                            </div>
                          <?php } ?>
                            <div id="return_details_list" class="col-lg-12">
                              <input type="hidden" name="dispatch_id" id="dispatch_id" value="<?php echo $id; ?>">
                              
                            </div>
                           
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-4">
                                     
                                  </div>
                                 
                             
                                
                                <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                  <?php
                                     $empappID = array("1", "2","215","216","74","316","219","292","6","351","352","353","382","358");
                                  if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                                     if($row->dispatch_status==0){ ?>
                                          <a href="dispatch_warranty_pending.php?disp_apprv=<?php echo $row->id; ?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this dispatch warranty?');">Accept</button></a>
                                            <button type="button"  class="btn btn-danger" onclick="rejectformshow();">Reject</button>

                                            
                                          <?php } }?>
                                    </div>
                                </div>
                            
                                 
                                  
                            </div>
                            <div class="col-lg-12" id="reject_list">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">Reject Reason </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <textarea cols="3" rows="4" class="form-control" name="reject_reason" id="reject_reason"></textarea> 
                                    
                                </div>
                                 <input type="submit" name="submit" id="submit"
                             value="<?php  echo "Submit" ; ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                            </div>
                            

                    </form>

    
      


					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php');           

          function getDocName($con='',$qlty)
          {
           if($qlty=='1')
            {
              return '<span style="background: green;
              color: white; padding:5px;">INVOICE</span>';
            }
            else if($qlty=='2')
            {
              return '<span style="background: blue;
              color: white; padding:5px;">CHALLAN</span>';
            }

          }
           function getCompanyName($con,$comid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->organisation;
          }
         
        ?>
        </div>
        <!-- /#wrapper -->

       <script type="text/javascript">
        $(document).ready(function() {
        $('#reject_list').hide();
        });
        function rejectformshow(){
          $('#reject_list').show();
        }

          function assignInvoice(str)
           {
               var return_id = '<?php echo $_GET['id'] ?>';

              if(return_id != "") {
                $.ajax({
                  url:"getreturninvoicedetais.php",
                  data:{return_id:return_id,return_item_id:str},
                  type:'POST',
                  beforeSend: function() {
                    $('#return_details_list').html('Loading...');
                  },
                  success:function(response) {

                    var resp = $.trim(response);

                    $('#return_details_list').html(resp);


                  }

                });

              } 
              else if(return_id ==''){
                 
                 $('#return_details_list').html('');

              }
           }
           function ViewInvoice(str)
           {
               var return_id = '<?php echo $_GET['id'] ?>';

              if(return_id != "") {
                $.ajax({
                  url:"getreturninvoicedetaisview.php",
                  data:{return_id:return_id,return_item_id:str},
                  type:'POST',
                  beforeSend: function() {
                    $('#return_details_list').html('Loading...');
                  },
                  success:function(response) {

                    var resp = $.trim(response);

                    $('#return_details_list').html(resp);


                  }

                });

              } 
              else if(return_id ==''){
                 
                 $('#return_details_list').html('');

              }
           }
       </script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
        
    </body>
</html>
