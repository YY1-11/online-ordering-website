<?php

require_once 'dbh.class.php';

//class for returning values on the dashboard
class Dashboard extends Dbh{

    public function getTotalSales(){
        //count how many orders has been placed in the last 2days
        $query = "SELECT COUNT(id) AS total_sales FROM orders WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
        $result = $this->read($query);
        return $result[0]->total_sales ?? 0;
    }

    public function getNewUsers(){
        //count how many new users have signed up in the last 2 days
        $query = "SELECT COUNT(id) AS new_users FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
        $result = $this->read($query);
        return $result[0]->new_users ?? 0;
    }

    public function getTotalRev(){
        //calculate sum of the price of orders in the last 2 days
        $query = "SELECT SUM(order_cost) AS total_revenue FROM orders WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
        $result = $this->read($query);
        return $result[0]->total_revenue ?? 0;
    }

}


