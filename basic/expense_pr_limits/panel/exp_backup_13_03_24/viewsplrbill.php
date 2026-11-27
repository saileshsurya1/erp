<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Supplier Bill Entry : Suryam Group</title>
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

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->

       <!-- jQuery -->
       <script src="../../js/jquery.min.js"></script>
       <!-- Bootstrap Core JavaScript -->
       <script src="../../js/bootstrap.min.js"></script>

       <link rel="shortcut icon" href="images/favicon.png"/>
       <!--Clock-->
       <script src="../../js/clock.js" type="text/javascript"></script>
       <!--//Clock-->
       <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>

      <script type="text/javascript">
        function calc() {
   //   alert("boom");
   var totalsum= 0;
   $(".sum").each(function() 
   {
    totalsum += +$(this).val();
  });
   $("#total_amount").val(totalsum);
 }
</script>




<!-- JS CHECK on submit starts ###### -->
<script>
// Form Validation
$(document).ready(function(){

  $("#updatesbmt").click(function()
  {
    var empnm = $("#orgnstn").val();    
    // Checking for Blank Fields.
    if( empnm ==''){ 
      $('#orgnstn').css("border","2px solid red");
      alert("Choose Organisation");
      $('#orgnstn').focus();
      return false;
    }
    
  });
});

</script>

<!-- JS CHECK on submit ends ##### -->
</head>
<body>
  <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../header.php'); // include Header Portion ?>               
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>

         <div id="page-wrapper">
            <section class="sec-viewpayreq">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="bg-info p-2 page-header">View Details</h4>
                  </div>
                  <!-- 
                     <?php //if(isset($msg)) { echo $msg; } ?> -->
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="float-left">
                        <h5><b>Basic Info:-</b></h5>
                     </div>
                     <div class="float-right">
                        <?php if(isset($msg)){ ?>
                        <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php }else{ ?>
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php } ?>
                     </div>
                  </div>
               </div>
               <?php    $id=$_GET['id'];
                   //echo "$id";exit;
                  
                  $query = mysqli_query($con,"SELECT * FROM `exp_suplr_bill_entry` WHERE id='$id'");
                  $fetch = mysqli_fetch_object($query); ?>

                  <div class="row">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                      
                     <div class="col-lg-12 col-md-12">
                        <div class="panel-body">
                           <div class="table-responsive pt-2">
                              <form class="form">
                                 <div class="form-body">
                                    <div class="form-row">
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Reference No. : </label>
                                             <?php echo $fetch->refno; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Created On. : </label>
                                             <?php echo $fetch->created_on; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>CREATED BY : </label>
                                             <?php     
                                                $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->created_by'");
                                                $fetchqwerty=mysqli_fetch_object($sqlqwerty);    ?>
                                             <?php echo "$fetchqwerty->fullname"; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>organisation  : </label>
                                             <?php     
                                                $sqlqwerty=mysqli_query($con,"select organisation from `prj_organisation` where id='$fetch->orgid'");
                                                 $cntorg=mysqli_num_rows($sqlqwerty);
                                                 if($cntorg>0){
                                                  $fetchorg=mysqli_fetch_object($sqlqwerty);
                                                  $org=$fetchorg->organisation;
                                                 }else{
                                                  $org="NA";
                                                 } ?>
                                             <?php  echo $org; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>State :  </label>
                                             <?php     
                                                $sqlqwerty=mysqli_query($con,"select sname from `prj_state` where id='$fetch->stateid'");
                                                
                                                 $cntstate=mysqli_num_rows($sqlqwerty);
                                                 if($cntstate>0){
                                                  $fetchstate=mysqli_fetch_object($sqlqwerty);
                                                  $state=$fetchstate->sname;
                                                 }else{
                                                  $state="NA";
                                                 } ?>
                                             <?php  echo $state;
                                                ?>                         
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>GSTIN : </label>
                                             <?php echo $fetch->gstin; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Invoice Number :  </label>
                                             <?php echo $fetch->invc_no; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Invoice Type:  </label>
                                             <?php echo $fetch->invc_typ; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Name:  </label>
                                             <?php    
                                                $sqlprojnm=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$fetch->suplr_comp_nm' and status='1'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                                                echo $fetchprojnm->companynm; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Contact Name : </label>
                                             <?php echo $fetch->suplr_cnct_nm; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Contact Number : </label>
                                             <?php if($fetch->suplr_cnct_no!=0)
                                                {
                                                   echo $fetch->suplr_cnct_no;
                                                }else{
                                                   echo "NA";
                                                } ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Mail : </label>
                                             <?php echo $fetch->sulpr_mail; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Invoice Date : </label>
                                             <?php echo $fetch->suplr_dt; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier GST No : </label>
                                             <?php echo $fetch->sulpr_gstno; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Address : </label>
                                             <?php echo $fetch->suplr_add; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                        <!-- Supplier Entity :---------------------Supplier HSN : Supplier Quantity : Supplier Rate :Supplier IGST : Supplier CGST :  Supplier SGST : Supplier Amount : Supplier Project : Supplier SUB PROJECT : Supplier BMS : -->
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Total Amount : </label>
                                             &#x20B9; <?php echo $fetch->total_amount; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Supplier Contact Number : </label>
                                             <?php echo $fetch->created_on; ?>
                                          </div>
                                       </div>
                                       <div class="col-xs-6 col-lg-4">
                                          <div class="form-group">
                                             <label>Created By : </label>
                                             <?php
                                                $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->created_by'");
                                                $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                                 echo $fetchqwerty->fullname; ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="form-row">
                                       <div class="col-xs-12 col-lg-12">
                                          <div class="form-group">
                                             <label>Supplier Contact Number : </label>
                                             <?php echo $fetch->suplr_cnct_no; ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div><!--panel-body -->
                     </div>

                     
                     <div class="col-lg-12 col-md-12">
                     <legend>
                        <h5 class="px-2"><b>Expense Info:-</b></h5>
                     </legend>
                        <div class="table-responsive">
                           <table class="table table-bordered">
                              <tr>
                                 <th width="5%" style="background-color: #85929E;color: white; width: 5%">ENTITY NAME:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">HSN/SAC :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">QTY : </th>
                                 <th width="5%" style="background-color: #85929E;color: white;">RATE :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">Unit of Measure :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">Amount :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">IGST :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">IGST Amount:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">CGST :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">CGST Amount:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">SGST :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">SGST Amount:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">Total GST Amount:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">Final Amount:</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">PROJECT :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">SUB PROJECT :</th>
                                 <th width="5%" style="background-color: #85929E;color: white;">BMS :</th>
                              </tr>
                              <?php
                                 $jrnlid=$fetch->id;                      
                                 $sqlquery=mysqli_query($con,"SELECT * from exp_splrbill_amount_dtl WHERE splrbllentryid='$id'");
                                 while($data=mysqli_fetch_object($sqlquery)){ ?>
                              <tr>
                                 <td><?php 
                                    $entityqry=mysqli_query($con,"select * from prj_material where id='$data->entity'");
                                    $entitydt=mysqli_fetch_object($entityqry);
                                    echo $entitydt->material_name; ?></td>
                                 <td><?php  echo $data->hsn;   ?></td>
                                 <td> <?php  echo $data->qty;  ?></td>
                                 <td>
                                    <?php  echo $data->rate;  ?>   <?php //if(isset($_GET['id'])) {  echo $data->igst; }  ?>
                                 </td>
                                 <td><?php 
                                    if($data->uom!=0){
                                      $entityqry=mysqli_query($con,"select uom from prj_material where id='$data->uom'");
                                      $entitydt=mysqli_fetch_object($entityqry);
                                      echo $entitydt->uom;
                                    }else{
                                      echo "NA";
                                    } ?></td>
                                 <td>&#x20B9; <?php   echo $data->amount;   ?></td>
                                 <td><?php   echo $data->igstprcnt." % ";   ?></td>
                                 <td>&#x20B9; <?php echo $data->igstamnt; ?></td>
                                 <!-- new -->
                                 <td> <?php   echo $data->cgstprcnt." % ";   ?></td>
                                 <td>&#x20B9; <?php echo $data->cgstamnt; ?></td>
                                 <!-- new -->
                                 <td> <?php   echo $data->sgstprcnt." % ";   ?></td>
                                 <td>&#x20B9; <?php echo $data->sgstamnt; ?></td>
                                 <!-- new -->
                                 <td>&#x20B9; <?php   echo $data->ttlgstamnt;   ?></td>
                                 <!-- new -->
                                 <td>&#x20B9; <?php   echo $data->finalamnt;   ?></td>
                                 <td>
                                    <?php if($data->prj!=0){
                                       $sqlprojnm=mysqli_query($con,"SELECT pname,id FROM `prj_project` WHERE id='$data->prj' AND status='1'");
                                       $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                       echo $fetchprojnm->pname; 
                                       }else{
                                       echo "NA";
                                       } ?>                  
                                 </td>
                                 <td>
                                    <?php
                                       if($data->prj_sub!=0){
                                       $sqlprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$data->prj_sub'");
                                       $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                       echo $fetchprojnm->spname;
                                       }else{
                                       echo "NA";
                                       }
                                       ?>
                                 </td>
                                 <td>
                                    <?php 
                                       if($data->bms!=0){
                                       $sqlprojnm=mysqli_query($con,"select sub_bms,id from `prj_sub_bms` where id='$data->bms'");
                                       $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                       echo $fetchprojnm->sub_bms;
                                       }else{
                                       echo "NA";
                                       }?>
                                 </td>
                              </tr>
                              <?php } ?>
                              <tr>
                                 <th colspan="2"> <?php echo "Total" ?></th>
                                 <th>  <?php echo $fetch->ttl_qty; ?></th>
                                 <td colspan="10">&nbsp;</td>
                                 <th> &#x20B9; <?php echo $fetch->total_amount; ?></th>
                                 <td colspan="3">&nbsp;</td>
                              </tr>
                           </table>
                        </div>
                     </div>
                     <!-- /.panel-body -->
                  </div>
            </section>
         </div>
         <!-- //Body Ends Here -->      
      </div>
      <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
<?php require_once('../../footer.php'); ?>
</div>
<!-- /#wrapper -->
<!-- ############################################### -->
<script type="text/javascript">

</script>
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../../js/startmin.js"></script>
</body>
</html>
