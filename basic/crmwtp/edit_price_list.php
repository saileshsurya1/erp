<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['price_apprv'])) // Delete query
{
$id = $_GET['price_apprv'];
$apprv_id = $_SESSION['ERP_SESS_ID'];

$del="UPDATE `crmwtp_price_list` SET `approved_by_id`='$apprv_id',`request_status`='3' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $msg="Price list Approved Successfully."; }
}

if(isset($_POST['update'])){
   
   $request_date = $_POST['date'];
   $id = $_POST['id'];
   $product_category = mysqli_escape_string($con, $_POST['product_category']);
   $requested_by = $_SESSION['ERP_SESS_ID'];
   $increase_by = $_POST['increase_by'];
    $percent = $_POST['percent'];
    $offer_per = $_POST['offer_per'];

$attachment='';
$cond='';
   if($_FILES['file']['name']!=''){
    $request_no=rand();
    $attachment=$request_no.$_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], 'upload/price_list_document/'.$attachment);
    $cond=", attachment='$attachment'";
}
$insqry = "UPDATE `crmwtp_price_list` SET `request_date`='$request_date', `category_id`='$product_category',`type`='$increase_by',`percent`='$percent',`offer_hikeby`='$offer_per' $cond WHERE id ='$id'";

$sql = mysqli_query($con,$insqry);

if($sql){

$price_request_id=mysqli_insert_id($con);
$date=date('Y-m-d h:i:s');
      if(isset($_POST['product_id'])){

      $nm = count($_POST['product_id']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $product_id=$_POST['product_id'][$i];
         $uom=mysqli_real_escape_string($con,$_POST['uom'][$i]);
         $rate=$_POST['rate'][$i];
         $vary_by=$_POST['vary_by'][$i];
         $crate=$_POST['crate'][$i];
         $offer_rate=$_POST['offer_rate'][$i];
         $offer_hike=$_POST['offer_hike'][$i];
         $firsttransport=$_POST['firsttransport'][$i];
         $secondtransport=$_POST['secondtransport'][$i];
         $thirdtransport=$_POST['thirdtransport'][$i];
         $fourthtransport=$_POST['fourthtransport'][$i];

         $forratefirsttransport=$_POST['forratefirsttransport'][$i];
         $forratesecondtransport=$_POST['forratesecondtransport'][$i];
         $forratethirdtransport=$_POST['forratethirdtransport'][$i];
         $forratefourthtransport=$_POST['forratefourthtransport'][$i];

         $offratefirsttransport=$_POST['offratefirsttransport'][$i];
         $offratesecondtransport=$_POST['offratesecondtransport'][$i];
         $offratethirdtransport=$_POST['offratethirdtransport'][$i];
         $offratefourthtransport=$_POST['offratefourthtransport'][$i];


        $quote_qry = mysqli_query($con,"UPDATE  `crmwtp_price_list_details` SET  `uom`='$uom', `rate`='$rate',`vary_by`='$vary_by',`crate`='$crate',`offer_rate`='$offer_rate',`offer_hike`='$offer_hike',`transport_1st`='$firsttransport',`transport_2nd`='$secondtransport',`transport_3rd`='$thirdtransport',`transport_4th`='$fourthtransport',`for_rate1st_transport`='$forratefirsttransport',`for_rate2nd_transport`='$forratesecondtransport',`for_rate3rd_transport`='$forratethirdtransport',`for_rate4th_transport`='$forratefourthtransport',`offer_rate1st_transport`='$offratefirsttransport',`offer_rate2nd_transport`='$offratesecondtransport',`offer_rate3rd_transport`='$offratethirdtransport',`offer_rate4th_transport`='$offratefourthtransport',  `modiied_at`='$date', `modified_by`= '$requested_by' WHERE id='$product_id'");
      }
    }
}

if ($sql){

    $msg = "Price List updated  Successfully.";
     header("Location:edit_price_list.php?id=".$product_id."&msg=".$msg);
}
else{

    $msg = "Price Request list  updated .";
     header("Location:edit_price_list.php?id=".$product_id."&msg=".$msg);
}

}

$sql22=mysqli_query($con,"SELECT * FROM crmwtp_price_list WHERE id='".$_GET['id']."'");
$res22=mysqli_fetch_object($sql22);
$catid=$res22->category_id;
 ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Price list: Suryam Group</title>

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
                          Manage Price list
                          <span style="float:right;">
                            <a href="pricelist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                        </h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button type="button" onClick='javascript:location.href="request_pricelist.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Request</button> 
                        <button type="button" onClick='javascript:location.href="revise_pricelist.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">Revise</button>
                        <button type="button" onClick='javascript:location.href="approval_pricelist.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Approval</button>
                        <button type="button" onClick='javascript:location.href="price_summary_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Price list</button> 
                       <!--  <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button>  -->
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
                                        $select='';
                                        while ($restat = mysqli_fetch_object($res))
                                        {
                                         if($restat->id == $catid) {$select='selected';}else{ $select='';}
                                            echo '<option value="'. $restat->id .'" '.$select.'>'. $restat->sub_prdct_nme .'</option> ';
                                        }
                                    ?>
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Date</label>
                          <div class='input-group date' id='datetimepicker1'>
                                <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"   class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                   <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                          </div>                                  
                            </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                                <label for="date">Attachment</label>
                                <input type="file" name="file" id="file" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                
                            </div>
                      </div>


                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                            <label for="increase_by">Increase/Decrease</label>
                              <select name="increase_by" id="increase_by"  class="form-control">

                               
                            <option value="">--Select--</option>
                            <option value="1"<?php if($res22->type=='1'){ echo 'selected';} ?>>Increase By</option>
                            <option value="2"<?php if($res22->type=='2'){ echo 'selected';} ?>>Decrease By</option>
                            
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                                <label for="date">Percent</label>
                          <div>
                                <input type="text" name="percent" id="percent"  class="form-control" autocomplete="off" value="<?php echo $res22->percent; ?>">
                                
                          </div>                                  
                            </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                                <label for="date">Offer Hike By &nbsp;</label>
                                 <input type="text" name="offer_per" id="offer_per"  class="form-control" autocomplete="off" value="<?php echo $res22->offer_hikeby; ?>">
                                                          
                            </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                               
                                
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
                        <td colspan="9"></td>
                        <td colspan="4">Transportation Charge</td>
                        <td colspan="4">FOR RATE ACTUAL PRICE</td>
                        <td colspan="4">OFFER  PRICE- FOR AT SITE</td>
                      </tr>
                      <tr> 
                        <th>#</th>
                        <th>Material</th>
                        <th>Uom</th>
                        <th>Rate</th>
                        <th>Vary By</th>
                        <th>C Rate</th>
                        <th>Offer Rate</th>
                        <th>Offer Hike</th>
                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>

                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>

                        <th>200 Km</th>
                        <th>400 Km</th>
                        <th>600 Km</th>
                        <th>800 Km</th>

                        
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
            url:"get_productdata.php",
            data:{su_id:sub,str:'edit'},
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
     $("#increase_by").change(function() { 

        setVaryby();
        getValues();
    });
    $("#percent").on("keyup blur", function() { 

        setVaryby();
        getValues();
    });
    $("#offer_per").on("keyup blur", function() { 

        getValues();
    });
      function setVaryby()
      {
        var sub = $('#increase_by').val();
        var percent = $('#percent').val();
        //alert(sub);
        if(sub != "" && percent !='') {
          $('.inc').val(percent);
        } 
      }
</script>
<script>
          
  function getValues() {
 
      setVaryby();
    var increase_by=document.getElementById('increase_by').value;
    var offer_per=document.getElementById('offer_per').value;
    var obj = document.getElementsByTagName("*");
    //var objsel = document.getElementsByTagName("select");
    
    for(var i=0; i<obj.length; i++) {

       if(obj[i].name == "rate[]"){
        var rate = obj[i].value;

       } 
       if(obj[i].name == "vary_by[]"){
        var vary = obj[i].value;

       }

       if(obj[i].name == "crate[]"){
        var currate;
        if(rate>0 && vary>=0 && increase_by!='')
        {
          if(increase_by=='1'){
              currate=parseFloat(rate)+(rate*vary/100);
           }
           else if(increase_by=='2'){
              currate=parseFloat(rate)-(rate*vary/100);
           }
           obj[i].value=currate.toFixed(2);
        }
        else{
          obj[i].value=0;
         }  
        
         
       }
       if(obj[i].name == "offer_hike[]"){
        
        if(rate>0 && vary>=0 && increase_by!='')
        {
          var offhike=parseFloat(currate*offer_per/100);
          obj[i].value=offhike.toFixed(2);
        }
        else{
          obj[i].value=0;
        }


       }
      if(obj[i].name == "offer_rate[]"){
        if(rate>0 && vary>=0 && increase_by!='')
        {
          var offrate;
        offrate=parseFloat(currate)+(currate*offer_per/100);
        obj[i].value=offrate.toFixed(2);
        }else{
          obj[i].value=0;
        }
        


       }
       //first transport
       if(obj[i].name == "firsttransport[]"){
        
          var firsttrns=obj[i].value;
       }
       if(obj[i].name == "forratefirsttransport[]"){
        if(currate>0 && firsttrns>0)
        {
          var firstforrate;
        firstforrate=parseFloat(currate)+parseFloat(firsttrns);
        obj[i].value=firstforrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       if(obj[i].name == "offratefirsttransport[]"){
        if(offrate>0 && firsttrns>0)
        {
          var firstoffrate;
        firstoffrate=parseFloat(offrate)+parseFloat(firsttrns);
        obj[i].value=firstoffrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       //second transport
       if(obj[i].name == "secondtransport[]"){
        
          var secondtrns=obj[i].value;
       }
       if(obj[i].name == "forratesecondtransport[]"){
        if(currate>0 && secondtrns>0)
        {
          var secondforrate;
        secondforrate=parseFloat(currate)+parseFloat(secondtrns);
        obj[i].value=secondforrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       if(obj[i].name == "offratesecondtransport[]"){
        if(offrate>0 && secondtrns>0)
        {
          var secondoffrate;
        secondoffrate=parseFloat(offrate)+parseFloat(secondtrns);
        obj[i].value=secondoffrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }

       //Third transport
       if(obj[i].name == "thirdtransport[]"){
        
          var thirdtrns=obj[i].value;
       }
       if(obj[i].name == "forratethirdtransport[]"){
        if(currate>0 && thirdtrns>0)
        {
          var thirdforrate;
        thirdforrate=parseFloat(currate)+parseFloat(thirdtrns);
        obj[i].value=thirdforrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       if(obj[i].name == "offratethirdtransport[]"){
        if(offrate>0 && thirdtrns>0)
        {
          var thirdoffrate;
        thirdoffrate=parseFloat(offrate)+parseFloat(thirdtrns);
        obj[i].value=thirdoffrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       //Fourth transport
       if(obj[i].name == "fourthtransport[]"){
        
          var fourthtrns=obj[i].value;
       }
       if(obj[i].name == "forratefourthtransport[]"){
        if(currate>0 && fourthtrns>0)
        {
          var fourthforrate;
        fourthforrate=parseFloat(currate)+parseFloat(fourthtrns);
        obj[i].value=fourthforrate.toFixed(2);
        }else{
          obj[i].value=0;
        }

       }
       if(obj[i].name == "offratefourthtransport[]"){
        if(offrate>0 && fourthtrns>0)
        {
          var fourthoffrate;
        fourthoffrate=parseFloat(offrate)+parseFloat(fourthtrns);
        obj[i].value=fourthoffrate.toFixed(2);
        }else{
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
</script> 
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>