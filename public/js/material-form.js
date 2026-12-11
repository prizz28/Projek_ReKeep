document.addEventListener('DOMContentLoaded', function () {

    const methodSelect = document.getElementById('method');

    const priceGroup = document.getElementById('price-group');
    const barterGroup = document.getElementById('barter-group');

    const priceInput = document.getElementById('price');
    const barterInput = document.getElementById('barter_description');

    function updateMethodFields() {

        const method = methodSelect.value;

        // Harga hanya ditampilkan jika berbayar
        if (method === 'paid') {
            priceGroup.style.display = 'flex';
            priceInput.required = true;
        } else {
            priceGroup.style.display = 'none';
            priceInput.required = false;
            priceInput.value = '';
        }

        // Keterangan barter hanya ditampilkan jika barter
        if (method === 'barter') {
            barterGroup.style.display = 'flex';
            barterInput.required = true;
        } else {
            barterGroup.style.display = 'none';
            barterInput.required = false;
            barterInput.value = '';
        }
    }

    methodSelect.addEventListener('change', updateMethodFields);

    // Jalankan ketika halaman pertama kali dibuka
    updateMethodFields();

});
