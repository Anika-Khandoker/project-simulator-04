

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Checkout</h1>

    <form
        method="POST"
        action="index.php?page=invoice"
        class="form-box"
    >

        <div class="form-group">

            <label>Shipping Address</label>

            <textarea
                name="shipping_address"
                required
            ><?= htmlspecialchars($_SESSION['user']['address'] ?? '') ?></textarea>

        </div>

        <button
            type="submit"
            class="btn"
        >
            Generate Invoice
        </button>

    </form>

</div>

<?php include 'views/partials/footer.php'; ?>