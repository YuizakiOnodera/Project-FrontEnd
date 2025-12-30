function validasiForm() {
    let nama = document.getElementById("nama").value;
    let perangkat = document.getElementById("perangkat").value;
    let kerusakan = document.getElementById("kerusakan").value;
    let lokasi = document.getElementById("lokasi").value;

    if (nama === "" || perangkat === "" || kerusakan === "" || lokasi === "") {
        alert("Semua field wajib diisi!");
        return false;
    }

    alert("Form berhasil dikirim!");
    return true;
}