<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>





<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Approval : Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

 <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>

    <script>
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>
    <!--For Actual value -->
<script>
  $(document).ready(function() {
    $("#bidv").change(function() { 
      //alert('hi');
      var pbvalue = $("#bidv").val();
       //console.log(pbvalue);
      if(pbvalue != "") {
        $.ajax({
          url:"getpbiv.php",
          data:{p_id:pbvalue},
          type:'POST',
          success:function(data) {
             var sd = $.trim(data);
              $("#actv").val(sd);
   
          }
        });
      }
    });
  });
</script>

<!--For store hidden value  of biding value -->
<script>
  $(document).ready(function() {
    $("#bidv").change(function() { 
      //alert('hi');
      var value = $("#bidv").val();
       //console.log(value);
      if(value != "") {
        $.ajax({
          url:"getvalue.php",
          data:{id:value},
          type:'POST',
          success:function(data) {
             var sd = $.trim(data);
              $("#valbid").val(sd);
              var a = $("#valbid").val();
    //console.log("a="+a);
    var b = $("#actv").val();
    var diffen = (a - b);
    $("#difp").val(diffen.toFixed(2));
    var difp = (diffen * 100)/a;
   $("#diffiv").val(difp.toFixed(2));   

     getTotal();
     getTotala();
     getTotald();

    var actvlue = $("#sumbidval").val();
      var tnd = $("#tndvalue").val();
    var difftnd = actvlue - tnd;
    $("#tndvalued").val(difftnd.toFixed(2));
    var tvldif = (difftnd * 100)/tnd;
     $("#tndvaluep").val(tvldif.toFixed(2));
          }
        });
      }
      

     

    });
     function getTotal()// for total of all bid value
      {
        var tolb=0 ;
        $( ".tolbid" ).each(function() {

               tolb += Number($( this ).val());
            });
        $('#sumbidval').val(tolb.toFixed(2));
      }

  });
</script>


<!-- End of Fetch The Details -->
<!--For price bid value -->
<script>
  $(document).ready(function() {
    $("#bidv").change(function() { 
      var pbgvalue = $(this).val();
      if(pbgvalue != "") {
        $.ajax({
          url:"getaprv.php",
          data:{pr_id:pbgvalue},
          type:'POST',
          success:function(data) {
              $('#collapseOne').addClass('in');
             $('#rr').html(data);
    
          }
        });
      }

    });

  });
</script>
    <script type="text/javascript">
      $(document).ready(function(){
$('#bidv').change(function(){
    var tnd = $("#tndvalue").val();
     //console.log(tnd);
    var actvlue = $("#sumbidval").val();
    // console.log(actvlue);
    var difftnd = tnd - actvlue;
    //console.log(difftnd);
    $("#tndvalued").val(difftnd.toFixed(2));
   
  });
});
    </script>
<!-- For work's difference Ans difference % -->
<!-- <script type="text/javascript">
  $(document).ready(function(){
$('#bidv').change(function(){
    var wrkb = parseFloat($("#wkbidv").val());
    var wrka = parseFloat($("#wkactv").val());
    var diffpp = (wrkb - wrka);
    $("#wkdifv").val(diffpp.toFixed(2)); 
    var edif = (diffpp * 100)/wrkb;
     $("#wkdifiv").val(edif.toFixed(2));

  });


});
</script> -->
<!-- For expence's difference Ans difference % -->
<script type="text/javascript">
   $(document).ready(function(){
$('#bidv').change(function(){
    var expb = parseFloat($("#expbidv").val());
    var expa = parseFloat($("#expactv").val());
    var expd = expb - expa;
    $("#expdifv").val(expd.toFixed(2));
    var expdp = (expd * 100)/expb;
    //console.log(expdp); 
   $("#expdifiv").val(expdp.toFixed(2));
  });
});
</script>
<script type="text/javascript">
  

</script>

<!-- Total  of All Actual value -->

    <script type="text/javascript">
     

      function getTotala()
      {
        var acttol=0 ;
        $( ".tol" ).each(function() {

               acttol += Number($( this ).val());
            });
        $('#sumactval').val(acttol.toFixed(2));
      }
    </script>
<!-- Total of All difference  -->
  <script type="text/javascript">
      function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".told" ).each(function() {

               diftol += Number($( this ).val());
            });
        $('#sumdifval').val(diftol.toFixed(2));
      }
    </script>





    <style>
      .tooltip-inner {
        background-color: #0c967c;
      }
    </style>

  </head>
  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
    <?php require_once('../header.php'); // include Header Portion ?>
           
    <?php require_once('../menu.php'); // include Menu Portion ?>
              
      </nav>
      <?php
 if(isset($_GET['id'])) {

   $id = $_GET['id'];
   //echo  $id;
   $apquery = mysqli_query($con,  "SELECT x.*, x.id as cstid, y.*, z.* FROM `tend_costing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` AND x.`id`=".$id );
    $row = mysqli_fetch_object($apquery);
 }

 ?>

        <div id="page-wrapper">
          <div class="row">

            <div class="col-lg-12">
              <h4 class="page-header">Approval Costing</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
         
          <!-- /.row -->
          <div class="row">
            <span style="float:right;">
                  <a href="aprvcosting.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                </span>
          <!-- Body Starts Here -->
            <div class="col-lg-12">
              <?php if(isset($msg)) { echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>"; } ?>
              
               
                 

                <!-- /.panel-heading -->
                <fieldset>
    <legend><h5><b style="color: #148c98; margin-left: 20px;">Final Bid Price Per Unit:</b></h5></legend>
      <div class="row" >
         <div class="col-lg-12">
         <div class="col-lg-4">
             <div class="form-group">
            <label>Tender Value:</label>
             <input type="text" name="tndvalue" id="tndvalue"  class="form-control" value="<?php echo $row->tndvle;?>">
         </div>
         </div>
          <div class="col-lg-4">
             <div class="form-group">
            <label>Difference:</label>
             <input type="text" name="tndvalued" id="tndvalued"  class="form-control" value="">
         </div>
         </div>
          <div class="col-lg-4">
             <div class="form-group">
            <label>Difference In %:</label>
             <input type="text" name="tndvaluep" id="tndvaluep"  class="form-control" value="">
         </div>
         </div><br><br><br><br>

         <div class="col-lg-12">
             <label>Matrial Values:</label><br><br>
            <div class="col-lg-12">
             <div class="col-lg-3">
                 <div class="form-group">
                <label>Bid Value</label>
               
            
                  <input type="hidden" name="valbid" id="valbid" class="form-control tolbid">  
              <select name="bidv" id="bidv" class="form-control">
                       
                    <option value="">--Select--</option>
                    <?php
                    $fetch= $row->unique_code;
                    //echo $fetch;
                                      $qr = mysqli_query($con, "SELECT `tl_sum_tol`,`id` FROM `tend_costing_pbitotal` WHERE `unq_code`= '$fetch' AND `status`='1'");
                                      while ($getdtl = mysqli_fetch_object($qr)) {
                                        echo "<option value='".$getdtl->id."'>".$getdtl->tl_sum_tol."</option>";
                                      }
                                    ?>
                    
                    </select>
                                   
                              
                 </div>              
             </div>

             <div class="col-lg-3">
                 <div class="form-group">
                <label>Actual Value</label>
                 
                  <input type="text" name="actv" id="actv" class="form-control tol">

                </div> 
             </div>
             <div class="col-lg-3">
                 <div class="form-group">
                <label>Difference</label>
                  <input type="text" name="difp" id="difp" class="form-control told">
                         </div>          
             </div>
             <div class="col-lg-3">
                 <div class="form-group">
                <label>Differ In %</label>
                        <input type="text" name="diffiv" id="diffiv" class="form-control">
                               </div>
             
             </div>
         </div><br><br><br><br>
    <label>Work Values:</label><br><br>
        <div class="col-lg-12">
             <div class="col-lg-3">
                <div class="form-group">
                <label>Bid Value</label>
                   
       <input type="text" name="wkbidv" id="wkbidv" class="form-control tolbid" value="<?php echo $row->amt_sumw; ?>">
       </div>
             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Actual Value</label>
                
                    <input type="text" name="wkactv" id="wkactv" class="form-control tol" value="<?php echo $row->act_sumw; ?>">
                               </div>

             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Difference</label>
                <input type="text" name="wkdifv" id="wkdifv" class="form-control told" value="<?php echo $row->amt_sumw-$row->act_sumw; ?>">
                 
                               </div>

             </div>
             <div class="col-lg-3">
                <div class="form-group">
                 
                <label>Differ In %</label>
                <input type="text"name="wkdifiv" id="wkdifiv" class="form-control" value="<?php $diff = $row->amt_sumw-$row->act_sumw;  $mul = $diff*100;   $per = ($mul/ $row->act_sumw); echo round($per, 2);?>">
                   
                        </div>

             </div>
         </div><br><br><br><br>
            <label>Expense Values:</label><br><br>
        <div class="col-lg-12">
             <div class="col-lg-3">
                <div class="form-group">
                <label>Bid Value</label>
                    <!--  <select name="expbidv" id="expbidv" class="form-control amt">
                       
                    <option value="">--Select--</option>
                     <?php
                     //$ftch3= $row->tndrnum;
                                      //$qre = mysqli_query($con, "SELECT `amt_sume` FROM `tend_costing` WHERE `tndrnum`='$ftch3' AND `status`='1'");
                                      //while ($getdtla = mysqli_fetch_object($qre)) {
                                       // echo "<option value='".$getdtla->amt_sume."'>".$getdtla->amt_sume."</option>";
                                     // }
                                    ?>
                                   </select> -->
                    <input type="text" name="expbidv" id="expbidv" class="form-control tolbid" value="<?php echo $row->amt_sume; ?>">
                               </div>
             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Active Value</label>
                 
                   <input type="text" name="expactv" id="expactv" class="form-control tol" value="<?php echo $row->total_amt_sume; ?>">
                      </div>

             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Difference</label>
                <input type="text" name="expdifv" id="expdifv" class="form-control told" value="<?php echo $row->amt_sume-$row->total_amt_sume;?>">
                               </div>

             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Differ In %</label>
                 <input type="text" name="expdifiv" id="expdifiv" class="form-control" value="<?php $diffe = ($row->amt_sume-$row->total_amt_sume); $emul = ($diffe*100); $pere=($emul/$row->amt_sume); echo round($pere, 2);?>">
                               </div>

             </div>
         </div><br><br><br><br>
          <label>Total:</label>
         <div class="col-lg-12">
          
            <div class="col-lg-3">
                <div class="form-group">
                <label>Sum Of Bid value</label>
                <input type="text" name="sumbidval" id="sumbidval"  class="form-control" >
            </div>
             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Sum Of Actual Value</label>
                   <input type="text" name="sumactval" id="sumactval"  class="form-control">
                   </div>

             </div>
             <div class="col-lg-3">
                <div class="form-group">
                <label>Sum Of Difference</label>
              <input type="text" name="sumdifval" id="sumdifval"  class="form-control">
          </div>
             </div>
            
         </div>

         </div>

           </div>
         </div><br><br>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                           
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Price Bid Items</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">
                                            <div class="panel-body" id="rr">
                                               
                                           </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"> Work</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                           <div class="col-lg-10">
                                           <div class="form-group">
                                      
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                 <th>#</th>
                                                 <th>Particulars</th>
                                                <th>Quantity</th>
                                                <th>UOM</th>
                                                <th>Rate</th>
                                                <th>Amount</th>
                                                <th>GST%</th>
                                                <th>GST Amt</th>
                                                <th>Total Amt</th>
                                                <th>Actual</th>
                                                <th>Total Amt</th>
                          
                          
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $workqr = mysqli_query($con, "SELECT * FROM `tend_costing_work` WHERE `unq_code`='$row->unique_code'");
                                                $count_work = mysqli_num_rows($workqr);

                                                if ($count_work > 0) {
                                                   while ($getwork = mysqli_fetch_object($workqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                      <td><?php echo $getwork->ptclar_w; ?></td>
                                                      <td><?php echo $getwork->qntyw; ?> </td>
                                                      <td><?php echo $getwork->uomw; ?> </td>
                                                      <td><?php echo $getwork->ratew; ?> </td>
                                                      <td><?php echo $getwork->amountw; ?> </td>
                                                      <td><?php echo $getwork->gstw; ?> </td>
                                                      <td><?php echo $getwork->gst_amtw; ?> </td>
                                                      <td><?php echo $getwork->totalw; ?> </td>
                                                      <td><?php echo $getwork->act; ?> </td>
                                                      <td><?php echo $getwork->t_amtw; ?> </td>

                                                </tr>
                                            </tbody>
                      
                                            <?php
                                                $sl++;
                                                }
                                               } ?>
                        
                                                <tr style="width:200px;">
                                                   <th colspan="5" style="color: #900c09;">Total</th>
                                                  <th colspan="2"><?php echo $row->amt_sumw; ?> </th>
                                                  <th ><?php echo $row->gst_amt_sumw; ?></th>
                                                  <th colspan="2"><?php echo $row->act_sumw; ?></th>
                                                  <th ><?php echo $row->totl_amt_sumw; ?></th>
                                                
                                              </tr>
                                        </table>
                                    </div>
                                </div>  
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Expense</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
                                              <div class="col-lg-10">
                                             <div class="form-group">
                                          
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr style="color: #900c09;">
                                                        <th>#</th>
                                                     <th>Particulars</th>
                                                      <th>Amount</th>
                                                      <th>Actual</th>
                                                       <th>Total Amt</th>
                              
                              
                                                    </tr>
                                                </thead>
                                                <?php
                                                    $sl = 1;
                                                    $expnqr = mysqli_query($con, "SELECT * FROM `tend_costing_expence` WHERE `unq_code`='$row->unique_code'");
                                                    $count_expn = mysqli_num_rows($expnqr);

                                                    if ($count_expn > 0) {
                                                       while ($getexpn = mysqli_fetch_object($expnqr)) {
                                                ?>
                                                <tbody>
                                                    <tr>
                                                        <td><?php echo $sl; ?></td>
                                                        <td><?php echo $getexpn->ptclar_e; ?></td>
                                                        <td><?php echo $getexpn->amounte;?></td>
                                                        <td><?php echo $getexpn->acte;?></td>
                                                        <td><?php echo $getexpn->t_amte;?> </td>
                              
                                                    </tr>
                                                </tbody>
                                                <?php
                                                    $sl++;
                                                    }
                                                   } ?>
                                            <tr style="width:200px;">
                                            <th colspan="2" style="color: #900c09;">Total</th>
                                            <th colspan="2"><?php echo $row->amt_sume; ?></th>
                                            <th ><?php echo $row->total_amt_sume; ?></th>
                            
                                             </tr>
                                          
                                            </table>
                                        </div>
                                    </div> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->


    
<div class="col-lg-6">
<div class="form-group">
  <label for="apvdwnld">Attachment:</label>
  <?php 
   //$j=1;
   $apvqry= mysqli_query($con, "SELECT * FROM `tend_costing` WHERE id = '$id'");

       $fch = mysqli_fetch_object($apvqry);

              ?>               

                            

         <a href="downlodecosting.php?id=<?php echo $fch->id; ?>&&download_file=<?php echo $fch->uplodext; ?>"><?php echo $fch->uplodext; ?></a></br>

                              

             

 
     </div>
   </div>
        <br><br><br><br>


</fieldset>
 <div>
        

               <a href="aprvcosting.php?stgaprvl=<?php echo $row->cstid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');" style="margin-right:15px;float: right;">Approve</a>

</div><br><br>
                       
                               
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

    </body>
</html>
