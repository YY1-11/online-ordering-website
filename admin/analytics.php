<?php
require_once 'sidemenu.php';
require_once '../classes/analytics.class.php';

$analytics = new Analytics();
$weeklySales = $analytics->weeklySales();
$topSellPro = $analytics->topSellPro();
$category = $analytics->category();
$monthRev = $analytics->monthrev();
$preSales = $analytics->predictSales();
$preStock = $analytics->predictStock();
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
                <h2>Predicted sales next 7 days</h2>
                <div>
                    <canvas id="preSales"></canvas>
                </div>
        </div>
    </div>
    <div class="third-row">
       
        <div class="chart-box">
                <h2>Predicted products that may need restocking for the next 30 days</h2>
                <div>
                    <canvas id="preStocks"></canvas>
                </div>
        </div>
    </div>
</div>
</main>
</div>
</body>
</html>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>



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

//process data for predicting sales
const preSales = <?=$preSales?>;
const currentDate = new Date();
let preLabels = [];
for(let i=1; i<=7; i++){
    let nextDate = new Date();
    //next date is current date +1
    nextDate.setDate(currentDate.getDate()+i);
    //push dates into array for chart labels
    preLabels.push(nextDate.toISOString().split('T')[0]);

};
//if predicted sales is 7 then create chart
if(preSales.length === 7){
    const preValues = preSales.map(item => parseFloat(item));
    createChart('preSales', preLabels, 'Predicted Sales', preValues,'line');
};

//process data for predicting stocks
const preStock = <?=$preStock?>;
const stockLabels = preStock.map(item=> item.name);
const stockValuesCurrent = preStock.map(item=>parseInt(item.stock));
const predicted = preStock.map(item=>parseFloat(item.predicted_demand));



//reusable function to create the charts
function createChart(canvasId, labels, key, values,  type, double=false){
  //setup block
  let data = {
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

  //this one for the double bar chart
  if(double===true){
    data = {
        labels: labels,
        datasets: [{
            label: 'Current Stock',
            data: values,
            backgroundColor: 
                'rgba(54, 162, 235, 0.6)',
                
            borderColor: 
                'rgba(54, 162, 235, 1)',
                
            borderWidth: 1
        },
        {
            label: key,
            data: predicted,
            backgroundColor:
                'rgba(75, 192, 192, 0.6)',
                
            borderColor: 
                'rgba(75, 192, 192, 1)',
               
            borderWidth: 1
        }
        ]
    };
  }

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
createChart('myChart', saleslabels, 'Number of Purchases', sales, 'bar');
createChart('topSellPro', topLabels, 'amount sold', topValues, 'pie');
createChart('category', catLabels, 'products sold', catValues, 'doughnut');
createChart('monthRev', revLabels, 'revenue', revValues, 'line');
createChart('preStocks', stockLabels, 'Predicted demand', stockValuesCurrent, 'bar', true);

</script>
 
