document.addEventListener("DOMContentLoaded", function () {
    const deleteButtons = document.querySelectorAll(".btn-delete-confirm");
    deleteButtons.forEach(function (btn) {
        btn.addEventListener("click", function (event) {
            const namaItem = btn.getAttribute("data-nama") || "data ini";
            const yakin = confirm('Yakin ingin menghapus peminjaman "' + namaItem + '"?');
            if (!yakin) {
                event.preventDefault();
            }
        });
    });

    const kodeAlatInput = document.getElementById("kode_alat");
    if (kodeAlatInput) {
        kodeAlatInput.addEventListener("input", function () {
            this.value = this.value.toUpperCase();
        });
    }

    const authForms = document.querySelectorAll(".auth-form");
    authForms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const passwordInput = form.querySelector('input[type="password"]');
            if (passwordInput && passwordInput.value.length < 6) {
                event.preventDefault();
                alert("Password minimal terdiri dari 6 karakter.");
                passwordInput.focus();
            }
        });
    });
});