<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">     

        <title>Indivisual Supplier Statement : Suryam Group</title>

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


        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        
        <link rel="shortcut icon" href="images/favicon.png" />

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
          startclock();
        })
        </script>
        <!--/// DataTable implement code-->
        <script>
          // $(document).ready(function() {
          //   $('#headLedger').DataTable({
          //     pagingType: "full_numbers",
          //     stateSave: true
          //   });
          // });
        </script>
        <script>
          $(function(){
            $('#datepicker1, #datepicker2').datetimepicker({
              format:'YYYY-MM-DD',
            });
          });
        </script>
        <!-- on change display input -->
        <script type="text/javascript">    
          $(function(){
            $("#cltrackselect").change(function () {
              if ($(this).val() !== ""){
                $("#srhnm").show();
              }else{
            $("#srhnm").hide();
              }
              });
          });
        </script>
        <!-- on change display input -->
    </head>

    <body>
      <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           <?php require_once('../../header.php'); // include Header Portion ?>           
           <?php require_once('../../menu.php'); // include Menu Portion ?> 
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Indivisual Supplier Statement :</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>

          <div class="row">
              <span style="float:right;margin-right:20px;margin-bottom: 5px;">
                <?php if(isset($msg)){ ?>
                  <a onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                <?php }else{ ?>
                  <a href="lclsplrstmt.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
                <?php } ?>
              </span> 
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                  <div class="panel-heading">
                    <table>
                      <tr>
                          <td style="text-align:left;" width="32%"></td>
                          <form name='search' method='get'>
                          <td style="text-align:left;" width="10%">
                            <h5>From date</h5>
                          </td>
                          <td style="text-align:center;" width="15%">
                            <div class="input-group"  id='datepicker1'>
                               <input type="text" name="fdt" id="fdt" class="form-control" placeholder="From Date" required>
                               <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </td>
                          <td style="text-align:center;" width="10%">
                            <h5>To date</h5>
                          </td>
                          <td style="text-align:center;" width="15%">
                               <?php  $org=$_GET['org'];
                                      $rsn=$_GET['rsn']; ?>                                     
                              <input type="hidden" name="org" id="org"  value="<?php echo $org; ?>" class="form-control">
                              <input type="hidden" name="rsn" id="rsn"  value="<?php echo $rsn; ?>" class="form-control">
                              <div class="input-group"  id='datepicker2'>
                                <input type="text" name="tdt" id="tdt" class="form-control" placeholder="To Date" required>
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                          </td>
                          <td style="text-align:center;" width="5%"></td>
                          <td style="text-align:left;" width="5%">
                            <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" onclick="getResult()">
                          </td>
                          </form>
                          <?php 
                          if(isset($_GET['fdt']) || isset($_GET['tdt']))
                          { ?>
                          <td style="text-align:left;" width="5%">
                          <?php  $org=$_GET['org'];
                                 $rsn=$_GET['rsn'];  ?>
                          <a href="indvlssplrstmt.php?org=<?php echo $org; ?>&rsn=<?php echo $rsn; ?>"><button class="btn btn-primary btn-xs">Refresh</button></a>
                          </td>
                          <?php } ?>
                      </tr>
                    </table>
                  </div>

                  <div class="panel-body">
                    <!-- <table width="100%" style="margin-top:5px;margin-bottom:5px;" align="right">
                      <form method='get'>
                      <tr style="text-align:right;padding-right:15px;">
                          <form method='get'>
                            <td>
                              <input type="hidden" name="org" id="org"  value="<?php  // echo $org; ?>" class="form-control">
                              <input type="hidden" name="rsn" id="rsn"  value="<?php //  echo $rsn; ?>" class="form-control">
                            <select name='colname' id="cltrackselect" style="height:25px;width:150px;" required>
                              <option value="">--Select--</option>
                              <option value="employee_name">Employee</option>
                              <option value="project">Project</option>
                              <option value="subproject">Sub Project</option>
                            </select>
                            <input type="text" name="srhnm" id="srhnm"  placeholder=" Search Here " autocomplete="off" style="height:25px;width:150px;display:none;" required>
                            <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">                           
                          </form>
                          <?php 
                           //if(isset($_GET['colname']) || isset($_GET['srhnm'])) // For Search
                            {  ?>
                            <a href="particularsdetails.php?org=<?php // echo $org; ?>&rsn=<?php // echo $rsn; ?>">
                              <button class="btn btn-primary btn-xs">Refresh</button>
                            </a>
                          <?php } ?>
                          </td>
                      </tr>                      
                    </table> -->
                      <div>
                        <label> Organisation : </label>
                        <?php 
                          $rsn=0;
                          $org=0;
                          if(isset($_GET['org'])){
                            $org=$_GET['org'];
                            $ecsql=mysqli_query($con,"select organisation from `prj_organisation` where id ='$org'");
                          $cnt=mysqli_num_rows($ecsql);
                          //##################     comment                  #######       
                          if($cnt>0)
                          {
                            $sbtpnmdta=mysqli_fetch_object($ecsql);
                            $sbtpnmdta=$sbtpnmdta->organisation;
                            echo $sbtpnmdta;
                          }else{
                            $sbtpnmdta="NA";
                            echo $sbtpnmdta;
                          }
                        }
                        ?>
                      </div>
                      <div>
                        <label> Supplier Name : </label>
                        <?php 
                          if(isset($_GET['rsn'])){
                            $rsn=$_GET['rsn'];
                             $splrnmsql=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$rsn' and status='1'");
                          $cnt=mysqli_num_rows($splrnmsql);
                          //##################     comment                  #######       
                          if($cnt>0)
                          {
                            $splrnm=mysqli_fetch_object($splrnmsql);
                            $splrnm=$splrnm->companynm;
                            echo $splrnm;
                          }else{
                            $splrnm="NA";
                            echo $splrnm;
                          }
                        }
                        ?>

                      </div>
                      <div>
                        <?php 
                            $rsn=$_GET['rsn'];
                            $org=$_GET['org'];?>
                        <h1><?php echo "";?></h1>
                      </div>
                    <div>

<?php 
if (isset($_GET['fdt']) && isset($_GET['tdt']))
{ 
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];?>
<span style="float:right; padding-right:10px;padding-top:10px;margin-bottom:5px;">
      <form method="POST" class="form-inline" action="dwnld_splridvsl_stmt.php">
          <input type="hidden" name="fdt" value="<?php echo $fdt;?>">
          <input type="hidden" name="tdt" value="<?php echo $tdt;?>">
          <input type="hidden" name="org" value="<?php echo $org;?>">
          <input type="hidden" name="rsn" value="<?php echo $rsn;?>">
          <input type="submit" name="smtdown_treport" value="Excel" class="btn btn-success btn-xs">
      </form>
  </span>
<?php 
}else{
?>
<span style="float:right; padding-right:10px;padding-top:10px;margin-bottom:5px;"> 
      <form method="POST" class="form-inline" action="dwnld_splridvsl_stmt.php"> 
          <input type="hidden" name="org" value="<?php echo $org;?>">
          <input type="hidden" name="rsn" value="<?php echo $rsn;?>">
          <input type="submit" name="smtdown_treport" value="Excel" class="btn btn-success btn-xs">
      </form>
  </span>
<?php 
}
?>
                      <table class="table table-striped table-bordered" width="100%">
                        <thead>
                          <tr>
                            <th  width="5%" style="background-color: #85929E;color: white;">Sl.No.</th>
                            <th  width="5%" style="background-color: #85929E;color: white;">Date</th>
                            <th  width="5%" style="background-color: #85929E;color: white;">Invoice Number</th>
                            <th  width="5%" style="background-color: #85929E;color: white;">Amount</th>
                            <th  width="5%" style="background-color: #85929E;color: white;">View</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                            $rsn=$_GET['rsn'];
                            $org=$_GET['org'];
                            $i=1;
                            $whr = "";
                            // Prevent SQL-Injection
                            if (isset($_GET['fdt']))
                            {
                              $fdt = $_GET['fdt'];
                            }
                            if (isset($_GET['tdt']))
                            {
                              $tdt = $_GET['tdt'];
                            }
                            $whr = "";

                            // DATE Search ######    
                            if (isset($fdt) && $fdt !== "" && isset($tdt) && $tdt !== "")
                            {
                                $whr .= "AND `rcdentrydate` >= '" . $fdt . "' AND `rcdentrydate` <= '" . $tdt . "'";
                            }
                            // Simple search #######      
                            if(isset($_GET['colname']) || isset($_GET['srhnm'])) // For Search
                            {
                              $select = mysqli_real_escape_string($con, $_GET['colname']);
                              $fieldname = mysqli_real_escape_string($con, $_GET['srhnm']); 
                                if($select=='employee_name')
                                {
                                  $whr .= "AND z.fullname LIKE '%$fieldname%' ";
                                }
                                if($select=='project')
                                {
                                   $whr .= "AND b.pname LIKE '%$fieldname%' ";
                                }
                                if($select=='subproject')
                                {
                                  $whr .= "AND a.spname LIKE '%$fieldname%' ";
                                }                              
                            }
                            
                            $sql=mysqli_query($con,"SELECT id,rcdentrydate,invc_no,total_amount FROM `exp_suplr_bill_entry`WHERE orgid='$org' and suplr_comp_nm='$rsn' ".$whr." ORDER BY id DESC");
                            $rows=mysqli_num_rows($sql);
                            $ck=1;
                            $totaldebit=0;
                            $totalcredit=0;
                            $totalclosing=0;
                            $clsamnt=0;
                            $ttlamnt=0;     // LOCAL VENDOR INDIVIDUAL STATEMENT
                            //$rows=0;
                            if($rows>0)
                            { 
                              while($data=mysqli_fetch_object($sql))
                              { ?>
                                <tr>
                                  <td><?php echo $i; $i++; ?></td>
                                  <td><?php echo $data->rcdentrydate; ?></td>
                                  <td><?php echo $data->invc_no; ?></td>
                                  <td>&#x20B9;  <?php echo $data->total_amount;
                                                     $ttlamnt=$ttlamnt+$data->total_amount; ?></td>
                                  <td>
                                      <a href="viewsplrbill.php?id=<?php echo $data->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b> View </b></a>
                                  </td>
                                </tr>
                            <?php 
                            } ?>
                                <tr>
                                  <td colspan="3" align="center">Total</td>
                                  <td>&#x20B9; <?php echo $ttlamnt; ?></td>
                                  <td>&nbsp;</td>
                                </tr>
                              <?php
                            }else{ ?>
                                <tr>
                                  <td colspan="5" align="center"> No Records Found </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php require_once('../../footer.php'); ?>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
    </body>
</html>