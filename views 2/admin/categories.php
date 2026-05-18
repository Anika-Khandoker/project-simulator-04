

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Category Management</h1>

    <?php include 'views/partials/alerts.php'; ?>

    <form
        method="POST"
        class="form-box"
    >

        <div class="form-group">

            <label>Category Name</label>

            <input
                type="text"
                name="name"
                placeholder="Category Name"
                required
            >

        </div>

        <div class="form-group">

            <label>Category Type</label>

            <select name="category_type">

                <option value="liquid">
                    Liquid
                </option>

                <option value="solid">
                    Solid
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="btn"
        >
            Add Category
        </button>

    </form>

    <hr>

    <table class="table">

        <tr>

            <th>ID</th>

            <th>Name</th>

            <th>Type</th>

            <th>Action</th>

        </tr>

        <?php foreach($categories as $category): ?>

            <tr>

                <td>

                    <?= $category['id'] ?>

                </td>

                <td>

                    <?= htmlspecialchars($category['name']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($category['category_type']) ?>

                </td>

                <td>

                    <a
                        href="index.php?page=categories&delete=<?= $category['id'] ?>"
                        class="delete-btn"
                    >
                        Delete
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php include 'views/partials/footer.php'; ?>