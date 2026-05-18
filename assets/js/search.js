

const searchInput =
    document.getElementById('searchInput');

const vendorInput =
    document.getElementById('vendorInput');

const genreInput =
    document.getElementById('genreInput');

function loadMedicines() {

    const q = searchInput.value;

    const vendor = vendorInput.value;

    const genre = genreInput.value;

    fetch(
        'index.php?page=ajax-search' +

        '&q=' + encodeURIComponent(q) +

        '&vendor=' + encodeURIComponent(vendor) +

        '&genre=' + encodeURIComponent(genre)
    )

        .then(response => response.json())

        .then(data => {

            let html = '';

            if (data.length === 0) {

                html =
                    '<p>No medicines found.</p>';

            }

            data.forEach(medicine => {

                html += `

                <div class="medicine-card">

                    ${medicine.image_path
                        ?

                        `<img
                            src="uploads/medicines/${medicine.image_path}"
                            class="medicine-image"
                        >`

                        :

                        ''
                    }

                    <h3>${medicine.name}</h3>

                    <p>
                        Category:
                        ${medicine.category_name}
                    </p>

                    <p>
                        Vendor:
                        ${medicine.vendor_name}
                    </p>

                    <p>
                        Price:
                        ৳${medicine.price}
                    </p>

                    <p>
                        Stock:
                        ${medicine.availability}
                    </p>

                </div>

            `;

            });

            document.getElementById(
                'medicineList'
            ).innerHTML = html;

        });

}

if (searchInput) {

    searchInput.addEventListener(
        'keyup',
        loadMedicines
    );

}

if (vendorInput) {

    vendorInput.addEventListener(
        'keyup',
        loadMedicines
    );

}

if (genreInput) {

    genreInput.addEventListener(
        'change',
        loadMedicines
    );

}