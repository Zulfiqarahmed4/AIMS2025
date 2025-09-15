<?php
session_start();
if (!isset($_SESSION['auth']) || !isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

// Database connection
require_once './assets/setup/env.php';

// Fetch user data
$user_id = $_SESSION['user_id'];
$sql_user = "SELECT first_name, role FROM users WHERE id = ?";
$stmt = mysqli_stmt_init($conn);
$user = ['first_name' => 'Guest', 'role' => 'User']; // Default
if (mysqli_stmt_prepare($stmt, $sql_user)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result) ?: $user;
    mysqli_stmt_close($stmt);
} else {
    echo "User query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

// Fetch dynamic data
$total_products = 0;
$total_sales_amount = 0.00;
$total_sales_count = 0;
$low_stock_alert = 0;
$top_product_message = '';

echo "Script started<br>"; // Debug
$sql_products = "SELECT COUNT(*) as count FROM products WHERE deleted_at IS NULL";
$result_products = mysqli_query($conn, $sql_products);
if ($result_products) {
    $row = mysqli_fetch_assoc($result_products);
    $total_products = $row['count'];
    echo "Total Products: $total_products<br>"; // Debug
} else {
    echo "Products query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

$sql_sales_amount = "SELECT SUM(total_amount) as total FROM sales";
$result_sales_amount = mysqli_query($conn, $sql_sales_amount);
if ($result_sales_amount) {
    $row = mysqli_fetch_assoc($result_sales_amount);
    $total_sales_amount = $row['total'] ?? 0.00;
    echo "Total Sales Amount: $total_sales_amount<br>"; // Debug
} else {
    echo "Sales Amount query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

$sql_sales_count = "SELECT COUNT(*) as count FROM sales";
$result_sales_count = mysqli_query($conn, $sql_sales_count);
if ($result_sales_count) {
    $row = mysqli_fetch_assoc($result_sales_count);
    $total_sales_count = $row['count'];
    echo "Total Sales Count: $total_sales_count<br>"; // Debug
} else {
    echo "Sales Count query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

$sql_low_stock = "SELECT COUNT(*) as count FROM products WHERE stock < 10 AND deleted_at IS NULL";
$result_low_stock = mysqli_query($conn, $sql_low_stock);
if ($result_low_stock) {
    $row = mysqli_fetch_assoc($result_low_stock);
    $low_stock_alert = $row['count'];
    echo "Low Stock Alert: $low_stock_alert<br>"; // Debug
} else {
    echo "Low Stock query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

// Fetch most sold product in the last month
$sql_top_product = "SELECT p.name, SUM(s.quantity) as total_sold 
                   FROM sales s 
                   JOIN products p ON s.product_id = p.id 
                   WHERE s.sale_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) 
                   AND p.deleted_at IS NULL 
                   GROUP BY p.id 
                   ORDER BY total_sold DESC 
                   LIMIT 1";
$result_top_product = mysqli_query($conn, $sql_top_product);
if ($result_top_product && mysqli_num_rows($result_top_product) > 0) {
    $top_product = mysqli_fetch_assoc($result_top_product);
    $top_product_message = "Hey, the most sold product last month was " . htmlspecialchars($top_product['name']) . " (" . number_format($top_product['total_sold']) . " units sold)! Consider restocking or promoting it.";
} else {
    $top_product_message = "No sales recorded in the last month.";
}
error_log("Top product query: $sql_top_product, Result: " . ($result_top_product ? 'Success' : 'Failed') . "\n", 3, 'debug.log');

// Fetch top products
$sql_top_products = "SELECT id, name, price, product_image FROM products WHERE deleted_at IS NULL ORDER BY RAND() LIMIT 4";
$result_top_products = mysqli_query($conn, $sql_top_products);
$top_products = [];
if ($result_top_products) {
    $top_products = mysqli_fetch_all($result_top_products, MYSQLI_ASSOC);
    echo "Top Products fetched: " . count($top_products) . "<br>"; // Debug
} else {
    echo "Top Products query failed: " . mysqli_error($conn) . "<br>"; // Debug
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<meta name="description" content="POS - Bootstrap Admin Template">
<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
<meta name="author" content="Dreamguys - Bootstrap Admin Template">
<meta name="robots" content="noindex, nofollow">
<title>Dreams Pos admin template</title>

<link rel="shortcut icon" type="image/x-icon" href="./assets/img/favicon.png">

<link rel="stylesheet" href="./assets/css/bootstrap.min.css">
<link rel="stylesheet" href="./assets/css/animate.css">
<link rel="stylesheet" href="./assets/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="./assets/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="./assets/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="./assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="./assets/plugins/fontawesome/css/all.min.css">
<link rel="stylesheet" href="./assets/plugins/apexchart/apexcharts.min.css">
<link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
<div id="global-loader">
    <div class="whirly-loader"> </div>
</div>

<div class="main-wrapper">
    <div class="header">
        <div class="header-left active">
            <a href="./index.php" class="logo">
                <img src="./assets/img/logo.png" alt="">
            </a>
            <a href="./index.php" class="logo-small">
                <img src="./assets/img/logo-small.png" alt="">
            </a>
            <a id="toggle_btn" href="javascript:void(0);"></a>
        </div>

        <a id="mobile_btn" class="mobile_btn" href="#sidebar">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <ul class="nav user-menu">
            <li class="nav-item dropdown has-arrow main-drop">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                    <span class="user-img"><img src="./assets/img/icons/users1.svg" alt="">
                    <span class="status online"></span></span>
                </a>
                <div class="dropdown-menu menu-drop-user">
                    <div class="profilename">
                        <div class="profileset">
                            <span class="user-img"><img src="./assets/img/icons/users1.svg" alt="">
                            <span class="status online"></span></span>
                            <div class="profilesets">
                                <h6><?php echo htmlspecialchars($user['first_name']); ?></h6>
                                <h5><?php echo htmlspecialchars($user['role']); ?></h5>
                            </div>
                        </div>
                        <hr class="m-0">
                        <a class="dropdown-item" href="./Others/profile.php"> <i class="me-2" data-feather="user"></i> My Profile</a>
                        <a class="dropdown-item logout pb-0" href="./Others/signin.php"><img src="./assets/img/icons/log-out.svg" class="me-2" alt="img">Logout</a>
                    </div>
                </div>
            </li>
        </ul>

        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="./Others/profile.php">My Profile</a>
                <a class="dropdown-item logout pb-0" href="./Others/signin.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-inner slimscroll">
            <div id="sidebar-menu" class="sidebar-menu">
                <ul>
                    <li class="active">
                        <a href="./index.php"><img src="./assets/img/icons/dashboard.svg" alt="img"><span> Dashboard</span></a>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);"><img src="./assets/img/icons/product.svg" alt="img"><span> Product</span> <span class="menu-arrow"></span></a>
                        <ul>
                            <li><a href="./Products/productlist.php">Product List</a></li>
                            <li><a href="./Products/addproduct.php">Add Product</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);"><img src="./assets/img/icons/sales1.svg" alt="img"><span> Sales</span> <span class="menu-arrow"></span></a>
                        <ul>
                            <li><a href="./Sales/saleslist.php">Sales List</a></li>
                            <li><a href="./Sales/newsale.php">Add Sales</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);"><img src="./assets/img/icons/time.svg" alt="img"><span> Report</span> <span class="menu-arrow"></span></a>
                        <ul>
                            <li><a href="./Report/customerreport.php">Customer Report</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-wrapper">
        <div class="content">
            <!-- Most Sold Product Message -->
            <?php if ($top_product_message): ?>
                <div class="alert alert-info text-center"><?php echo htmlspecialchars($top_product_message); ?></div>
            <?php endif; ?>
            <!-- Existing Low Stock Alert from Session -->
            <?php if (!empty($_SESSION['low_stock_alert'])): ?>
                <div class="alert alert-warning"><?php echo htmlspecialchars($_SESSION['low_stock_alert']); ?></div>
                <?php unset($_SESSION['low_stock_alert']); ?>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget">
                        <div class="dash-widgetimg">
                            <span><img src="./assets/img/icons/dash1.svg" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Total Products: <span class="counters"><?php echo number_format($total_products); ?></span></h5>
                            <h6>Products in Inventory</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash1">
                        <div class="dash-widgetimg">
                            <span><img src="./assets/img/icons/dash2.svg" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Total Sales Amount: $<span class="counters"><?php echo number_format($total_sales_amount, 2); ?></span></h5>
                            <h6>Total Revenue</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash2">
                        <div class="dash-widgetimg">
                            <span><img src="./assets/img/icons/dash3.svg" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Total Sales Count: <span class="counters"><?php echo number_format($total_sales_count); ?></span></h5>
                            <h6>Number of Transactions</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="dash-widget dash3">
                        <div class="dash-widgetimg">
                            <span><img src="./assets/img/icons/dash4.svg" alt="img"></span>
                        </div>
                        <div class="dash-widgetcontent">
                            <h5>Low Stock Alert: <span class="counters"><?php echo number_format($low_stock_alert); ?></span></h5>
                            <h6>Products < 10 Stock</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-7 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Purchase & Sales</h5>
                            <div class="graph-sets">
                                <ul>
                                    <li><span>Sales</span></li>
                                    <li><span>Purchase</span></li>
                                </ul>
                                <div class="dropdown">
                                    <button class="btn btn-white btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        2022 <img src="./assets/img/icons/dropdown.svg" alt="img" class="ms-2">
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a href="javascript:void(0);" class="dropdown-item">2022</a></li>
                                        <li><a href="javascript:void(0);" class="dropdown-item">2021</a></li>
                                        <li><a href="javascript:void(0);" class="dropdown-item">2020</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="sales_charts"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Top Products</h4>
                            <div class="dropdown">
                                <a href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false" class="dropset">
                                    <i class="fa fa-ellipsis-v"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <li><a href="./Products/productlist.php" class="dropdown-item">Product List</a></li>
                                    <li><a href="./Products/addproduct.php" class="dropdown-item">Add Product</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive dataview">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Products</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
if (!empty($top_products)) {
    $sno = 1;
    foreach ($top_products as $product) {
        $image_path = str_replace('../', './', $product['product_image']);
        echo "<tr>";
        echo "<td>" . $sno++ . "</td>";
        echo "<td class='productimgname'>";
        echo "<a href='./Products/productlist.php' class='product-img'><img src='" . htmlspecialchars($image_path) . "' alt='product'></a>";
        echo "<a href='./Products/productlist.php'>" . htmlspecialchars($product['name']) . "</a>";
        echo "</td>";
        echo "<td>$" . number_format($product['price'], 2) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No products available</td></tr>";
}
?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./assets/js/jquery-3.6.0.min.js"></script>
<script src="./assets/js/feather.min.js"></script>
<script src="./assets/js/jquery.slimscroll.min.js"></script>
<script src="./assets/js/jquery.dataTables.min.js"></script>
<script src="./assets/js/dataTables.bootstrap4.min.js"></script>
<script src="./assets/js/bootstrap.bundle.min.js"></script>
<script src="./assets/plugins/select2/js/select2.min.js"></script>
<script src="./assets/js/moment.min.js"></script>
<script src="./assets/js/bootstrap-datetimepicker.min.js"></script>
<script src="./assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="./assets/plugins/sweetalert/sweetalerts.min.js"></script>
<script src="./assets/plugins/apexchart/apexcharts.min.js"></script>
<script src="./assets/js/script.js"></script>
<script>
$(document).ready(function() {
    $('.datatable').DataTable();

    // Sales and Purchase Chart with static data
    var options = {
        series: [{
            name: 'Sales',
            data: [30, 40, 35, 50, 49, 60, 70, 91, 125, 80, 90, 100]
        }, {
            name: 'Purchase',
            data: [20, 30, 25, 40, 39, 50, 60, 81, 115, 70, 80, 90]
        }],
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        },
        yaxis: {
            title: {
                text: '$ (thousands)'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "$ " + val + " thousands"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#sales_charts"), options);
    chart.render();
});
</script>
</body>
</html>