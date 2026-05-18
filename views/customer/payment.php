

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Select Payment Method</h1>

    <form
        method="POST"
        action="index.php?page=confirm-order"
        class="form-box"
    >

        <div class="payment-options">

            <label class="payment-card">

                <input
                    type="radio"
                    name="payment_method"
                    value="Credit Card"
                    required
                >

                Credit Card

            </label>

            <label class="payment-card">

                <input
                    type="radio"
                    name="payment_method"
                    value="bKash"
                >

                bKash

            </label>

            <label class="payment-card">

                <input
                    type="radio"
                    name="payment_method"
                    value="Nagad"
                >

                Nagad

            </label>

            <label class="payment-card">

                <input
                    type="radio"
                    name="payment_method"
                    value="Bank Transfer"
                >

                Bank Transfer

            </label>

            <label class="payment-card">

                <input
                    type="radio"
                    name="payment_method"
                    value="Cash on Delivery"
                >

                Cash on Delivery

            </label>

        </div>

        <button
            type="submit"
            class="btn"
        >
            Confirm Order
        </button>

    </form>

</div>

<?php include 'views/partials/footer.php'; ?>