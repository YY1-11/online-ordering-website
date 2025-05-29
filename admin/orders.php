<?php
require_once 'sidemenu.php';


?>

<main>
<div class="recent-orders">

<div class="products-header">
    <h2>Orders</h2>
    <?php if(isset($_GET['message'])):
    $message = $_GET['message']; ?>
    <p class="error" style="color:green;">Order deleted successfully</p>
    <?php endif; ?>
</div>  
<form action="">
    <div class="search">
        <i class="search-icon fa-solid fa-magnifying-glass"></i>
        <input class="search-input" type="search" name="" id="searchInput" placeholder="Search">
    </div>
</form>
    <table>
        <thead>
            <tr>
                <th>Order Id</th>
                <th>Order cost</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Details</th>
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

 //function to get orders from database 
 function getOrderRow(order){
        var orderRow="";
        if(order){
          orderRow = `
            <tr>
                 <td>${order.id}</td>
                 <td>${order.order_cost}</td>
                 <td>${order.order_status}</td>
                 <td>${order.payment}</td>
                 <td>${order.order_date}</td>
                 <td><a href="order_details.php?order_id=${order.id}" data-id=${order.id} class="orderDetails" action="orderDetails">Details</a></td>
            </tr>` ;
        }
        return orderRow;
    }

    //send information through ajax, when information is sent back, create the orders table
    function getOrders(){
            $.ajax({
                url:"/github/website/classes/ajax_orders.class.php",
                type: "GET",
                dataType: "json",
                data: {action: 'getAllOrders'},
                beforeSend: function(){
                    console.log("Wait...fetching orders");
                },
                success: function(rows){
                    console.log(rows);
                    if(rows.orders){
                        var orderslist="";
                        $.each(rows.orders, function(index, order){
                            orderslist += getOrderRow(order);
                        });
                        $("#table_body").html(orderslist);
                    }
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("Raw Response:", request.responseText);
                }
                   
    
            })
    }  

    //search orders
    $(document).on("keyup", "#searchInput", function(){
        const searchText=$(this).val();
        if(searchText.length>0){
            $.ajax({
                url:"/github/website/classes/ajax_orders.class.php",
                type: "GET",
                dataType: "json",
                data: {searchQuery:searchText, action:"searchOrder"},
                success:function(orders){
                    var orderList="";
                    $.each(orders, function(index, orders){
                        //get the value of the proList use a foreach loop to display rows 
                        orderList+=getOrderRow(orders);
                    });
                    //display the table
                    $("#table_body").html(orderList);
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }else{
            //if search is empty reload the table
            getOrders();
        }
    })
    
    $(document).ready(function(){
     //fade out error message except the invalid password error
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 1000);
  });

        
    getOrders();
    


</script> 


