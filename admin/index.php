<?php

require_once 'sidemenu.php';
require_once '../classes/dashboard.class.php';
require_once '../classes/login.class.php';

$insights = new Dashboard();


?>
        <main>
            <h1>Dashboard</h1>

         
            <div class="insights">

<!-- total sales -->  
                <div class="sales">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>Total Orders</h3>
                            <h1><?=$insights->getTotalSales()?></h1>
                        </div>
                    </div>
                    <small class="text-muted">Last 48 hours</small>
                </div>

<!-- new users -->
                <div class="expenses">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>New Users</h3>
                            <h1><?=$insights->getNewUsers()?></h1>
                        </div>
                    </div>
                    <small class="text-muted">Last 48 hours</small>
                </div>

<!-- total rev -->
                <div class="income">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>Total Revenue</h3>
                            <h1>$<?=$insights->getTotalRev()?></h1>
                        </div>
                    </div>
                    <small class="text-muted">Last 48 hours</small>
                </div>

            </div>
         

<!-- recent orders -->

            <div class="recent-orders">
                <h2>Recent Orders</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Product Number</th>
                            <th>Payment</th>
                            <th>Order Date</th>
                            <th>Shipping Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody id="table_body">
                       
                    </tbody>
                </table>
            </div>
        </main>

<!-- top right  -->

        <div class="top-right">
            <p>Welcome Back, <b><?php if(isset($_SESSION['user_firstName'])) {echo $_SESSION['user_firstName'];}?></b></p>
            <small class="text-muted">Admin</small> 
        </div>

    </div>

</body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">

 //function to get orders from database and create a table using those orders
 function getOrderRow(order){
        var orderRow="";
        if(order){
            console.log(order)
          orderRow = `
            <tr>
                 <td>${order.product_name}</td>
                 <td>${order.product_id}</td>
                 <td>${order.payment}</td>
                 <td>${order.order_date}</td>
                 <td>${order.order_status}</td>
                 <td><a href="order_details.php?order_id=${order.id}" data-id=${order.id} class="orderDetails" action="orderDetails">Details</a></td>
            </tr>` ;
        }
        return orderRow;
    }
    
    //send information through ajax, when information is sent back, create the recent orders table
    function getRecentOrders(){
            $.ajax({
                url:"/github/website/classes/ajax_orders.class.php",
                type: "GET",
                dataType: "json",
                data: {action: 'getRecentOrders'},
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
    
    //call the get recent orders function to create a table of recent orders
    $(document).ready(function(){
        getRecentOrders();
    });


</script> 