<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(0); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">   

    <title>Complaints : Suryam Group</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        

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
        <script src="../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
  $(document).ready(function () {
    $('#maintain_table1').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });

</script>
  </head>

  <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-info p-3"><b>
                        CMC CONSUMPTION REPORT</b></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <div class="col-lg-12">
                  <div class="panel panel-default">
                   
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="maintain_table1">
                    <thead>
                      <tr> 
                        <th>#</th>
                        <th>From</th>
                        <th>Assigned To</th>
                        <th>Ticket Number</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Block</th>
                        <th>Grampanchayat</th>
                        <th>Villge</th>
                        <th>Habitat</th>
                        <th>Register Date</th>
                        <th>Complain Type</th>
                        <th>Material Name</th>
                        <th>UOM</th>
                        <th>Quantity</th>
                        <th>LPP</th>
                        <th>Consumption Date</th>
                        <th>Status</th>                        
                      </tr> 
                    </thead>

                    <tbody>
<?php
            $result = mysqli_query($con,"SELECT 
    x.*, 
    y.pname,
    z.sname as saname,
    c.spname,
    b.cname,
    e.sname,
    h.distname,
    f.blockname,
    g.villagename,l.gpname,
    i.material_name,i.uom,j.matslno,i.id as matid 
FROM 
    `main_complaints` x
INNER JOIN 
    `prj_project` y ON x.`costcent` = y.`id`
INNER JOIN 
    `mstr_status` z ON x.`complaint_status` = z.`id`
INNER JOIN 
    `prj_subproject` c ON x.`sub_proj` = c.`id`
INNER JOIN 
    `main_complain_mstr` b ON x.`cid` = b.`id`
INNER JOIN 
    `prj_state` e ON x.`sid` = e.`id`
INNER JOIN 
    `prj_district` h ON x.`did` = h.`id`
INNER JOIN 
    `prj_block` f ON x.`bid` = f.`id`
    INNER JOIN 
    `prj_gpanchayat` l ON x.`gpid` = l.`id`
INNER JOIN 
    `prj_village` g ON x.`vid` = g.`id`
    INNER JOIN 
    `main_sitereports` k ON k.ticket_number = x.ticket_number
    INNER JOIN 
    `main_materials_replaced` j ON k.unique_id = j.unique_id
INNER JOIN 
    `prj_material` i ON i.id = j.materials 
WHERE 
    x.`status` = '1'  
ORDER BY 
    x.`created_on` DESC
");
          
        $i=1;
        while($fetch=mysqli_fetch_object($result))
          {
    ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->complaint_by; ?></td>
            <td>
              <?php
                $qry = mysqli_query($con, "SELECT x.*,y.fullname FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);

                $a = 1;
                while($fch = mysqli_fetch_object($qry)) {
                  echo $a.". ".$fch->fullname."</br>";
                  $a++;
                }
              ?>
            </td>
            <td><?php echo $fetch->ticket_number; ?></td>
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php echo $fetch->sname; ?></td>
            <td><?php echo $fetch->distname; ?></td>
            <td><?php echo $fetch->blockname; ?></td>
            <td><?php echo $fetch->gpname; ?></td>
            <td><?php echo $fetch->villagename; ?></td>
            <td><?php echo $fetch->hid; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <td><?php echo $fetch->cname; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td><?php echo $fetch->matslno; ?></td>
              <td><?php echo $fetch->lpp; ?></td>
                <td><?php echo $fetch->created_on; ?></td>
            <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->saname; ?></span></td>
    </tr>
<?php $i++; } ?>
                                </tbody>
                             </table>
                          </div>
                        </div>
                    </div>
                </div>              
            </div>
        </div>
    <?php require_once('../footer.php'); ?>
    </div>
    <script src="../js/metisMenu.min.js"></script>
    <script src="../js/startmin.js"></script>
    </body>
</html>
