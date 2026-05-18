

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>My Orders</h1>

    <?php if(empty($orders)): ?>

        <p>No orders found.</p>

    <?php else: ?>

        <table class="table">

            <tr>

                <th>Order ID</th>

                <th>Total Amount</th>

                <th>Payment Method</th>

                <th>Status</th>

                <th>Date</th>

            </tr>

            <?php foreach($orders as $order): ?>

                <tr>

                    <td>

                        #<?= $order['id'] ?>

                    </td>

                    <td>

                        ৳<?= htmlspecialchars($order['total_amount']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($order['payment_method']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($order['status']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($order['order_date']) ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</div>

<?php include 'views/partials/footer.php'; ?>