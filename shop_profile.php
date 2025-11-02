<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Profile</title>
    <link rel="stylesheet" href="css/styleCustom.css"> <!-- Link to your CSS file -->
    <script src="customScript.js"></script> <!-- Link to your JavaScript file -->

    <style>
        /* Basic Modal Styling */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4); /* Black w/ opacity */
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 30%;
            text-align: center;
            border-radius: 10px;
        }
        .modal-content h2 {
            margin-bottom: 20px;
        }
        .modal-content button {
            margin: 10px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .modal-content button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="sidebar">
        <ul>
            <li><a href="detail_profile.php">Detail Profile</a></li>
            <li><a href="marketplace.php" id="shopBtn">Shop</a></li> <!-- Button for Shop -->
            <li><a href="wishlist.php">Cart</a></li>
            <li><a href="wallet.php">Pembayaran</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Modal -->
    <div id="shopModal" class="modal">
        <div class="modal-content">
            <h2>Are you a Buyer or Seller?</h2>
            <button id="buyerBtn">Buyer</button>
            <button id="sellerBtn">Seller</button>
        </div>
    </div>

    <div class="content">
        <h1>Welcome to the Shop Profile</h1>
        <p>Choose your role as a buyer or seller</p>
    </div>

    <script>
        // JavaScript for modal and redirect
        const shopBtn = document.getElementById("shopBtn");
        const modal = document.getElementById("shopModal");
        const buyerBtn = document.getElementById("buyerBtn");
        const sellerBtn = document.getElementById("sellerBtn");

        // Open modal when the "Shop" button is clicked
        shopBtn.addEventListener("click", function() {
            event.preventDefault();
            modal.style.display = "block";
        });


        buyerBtn.addEventListener("click", function() {
            modal.style.display = "none";
            window.location.href = "marketplace.php"; 
        });


        sellerBtn.addEventListener("click", function() {
            modal.style.display = "none";
            window.location.href = "product_upload.php";
        });


        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    </script>
</body>
</html>
