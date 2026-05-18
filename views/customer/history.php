
<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Order History</h1>

    <?php if(empty($history)): ?>

        <p>No purchase history available.</p>

    <?php else: ?>

        <table class="table">

            <tr>

                <th>Order ID</th>

                <th>Total Amount</th>

                <th>Payment Method</th>

                <th>Status</th>

                <th>Date</th>

            </tr>

            <?php foreach($history as $item): ?>

                <tr>

                    <td>

                        #<?= $item['id'] ?>

                    </td>

                    <td>

                        ৳<?= htmlspecialchars($item['total_amount']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($item['payment_method']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($item['status']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($item['order_date']) ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</div>

<?php include 'views/partials/footer.php'; ?>