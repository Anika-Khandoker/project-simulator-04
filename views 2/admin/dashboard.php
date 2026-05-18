

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1 class="page-title">
        Admin Dashboard
    </h1>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <h2>
                <?= $totalMedicines ?>
            </h2>

            <p>Total Medicines</p>

        </div>

        <div class="dashboard-card">

            <h2>
                <?= $totalCategories ?>
            </h2>

            <p>Total Categories</p>

        </div>

        <div class="dashboard-card">

            <h2>
                <?= $totalCustomers ?>
            </h2>

            <p>Total Customers</p>

        </div>

        <div class="dashboard-card">

            <h2>
                <?= $pendingOrders ?>
            </h2>

            <p>Pending Orders</p>

        </div>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>