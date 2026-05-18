

const addToCartButtons =
    document.querySelectorAll(
        '.addToCartBtn'
    );

addToCartButtons.forEach(button => {

    button.addEventListener(
        'click',
        function () {

            const medicineId =
                this.dataset.id;

            const quantity =
                document.getElementById(
                    'qty' + medicineId
                ).value;

            fetch(
                'index.php?page=ajax-cart-add',
                {
                    method: 'POST',

                    headers: {
                        'Content-Type':
                            'application/x-www-form-urlencoded'
                    },

                    body:
                        'medicine_id=' +
                        medicineId +

                        '&quantity=' +
                        quantity
                }
            )

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        alert(
                            'Medicine added to cart.'
                        );

                    } else {

                        alert(
                            'Failed to add medicine.'
                        );

                    }

                });

        }
    );

});