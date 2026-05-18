
const checkoutForm =
    document.getElementById(
        'checkoutForm'
    );

if (checkoutForm) {

    checkoutForm.addEventListener(
        'submit',
        function (event) {

            const address =
                document.querySelector(
                    'textarea[name="shipping_address"]'
                ).value.trim();

            if (address === '') {

                event.preventDefault();

                alert(
                    'Shipping address is required.'
                );

            }

        }
    );

}

const paymentForm =
    document.getElementById(
        'paymentForm'
    );

if (paymentForm) {

    paymentForm.addEventListener(
        'submit',
        function (event) {

            const paymentMethod =
                document.querySelector(
                    'input[name="payment_method"]:checked'
                );

            if (!paymentMethod) {

                event.preventDefault();

                alert(
                    'Please select a payment method.'
                );

            }

        }
    );

}