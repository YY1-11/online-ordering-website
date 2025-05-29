<?php
require __DIR__ . '/../vendor/autoload.php';
//php math library for matrix calculation
use MathPHP\LinearAlgebra\MatrixFactory;
require_once 'dbh.class.php';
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
        //sums the number of items sold of each category
        $query = "SELECT c.name AS category_name, SUM(ci.quantity) AS products_sold FROM cart_items ci JOIN products p ON ci.product_id = p.id JOIN categories c ON c.id = p.category_id GROUP BY c.id, c.name";
        $result = $this->read($query);
        return json_encode($result);
    }

    public function monthrev(){
        //calculate the sum of reveneue each day for the current month
        $query = "SELECT order_date, SUM(order_cost) AS month_revenue FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE()) GROUP BY order_date ORDER BY order_date ASC";
        $result = $this->read($query);
        return json_encode($result);
    }

    public function predictSales(){
        //calculates the total products sold each day from the last 30 days
        $query = "SELECT DATE(order_date) AS sales_date, SUM(quantity) AS total_sales FROM cart_items WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY sales_date ORDER BY sales_date ASC";
        $results = $this->read($query);
       
        $num_of_results = count($results);

        if(!$results || $num_of_results < 2 ){
            throw new Exception("not enough data to form prediction");
        }

        //linear regression formula: y=b0 + b1x
        //organise data into matrices

        $sales_date = [];
        $total_sales = [];
        $day = 1;

        try{
            //for all results sales date = [1,2,3,4...] and total sales = [12,23,21...] the array representing the total sales each day
            foreach($results as $result){
                $sales_date[] = $day;
                $total_sales[]=$result->total_sales;
                $day = $day + 1;

            }

            $matrix_day_arr =[];
            $matrix_sales_arr =[];

            for($x = 0; $x < $num_of_results; $x++){
                //create matrix array: [1, day number]
                $matrix_day_arr[] = [1, $sales_date[$x]];
                //create array for number of sales each day
                $matrix_sales_arr[] = [$total_sales[$x]];
            }

            //turn each array into matrix
            $matrix_day = MatrixFactory::create($matrix_day_arr);
            $matrix_sales = MatrixFactory::create($matrix_sales_arr);

            
            //calculate b0 and b1 using formula  β = (X^T X)^-1 X^T Y
            //calculate (X^T X)^-1
            $calc1 = (($matrix_day->transpose())->multiply($matrix_day))->inverse();
            //calculate X^T Y
            $calc2 = ($matrix_day->transpose())->multiply($matrix_sales);
            //b coefficient is:
            $b = $calc1->multiply($calc2);

            //get the first row first column of matrix for y intercept 
            $b0 = $b->get(0, 0);
            //get the 2nd row first column of matrix for slope
            $b1 = $b->get(1, 0);

            $y = [];

            //calculate predicted sales for 7 days
            for($day = $num_of_results + 1; $day<= $num_of_results+7; $day++){
                $y[] = $b0 + $b1*$day;
            }

            return json_encode($y);

        }catch(Exception $e){
            throw new Exception("error prediction". $e->getMessage());
        }

        

    }
    
    private function exponentialSmoothing($sales_history, $counter, $alpha, $answer, $days){
        //use exponential smoothing by using historical data to predict future demand where more recent sales have a higher weighted value in the equation
        //exponential smoothing formula: F_t+1 = alphaA_t + (1-alpha) F_t
        //alpha is the smoothing factor(weight)
        //A_t is the actual sales at time t
        //F_t is the forecasted sales at time t 

        //if theres no sales history then cant make prediction
        if (empty($sales_history)) {
            return 0;
        }

        //if the counter value is bigger or equal to the number of sales history and number of days then return the last calculated value(base case)
        if($counter>=count($sales_history)+$days){
            return $answer;
        }

        //if counter is less then the number of sales history then use actual sales history values if its not which means its exceeded the amount of sales data in the database then use the previous answer
        $current_answer = ($counter<count($sales_history)) ? $sales_history[$counter] : $answer;
        
        //initialise F_t if its the first iteration
        if($answer === null){
            $answer = $current_answer;
        }


        if($counter<count($sales_history)){
            //if use historical data then use the exponential smoothing formula
            $smoothedValue =  $alpha * $sales_history[$counter] + (1-$alpha) * $answer;
        }else{
            //if used all historical data then just use the answer of the previously calculated value to perform the formula
            $smoothedValue = $alpha * $answer + (1-$alpha) * $answer;
        }

        //add 1 to counter to go to next iteration
        $counter++;

        //recursive call, do this until the base case is met
        return $this->exponentialSmoothing($sales_history,$counter, $alpha, $smoothedValue, $days);
    
    }

    //method to predict demand vs stock levels using exponential smoothing function above
    public function predictStock(){
        //queries the database to get total sales of a product on each day for the last 4 months, and get the stock for all products sold. then group this data by sales date and order id
        $query = "SELECT DATE(c.order_date) AS sales_date, SUM(c.quantity) AS total_sales, c.product_id AS id, p.name AS product_name, p.stock AS stock FROM cart_items c JOIN products p ON c.product_id = p.id WHERE c.order_date >= DATE_SUB(CURDATE(), INTERVAL 4 MONTH) GROUP BY c.product_id, sales_date ORDER BY sales_date, c.product_id ASC";
        $results = $this->read($query);
        

        $sales_data = [];
        $stock = [];
        $pro_name = [];
        $restock_pros = [];

        
        foreach($results as $result){
            $product_id = $result->id;

            //if product id isnt set then do this
            if(!isset($sales_data[$product_id])){
                //create empty array based on product id
                $sales_data[$product_id] = [];
                //create array based on product id and stock
                $stock[$product_id] = $result->stock;
                //create array based on product id and product name
                $pro_name[$product_id]= $result->product_name;
                
            };

            //add total sales for this date into the empty product id array above making a 2d array e.g. [[1=>,4,7,3][2=>6,7,9]]
            $sales_data[$product_id][] = $result->total_sales;        
 
        }
        
        //loop through the sales_data array for every product id 
        foreach($sales_data as $product_id=>$sales){
            //if sales data is less than 2 then theres not enough data to make a prediction so skip that product id 
            if(count($sales)<2){
                continue;
            }else{
                //do the exponential smoothing calculation for each product, alpha = 0.2, days=30, so predict 30 days ahead with wieghting of 0.2
                $predicted_demand = $this->exponentialSmoothing($sales_data[$product_id],0, 0.2, null, 30);
            }
            
            //if the predicted demand of the product is more than the current stock of the product then this product is predicted to need restocking so add it to the restock_pros array along with some product info
            if($predicted_demand>$stock[$product_id]){
                
                $restock_pros[]=[
                    'name'=>$pro_name[$product_id],
                    'stock'=>$stock[$product_id],
                    'predicted_demand'=>round($predicted_demand)
                ];
                
                
            }
        }

        //return the restock_pros array to output on graph
        return json_encode($restock_pros);

    }
}