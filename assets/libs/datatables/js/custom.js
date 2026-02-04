// =============  Data Table - (Start) ================= //

$(document).ready(function () {

    $('.table').DataTable();

});

// =============  Data Table - (End) ================= //

function filterDropdownB() {
    // Mendapatkan nilai id_sekolah dari siswa yang dipilih pada dropdown A
    var dropdownA = document.getElementById("dropdownA");
    var selectedSchoolId = dropdownA.options[dropdownA.selectedIndex].getAttribute("data");

    // Mendapatkan dropdown B
    var dropdownB = document.getElementById("dropdownB");

    // Memfilter opsi dropdown B berdasarkan sekolah siswa yang dipilih
    for (var i = 0; i < dropdownB.options.length; i++) {
        if (dropdownB.options[i].value === selectedSchoolId) {
            dropdownB.selectedIndex = i; // Menetapkan opsi dropdown B yang sesuai
            break;
        }
    }
}

// Event listener untuk dropdown A
document.getElementById("dropdownA").addEventListener("change", filterDropdownB);
