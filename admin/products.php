<?php

require_once 'sidemenu.php';


?>

        <main>
            <div class="recent-orders">

            <div class="products-header">
                <h2>Products</h2>
                    <div class="add-product">
                        <h3><button onclick="show_add_new(event)" style="cursor:pointer;">Add Product</button></h3>
                    </div>
            </div>  
            <form action="">
                <div class="search">
                    <i class="search-icon fa-solid fa-magnifying-glass"></i>
                    <input class="search-input" type="search" name="" id="searchInput" placeholder="Search">
                </div>
            </form>

                <div class="add_new hide">
                
                    <input type="hidden" name="product_id" value="">
                    <br>
                    <label>Product Name</label>
                    <input type="text" id="name" name="product_name" placeholder="Product Name" value="">
                    <br>
                    <label>Price</label>
                    <input type="number"  step="0.01" min="1" id="price" name="price" placeholder="Price" value="">
                    <br>
                    <label>Stock</label>
                    <input type= "number"id="stock" name="stock" placeholder="Stock" value="" >
                    <br>
                    <label>Description</label>
                    <input type= "text" name="description" id="description" placeholder="Description" value="">
                    <br>

                    <label>Categories</label>
                    <select class="form-select" name="category" id="category">
                        <option></option> 
                    </select>
                    <br>

                    <label>Status</label>
                    <select class="form-select" name="status" id="status">
                        <option></option>
                    </select>
                    <br>

                    <label>Image</label>
                    <input type= "file" id="image" name="image" placeholder="Image" value="">
                    <br>

                    <button type="button" id="add-product" onclick="collect_data(event)" name="add-product-btn" style="position:absolute; bottom:10px; right:10px; cursor:pointer;">Add product</button>
                    <button type="button" id="add-product"  name="add-product-btn" onclick="show_add_new(event)" style="position:absolute; bottom:10px; left:10px; cursor:pointer;">Close</button>
                </div>

                <div class="edit_product hide">
                
                    <input type="hidden" name="edit_product_id" id="edit_product_id" value="">
                    <br>
                    <label>Product Name</label>
                    <input type="text" id="edit_name" name="product_name" placeholder="Product Name" value="">
                    <br>
                    <label>Price</label>
                    <input type="number"  step="0.01" min="1" id="edit_price" name="price" placeholder="Price" value="">
                    <br>
                    <label>Stock</label>
                    <input type= "number"id="edit_stock" name="stock" placeholder="Stock" value="" >
                    <br>
                    <label>Description</label>
                    <input type= "text" name="description" id="edit_description" placeholder="Description" value="">
                    <br>

                    <label>Categories</label>
                    <select class="form-select" name="category" id="edit_category">
                       
                    </select>
                    <br>

                    <label>Status</label>
                    <select class="form-select" name="status" id="edit_status">
                      
                    </select>
                    <br>

                    <label>Image</label>
                    <input type= "file" id="edit_image" name="image" placeholder="Image" value="">
                    <br>

                    <div class="js-product-images edit_product_images">

                    </div>

                    <button type="button" id="delete_product" onclick="delete_row(event)"  name="add-product-btn"  style="position:absolute; cursor:pointer;">Delete Product</button>
                    <button type="button" id="edit-product" onclick="collect_edit_data(event)" name="add-product-btn" style="position:absolute; bottom:10px; right:10px; cursor:pointer;">Save</button>
                    <button type="button" id="edit-product"  name="add-product-btn" onclick="show_edit_product(event)" style="position:absolute; bottom:10px; left:10px; cursor:pointer;">Close</button>
                   
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody id = "table_body">
                       
                       
                    </tbody>
                      
                </table>
            </div>        
        </main>


</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    

    function show_add_new(){
      // the pop up box   
        var show_add_box = document.querySelector(".add_new");
        var product_input = document.querySelector("#add-product");
        
        if(show_add_box.classList.contains("hide")){

            show_add_box.classList.remove("hide");
            var product_input = document.querySelector("#name");
            product_input.focus();
        }else{

            show_add_box.classList.add("hide");
            product_input.value = "";
            
        }

    }

    function show_edit_product(e){

        if(e){
      
            var a = (e.target.getAttribute("info"));
            if (!a) {
                
                document.querySelector(".edit_product").classList.add("hide");
                return;
            }

            
            var info = JSON.parse(a.replaceAll("'", '"'));


        // the pop up box   
            var show_edit_box = document.querySelector(".edit_product");
            var edit_product_input = document.querySelector("#edit-product");

            var edit_product_id_input = document.querySelector("#edit_product_id");
            edit_product_id_input.value = info.id;

            var edit_name_input = document.querySelector("#edit_name");
            edit_name_input.value = info.name;

            var edit_price_input = document.querySelector("#edit_price");
            edit_price_input.value = info.price;

            var edit_stock_input = document.querySelector("#edit_stock");
            edit_stock_input.value = info.stock;

            var edit_description_input = document.querySelector("#edit_description");
            edit_description_input.value = info.description;
            
            var edit_category_input = document.querySelector("#edit_category");
            edit_category_input.value = info.category_name;

            var edit_status_input = document.querySelector("#edit_status");
            edit_status_input.value = info.status;

            var product_images_input = document.querySelector(".js-product-images");
            product_images_input.innerHTML = `<img src="${info.image}" />`;

        
            
            if(show_edit_box.classList.contains("hide")){

                show_edit_box.classList.remove("hide");
                var edit_product_input = document.querySelector("#edit_name");
                edit_product_input.focus();
            }else{

                show_edit_box.classList.add("hide");
                edit_product_input.value = "";
                
            }
        }

    }

    function collect_edit_data(e) {
        var formData = new FormData()

        var edit_product_id_input = document.querySelector("#edit_product_id");
        formData.append('product_id', edit_product_id_input.value.trim());
    
        formData.append('product_name', document.querySelector("#edit_name").value.trim());
        formData.append('price', document.querySelector("#edit_price").value.trim());
        formData.append('stock', document.querySelector("#edit_stock").value.trim());
        formData.append('description', document.querySelector("#edit_description").value.trim());
        formData.append('category_id', document.querySelector("#edit_category").value.trim());
        formData.append('status', document.querySelector("#edit_status").value.trim());
        var imageFile = document.querySelector("#edit_image").files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }
        formData.append('data_type', 'edit_product');

        send_data_files(formData);
        
    }

    function delete_row(e){
        if(!confirm("Are you sure you want to delete this product?")){
            return;
        }
        var formData = new FormData()

        var edit_product_id_input = document.querySelector("#edit_product_id");
        formData.append('product_id', edit_product_id_input.value.trim());
         console.log(edit_product_id_input.value);
        formData.append('data_type', 'delete_product');
        
        send_data_files(formData)
    }

    function collect_data(e){

        var formData = new FormData()
        formData.append('product_name', document.querySelector("#name").value.trim());
        formData.append('price', document.querySelector("#price").value.trim());
        formData.append('stock', document.querySelector("#stock").value.trim());
        formData.append('description', document.querySelector("#description").value.trim());
        formData.append('category_id', document.querySelector("#category").value.trim());
        formData.append('status', document.querySelector("#status").value.trim());
        var imageFile = document.querySelector("#image").files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }
        formData.append('data_type', 'add_product');

        send_data_files(formData);

    }

    function send_data_files(formData){
    
    var ajax = new XMLHttpRequest();

    ajax.addEventListener('readystatechange', function(){
        console.log("AJAX state:", ajax.readyState);
        if(ajax.readyState == 4 && ajax.status == 200){
            handle_result(ajax.responseText)
        }
    });

    ajax.open("POST","../classes/ajax_product.class.php",true);
    ajax.send(formData);
}

    document.addEventListener('DOMContentLoaded', function () {
    
    var productFormData = new FormData();
    productFormData.append("data_type", "get_products");
    send_data_files(productFormData);

  
    var categoryFormData = new FormData();
    categoryFormData.append("data_type", "category");
    send_data_files(categoryFormData);

   
    var statusFormData = new FormData();
    statusFormData.append("data_type", "status");
    send_data_files(statusFormData);
});

 
    
function handle_result(result) {

    console.log(result); 
    if (result !== "") {
        try {
            var obj = JSON.parse(result);
            console.log("Parsed data:", obj);

            if (obj.success === false) {
                displayError(obj.error); 
                return;
            }
            if (obj.message) {
                alert(obj.message); 
                location.reload(); 
                return;
            }
            // Handle categories
            if (Array.isArray(obj)) {
                var categorySelect = document.querySelector("#category");
                var editCategorySelect = document.querySelector("#edit_category");

                if (obj[0].hasOwnProperty("id")) {
                    obj.forEach(function (category) {
                        categorySelect.innerHTML += `<option value="${category.id}">${category.name}</option>`;
                        editCategorySelect.innerHTML += `<option value="${category.id}">${category.name}</option>`;
                    });
                }

                var statusSelect = document.querySelector("#status");
                var editStatusSelect = document.querySelector("#edit_status");
                if (obj[0].hasOwnProperty("name") && !obj[0].hasOwnProperty("id")) {
                    obj.forEach(function (status) {
                        statusSelect.innerHTML += `<option value="${status.name}">${status.name}</option>`;
                        editStatusSelect.innerHTML += `<option value="${status.name}">${status.name}</option>`;
                    });
                }

                if(obj.data_type == "edit_product" || obj.data_type == "delete_product"){
                    show_edit_product(0,'', false);
                    var tableBody = document.querySelector("#table_body");
                    tableBody.innerHTML = obj.data;

                }


            } else {
                // Handle product data
                var tableBody = document.querySelector("#table_body");
                tableBody.innerHTML = obj.data;
                console.log(obj.message);
            }
        } catch (e) {
            console.error("Error parsing result:", e);
            displayError("Invalid server response. Check console for details.");
        }
    } else {
        displayError("No response from the server.");
    }
}
//search orders
$(document).on("keyup", "#searchInput", function(){
        const searchText=$(this).val();
        if(searchText.length>0){
            $.ajax({
                url:"/github/website/classes/ajax_product.class.php",
                type: "GET",
                dataType: "json",
                data: {searchQuery:searchText, action:"searchPro"},
                success:function(response){
                    //display the table
                    $("#table_body").html(response.data);
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }else{
            //if search is empty reload the table
            var productFormData = new FormData();
            productFormData.append("data_type", "get_products");
            send_data_files(productFormData);
        }
    })

    


    function displayError(message) {
        
        var errorDiv = document.getElementById("error-message");
        if (!errorDiv) {
            errorDiv = document.createElement("div");
            errorDiv.id = "error-message";
            errorDiv.style.color = "red"; 
            errorDiv.style.margin = "10px 0";
            document.querySelector(".recent-orders").insertBefore(errorDiv, document.querySelector(".products-header"));
        }
        errorDiv.innerHTML = message; 
        setTimeout(() => {
            errorDiv.innerHTML = ""; 
        }, 5000);
    }


 

</script> 


