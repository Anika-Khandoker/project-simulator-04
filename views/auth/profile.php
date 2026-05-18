

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <div class="profile-box">

        <h2>My Profile</h2>

        <?php include 'views/partials/alerts.php'; ?>

        <div class="profile-info">

            <?php if(!empty($_SESSION['user']['profile_picture'])): ?>

                <img
                    src="uploads/profiles/<?= htmlspecialchars($_SESSION['user']['profile_picture']) ?>"
                    class="profile-image"
                >

            <?php endif; ?>

        </div>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label>Name</label>

                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($_SESSION['user']['name']) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($_SESSION['user']['email']) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Address</label>

                <textarea name="address"><?= htmlspecialchars($_SESSION['user']['address'] ?? '') ?></textarea>

            </div>

            <div class="form-group">

                <label>Phone</label>

                <input
                    type="text"
                    name="phone"
                    value="<?= htmlspecialchars($_SESSION['user']['phone'] ?? '') ?>"
                >

            </div>

            <div class="form-group">

                <label>Profile Picture</label>

                <input
                    type="file"
                    name="profile_picture"
                >

            </div>

            <button
                type="submit"
                class="btn"
            >
                Update Profile
            </button>

        </form>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>