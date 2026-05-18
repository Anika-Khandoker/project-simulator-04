

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1 class="page-title">
        Online Medicine Shop
    </h1>

    <!-- SEARCH SECTION -->

    <div class="search-section">

        <input
            type="text"
            id="searchInput"
            placeholder="Search medicines..."
        >

        <input
            type="text"
            id="vendorInput"
            placeholder="Vendor Name"
        >

        <select id="genreInput">

            <option value="">
                All Categories
            </option>

            <?php foreach($categories as $category): ?>

                <option value="<?= htmlspecialchars($category['name']) ?>">

                    <?= htmlspecialchars($category['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <!-- CATEGORY SECTION -->

    <div class="category-section">

        <h2>Medicine Categories</h2>

        <div class="category-grid">

            <?php foreach($categories as $category): ?>

                <div class="category-card">

                    <h3>
                        <?= htmlspecialchars($category['name']) ?>
                    </h3>

                    <p>

                        Type:
                        <?= htmlspecialchars($category['category_type']) ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- MEDICINE SECTION -->

    <div class="medicine-section">

        <h2>Available Medicines</h2>

        <div
            class="medicine-grid"
            id="medicineList"
        >

            <?php foreach($medicines as $medicine): ?>

                <div class="medicine-card">

                    <?php if(!empty($medicine['image_path'])): ?>

                        <img
                            src="uploads/medicines/<?= htmlspecialchars($medicine['image_path']) ?>"
                            class="medicine-image"
                        >

                    <?php endif; ?>

                    <h3>

                        <?= htmlspecialchars($medicine['name']) ?>

                    </h3>

                    <p>

                        Category:
                        <?= htmlspecialchars($medicine['category_name']) ?>

                    </p>

                    <p>

                        Vendor:
                        <?= htmlspecialchars($medicine['vendor_name']) ?>

                    </p>

                    <p>

                        Price:
                        ৳<?= htmlspecialchars($medicine['price']) ?>

                    </p>

                    <p>

                        Stock:
                        <?= htmlspecialchars($medicine['availability']) ?>

                    </p>

                    <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'customer'): ?>

                        <div class="cart-box">

                            <input
                                type="number"
                                value="1"
                                min="1"
                                class="quantityInput"
                                id="qty<?= $medicine['id'] ?>"
                            >

                            <button
                                class="btn addToCartBtn"
                                data-id="<?= $medicine['id'] ?>"
                            >
                                Add To Cart
                            </button>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<script src="assets/js/search.js"></script>

<script src="assets/js/cart.js"></script>

<?php include 'views/partials/footer.php'; ?>