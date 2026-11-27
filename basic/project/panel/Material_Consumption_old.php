<?php require_once('../../auth.php'); ?>
<?php //require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible 
?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>MATERIAL CONSUMPTION REPORT : Suryam Group</title>

  <link href="../../css/bootstrap.min.css" rel="stylesheet">

  <!-- MetisMenu CSS -->
  <link href="../../css/metisMenu.min.css" rel="stylesheet">

  <!-- Timeline CSS -->
  <link href="../../css/timeline.css" rel="stylesheet">



  <!-- Morris Charts CSS -->
  <link href="../../css/morris.css" rel="stylesheet">

  <!-- Custom Fonts -->
  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->

  <!-- jQuery -->
  <script src="../../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>

  <link rel="shortcut icon" href="../../images/favicon.png" />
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
  <link href="../../css/startmin.css" rel="stylesheet">
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <script>
    $(document).ready(function() {
      $('#maintain_table1').DataTable({
        dom: 'lBfrtip',
        //scrollX: true,
        buttons: [{
            extend: 'copy'
          },
          {
            extend: 'csv'
          },
          {
            extend: 'excel'
          },
          {
            extend: 'pdfHtml5',
            orientation: 'landscape',
            pageSize: 'LEGAL'
          },
          {
            extend: 'print',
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

      <?php require_once('../../header.php'); // include Header Portion 
      ?>

      <?php require_once('../../menu.php'); // include Menu Portion 
      ?>

    </nav>

    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-info p-3"><b>
              MATERIAL CONSUMPTION REPORT</b></h4>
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
                      <th>Consumption Date</th>
                      <th>Consumption By</th>
                      <th>DPR Reference NO</th>
                      <th>WP Reference NO</th>
                      <th>Project Name</th>
                      <th>SubProject Name</th>
                      <th>State</th>
                      <th>District</th>
                      <th>Block</th>
                      <th>Grampanchayat</th>
                      <th>Villge</th>
                      <th>Habitat</th>
                      <th>JobOrder No</th>
                      <th>Vendor Name</th>
                      <th>Material Name</th>
                      <th>UOM</th>
                      <th>Used Quantity</th>
                      <th>Damaged Quantity</th>
                      <th>Theft Quantity</th>
                      <th>LPP</th>
                      <th>Total Amount</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php
  $result = mysqli_query($con, "SELECT 
    prj_dpr.*, 
    prj_dpr.id AS mainid, 
    prj_dpr.status AS dpr_sts, 
    prj_dpr.dpr_value AS dpr_val, 
    prj_dpr.created_on AS dpr_created_on, 
    mstr_emp.fullname, 
    prj_inventory.inventory_name, 
    prj_dpr_work.*, 
    prj_dpr_work.id AS dprid,
    prj_dpr_work.created_on AS dprcreate,
    prj_dpr_work.unique_id AS unqid, 
    prj_dpr_subwork.*, 
    dpr_mat.*, 
    dpr_mat.lastdpr_id, 
    prj_dpr_subwork.sub_work AS su, 
    prj_dpr_subwork.work_remark, 
    prj_sub_bms.*, 
    prj_sub_bms.sub_bms, 
    prj_vendor.vendor_name AS vendor_name, 
    prj_village.villagename,
    prj_gpanchayat.gpname,
    prj_block.blockname,
    prj_district.distname,
    prj_state.sname,
    prj_project.pname,
    prj_subproject.spname,
    prj_material.material_name AS matnm,
    prj_material.uom,
    prj_material.id AS ide,
    prj_dpr_subwork.vendor_name AS vndrnm
FROM 
    prj_dpr 
LEFT JOIN 
    mstr_emp ON prj_dpr.created_by = mstr_emp.id 
LEFT JOIN 
    prj_inventory ON prj_dpr.godown = prj_inventory.id 
LEFT JOIN 
    prj_dpr_work ON prj_dpr.id = prj_dpr_work.last_dpr_id   
LEFT JOIN 
    prj_dpr_subwork ON prj_dpr_work.unique_id = prj_dpr_subwork.unique_id AND prj_dpr_work.id = prj_dpr_subwork.dprwrk_id 
LEFT JOIN 
    prj_dpr_material AS dpr_mat ON prj_dpr_work.unique_id = dpr_mat.unique_id 
LEFT JOIN 
    prj_sub_bms ON prj_dpr_subwork.sub_work = prj_sub_bms.id
LEFT JOIN 
    prj_material ON dpr_mat.material_name = prj_material.id 
LEFT JOIN 
    prj_vendor ON prj_dpr_subwork.vendor_name = prj_vendor.id 
LEFT JOIN 
    prj_village ON prj_dpr.vid = prj_village.id
LEFT JOIN 
    prj_gpanchayat ON prj_dpr.gid = prj_gpanchayat.id
LEFT JOIN 
    prj_block ON prj_dpr.bid = prj_block.id
LEFT JOIN 
    prj_district ON prj_dpr.did = prj_district.id
LEFT JOIN 
    prj_state ON prj_dpr.sid = prj_state.id
LEFT JOIN 
    prj_project ON prj_dpr.projectID = prj_project.id
LEFT JOIN 
    prj_subproject ON prj_dpr.subprojectID = prj_subproject.id 
WHERE 
    dpr_mat.material_name != '0' 
    AND dpr_mat.used_quantity != ''
GROUP BY 
    prj_dpr.id 
ORDER BY 
    prj_dpr.dpr_date DESC

");

                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                    ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->dprcreate; ?></td>

                        <td>
                          <?php
                          $qry = mysqli_query($con, "SELECT x.*,y.fullname FROM `prj_dpr_work` x, `mstr_emp` y WHERE x.`report_submit_by`= y.`id` AND x.`unique_id`= '$fetch->unqid'");


                          $fch = mysqli_fetch_object($qry);
                          echo $fch->fullname;


                          ?>
                        </td>
                        <td><?php echo $fetch->mainid; ?></td>
                        <td><?php echo $fetch->dprid; ?></td>
                        <td><?php echo $fetch->pname; ?></td>
                        <td><?php echo $fetch->spname; ?></td>
                        <td><?php echo $fetch->sname; ?></td>
                        <td><?php echo $fetch->distname; ?></td>
                        <td><?php echo $fetch->blockname; ?></td>
                        <td><?php echo $fetch->gpname; ?></td>
                        <td><?php echo $fetch->villagename; ?></td>
                        <td><?php echo $fetch->hid; ?></td>
                        <td><?php echo $fetch->jo_no; ?></td>
                        <td><?php echo $fetch->vendor_name; ?></td>
                        <td><?php echo $fetch->matnm; ?></td>
                        <td><?php echo $fetch->uom; ?></td>
                        <td><?php echo $fetch->used_quantity; ?></td>
                        <td><?php echo $fetch->quantity_dmg; ?></td>
                        <td><?php echo $fetch->theft_qty; ?></td>
                        <td><?php if ($fetch->mat_lpp != '') {
                              echo $fetch->mat_lpp;
                            } else {
                              echo "0";
                            } ?></td>
                        <?php
                        $result123 = ($fetch->used_quantity + $fetch->quantity_dmg + $fetch->theft_qty) * $fetch->mat_lpp;
                        ?>
                        <td><?php echo $result123; ?></td>

                      </tr>
                    <?php $i++;
                    } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php require_once('../../footer.php'); ?>
  </div>
  <script src="../../js/metisMenu.min.js"></script>
  <script src="../../js/startmin.js"></script>
</body>

</html>