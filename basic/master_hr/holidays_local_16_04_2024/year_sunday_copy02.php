<?php
if(isset($_POST['year'])){
	$year =$_POST['year'];
		// echo $year;
}
?>
<script>

	var start  = moment("<?php echo $year-1;?>-12-31"),//Sun Jan 01 2023 00:00:00 GMT+0530

    end   = moment("<?php echo $year;?>-12-31"), // Nov. 2nd
    day   = 0;                    // Sunday

var result = [];
var current = start.clone(); //Sun Jan 01 2023 00:00:00 GMT+0530 //Sat Jan 01 2022 00:00:00 GMT+0530
//alert(current);
//alert(current.day(14)); //Sun Jan 08 2023 00:00:00 GMT+0530 //Sun Jan 02 2022 00:00:00 GMT+0530

while (current.isSameOrBefore(end)) { // Changed to isSameOrBefore
  result.push(current.clone());
  current.add(1, 'day'); // Move to the next day
}
var ln = result.length;
 var jan = result.filter(m => m.format('MMM') === 'Jan'); // this is es6
 var j  = jan.map( e => e.format('Do MMM YYYY')+"<br>").join('');

var feb = result.filter(m => m.format('MMM') === 'Feb'); // this is es6
 var f  = feb.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var mar = result.filter(m => m.format('MMM') === 'Mar'); // this is es6
 var m  = mar.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var apr = result.filter(m => m.format('MMM') === 'Apr'); // this is es6
 var ap  = apr.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var may = result.filter(m => m.format('MMM') === 'May'); // this is es6
 var my  = may.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var jun = result.filter(m => m.format('MMM') === 'Jun'); // this is es6
 var ju  = jun.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var jul = result.filter(m => m.format('MMM') === 'Jul'); // this is es6
 var jly  = jul.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var aug = result.filter(m => m.format('MMM') === 'Aug'); // this is es6
 var ag  = aug.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var sep = result.filter(m => m.format('MMM') === 'Sep'); // this is es6
 var sptbr  = sep.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var oct = result.filter(m => m.format('MMM') === 'Oct'); // this is es6
 var oc  = oct.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var nov = result.filter(m => m.format('MMM') === 'Nov'); // this is es6
 var nv  = nov.map( e => e.format('Do MMM YYYY')+"<br>").join('');

 var dec = result.filter(m => m.format('MMM') === 'Dec'); // this is es6
 var dc  = dec.map( e => e.format('Do MMM YYYY')+"<br>").join('');
 //var b = result.map(m => m.format('Do MMM YYYY')+"<br>").join('');

document.getElementById("jj").innerHTML = j;
document.getElementById("ff").innerHTML = f;
document.getElementById("mm").innerHTML = m;
document.getElementById("apr").innerHTML = ap;
document.getElementById("my1").innerHTML = my;
document.getElementById("jun").innerHTML = ju;
document.getElementById("july").innerHTML = jly;
document.getElementById("aug").innerHTML = ag;
document.getElementById("sep").innerHTML = sptbr;
document.getElementById("oct").innerHTML = oc;
document.getElementById("nov").innerHTML = nv;
document.getElementById("dec").innerHTML = dc;
document.getElementById("cnt").innerHTML = ln;
document.getElementById("cnt1").innerHTML = ln;
</script>
<!-- <div id="gg" class="container">
	
</div> -->
   <a href="#"  data-toggle="modal" data-target="#msunday" style="text-decoration: none;"><button  type="button" class="btn btn-primary btn-xs" style="font-weight: bold;"><span id="cnt"></span> Sundays</button></a>                     		 	 <!-- Modal -->
  <div class="modal fade" id="msunday" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content" style="background:linear-gradient(#c31432,#240b36);color:white;">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Number of Sundays in year (<span id="cnt1"></span> Sundays)</h4>
        </div>
        <div class="modal-body"  style="font-size: 15px;font-weight:italic;">
        	
        	<div class="conatiner">
        		<div class="col-lg-12" style="margin-top: 20px;">
        			
        			<div class="col-lg-4" id="jj">
        				
        			</div>
        			<div class="col-lg-4" id="ff">
        				
        			</div>
        			<div class="col-lg-4" id="mm">
        				
        			</div>
        			</div>
        	<div class="col-lg-12" style="margin-top: 20px;">
        				<div class="col-lg-4" id="apr">
        				
        			</div>
        			<div class="col-lg-4" id="my1">
        				
        			</div>
        			<div class="col-lg-4" id="jun">
        				
        			</div>
        			</div>
        		
        		<div class="col-lg-12" style="margin-top: 20px;">
        			<div class="col-lg-4" id="july">
        				
        			</div>
        			<div class="col-lg-4" id="aug">
        				
        			</div>
        			<div class="col-lg-4" id="sep">
        				
        			</div>
        			</div>

        			<div class="col-lg-12" style="margin-top: 20px;">
        				<div class="col-lg-4" id="oct">
        				
        			</div>
        			<div class="col-lg-4" id="nov">
        				
        			</div>
        			<div class="col-lg-4" id="dec">
        				
        			</div>
        			</div>
				        		
        	</div>
        
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>