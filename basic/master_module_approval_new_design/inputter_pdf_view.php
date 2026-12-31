<?php
require_once('../config.php');
include_once('../mpdf/mpdf/mpdf.php');
$mpdf = new mPDF(
  'c',    // mode - default ''
  '',    // format - A4, for example, default ''
  9,     // font size - default 0
  'Calibri',    // default font family
  15,    // margin_left
  15,    // margin right
  16,    // margin top
  16,    // margin bottom
  9,     // margin header
  9,     // margin footer
  'P'
);  // L - landscape, P - portrait
ob_start();
?>
<style>
  table {
    border-collapse: collapse;
  }

  table,
  td,
  th {
    border: 1px solid black;
  }

  td,
  th {
    padding: 5px;
  }
</style>
<div id="page_print">
  <div id="print_header">
  </div>
  <div id="print_body">
    <div class="full_page">
      <table width="100%">
        <?php
        if (isset($_GET['id'])) {
          $id = $_GET['id'];
          $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE id = '$id'");
          $fetch = mysqli_fetch_object($get_data);
        } else {
          echo "No data found";
        }
        ?>
        <tr>
          <td colspan="5">
            <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper("SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED"); ?></b></strong></center>
          </td>
        </tr>
        <tr>
          <td colspan="5">
            <center>
              <b style="font-size: 14px;">
                INPUTTER MATRIX DETAILS
              </b>
            </center>
          </td>
        </tr>
        <tr>
          <th style="text-align:left;">Module</th>
          <?php
          $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
          $ftchmod = mysqli_fetch_object($getmod);
          ?>
          <td colspan="4"> <?php echo $ftchmod->menu_nme; ?></td>
        </tr>
        <tr>
          <th style="text-align:left;">Sub-Module</th>
          <?php
          $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
          $ftchsubmod = mysqli_fetch_object($getsubmod);
          ?>
          <td colspan="4"> <?php echo $ftchsubmod->menu_nme; ?></td>
        </tr>
        <tr>
          <th style="text-align:left;">Form Menu</th>
          <?php
          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
          $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
          ?>
          <td colspan="4"> <?php echo $ftchsubsubmod->menu_nme; ?></td>
        </tr>
        <tr>
          <th style="text-align:left;">Created On</th>
          <?php
          $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE id = '$fetch->id'");
          if (mysqli_num_rows($getcreated) > 0) {
            $fetch_created = mysqli_fetch_assoc($getcreated);
            $crted = $fetch_created['created_on'];
          }
          ?>
          <td colspan="4"> <?php echo $crted; ?></td>
        </tr>
        <tr>
          <th style="text-align:left;">Created By</th>
          <?php
          $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'");
          if (mysqli_num_rows($getcreator) > 0) {
            $fetch_creator = mysqli_fetch_assoc($getcreator);
            $crtr = $fetch_creator['fullname'];
            echo $crtr;
          }
          ?>
          <td colspan="4"> <?php echo $crtr; ?></td>
        </tr>

        <tr style="background-color:#bfc1ba;">
          <th style="text-align:left;"> SI NO</th>
          <th style="text-align:left;">Label</th>
          <th style="text-align:left;">Category</th>
          <th style="text-align:left;">Name</th>
          <th style="text-align:left;">No. Of Employees</th>
        </tr>
        <?php
        $inputterqry = "SELECT * FROM `module_inputter_matrix_details` where parent_id = '" . $id . "'";
        $getinpt = mysqli_query($con, $inputterqry);
        $i = 0;
        while ($getinputter = mysqli_fetch_array($getinpt)) {
          // $cpid = $resdata->hir_respersonid;
          if ($getinputter['category'] == 'Department') {
            $getdeptqry = "SELECT * FROM hr_department WHERE id = '" . $getinputter['category_type'] . "'";
            $getdept = mysqli_query($con, $getdeptqry);
            $departmentdtls = mysqli_fetch_array($getdept);
            $categorytype = $departmentdtls['dept_name'];
          } elseif ($getinputter['category'] == 'Employee') {
            if ($getinputter['category_type'] == 1) {
              $categorytype = 'Site Employee';
            } else {
              $categorytype = 'Office Employee';
            }
          }

          $getlabelquery = "SELECT * FROM module_inputter_matrix_details WHERE id ='" . $getinputter['id'] . "'";
          $getlabel = mysqli_query($con, $getlabelquery);
          $getlabeldtls = mysqli_fetch_object($getlabel);
          $getlbl = $getlabeldtls->label;

          $empquey = "SELECT * FROM `module_inputter_employee_details` where parent_id = '" . $getinputter['id'] . "'";
          $empqueyde = mysqli_query($con, $empquey);
        ?>
          <tr>
            <?php
            $eqp = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cpid . "";
            $efqp = mysqli_query($con, $eqp);
            $egqp = mysqli_fetch_object($efqp);
            if ($egqp->mstr_ref_id == 0) {
              $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$cpid'");
            } elseif ($egqp->mstr_ref_id != 0) {
              $name = $egqp->fullname;
              $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$name'");
            }
            $fetchpp = mysqli_fetch_object($resultpp);
            ?>
            <td><?php echo ++$i; ?></td>
            <td><?php echo $getlbl; ?></td>
            <td><?php echo $getinputter['category']; ?></td>
            <td> <?php echo $categorytype; ?></td>
            <td><?php
                    while ($fetch_emp = mysqli_fetch_array($empqueyde)) {
                      $empdetail = "SELECT * FROM `mstr_emp` where id = '" . $fetch_emp['emp_id'] . "'";
                      $empdetailrr = mysqli_query($con, $empdetail);
                      $empdetailrrdd = mysqli_fetch_object($empdetailrr);
                      echo "<ul><li>$empdetailrrdd->fullname</li></ul>" . "<br>";
                    }
                    ?></td>
          </tr>
        <?php } ?>
        <br>
      </table>
    </div>
  </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Po_No-' . $fetchp->po_no . '.pdf', 'I');
exit;
?>