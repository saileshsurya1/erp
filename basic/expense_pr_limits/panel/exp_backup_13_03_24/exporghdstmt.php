<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   # Module Name: Finance Module <Module name for which is it used>
   # Page Name: lcduelistview.php  <self page name>
   # About Page: This page is used for lc add page.
   # Creation By: Sambit Kumar Pati sir <who created the page>
   # Creation Date: 2021-08-02 <page creation date>
   # Modification By: Sambit Kumar Pati <who recently modified this page>
   # Modification Date: 2021-08-31 <page modification date>
   # Linked Page(s): lcreqentry.php,lcreqlist.php <pages name that link with this page>
   # Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order <tables name that link with this page>
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Expense Head Statement : Suryam Group</title>
     
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">

      <!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
         "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function(){
           startclock ();
         })
      </script>
      <script>
         $(document).ready(function(){
           //Pagination numbers
         });
         $(function()
         {
           $('#datepicker1, #datepicker2').datetimepicker({
           format:'YYYY-MM-DD',
         });
         });
      </script>
      <script type="text/javascript">
         function gethdlist(vall)
         {
           var org = $("#org").val();
           var fdt=$("#fdt").val();
           var tdt=$("#tdt").val();
           var srchbx=$("#srchbx").val();
           var todaysdate=$("#todaysdate").val();
           if(fdt > todaysdate || tdt > todaysdate){
             $("#fdt").val(fdt);
             $("#tdt").val(tdt);
             alert("dates given are greater than present date \n\n (So, no changes in report)");
           }else if(fdt > tdt)
           {
             $("#fdt").val(fdt);
             $("#tdt").val(tdt);
             alert("from date is greater than to date \n\n (So, no changes in report)");
           }else
           {
           // here start
             if(org != '' && org!=0)
             {
               if( srchbx != '' && fdt != '' && tdt != '' )
               {
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt+'&srchbx='+srchbx).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
                 //alert("search box content = "+srchbx+" tdt = "+tdt+" fdt = "+fdt);
               }else if(fdt != '' && tdt != ''){
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }else if(srchbx != ''){
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&srchbx='+srchbx).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }else{
                 $('#rcrds').load('exporghdstmtinside.php?org='+org).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }
             }else{
               // $('#rcrds').load('exporghdstmtinside.php?org='+org).fadeOut('fast');
               $("#fdt").val(fdt);
               $("#tdt").val(tdt);
               $("#srchbx").val(srchbx);
               alert("Choose Organisation !!!");
             }
           }
         }
         function mindMove(vall)
         {
           var org = $("#org").val();
           gethdlist(org);
         }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); //include Header Portion ?>
            <?php require_once('../../menu.php'); //include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Expense Head Statement </h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];
                        $todaydate = date("Y-m-d"); //today date
                        $firstdate = date('Y-m-01'); // month first date ?>
                  </div><!-- /.col-lg-12 -->
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12">
                    
                        <form class="form">
                           <div class="form-row">
                              <div class="expense_statement">
                                 <div class="col-lg-3 mt-3">
                                      <!-- <label for="sel1">Select list:</label> -->
                                      <select name="org" id="org" class="form-control" onchange="gethdlist(this.value)">
                                       <?php
                                          if(isset($_GET['org'])){
                                            $org = $_GET['org'];
                                            $sqlamount=mysqli_query($con,"SELECT organisation FROM `prj_organisation` where id='$org'");
                                            $fch=mysqli_fetch_object($sqlamount);
                                            $totlrslt = mysqli_num_rows($sqlamount);
                                            if($fch->organisation!=''){
                                              $organisation=$fch->organisation;
                                              echo "<option value='$org'>$organisation</option>";
                                            }
                                          } ?>
                                        <option value="">---SELECT ORGANISATION---</option>
                                       <?php
                                          $sqll = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status='1'") or die(mysqli_error($con));
                                          while($rr = mysqli_fetch_object($sqll))
                                          {
                                            $ids = $rr->id;
                                            $organisation = $rr->organisation; ?>
                                       <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                       <?php
                                          } ?>
                                      </select>
                                 </div>
                                  <div class="col-lg-3">
                                       <label class="form-label">From Date</label>
                                       <div class="input-group"  id='datepicker1'>
                                          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])){ $fdt = $_GET['fdt']; echo $fdt;  }else{ echo $firstdate; } ?>" placeholder="From Date" autocomplete="off">
                                          <span class="input-group-addon">
                                             <i class="fa fa-calendar"></i>
                                          </span>
                                       </div>
                                 </div>
                                 <div class="col-lg-3">
                                   
                                       <label class="form-label">To Date</label>
                                        <div class="input-group" id='datepicker2'>
                                          <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt;  }else{ echo $todaydate; }?>" placeholder="To Date" autocomplete="off" required >
                                        <span class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                       </span>
                                       </div>
                                  
                                 </div>
                                 <div class="col-lg-2 mt-3">
                                    <input type="text" name="srchbx" id="srchbx" value="<?php if(isset($_GET['srchbx'])){ $srchbx = $_GET['srchbx']; echo $srchbx; } ?>"class="form-control" placeholder="type search" autocomplete="off" onkeyup="mindMove()">  
                                 </div>
                                 <div class="col-lg-1 mt-3">
                                    <button onclick="mindMove()" type="submit" class="btn btn-primary" >Search</button>
                                 </div>
                              </div>
                           </div>
                        </form>
                   
                  </div>
                  <div class="col-lg-12 col-md-12 mt-2">
                     <div id="rcrds"></div>
                  </div>
               </div>
            </section>
         </div><!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script type="text/javascript">
         $(document).ready(function () {
             loadmypage();
           });
         function loadmypage()
         {
           var org = $("#org").val();
           var fdt=$("#fdt").val();
           var tdt=$("#tdt").val();
           var srchbx=$("#srchbx").val();
           var todaysdate=$("#todaysdate").val();
           if(fdt > todaysdate || tdt > todaysdate){
             $("#fdt").val(fdt);
             $("#tdt").val(tdt);
             alert("dates given are greater than present date \n\n (So, no changes in report)");
           }else if(fdt > tdt)
           {
             $("#fdt").val(fdt);
             $("#tdt").val(tdt);
             alert("from date is greater than to date \n\n (So, no changes in report)");
           }else
           {
           // here start
             if(org != '' && org!=0)
             {
               if( srchbx != '' && fdt != '' && tdt != '' )
               {
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt+'&srchbx='+srchbx).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }else if(fdt != '' && tdt != ''){
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }else if(srchbx != ''){
                 $('#rcrds').load('exporghdstmtinside.php?org='+org+'&srchbx='+srchbx).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }else{
                 $('#rcrds').load('exporghdstmtinside.php?org='+org).fadeIn('fast');
                 $("#fdt").val(fdt);
                 $("#tdt").val(tdt);
                 $("#srchbx").val(srchbx);
               }
             }
           }
         }
          //+'&odrno='+odrno+'&coltn='+coltn
      </script>
      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->   
      <script src="../../js/startmin.js"></script>
   </body>
</html>