<?php

class Analytics extends Dbh {

    public function weeklySales(){
        //selects amount of orders from the current week and groups them by the day of the week they were placed to show how many orders were placed each day 
        $query = "SELECT WEEKDAY(order_date) AS weekday, COUNT(id) AS sales 
        FROM orders WHERE YEARWEEK(order_date, 1) = YEARWEEK(CURDATE(), 1)
        GROUP BY WEEKDAY(order_date)
        ORDER BY weekday ASC";

        $result = $this->read($query);
        return json_encode($result);
    }

    public function topSellPro(){
        //calculate the sum of the total quantity of each product ordered and output the top 5 most ordered products 
        $query = "SELECT product_id, product_name, SUM(quantity) AS total_quantity FROM cart_items GROUP BY product_id, product_name ORDER BY total_quantity DESC LIMIT 5";
        $result = $this->read($query);
        return json_encode($result);
    
    }

    public function category(){
        //count the number of items sold of each category
        $query = "SELECT c.name AS category_name, SUM(ci.quantity) AS products_sold FROM cart_items ci JOIN products p ON ci.product_id = p.id JOIN categories c ON c.id = p.category_id GROUP BY c.id, c.name";
        $result = $this->read($query);
        return json_encode($result);
    }

    public function monthrev(){
        $query = "SELECT order_date, SUM(order_cost) AS month_revenue FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE()) GROUP BY order_date ORDER BY order_date ASC";
        $result = $this->read($query);
        return json_encode($result);
    }
}
