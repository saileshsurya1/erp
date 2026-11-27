<!DOCTYPE html>
<html>
    <head>
        <title>Transportation Bill</title>
    </head>
    <body>
    
        <h3>Upload Transportation  Bill </h3>
        
        <input type="file" id="bill_image" name="bill_image" >
        <!--accept="image/*"-->
        <div id="response"></div>

        <script>
            document.getElementById("bill_image").addEventListener("change", function(){
                let file = this.files[0];
                if (!file) return;
        
                let formData = new FormData();
                formData.append("image", file);
        
                fetch("https://sieplindia.co.in/test_api/transportation_val_log/extract.php", {
                    method: "POST",
                    headers: {
                        "x-api-key": "tbv_x9k7p2z4m6q8t1y3u5w7r9n2c4"
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById("response").innerHTML =
                        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
                    //console.log(data);
                    
                    /*let responseDiv = document.getElementById("response");
                    if (data.status === "success" && data.result == 1){
                        responseDiv.innerHTML = "<h2 style='color:green;'> Bill Verified.</h2>";
                    }else{
                        responseDiv.innerHTML = "<h2 style='color:red;'> The bill is invalid. </h2>";
                    }*/
                    
                })
                .catch(error => {
                    console.error("Error:", error);
                    document.getElementById("response").innerHTML =
                        "<h3 style='color:red;'>Error: " + error + "</h3>";
                });
            });
        </script>
    
    </body>
</html>



