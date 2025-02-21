<?php
require_once 'sidemenu.php';
require_once '../classes/analytics.class.php';

$analytics = new Analytics();
$weeklySales = $analytics->weeklySales();
$topSellPro = $analytics->topSellPro();
$category = $analytics->category();
$monthRev = $analytics->monthrev();

?>


<div class="charts-container">
   
    <div class="top-row">

        <div class="chart-box" style="width:300px; ">
            <h2>Top Selling Products</h2>
            <div style="width: 300px; height:250px;">
                <canvas id="topSellPro"></canvas>
            </div>
        </div>
        <div class="chart-box" style="width: 300px; height: 330px;">
            <h2>Category</h2>
            <div style="width: 300px; height:250px;">
                <canvas id="category"></canvas>
            </div>   
        </div>
        <div class="chart-box" style= "width:470px">
            <h2>Weekly Sales</h2>
            <div style="width: 400px; height:250px;">
                <canvas id="myChart"></canvas>
            </div>
        </div>
        
    </div>  

    <div class="bottom-row">
        <div class="chart-box">
            <h2>Revenue this Month</h2>
            <div>
                <canvas id="monthRev"></canvas>
            </div>
        </div>

        <div class="chart-box">
            <h2>Predicted Annual Growth</h2>
            <div class="input">
                <label>Initial Revenue:</label>
                <input type="number" id="initial" name="initial">
            </div>
            <div class="input">
                <label>Monthly Growth Rate(%):</label>
                <input type="number" id="rate" name="rate">
            </div>
            <br>
            <button id="calculate">Calculate</button>
            <div>
                <canvas id="predGrowth"></canvas>
            </div>
        </div>
    </div>
</main>
</div>
</body>
</html>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
//predict yearly revenue growth
let chart;
const calc = document.getElementById("calculate");
calc.addEventListener("click", function(){
    //formula A = p(1+r)^n 
    //p is the starting revenue
    const p = Number(document.getElementById("initial").value);
    // r is the growth rate
    const r = Number(document.getElementById("rate").value)/100;
    //n is the number of months
    const n = 12;

    const preGrowth =calcGrowth(p,r,n);
    const growthLabels = preGrowth.map(item => 'Month ' + item.month);
    const growthValues = preGrowth.map(item => item.rev);   

    if(chart){
        chart.destroy();
    }
    chart = createChart('predGrowth', growthLabels, 'revenue', growthValues, 'line');

})

//function to calculate annual growth rates using recursion
function calcGrowth(p, r, n){
    function helper(currRev, currMonth, results){
        results.push({month: currMonth, rev: currRev});
        //base case, stop when month=12
        if(currMonth === n){
            return results;
        }

        return helper(currRev * (1+r), currMonth+1, results)
    }
    return helper(p, 1, []);
}



//process data for weekly sales
const weeklySales = <?=$weeklySales;?>;
const sales = [0, 0, 0, 0, 0, 0, 0];
weeklySales.forEach(item => {
    sales[item.weekday] = parseInt(item.sales);
});
const saleslabels = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

//process data for top selling products
const topSellData = <?=$topSellPro;?>;
const topLabels = topSellData.map(item => item.product_name);
const topValues = topSellData.map(item => parseInt(item.total_quantity));

//process data for category doughnut chart
const category = <?=$category;?>;
const catLabels = category.map(item => item.category_name);
const catValues = category.map(item => parseInt(item.products_sold));

//process data for monthly rev chart
const monthRev = <?=$monthRev?>;
const revLabels = monthRev.map(item => item.order_date);
const revValues = monthRev.map(item => parseFloat(item.month_revenue));

//reusable function to create the charts
function createChart(canvasId, labels, key, values, type){
  //setup block
  const data = {
    labels: labels,
        datasets: [{
            label: key,
            data: values,
            backgroundColor: [
                'rgba(54, 162, 235, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(255, 99, 132, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(153, 102, 255, 0.6)'
                
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
               
                'rgba(75, 192, 192, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(153, 102, 255, 1)'
                
            ],
            borderWidth: 1
        }]
  };

  //config block
  const config = {
    type: type,
    data,
        options: {
        scales: type === 'pie' || type === 'doughnut' ? {}:{
            y: {
            beginAtZero: true
            }
        }
        }
    };

    //render block
    return new Chart(
        document.getElementById(canvasId),
        config
    );

}

//pass values in to create the chart
createChart('myChart', saleslabels, 'Weekly Sales', sales, 'bar');
createChart('topSellPro', topLabels, 'amount sold', topValues, 'pie');
createChart('category', catLabels, 'products sold', catValues, 'doughnut');
createChart('monthRev', revLabels, 'revenue', revValues, 'line');

</script>
 
