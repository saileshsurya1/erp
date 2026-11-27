<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

    $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Costing Details: Suryam Group</title>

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


<!-- <script type="text/javascript">
//form validation 
 $(document).ready(function(){
    
    $("#stgaprvl").click(function(){
      
      var mactv = $("#mactv").val();
      
      

      // Checking  Blank Fields.

      if( mactv =='' ){
        $('#mactv').css("border","2px solid #ec1313");
        alert("Provide Actual Value");
        $('#mactv').focus();
        return false;
      }

     

      else {
        return true;
      }
    });
  });   

</script> -->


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
              $("#mactv").val(sd);
   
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
              $('#valbid').text(a);
    //console.log("a="+a);
    var b = $("#mactv").val();
     $('#mactv').text(b)
    var diffen = (a - b);
    $("#mdfv").text(diffen.toFixed(2));
    var difp = (diffen * 100)/a;
   $("#mdifp").text(difp.toFixed(2));   

     getTotal();
     getTotala();
     getTotald();
     getPer();
     gettnd();
   
          }
        });
      }
      
 
     

    });
   

  });
   function getTotal()// for total of all bid value
      {
         var abcd = $("#valbid").val();
              $('#valbid').text(abcd);
        var tolb=0 ;
        $( ".tolbid" ).each(function() {

               tolb += Number($( this ).text());
            });
        $('#sumbidval').text(tolb.toFixed(2));
      }
   
</script>


<script type="text/javascript">
  $(document).ready(function(){
 var ab = $("#valbid").val();
 console.log(ab);
    var bc = $('#mactv').text();
    console.log(bc);
    var diffenv = (ab - bc);
    console.log(diffenv);
    $("#mdfv").text(diffenv.toFixed(2));
    var difpv = (diffenv * 100)/ab;
   $("#mdifp").text(difpv.toFixed(2)); 

  });
</script>


<!-- End of Fetch The Details -->
<!--For price bid value -->
<script>
  $(document).ready(function() {
    $("#bidv").change(function() { 
      var pbgvalue = $(this).val();
      //alert(pbgvalue);
      if(pbgvalue != "") {
        $.ajax({
          url:"getaprv.php",
          data:{pr_id:pbgvalue},
          type:'POST',
          success:function(data) {
              $('#collapse6').addClass('in');
             $('#rr').html(data);
    
          }
        });
      }

    });

  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
      var pbvalue = $("#bidv").val();
      //alert(pbvalue);
       //console.log(pbvalue);
       if(pbvalue != "") {
        $.ajax({
          url:"getaprv.php",
          data:{pr_id:pbvalue},
          type:'POST',
          success:function(data) {
              $('#collapse6').addClass('in');
             $('#rr').html(data);
    
          }
        });
      }

    });

  //});
</script>
<!-- <script>
$(document).ready(function(){

  });
//});
</script> -->
   <script type="text/javascript">
       $(document).ready(function(){
var tenderv = $("#wbidv").text();
     //console.log(tnd);
    var actvalue = $("#wactv").text();
    // console.log(actvlue);
    var difftende = tenderv - actvalue;
    //console.log(difftnd);
    $("#wdffvlue").text(difftende.toFixed(2));
    var tvldif = (difftende * 100)/tenderv;
     $("#wdifp").text(tvldif.toFixed(2));


       })
   </script>
     <script type="text/javascript">
       $(document).ready(function(){
var bidve = $("#ebidv").text();
     //console.log(tnd);
    var actevalue = $("#eactv").text();
    // console.log(actvlue);
    var difftendee = bidve - actevalue;
    //console.log(difftnd);
    $("#edffvlue").text(difftendee.toFixed(2));
    var dife = (difftendee * 100)/bidve;
     $("#edifp").text(dife.toFixed(2));


       })
   </script>

<!-- Total  of All Actual value -->

    <script type="text/javascript">
     

      function getTotala()
      {
        var acttol=0 ;
        $( ".tol" ).each(function() {

               acttol += Number($( this ).text());
               //alert('acttol');
            });
        $('#sumactval').text(acttol.toFixed(2));
      }
    </script>
<!-- Total of All difference  -->
  <script type="text/javascript">
      function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".told" ).each(function() {

               diftol += Number($( this ).text());
               //alert ('diftol');
            });
        $('#sumdifval').text(diftol.toFixed(2));
      }
    </script>
<script type="text/javascript">
   //$(document).ready(function(){
       function getPer(){  
        //alert('hi');
        var vwproft = $("#proft").text();
        //console.log(vwproft);
        var vwper = vwproft/100;
        //console.log(vwper);
        //var vwperft = $(#profit).text();
        var sumv = parseFloat($("#sumbidval").text());
        var vwprot = vwper*sumv;
       // console.log(vwprot);
       $('#profit').text(vwprot.toFixed(2));
       var altol = parseFloat(sumv) + parseFloat(vwprot);
       $('#alltol').text(altol.toFixed(2));
    }

    
</script>
<script type="text/javascript">
  function gettnd(){
     var actvlue = $("#alltol").text();

      var tnd = $("#tndvalue").text();
    var difftnd = tnd - actvlue;
    $("#dffvlue").text(difftnd.toFixed(2));
    var tvldif = (difftnd * 100)/tnd;
     $("#difp").text(tvldif.toFixed(2));
  }
  
</script>
<script type="text/javascript">
   $(document).ready(function(){
   getTotal();
   getTotala();
   getTotald();
   getPer();
   gettnd();
    
   });
</script>

        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			   <?php require_once('../header.php'); // include Header Portion ?>
			   <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

            <?php   

                $id=$_GET['id'];

                //$sql_fetch = mysqli_query($con,"SELECT x.*, y.* FROM `tend_costing` x, `tend_techbid` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);
				$sql_fetch = mysqli_query($con,"SELECT x.*,y.*,z.*,a.* FROM `tend_costing` x, `tend_techbid` y, `tend_approve_tenders` z, `tend_searching` a WHERE x.`tndrnum`=y.`tndrnum` AND x.`tndrnum`=z.`tend_num` AND x.`tndrnum`=a.`tndrnum` AND x.`id`=".$id);

                $fetch = mysqli_fetch_object($sql_fetch);
            ?>

            <div id="page-wrapper">
				<div class="row">
                    
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Costing Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->

                <div class="row">
                <!-- Body Starts Here -->    

        		<span style="float:right;">
                                    <!--  <a href="mngcosting.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a> -->
                                     <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        		</span>

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

                <div class="row">
                    <div class="col-lg-12">
                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="tname" style="text-decoration: underline;">Tender Name: </label>
                                        <?php echo $fetch->tndrname; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">    
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="tcode">Tender Code: </label>
                                        <?php echo $fetch->tndrcode; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="tnum">Tender Number: </label>
                                        <?php echo $fetch->tndrnum; ?>
                                    </div>
                                </div>
                            </div>
							<div class= "col-lg-12">
							  <div class= "col-lg-4">
							   <div class="form-group">
							    <label for= "clntnm">Client Name:</label>
							   <?php //echo $fetch->tndorg; ?>
							    <?php
                                            $department = $fetch->tndorg;
                                            $dptqr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$department' AND `status`='1'");
                                            $fthced = mysqli_fetch_object($dptqr);
                                            echo $fthced->department;
                                        ?>
							   </div>
							  </div>
							  <div class= "col-lg-4">
							   <div class="form-group">
							    <label for= "stname">State Name:</label>
							   <?php ///echo $fetch->state; ?>
							   <?php
                                            $cstste = $fetch->state;
                                            $stateqr = mysqli_query($con, "SELECT `sname` FROM `tend_state` WHERE `id`='$cstste' AND `status`='1'");
                                            $fthcest = mysqli_fetch_object($stateqr);
                                            echo $fthcest->sname;
                                        ?>
							   </div>
							  </div>
							<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="onsublast">Submission Last Date (Online): </label>
                                        <?php echo $fetch->onsubdt; ?>
                                    </div>
                                </div>
							</div>
                            <div class="col-lg-12">
                                
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="offsublast">Submission Last Date (Offline): </label>
                                        <?php echo $fetch->offsubdt; ?>
                                    </div>
                                </div>
								  <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="bidnm">Bidder Name: </label>
                                        <?php //echo $fetch->bidcmpny; ?>
										 <?php
                                            $cstorg = $fetch->bidcmpny;
                                            $orgqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$cstorg' AND `status`='1'");
                                            $fthcebid = mysqli_fetch_object($orgqr);
                                            echo $fthcebid->organisation;
                                        ?>
                                    </div>
                                </div>
								  <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label>Costing Engineer: </label>
                                        <?php
                                            $csteng = $fetch->cstengg;
                                            $ceqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng' AND `status`='1'");
                                            $fthce = mysqli_fetch_object($ceqr);
                                            echo $fthce->fullname;
                                        ?>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-12">
							 <div class="col-lg-4">
							   <div class="form-group">
							   <label>Assign Date: </label>
							   <?php echo $fetch->assign_date; ?>
							   </div>
							 </div>
							  <div class="col-lg-4">
							   <div class="form-group">
							   <label>Target Date: </label>
							   <?php echo $fetch->trgcst_date; ?>
							   </div>
							 </div>
							  <div class="col-lg-4">
							   <div class="form-group">
							   <label>Completion Date: </label>
							   <?php echo $fetch->cmplindt; ?>
							   </div>
							 </div>
							 <div class="col-lg-4">
							   <div class="form-group">
							   <label>Ageing: </label>
							   <?php echo $fetch->ageing; ?>
							   </div>
							 </div>
							 
							</div>
							
                        </fieldset>
                        <!-- <fieldset>
                           <legend><h5><b style="color: #148c98; margin-left: 20px;">Final Price Bid Items:</b></h5></legend>

             
                        </fieldset> -->
						<fieldset>
                        <legend><h5><b style="color: #148c98; margin-left: 20px;">Final Price Bid Items:</b></h5></legend>
                            <div class="col-lg-10">
                                    <div class="form-group">
                          <table class="table table-bordered">
                            <thead>
                              <tr style="color: #900c09;">
                                <th>Values</th>
  
                                  <th>Bid Value</th>
                                  <th>Actual Value</th>
                                  <th>Difference</th>
                                  <th>Difference In %</th>
                                  
                              </tr>
                            </thead>
                            <tbody>
                              <tr><td>Material value</td>
                                <td>   
                                  <input type="hidden" name="valbid" id="valbid" class="form-control tolbid" value="<?php echo $fetch->checkv;?>"> 
                                  <select name="bidv" id="bidv" class="form-control">
                
                     
                    <?php
                    $fettval= $fetch->unique_code;
                    //echo $fetch;
                                      $qr = mysqli_query($con, "SELECT `tl_sum_tol`,`id` FROM `tend_costing_pbitotal` WHERE `unq_code`= '$fettval' AND `status`='1'");
                                      while ($getdtl = mysqli_fetch_object($qr)) {
                                        $select='';
                                        if($getdtl->tl_sum_tol==$fetch->checkv)
                                        {
                                          $select='selected';
                                        }
                                        echo "<option value='".$getdtl->id."' ".$select.">".$getdtl->tl_sum_tol."</option>";
                                      }
                                    ?>
                    
                    </select></td>
                    <td><span class="tol" name="mactv" id="mactv"><?php echo $fetch->checkvlp; ?></span></td>
                    <td><span id="mdfv" class="told"></span></td>
                    <td><span id="mdifp" class="mdifp"></span></td>
                    
                              </tr>
                              <tr>
                                <td>Work Value</td>
                                <td><span id="wbidv" class="tolbid"><?php echo $fetch->act_sumw; ?></span></td>
                                <td><span id="wactv" class="tol"><?php echo $fetch->totl_amt_sumw; ?></span></td>
                                <td><span id="wdffvlue" class="told"></span></td>
                                <td><span id="wdifp"></span></td>
                              </tr>
                              <tr>
                                <td>Expence Value</td>
                                <td><span id="ebidv" class="amt_sume tolbid"><?php echo $fetch->amt_sume; ?></span></td>
                                <td><span id="eactv" class="total_amt_sume tol"><?php echo $fetch->total_amt_sume; ?></span></td>
                                <td><span id="edffvlue" class="told"></span></td>
                                <td><span id="edifp"></span></td>
                              </tr>
                                <tr>
                                  <td>Sum of values</td>
                                  <td><span id="sumbidval" class="sumbidval"></span></td>
                                    <td><span id="sumactval" class="sumactval"></span></td>
                                      <td><span id="sumdifval" class="sumdifval"></span></td>
                                      <td></td>

                                </tr>
                                <tr>
                                  <td>Percentage</td>
                                  <td> <span id="proft" class="proft"><?php echo $fetch->proft;?></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>

                                </tr>
                                <tr>
                                  <td>Profit</td>
                                  <td><span id="profit" class="profit"></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>
                                </tr>
                                <tr>
                                  <td>All Total</td>
                                  <td><span id="alltol" class="alltol"></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>
                                </tr>


                            </tbody>
                          </table>


</div>
</div>
            
  <div class="col-lg-4">
            <label for="">Tender Value:</label>
            <span id="tndvalue" class="tndvalue"><?php if(isset($_GET['id'])) {echo $fetch->tndvle;} ?></span>
</div>
<div class="col-lg-3">
    <label for="">Difference:</label>
    
    <span id="dffvlue" class="dffvlue"></span>
</div>
<div class="col-lg-3">
    <label for="">Difference In %:</label>
    <span id="difp" class="difp"></span>
  </div>



                        </fieldset>

                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Costing Details</b></h5></legend>
                            
			
				<div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Major Considerations/Extreme Scenarios Of Bid Documents</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">
                                            <div class="panel-body">
                                   <div class="col-lg-10">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Major Considerations/Extreme Scenarios Of Bid Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Points</th>
													                          <th>Page No</th>
													                           <th>Attachment</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $lstbdqr = mysqli_query($con, "SELECT * FROM `tend_costing_mngconbid` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_lstbd = mysqli_num_rows($lstbdqr);

                                                if ($count_lstbd > 0) {
                                                   while ($getmjr = mysqli_fetch_object($lstbdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $getmjr->mjrcon; ?></td>
													<td><?php echo $getmjr->mjrconpg; ?></td>
                                                    <td>
														<strong><a style="text-decoration: none;" href="dwnldmajorconsideration.php?id=<?php echo $getmjr->id; ?>&&download_file=<?php echo $getmjr->upldmjrcon; ?>"><?php echo $getmjr->upldmjrcon; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div> 
                                           </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Allotment Of contract
</a>
                                            </h4>
                                        </div>
                                  <div id="collapseTwo" class="panel-collapse collapse">
                                   <div class="panel-body">
                                    <div class="col-lg-8">
                                    <div class="form-group">
                                      
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Award Details</th>
													
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $altqr = mysqli_query($con, "SELECT * FROM `tend_costing_altedcontact` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_alt = mysqli_num_rows($altqr);

                                                if ($count_alt > 0) {
                                                   while ($getalt = mysqli_fetch_object($altqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $getalt->altcon; ?></td>
													
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div> 
                                            </div>
                                        </div>
                                    </div>
									<div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Vendors Contacted</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
								    	<div class="col-lg-8">
                                         <div class="form-group">
                                      
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Category</th>
													<th>Vendors</th>
													<th>Attachment</th>
													
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $vndqr = mysqli_query($con, "SELECT * FROM `tend_costing_vendors` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_vnd = mysqli_num_rows($vndqr);

                                                if ($count_vnd > 0) {
                                                   while ($getvnd = mysqli_fetch_object($vndqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $getvnd->vendcont; ?></td>
													<td><?php echo  $getvnd->vendcgry; ?></td>
													<td><strong><a style="text-decoration: none;" href="dwnldvnder.php?id=<?php echo $getvnd->id; ?>&&download_file=<?php echo $getvnd->uplodevnd; ?>"><?php echo $getvnd->uplodevnd; ?></a></strong></td>
													
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div> 
                                                
                                            </div>
                                        </div>
                                    </div>
									<div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">Payment Terms</a>
                                            </h4>
                                        </div>
                                        <div id="collapse4" class="panel-collapse collapse">
                                            <div class="panel-body">
											<div class="col-lg-4">
											  <div class="form-group">
											  <label>Tender Value:</label>
											  <?php echo $fetch->tndvle; ?>
											  </div>
											</div>
                                                <div class="col-lg-8">
                                         <div class="form-group">
                                      
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Terms</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $paymtqr = mysqli_query($con, "SELECT * FROM `tend_costing_payterm` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_paymt = mysqli_num_rows($paymtqr);

                                                if ($count_paymt > 0) {
                                                   while ($getpaymt = mysqli_fetch_object($paymtqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													                          <td><?php echo $getpaymt->paymnt; ?></td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div> 
                                            </div>
                                        </div>
                                    </div>
									<div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse6" id="pp">Price Bid Items</a>
                                            </h4>
                                        </div>
                                        <div id="collapse6" class="panel-collapse collapse">
                                            <div class="panel-body" id="rr">
                                   
                                    
                                            </div>
                                        </div>
                                    </div>
									<div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse7">Work</a>
                                            </h4>
                                        </div>
                                        <div id="collapse7" class="panel-collapse collapse">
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
                                                $workqr = mysqli_query($con, "SELECT * FROM `tend_costing_work` WHERE `unq_code`='$fetch->unique_code'");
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
											  <th colspan="2"><?php echo $fetch->amt_sumw; ?> </th>
											  <th ><?php echo $fetch->gst_amt_sumw; ?></th>
											  <th colspan="2"><?php echo $fetch->act_sumw; ?></th>
											  <th ><?php echo $fetch->totl_amt_sumw; ?></th>
											  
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
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse8">Expense</a>
                                            </h4>
                                        </div>
                                        <div id="collapse8" class="panel-collapse collapse">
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
                                                $expnqr = mysqli_query($con, "SELECT * FROM `tend_costing_expence` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_expn = mysqli_num_rows($expnqr);

                                                if ($count_expn > 0) {
                                                   while ($getexpn = mysqli_fetch_object($expnqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $getexpn->ptclar_e; ?></td>
													<td><?php echo $getexpn->amounte; ?> </td>
													<td><?php echo $getexpn->acte; ?> </td>
													<td><?php echo $getexpn->t_amte; ?> </td>
													
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } ?>
											    <tr style="width:200px;">
											   <th colspan="2" style="color: #900c09;">Total</th>
											  <th colspan="1"><?php echo $fetch->amt_sume; ?> </th>
											  <th ><?php echo $fetch->total_amt_sume; ?></th>
                        <th></th>
											  
											</tr>
											<?php //if($count_expn == 0) { ?>
                                           <!-- <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>-->
                                            <?php //} ?>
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

                                <div class="col-lg-10">
                                    <div class="form-group">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Attachment</th>
                                                   
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $lstupqr = mysqli_query($con, "SELECT * FROM `tend_costing_lastuplode` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_lstup = mysqli_num_rows($lstupqr);

                                                if ($count_lstup > 0) {
                                                   while ($getlstup = mysqli_fetch_object($lstupqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td><?php echo $getlstup->cstinp; ?></td>
                                                   
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="downlodecosting.php?id=<?php echo $getlstup->id; ?>&&download_file=<?php echo $getlstup->uplodext; ?>"><?php echo $getlstup->uplodext; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>

						</fieldset>
                        <?php
                      $apquery = mysqli_query($con,  "SELECT x.*, x.id as cstid, y.* FROM `tend_costing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` AND x.`id`=".$id );
                    if (mysqli_num_rows($apquery) >0) {
                    
                    
                      $row = mysqli_fetch_object($apquery);
                     ?>
                      <?php if ($row->empid == $_SESSION['ERP_SESS_ID']) { ?>
                    <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $row->cstid; ?>" style="margin-right:15px;float: right;">Recheck</button>
                           <a href="aprvcosting.php?stgaprvl=<?php echo $row->cstid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');" style="margin-right:15px;float: right;">Approve</a>

                     
                                            <?php } } ?>


                                           


     <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $row->cstid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $row->cstid; ?>').toggle('show');
                        });
                      });
                    </script>
                



                    </div>
                     <div id="reject<?php echo $row->cstid; ?>" style="display: none;">
                                    <form method="post" class="forms-sample" action="aprvcosting.php">
                                    <div class="row">
                                        <input type="hidden" name="cstid" id="cstid" value="<?php echo $row->cstid; ?>">
                                        <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $row->approval_stage; ?>">
                                        <div class="col-lg-2" style="float: right;">
                                  <input type="submit" name="rejection" id="rejection" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                            <div class="col-lg-6" style="float: right;">
                                  <div class="form-group">
                                    <label for="rjctn" style="color: #de140e;">Recheck Reason</label>
                                    <textarea class="form-control" name="rjctn" id="rjctn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
                                  </div>
                                </div>
                                
                                    </div>
                                  </form>
                              </div>
                </div>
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

