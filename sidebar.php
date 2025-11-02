<style>
    .sidebar {
        position: fixed; 
        top: 100px; 
        left: 0;
        width: 200px;
        height: calc(100% - 100px); 
        background-color: #007bff;
        color: white;
        padding-top: 20px;
        z-index: 10;
        overflow-y: auto; 
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar ul li {
        margin: 15px 0;
    }

    .sidebar ul li a {
        text-decoration: none;
        color: white;
        display: block;
        padding: 10px;
        text-align: center;
        transition: background-color 0.3s ease;
    }

    .sidebar ul li a:hover {
        background-color: #0056b3;
    }
</style>

<div class="sidebar">
    <ul>
        <li><a href="product_upload.php">Upload Product</a></li>
        <li><a href="view_product_seller.php">View Products</a></li>
        <li><a href="sales_report.php">Sales Report</a></li>
        <li><a href="event_report.php">Event Report</a></li>
    </ul>
</div>
