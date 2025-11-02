<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['userId'])) {
    header("Location: login.php");
    exit;
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$query = $conn->prepare("SELECT * FROM user_data WHERE userId = ?");
$query->bindParam(1, $_SESSION['userId'], PDO::PARAM_INT);
$query->execute();
$user = $query->fetch(PDO::FETCH_ASSOC);

$profile_picture = $user['profilePicture'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Homepage</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden; 
        }

        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: black;
            width: 100%; 
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 1.8rem;
            line-height: 1;
            margin: 0;
        }

        header nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        header nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
            position: relative;
            line-height: 1;
            padding: 10px 0;
        }

        header nav a:hover {
            color: #FFD700; 
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    transform: translateX(-50%);
    background-color: white;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 10px 0;
    border-radius: 4px;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0s 0.3s;
}

.dropdown-content a {
    display: block;
    padding: 10px 20px;
    color: black;
    text-decoration: none;
    font-weight: normal;
    transition: background-color 0.3s ease;
}

.dropdown-content a:hover {
    background-color: #f4f4f4;
    color: black;
}


.dropdown:hover .dropdown-content {
    display: block;
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease, visibility 0s 0s;
}

        .profile-icon {
            display: block;
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .menu-toggle {
            display: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: white;
        }


        nav.responsive {
            display: none;
            flex-direction: column;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: black;
            z-index: 999;
            padding: 10px 0;
        }

        nav.responsive a,
        nav.responsive .dropdown-content a {
            display: block;
            padding: 10px 20px;
            text-align: left;
            color: white;
            font-weight: bold;
        }

        nav.responsive .dropdown {
            position: static;
        }

        @media (max-width: 768px) {
    .menu-toggle {
        display: block;
    }

    header nav {
        display: none;
    }

    header nav.responsive {
        display: flex;
    }

    .dropdown:hover .dropdown-content {
        display: none;
    }

    .dropdown.open .dropdown-content {
        display: block;
        opacity: 1;
        visibility: visible;
    }
}
    </style>
</head>
<body>
        <header>
            <h1>Thames Cluster</h1>
            <span class="menu-toggle" onclick="toggleMenu()">☰</span>
            <nav>
                <a href="homepage_resident.php">Home</a>
                <div class="dropdown">
                    <a href="#">Forum <i class="bi bi-caret-down-fill"></i></a>
                    <div class="dropdown-content">
                        <a href="information_center.php">Post</a>
                        <a href="forum.php">View</a>
                    </div>
                </div>
                <a href="marketplace.php">Marketplace</a>
                <div class="dropdown">
                    <a href="#">Event <i class="bi bi-caret-down-fill"></i></a>
                    <div class="dropdown-content">
                        <a href="post_event.php">Post</a>
                        <a href="event.php">View</a>
                    </div>
                </div>
                <a href="history.php">History</a>
                <div class="dropdown">
                    <a href="#">
                        <img src="<?= $profile_picture ?>?v=<?= time() ?>" alt="Profile" class="profile-icon">
                    </a>
                    <div class="dropdown-content">
                        <a href="detail_profile.php">Manage Profile</a>
                        <a href="product_upload.php">Manage Product</a>
                        <a href="wishlist.php">Wishlist</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </nav>
        </header>

        <script>
    function toggleMenu() {
        const nav = document.querySelector('header nav');
        nav.classList.toggle('responsive');
    }

    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function (event) {

            this.classList.toggle('open');
            
                        event.stopPropagation();
        });
    });

    window.addEventListener('click', function () {
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('open');
        });
    });
</script>


</body>
</html>