<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>

<?php   $enteredid=$_SESSION['ERP_SESS_ID']; ?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Expense payment request : Suryam Group<</title>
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
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

        <link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



  <script>
      

      function getcname(vall)
      {
               // $( "#suppdtls" ).load(window.location.href + " #suppdtls" );
        if(vall != '')
        {
          $('#suppdtls').load('org.php?orgns='+vall).fadeIn('fast');
          $('#cnmdiv').load('orgnm.php?idd='+vall).fadeIn('fast');          
        }
        else
        {
          document.location="expensereport.php";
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

            <div class="row">

                    <div class="col-lg-12">
                        <h4 class="page-header"> Expense Report and  Statement </h4>
                    </div>

                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
           <div class="col-lg-12">
          <div class="panel panel-default">

          <div class="panel-heading">
            <div class="row">
              <div class="col-lg-4">&nbsp;</div>
              <div class="col-lg-4">
              <select name="org" id="org" class="form-control" onchange="getcname(this.value)">
                  <option value="">--- SELECT ORGANISATION ---</option>
                  <?php 
                    $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                    while($rr = mysqli_fetch_object($sqll))
                    {
                      $ids = $rr->id;
                      $organisation = $rr->organisation;
                    ?>
                      <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                          <?php
                          } 
                        ?>
              </select>
              </div>
              <div class="col-lg-4">&nbsp;</div>
            </div>
          </div>

          <div class="panel-body" >

            <table width="100%">
              <tr style="border: 1px solid black;">
                <td style="text-align:center;" colspan="10">
                  <h4>
                    <div id="cnmdiv">
                      <strong style="color: #b91341;">Select Organisation Name</strong>
                    </div>
                  </h4>
                </td>
              </tr>
            </table>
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
<!-- /row ends here -->
        </div>
        <!-- /#page-wrapper -->
<?php require_once('../../footer.php'); ?>
   </div>
<!-- /#wrapper -->
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
</body>
</html>