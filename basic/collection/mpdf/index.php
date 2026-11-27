<?php
include_once("mpdf/mpdf.php");

$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Invoice 
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
 
ob_start();
?>
<div id="page_print">
 <div id="print_header">
	<div class="half_page left logo">
	 <div class="logo">
		<img src="logo.png" width="100" height="50" class="logo_image" /></div>
	 <h4>Surya International</h4>
	</div>
	
 </div>
 <div id="print_body">

	<div class="full_page">
		<!--<span class="heading">PO Lines & Shipments </span>-->
	 <table class="form_line_data_table" border='1'>
		<thead> 
		 <tr class="line_header">
			<th>#</th>
			<th>Type</th>
			<th>Item Number</th>
			<th>Unit Price</th>
		 </tr>
		</thead>
		
		<tbody>
		 
			<tr class="line_rows">
				<td>1</td>
				<td>New</td>
				<td>SI-001</td>
				<td>Rs.500</td>
			</tr>
			<tr class="line_rows">
				<td>2</td>
				<td>Old</td>
				<td>SI-002</td>
				<td>Rs.700</td>
			</tr>
			<tr class="line_rows">
				<td>3</td>
				<td>New</td>
				<td>SI-003</td>
				<td>Rs.1000</td>
			</tr>
			 
		</tbody>
	 </table>
	</div>
 </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('MyPDF-'.date("Y-m-d").'.pdf', 'D'); 
exit;
?>
