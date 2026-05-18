

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Purchase Requests</h1>

    <table class="table">

        <tr>

            <th>Customer</th>

            <th>Total</th>

            <th>Address</th>

            <th>Status</th>

            <th>Date</th>

            <th>Actions</th>

        </tr>

        <?php foreach($orders as $order): ?>

            <tr>

                <td>

                    <?= htmlspecialchars($order['name']) ?>

                </td>

                <td>

                    ৳<?= htmlspecialchars($order['total_amount']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($order['shipping_address']) ?>

                </td>

                <td>

                    <span class="status">

                        <?= htmlspecialchars($order['status']) ?>

                    </span>

                </td>

                <td>

                    <?= htmlspecialchars($order['order_date']) ?>

                </td>

                <td>

                    <button
                        class="btn acceptBtn"
                        data-id="<?= $order['id'] ?>"
                        data-status="accepted"
                    >
                        Accept
                    </button>

                    <button
                        class="btn rejectBtn"
                        data-id="<?= $order['id'] ?>"
                        data-status="rejected"
                    >
                        Reject
                    </button>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<script>

const buttons = document.querySelectorAll(
    '.acceptBtn, .rejectBtn'
);

buttons.forEach(button => {

    button.addEventListener('click', function(){

        const id = this.dataset.id;

        const status = this.dataset.status;

        fetch(
            'index.php?page=ajax-order-status',
            {
                method: 'POST',

                headers: {
                    'Content-Type':
                    'application/x-www-form-urlencoded'
                },

                body:
                    'id=' + id +
                    '&status=' + status
            }
        )
        .then(res => res.json())
        .then(data => {

            if(data.success){

                location.reload();

            }

        });

    });

});

</script>

<?php include 'views/partials/footer.php'; ?>