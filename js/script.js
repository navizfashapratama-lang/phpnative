document.addEventListener('DOMContentLoaded', function () {

    const keyword = document.getElementById('keyword');
    const container = document.getElementById('container');
    const loading = document.getElementById('loading');

    keyword.addEventListener('keyup', function () {

        // Munculkan spinner saat mengetik
        loading.style.display = "block";

        fetch('ajax/mahasiswa.php?keyword=' + keyword.value)
            .then(response => response.text())
            .then(data => {
                container.innerHTML = data;

                // Hilangkan spinner setelah data muncul
                loading.style.display = "none";
            });
    });

});
