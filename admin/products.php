<?php
require_once 'sidemenu.php';
?>

    <main>
        <div class="recent-orders">

        <div class="products-header">
            <h2>Products</h2>
            
                <div class="add-product" id="">
                    <button id="open-add-product" style="cursor:pointer; background:none;">Add Product</button>
                        <div class="pop-up" id="addProductForm">
                            <div class="input-group">
                            <form id="addProduct" method="POST" enctype="multipart/form-data">
                                <div class="input-field2 ">
                                    <label>Product Name</label>
                                    <input type="text" name="name" id="name">
                                </div>
                                <p id="name_error" class="error"></p>

                                <div class="input-field2" style="position: relative">
                                    <label>Price</label>
                                    <input type="number" step="0.01" min="0.01" name="price" id="price">
                                    <p id="price_error" class="error"></p>

                                    <div class="input-field1" style="position: absolute; right: 70px; top: 2px;width: 200px; ">
                                        <label>Image</label>
                                        <input style="background: white;" type= "file" id="image" name="image" placeholder="Image" value="">
                                        <input type="hidden" id="oldImage" name="oldImage">
                                        <img id="productImage" src="" style="width: 230px; height: 190px; margin-top: 1rem;">
                                        
                                    </div>
                                    <p id="image_error" class="error"></p>

                                </div>

                                <div class="input-field2 ">
                                <label>Stock</label>

                                    <input type="number" min="0"  name="stock" id = "stock">
                                </div>
                                <p id="stock_error" class="error"></p>

                                <div class="input-field2 ">
                                    <label>Category</label>
                                    <select name="category" id="category"></select>      
                                </div>
                                <p id="category_error" class="error"></p>

                                <div class="input-field2 ">
                                    <label>Status</label>
                                    <select name="status" id="status"></select>
                                        
                                </div>
                                <p id="status_error" class="error"></p>

                                <div class="input-field2 ">
                                    <label>Description</label>
                                    <textarea type="text"  name="description" id = "description"></textarea>
                                        
                                </div>
                                <p id="description_error" class="error"></p>

                                <div class="btn-field" style="justify-content: space-between;">
                                    <button type="button" class="btns" id="close-add-product" name="close-add-product">Close</button>                
                                    <button type="submit" class="btns" id="add-product" name="add-product">Save</button>   
                                    <input type="hidden" name="action" value="addProduct">
                                    <input type="hidden" name="proId" id="proId">
                                </div>
                            </form>
                            </div>
                        </div>
                </div>
        </div>  
        <div class="displayMessage" style="font-size: 14px; margin-bottom: 6px;"></div>
        <form action="">
            <div class="search">
                <i class="search-icon fa-solid fa-magnifying-glass"></i>
                <input class="search-input" type="search" name="" id="searchInput" placeholder="Search">
            </div>
        </form>


            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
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

const openAddBtn = document.getElementById("open-add-product");
const closeAddBtn = document.getElementById("close-add-product");
const addProductForm = document.getElementById("addProductForm")

//open the add product form 
openAddBtn.addEventListener("click", () =>{
    addProductForm.classList.add("open");
})

//close the add product form
closeAddBtn.addEventListener("click", () =>{
    addProductForm.classList.remove("open");
})

//clear form after clicking close 
$(document).on("click","#close-add-product", function(){
    $("#addProduct")[0].reset();
    $("#proId").val("");
    $("#productImage").attr("src", "");
})
    
//function to get products from database 
 function getproRow(pro){
        var proRow="";
        if(pro){
        //make the table 
          proRow = `
            <tr>
                 <td>${pro.id}</td>
                 <td>${pro.name}</td>
                 <td>${pro.price}</td>
                 <td>${pro.stock}</td>
                 <td>${pro.category_name}</td>
                 <td>${pro.status}</td>
                 <td style="display:flex; justify-content:center; padding:12px; gap:9px;" >
                 <i class="fa-solid fa-pen-to-square editProduct" data-id="${pro.id}" style="cursor: pointer;"></i>
                 <i class="fa-solid fa-trash deleteProduct" data-id="${pro.id}" style="cursor: pointer;">
                 </i></td>
            </tr>` ;
        }
        return proRow;
    }

//function to get the products and display it as a table
function getpros(){
        $.ajax({
            url:"/github/website/classes/ajax_product.class.php",
            type: "GET",
            dataType: "json",
            data: {action: 'getAllpros'},
            beforeSend: function(){
                console.log("Wait...fetching pros");
            },
            success: function(rows){
                console.log(rows);
                if(rows.pros){
                    var proslist="";
                    //loop through each product 
                    $.each(rows.pros, function(index, pro){
                        proslist += getproRow(pro);
                    });
                    //insert the rows into the html with id table_body
                    $("#table_body").html(proslist);
                }
            },
            error: function(request, error){
                console.log(arguments);
                console.log("Raw Response:", request.responseText);
            }
                

        })
    }  

//call function to load products when page is clicked
getpros();

$(document).ready(function(){
         //category dropdown
         $.ajax({
            url: "/github/website/classes/ajax_product.class.php",
            type: "GET",
            dataType: "json",
            data: { action: 'get_category' },
            success: function(response) {
                var categorySelect = $("select[name='category']");
                categorySelect.empty();
                categorySelect.append("<option value=''>Select Category</option>");
                $.each(response, function(index, cat) {
                    //display the option as 1: category1, 2: category2 etc
                    categorySelect.append("<option value='" + cat.id + "'>" + cat.id + ": " + cat.name + "</option>");
                });
            },
            error: function(request, error) {
                console.log("error categories:", request.responseText);
            }
        });

        //status dropdown
        $.ajax({
            url: "/github/website/classes/ajax_product.class.php",
            type: "GET",
            dataType: "json",
            data: { action: 'get_status' },
            success: function(response){
                var statusSelect = $("select[name='status']");
                statusSelect.empty();
                statusSelect.append("<option value=''>Select Status</option>");
                $.each(response, function(index, item){
                    statusSelect.append("<option value='" + item.name + "'>" + item.name + "</option>");
                });
            },
            error: function(request, error){
                console.log("Error fetching status dropdown:", request.responseText);
            }
        });

        //adding and updating products through ajax
        $(document).on("submit", "#addProduct", function(e){
        e.preventDefault();

            $.ajax({
                url:"/github/website/classes/ajax_product.class.php",
                type: "POST",
                dataType: "json",
                data:  new FormData(this), 
                processData: false,
                contentType: false,
                beforeSend: function(){
                    console.log("wait...adding products")
                },
                //log response
                success: function(response){
                    console.log(response);
                    if(response.success === false && response.errors){
                        //loop through each error and show all based on the id in the html of the form
                        $.each(response.errors, function(field, errorMessage){
                            //#price_error for example
                            $("#" + field + "_error").html(errorMessage).css("color", "red").fadeIn().delay(3000).fadeOut();
                        });
                    }else{
                        //after admin adds product, close the form and remove its contents
                        $("#addProductForm").removeClass("open");
                        $("#addProduct")[0].reset();
                        //recreate the table 
                        getpros();
                        //output success or failure message
                        if(response.added ==1){
                            $(".displayMessage").html("Product added successfully").css("color", "green").fadeIn().delay(3000).fadeOut();
                        }else if(response.added ==0){
                            $(".displayMessage").html("Error adding product").css("color", "red").fadeIn().delay(3000).fadeOut();
                        }else if(response.updated == 1){
                            $(".displayMessage").html("Product updated successfully").css("color", "green").fadeIn().delay(3000).fadeOut();
                        }else if(response.updated == 0){
                            $(".displayMessage").html("Error updating product").css("color", "red").fadeIn().delay(3000).fadeOut();

                        }
                    }
                    
                },
                //log error
                error: function(xhr, error, status){
                    console.log("Error details:", {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });

                }
            })
        })
    })
    
//function to delete product  
$(document).on("click", "i.deleteProduct", function(e){
    e.preventDefault();
    //get the id of the product
    var uid = $(this).data("id");
    if(confirm("Are you sure you want to delete this product?")){
        $.ajax({
            url:"/github/website/classes/ajax_product.class.php",
            type: "GET",
            dataType: "json",
            data: {id:uid, action:"deleteProduct"},
            beforeSend: function(){
                console.log("Waiting");
            },
            success:function(res){
                if(res.delete==1){
                    //if deleted then display a message
                    $(".displayMessage").html("Product deleted successfully").css("color", "green").fadeIn().delay(3000).fadeOut();
                    getpros();
                    console.log("deleted");
                }
            },
            error: function(xhr, error, status){
                console.log("Error details:", {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });

            }
        })
    }
})

//edit product
$(document).on("click", "i.editProduct", function(){
    var uid = $(this).data("id");
    //use the same form to edit product
    $("#addProductForm").addClass("open");

    $.ajax({
            url:"/github/website/classes/ajax_product.class.php",
            type: "GET",
            dataType: "json",
            data: {id:uid, action:"editProduct"},
            beforeSend: function(){
                console.log("Waiting");
            },
            success:function(rows){
                console.log(rows);
                if(rows){
                    //display the product information inside the form when admin clicks edit product and get the product id
                    $("input[name='proId']").val(rows.id);
                    $("#name").val(rows.name);
                    $("#price").val(rows.price);
                    $("#stock").val(rows.stock);
                    $("select[name='category']").val(rows.category_id);
                    $("select[name='status']").val(rows.status);
                    $("#description").val(rows.description);
                    if(rows.image) {
                        $("#oldImage").val(rows.image);
                        $("#productImage").attr("src", rows.image);
                    }
                }

            },
            error: function(xhr, error, status){
                console.log("Error details:", {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });

            }
        })
})


 //search products
 $(document).on("keyup", "#searchInput", function(){
        const searchText=$(this).val();
        //if 1 or more letters in the search bar then search
        if(searchText.length>0){
            $.ajax({
                url:"/github/website/classes/ajax_product.class.php",
                type: "GET",
                dataType: "json",
                data: {searchQuery:searchText, action:"searchproduct"},
                success:function(products){
                    var productList="";
                    $.each(products, function(index, product){
                        //get the value of the prductList use a foreach loop to display rows 
                        productList+=getproRow(product);
                    });
                    //display the table
                    $("#table_body").html(productList);
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }else{
            //if search is empty reload the table
            getpros();
        }
    })
    

</script> 


