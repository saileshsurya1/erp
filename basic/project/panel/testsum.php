 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

<input type="text" name="add" id="add" class="sumadd">
<input type="text" name="add" id="add" class="sumadd">
<input type="text" name="add" id="add" class="sumadd">
<input type="text" name="add" id="add" class="sumadd">
<input type="text" name="add" id="add" class="sumadd">
<br><br>
<input type="text" name="total" id="total" class="totaladd">

		<script>
        	$(document).on("click", ".totaladd", function() {
			    var sum = 0;
			    $(".sumadd").each(function(){
			        sum += +$(this).val();
			    });
			    $(".totaladd").val(sum);
			});
        </script>