<!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

<input type="text" name="add" id="add" class="sumadd" value="1">
<input type="text" name="add" id="add" class="sumadd" value="1">
<input type="text" name="add" id="add" class="sumadd" value="1">
<input type="text" name="add" id="add" class="sumadd" value="1">
<input type="text" name="add" id="add" class="sumadd" value="1">
<br><br>
<input type="text" name="total" id="total" class="totaladd">

    <script>
          $(document).ready(function() {
          var sum = 0;
          $(".sumadd").each(function(){
              sum += +$(this).val();
          });
          $(".totaladd").val(sum);
      });
        </script>