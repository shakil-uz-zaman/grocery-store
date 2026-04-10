<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(!isset($_GET['order_id'])){
   header('location:orders.php');
   exit;
}

$order_id = $_GET['order_id'];
$order_id = filter_var($order_id, FILTER_SANITIZE_STRING);

// Fetch order details
$select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ? AND user_id = ?");
$select_order->execute([$order_id, $user_id]);

if($select_order->rowCount() == 0){
   header('location:orders.php');
   exit;
}

$order = $select_order->fetch(PDO::FETCH_ASSOC);

// Generate HTML printable invoice
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
   <title>Invoice #<?= $order['id']; ?></title>
   <style>
         body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #fff;
         }
         .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
            background: white;
         }
         .invoice-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
         }
         .invoice-header h1 {
            margin: 0;
            color: #333;
         }
         .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
         }
         .section {
            margin-bottom: 20px;
         }
         .section h3 {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            color: #333;
         }
         table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
         }
         table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
         }
         table th {
            background-color: #f0f0f0;
            font-weight: bold;
         }
         .total-row {
            background-color: #f0f0f0;
            font-weight: bold;
         }
         .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
         }
         .status-paid {
            color: green;
         }
         .status-pending {
            color: red;
         }
         @media print {
            body { margin: 0; }
            .invoice-container { border: none; }
            .no-print { display: none; }
         }
      </style>
   </head>
   <body>
      <div class="invoice-container">
         <div class="invoice-header">
            <h1>INVOICE</h1>
            <p>Order #<?= $order['id']; ?></p>
         </div>
         
         <div class="invoice-details">
            <div>
               <h3>Order Information</h3>
               <p><strong>Order Date:</strong> <?= $order['placed_on']; ?></p>
            </div>
         </div>
         
         <div class="section">
            <h3>Customer Information</h3>
            <p><strong>Name:</strong> <?= $order['name']; ?></p>
            <p><strong>Email:</strong> <?= $order['email']; ?></p>
            <p><strong>Phone:</strong> <?= $order['number']; ?></p>
            <p><strong>Address:</strong> <?= $order['address']; ?></p>
         </div>
         
         <div class="section">
            <h3>Order Summary</h3>
            <table>
               <thead>
                  <tr>
                     <th>Description</th>
                     <th style="text-align: right;">Amount</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>Total Products</td>
                     <td style="text-align: right;"><?= $order['total_products']; ?></td>
                  </tr>
                  <tr class="total-row">
                     <td>Total Price</td>
                     <td style="text-align: right;">৳<?= $order['total_price']; ?>/-</td>
                  </tr>
               </tbody>
            </table>
         </div>
         
         <div class="section">
            <h3>Payment Information</h3>
            <p><strong>Payment Method:</strong> <?= $order['method']; ?></p>
            <p><strong>Payment Status:</strong> <span class="status-<?= $order['payment_status']; ?>"><?= strtoupper($order['payment_status']); ?></span></p>
         </div>
         
         <div class="footer">
            <p>Thank you for your purchase! Please print or save this page for your records.</p>
            <p style="margin-top: 10px;" class="no-print">
               <button onclick="window.print()">Print Invoice</button>
               <button onclick="window.history.back()">Go Back</button>
            </p>
         </div>
      </div>
   </body>
   </html>
