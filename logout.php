<?php
require_once 'layouts/header.php';

if(!isset($_SESSION['user_id'])){
    header("location: signup.php");
}

?>


    <div class="title">
        <h1>Your Account</h1>
        <div class="displayMessage" style="color:green; font-size: 17px; margin-left: 20px;"></div>
    </div>
    
    <div class="info">
        <div class="account-table">
            <div class="account-info">
                <div class="account-box">
                
                    <h4>First Name:</h4>
                    <input type="text" id="firstName" value="<?php echo $_SESSION['user_firstName']?>">
                    <button class="edit-btn" data-field="firstName">Edit</button>
                    <div class="messageFName" id="error-message" style="color:red;"></div>

                </div>
                <hr>
                <div class="account-box">
                    <h4>Last Name:</h4>
                    <input type="text" id="lastName" value="<?php echo $_SESSION['user_lastName']; ?>">
                    <button class="edit-btn" data-field="lastName">Edit</button>
                    <div class="messageLName" id="error-message" style="color:red;"></div>

                </div>
                <hr>
                <div class="account-box">
                    <h4>Email:</h4>
                    <input type="text" id="email" value="<?=$_SESSION['user_email']?>">
                    <button class="edit-btn" data-field="email">Edit</button>
                    <div class="messageEmail" id="error-message" style="color:red;left:63px;"></div>

                </div>
                <hr>
                <div class="account-box" style="border-bottom: none;">
                    <h4>Password: *********</h4>
                    <button class="edit-btn" id="edit-pass">Edit</button>
                </div>
            </div>

            <form action="includes/logout.inc.php" method="post" class="logout-form" name="logoutForm">
                <div class="btn-field">
                    <button id="logoutBtn" class="btns">Log out</button>
                </div>
            </form>
        </div>

        <div class="orders-table">
            <h4>Orders (last 6 months)</h4>
            <hr>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Cancel</th>
                    </tr>
                </thead>
                <tbody id="table_body">
                   
                </tbody>
            </table>
        </div>
        
    </div>
    
</body>

</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
 //function to get order from database 
 function getUserOrderRow(order){
    let cancelbtn="";
    //only show the cancel button if order is still processing
    if((order.order_status) == "processing"){
       cancelbtn =  ` <a href='#' data-id=${order.item_id} class="deleteOrder" action="deleteOrder">Cancel</a>`;
    }
    //create table
        var orderRow="";
        if(order){
            orderRow = `
            <tr>
                 <td>${order.product_name}</td>
                 <td>${order.quantity}</td>
                 <td>${order.product_price}</td>
                 <td>${order.order_status}</td>
                 <td>${order.order_date}</td>
                 <td>${cancelbtn}</td>
            </tr>` ;
        }
        return orderRow;
    }

     //get user order to show on the table
     function getUserOrder(){
            $.ajax({
                url:"/github/website/classes/userAccount.class.php",
                type: "GET",
                dataType: "json",
                data: {action: 'getUserOrders'},
                beforeSend: function(){
                    console.log("Wait...fetching orders");
                },
                success: function(orders){
                    console.log(orders);
                    if(orders && orders.length > 0){
                        var orderlist="";
                        $.each(orders, function(index, order){
                            orderlist += getUserOrderRow(order);
                        });
                        $("#table_body").html(orderlist);
                    
                    }else{
                        //if there're no orders then show this
                        $("#table_body").html("<tr><td colspan='7'>No orders found.</td></tr>");
                    }
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("Raw Response:", request.responseText);
                }
                   
    
            })
        }

         //onclick event for delete
    $(document).on("click", "a.deleteOrder", function(e){
        e.preventDefault();
        var item_id = $(this).data("id");
        if(confirm("Are you sure you want to cancel this order?")){
            $.ajax({
                url:"/github/website/classes/userAccount.class.php",
                type: "GET",
                dataType: "json",
                data: {item_id: item_id, action:"deleteOrder"},
                beforeSend: function(){
                    console.log("Waiting");
                },
                success:function(res){
                    if(res.delete==1){
                        $(".displayMessage").html("Order cancelled.").fadeIn().delay(3000).fadeOut();
                        getUserOrder();
                        console.log("done");
                    }
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }
    })

    //edit button
    $(document).on("click", ".edit-btn", function(){
       let field = $(this).data("field");
       let input = $("#" + field);
       let value = input.val();
        
       //create parameter name based on field like firstName, lastName, email
       let data = {};
        data[field] = value; 
        data.action = "update" + field.charAt(0).toUpperCase() + field.slice(1);

            $.ajax({
                url:"/github/website/classes/userAccount.class.php",
                type: "GET",
                dataType: "json",
                data: data, //pass the data in 
                beforeSend: function(){
                    console.log("Waiting update");
                },
                success:function(res){
                    if(res.messageEmail==1){
                       $(".messageEmail").html("Invalid email").fadeIn().delay(3000).fadeOut();
                    }
                    if(res.messageFName==1){
                        $(".messageFName").html("Invalid first name").fadeIn().delay(3000).fadeOut();
                    }
                    if(res.messageLName==1){
                        $(".messageLName").html("Invalid last name").fadeIn().delay(3000).fadeOut();
                    }
                    if(res.update==1){
                        $(".displayMessage").html("Update success").css({"color": "green",}).fadeIn().delay(3000).fadeOut();
                    }else{
                        $(".displayMessage").html("Update failed").css({"color": "red",}).fadeIn().delay(3000).fadeOut();
                    }
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        
    })

    document.getElementById("edit-pass").onclick = function () {
        location.href = "changePass.php";
    };

    getUserOrder();


</script>