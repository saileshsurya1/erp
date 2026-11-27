<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php   
   $enteredid=$_SESSION['ERP_SESS_ID'];
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Expense Head Ledger : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
		<link href="../../css/responsive.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <link href="../../css/custom-menu.css" rel="stylesheet">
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
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
         "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <script>
         $(document).ready(function() { 
           startclock();
         })
      </script>
      <!--///// Date picker JS-->
      <script>
         $(function(){
           $('#datepicker1, #datepicker2').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
         
         function gethdlist(vall)
         {
           var org = $("#org").val();
           // $( "#suppdtls" ).load(window.location.href + " #suppdtls" );
           if(vall != '')
           {
             $('#suppdtls').load('lclsplrstmtroot.php?orgns='+org).fadeIn('fast');
             $('#cnmdiv').load('orgnm.php?idd='+vall).fadeIn('fast');
           }
           else
           {
             document.location="supplier_statement_report.php";
           }
         }
         
         function refresh()
         {
           var org = $("#org").val();
           // $( "#suppdtls" ).load(window.location.href + " #suppdtls" );
           if(org != '')
           {
             $('#suppdtls').load('lclsplrstmtroot.php?orgns='+org).fadeIn('fast');
             $('#cnmdiv').load('orgnm.php?idd='+vall).fadeIn('fast');
           }
           else
           {
             document.location="supplier_statement_report.php";
           }
         }
         
         function datsrch()
         {
           var org = $("#org").val();
           var fdt = $("#fdt").val();
           var tdt = $("#tdt").val();
           // $( "#suppdtls" ).load(window.location.href + " #suppdtls" );
           if(org!='' && fdt!='' && tdt!='')
           {
             //alert(org+fdt+tdt);
             $('#suppdtls').load('lclsplrstmtroot.php?orgns='+org+'&fdt='+fdt+'&tdt='+tdt).fadeIn('fast');
             $('#cnmdiv').load('orgnm.php?idd='+vall).fadeIn('fast');
           }
         }
         
         function hdsrch()
         {
           var headname = $("#headname").val();
           var org = $("#org").val();
           // $( "#suppdtls" ).load(window.location.href + " #suppdtls" );
           if(org!='' && headname!='')
           {
             $('#suppdtls').load('lclsplrstmtroot.php?orgns='+org+'&headname='+headname).fadeIn('fast');
           }else if(org=='' && headname==''){
             alert('enter required text for search');
             $('#headname').focus();
           }
           else if(org==''){
             alert('select organisation');
             $('#org').focus();
           }else if(headname==''){
             alert('enter required text for search');
             $('#headname').focus();
           }
         }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header mark alert-success p-3"> Supplier Bill Entry Statement </h4>
                  </div>
               <div class="col-lg-12 col-md-12">
                  <div class="form-row">
                     <div class="form-group col-lg-3 col-md-6 col-xs-6">
                        <label for="to_dt">Select Organization</label>
                        <select name="org" id="org" class="form-control" onchange="gethdlist(this.value)">
                           <option value="">--- SELECT ORGANISATION ---</option>
                           <?php
                              $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                              while($rr = mysqli_fetch_object($sqll))
                              { 
                              $ids = $rr->id;
                              $organisation = $rr->organisation;
                              ?>
                           <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                           <?php } ?>
                        </select>
                     </div>
                     <div class="form-group col-lg-3 col-md-6 col-xs-6">
                        <label for="frm_dt">From Date</label>
                        <input type="hidden" name="org" id="org" value="<?php //echo $org; ?>" class="form-control">
                        <div class="input-group" id='datepicker1' >
                           <input type="text" name="fdt" id="fdt" class="form-control" placeholder="From Date" autocomplete="off" required>
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-lg-3 col-md-6 col-xs-6">
                        <label for="frm_dt">To Date</label>
                        <div class="input-group" id='datepicker2'>
                           <input type="text" name="tdt" id="tdt" class="form-control" placeholder="To Date" autocomplete="off" required>
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-lg-3 col-md-6 col-xs-6">
                        <div style="margin-top: 23px;">
                           <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-primary" onclick="datsrch();">
                           <a href="supplier_statement_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class ="row">
               <div class="col-lg-12">
                  <div class="panel panel-default">
                 <!--     <div class="panel-body">
                        <div class="col-lg-12">
                           <div class="buttons-group float-right">
                              <input type="text" name="headname" id="headname" placeholder=" Search Here " autocomplete="off" required>
                              <button type="submit" name="srcbtn" id="srch" value="search" class="btn btn-success m-1" onclick="hdsrch();">Search</button>
                              <button type="submit" name="refresh" id="refresh" value="Refresh" class="btn btn-info m-1" onclick="refresh();">Refresh</button>
                           </div>  
                        </div>
                        <div class="clearfix"></div>
                       
                        <div class="col-lg-12 col-md-12">
                           <div id="cnmdiv" class="text-center text-danger">
                              <h4 class="fw-bolder border-bottom p-2">Select Organisation Name</h4>
                           </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-lg-12">
                           <div class="table-responsive">
                               <table width="100%" border="" style="margin-top: 35px;">
                                 <tr>
                                    <td>
                                       <div id="suppdtls"></div>
                                    </td>
                                 </tr>
                              </table>
                           </div>
                        </div>
                     </div> -->

                     <div class="panel-body">
                       <div class="col-lg-12">
                           <div class="buttons-group float-right">
                              <input type="text" name="headname" id="headname" placeholder=" Search Here " autocomplete="off" required>
                              <button type="submit" name="srcbtn" id="srch" value="search" class="btn btn-success m-1" onclick="hdsrch();">Search</button>
                              <button type="submit" name="refresh" id="refresh" value="Refresh" class="btn btn-info m-1" onclick="refresh();">Refresh</button>
                           </div>  
                        </div>
                        <div class="clearfix"></div>
                        <!-- sELECT ORGANISATION NAME -->
                        <table width="100%">
                          <tr style="border: 1px solid black; ">
                            <td style="text-align:center;" colspan="10">
                              <h4>
                                <div id="cnmdiv">
                                  <strong style="color: #b91341;">Select Organisation Name</strong>
                                </div>
                              </h4>
                            </td>
                          </tr>
                        </table>
                        <!-- LOAD TABLE FROM OTHER PAGE -->
                        <table width="100%" border="" style="margin-top: 35px;">
                          <tr>
                            <td>
                              <div id="suppdtls">
                              </div>
                            </td>
                          </tr>
                        </table>
                      </div>
                     <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
               </div>
            </div>
            </section>
         </div><!-- /page-wrapper -->
         
         <?php require_once('../../footer.php'); ?>
      </div><!-- /wrapper -->
     
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>