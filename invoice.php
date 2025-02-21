<?php

require_once 'classes/order.class.php';

//redirect so this file can't be accessed directly
if(!isset($_SESSION['order_id']) && !isset($_SESSION['user_id'])) {
    header("Location: checkout.php");
    exit();
}

$cartContr =  new cartContr;
$invoice = new Order($cartContr);

$invoiceOrder = $invoice->invoiceOrder()[0];
$invoiceCart = $invoice->invoiceCart();

//change the image path to base 64 so it can be ouputted in the pdf
$path =  __DIR__ . '/admin/img/logo.png';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <style>

        /* @page{
            size: A4;
            margin: 0;
        } */
        /* @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .invoice-wrapper {
                width: 210mm;
                height: 297mm;
                margin: 0;
                padding: 20mm;
            }
            
            table {
                page-break-inside: auto;
                border-collapse: collapse !important;
            }
        } */


        ul{
            list-style-type: none;
        }
        ul li{
            margin: 2px 0;
        }

        .text-end{
            text-align: right;
        }

        .text-center{
            text-align: center;
        }

        .text-start{
            text-align: left;
        }
        .text-bold{
            font-weight: 700;
        }
        .hr{
            height: 1px;
            background-color: rgba(0, 0, 0, 0.1);

        }

        .border-bottom{
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        body{
            font-size: 14px;
        }
        .invoice-wrapper{
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 20px;
            position: relative;
            background-color: white;
        }
        .invoice{
            max-width: 850px;
            margin-right: auto;
            margin-left: auto;
            padding: 60px;
            border-radius: 5px;
            min-height: 920px;
            background-color: white;
        }
        .invoice-head-top-left img{
            width: 250px;

        }

        .invoice-head-top-right h3{
            font-weight: 500;
            font-size: 27px;
        }


        .invoice-head-middle, .invoice-head-bottom{
            padding:16px 0;
            width: 100%;

        }

        .invoice-body{
            overflow: hidden;
        }

        .invoice-body table{
            margin-top: 20px;
            border-collapse: collapse;
            border-radius: 4px;
            width: 100%;
        }

        .invoice-body table td, .invoice-body table th{
            padding: 12px;
        }

        .invoice-body table tr{
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .invoice-body table thead{
            background-color: rgb(152, 206, 239);
        }
        .invoice-body table thead td{
            color:rgb(29, 58, 76);
        }
        /* .invoice-body table thead td:last-child {
            text-align: right;
        } */
        .invoice-body-info-item{
            display: grid;
            grid-template-columns: 80% 20%;
        }

        .invoice-body-info-item .info-item-td{
            padding: 12px;
            background-color: rgba(0, 0, 0, 0.02);
        }

        .invoice .invoice-foot{
            margin-top: 10px;
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            padding: 0 20px;
            margin-bottom: 20px;
            margin-right: 100px;

        }

        .invoice-foot p{
            font-size: 12px;
        }
        .invoice-head-middle {
            width: 100%;
            display: table;
            padding: 16px 0;
        }

        .invoice-head-middle-left {
            display: table-cell;
            width: 50%;
            vertical-align: middle;
        }

        .invoice-head-bottom {
            width: 60%;
            display: table;
            padding: 16px 0;
        }

        .invoice-head-bottom-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .invoice-head-middle p,
        .invoice-head-bottom ul {
            margin: 0;
            padding: 0;
        }

     

    </style>
   
</head>
<body>
    <div class="invoice-wrapper">
        <div class="invoice">
            <div class="invoice-container">
                <div class="invoice-head">
                    <div class="invoice-head-top">
                        <div class="invoice-head-top-left text-start">
                            <img src="<?php echo $base64?>" alt="">
                        </div>
                        <div class="invoice-head-top-right text-end">
                            <h3>Invoice</h3>
                        </div>
                    </div>
                    <div class="hr"></div>
                    <div class="invoice-head-middle">
                        <div class="invoice-head-middle-left text-start">
                            <p><span class="text-bold">Date:</span><?=$invoiceOrder->order_date?></p> 
                        </div>
                        <div class="invoice-head-middle-left text-end">
                            <p><span class="text-bold">Invoice No:</span><?=$invoiceOrder->id?></p> 
                        </div>
                    </div>
                    <div class="hr"></div>
                        <div class="invoice-head-bottom">
                            <div class="invoice-head-bottom-left">
                                <ul>
                                    <li class="text-bold">Ship To:</li>
                                    <li><?=$invoiceOrder->firstName." " .$invoiceOrder->lastName?></li>
                                    <li><?=$invoiceOrder->user_phone?></li>
                                    <li><?=$invoiceOrder->user_address1?></li>
                                    <li><?=$invoiceOrder->user_address2?></li>
                                    <li><?=$invoiceOrder->user_city?></li>
                                    <li><?=$invoiceOrder->user_country?></li>
                                </ul>
                            </div>
                            <div class="invoice-head-bottom-left">
                                <ul>
                                    <li class="text-bold">Bill To:</li>
                                    <li><?=$invoiceOrder->firstName." " .$invoiceOrder->lastName?></li>
                                    <li><?=$invoiceOrder->user_phone?></li>
                                    <li><?=$invoiceOrder->user_address1?></li>
                                    <li><?=$invoiceOrder->user_address2?></li>
                                    <li><?=$invoiceOrder->user_city?></li>
                                    <li><?=$invoiceOrder->user_country?></li>
                                </ul>
                            </div>
                        </div>
                </div>
                    <div class="overflow-view">
                        <div class="invoice-body">
                            <table>
                                 <thead>
                                    <tr>
                                        <td class="text-bold">Product</td>
                                        <td class="text-bold">QTY</td>
                                        <td class="text-bold">Rate</td>
                                        <td class="text-bold text-end">Amount</td>
                                    </tr>
                                </thead>
                                    <tbody id="table_body">
                                        <?php foreach($invoiceCart as $item): ?>
                                        <tr>
                                            <td><?=$item->product_name?></td>
                                            <td><?=$item->quantity?></td>
                                            <td>$<?=$item->product_price?></td>
                                            <td class="text-end">$<?php echo $item->quantity * $item->product_price?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div class="invoice-body-bottom">
                                    <div class="invoice-body-info-item">
                                        <div class="info-item-td text-bold text-end">
                                           Total:
                                        </div>
                                        <div class="info-item-td text-end">$<?=$invoiceOrder->order_cost?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="invoice-foot text-center">
                            <p><span class="text-center">Office | Room 2902, New Trend Center, 704 Prince Edward Road East, San Po Kong, Kowloon, Hong Kong</span></p>
                            <p><span class="text-center">TEL: (852)-22422308 | Email: info@tinco.com.hk</span></p>
                        </div> 
                        
                    </div>
                </div>
            </div>
        </div>
  
</body>
</html>
