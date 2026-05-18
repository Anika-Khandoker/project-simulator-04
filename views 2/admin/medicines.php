
<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Medicine Management</h1>

    <?php include 'views/partials/alerts.php'; ?>

    <form
        method="POST"
        enctype="multipart/form-data"
        class="form-box"
    >

        <div class="form-group">

            <label>Medicine Name</label>

            <input
                type="text"
                name="name"
                required
            >

        </div>

        <div class="form-group">

            <label>Category</label>

            <select name="category_id">

                <?php foreach($categories as $category): ?>

                    <option value="<?= $category['id'] ?>">

                        <?= htmlspecialchars($category['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Vendor Name</label>

            <input
                type="text"
                name="vendor_name"
                required
            >

        </div>

        <div class="form-group">

            <label>Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                required
            >

        </div>

        <div class="form-group">

            <label>Stock</label>

            <input
                type="number"
                name="availability"
                required
            >

        </div>

        <div class="form-group">

            <label>Description</label>

            <textarea
                name="description"
            ></textarea>

        </div>

        <div class="form-group">

            <label>Medicine Image</label>

            <input
                type="file"
                name="image"
            >

        </div>

        <button
            type="submit"
            class="btn"
        >
            Add Medicine
        </button>

    </form>

    <hr>

    <div class="medicine-grid">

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

                <a
                    href="index.php?page=medicines&delete=<?= $medicine['id'] ?>"
                    class="delete-btn"
                >
                    Delete
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>