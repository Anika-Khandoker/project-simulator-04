

const registerForm =
    document.getElementById(
        'registerForm'
    );

if (registerForm) {

    registerForm.addEventListener(
        'submit',
        function (event) {

            const password =
                document.querySelector(
                    'input[name=\"password\"]'
                ).value;

            if (password.length < 8) {

                event.preventDefault();

                alert(
                    'Password must be minimum 8 characters.'
                );

            }

        }
    );

}

const medicineForm =
    document.getElementById(
        'medicineForm'
    );

if (medicineForm) {

    medicineForm.addEventListener(
        'submit',
        function (event) {

            const price =
                document.querySelector(
                    'input[name=\"price\"]'
                ).value;

            const stock =
                document.querySelector(
                    'input[name=\"availability\"]'
                ).value;

            if (price <= 0) {

                event.preventDefault();

                alert(
                    'Price must be greater than 0.'
                );

            }

            if (stock < 0) {

                event.preventDefault();

                alert(
                    'Stock cannot be negative.'
                );

            }

        }
    );

}

const categoryForm =
    document.getElementById(
        'categoryForm'
    );

if (categoryForm) {

    categoryForm.addEventListener(
        'submit',
        function (event) {

            const categoryName =
                document.querySelector(
                    'input[name=\"name\"]'
                ).value.trim();

            if (categoryName === '') {

                event.preventDefault();

                alert(
                    'Category name is required.'
                );

            }

        }
    );

}