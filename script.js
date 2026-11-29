document.addEventListener("DOMContentLoaded", function() {
    const guestForm = document.getElementById("guestForm");
    
    if (guestForm) {
        guestForm.addEventListener("submit", function(event) {
            const nama = document.getElementById("nama").value.trim();
            const kota = document.getElementById("kota").value.trim();
            const pesan = document.getElementById("pesan").value.trim();

            if (nama === "" || kota === "" || pesan === "") {
                alert("Semua field (Nama, Kota Asal, dan Pesan) wajib diisi!");
                event.preventDefault();
            }
        });
    }
});

function konfirmasiHapus() {
    return confirm("Apakah Anda yakin ingin mengosongkan semua data buku tamu?");
}
