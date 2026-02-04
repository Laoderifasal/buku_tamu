// Fungsi untuk mendapatkan waktu real-time
function updateRealTime() {
    var currentTime = new Date();
    var year = currentTime.getFullYear();
    var month = ('0' + (currentTime.getMonth() + 1)).slice(-2);
    var day = ('0' + currentTime.getDate()).slice(-2);
    var hours = ('0' + currentTime.getHours()).slice(-2);
    var minutes = ('0' + currentTime.getMinutes()).slice(-2);
    var seconds = ('0' + currentTime.getSeconds()).slice(-2);

    var formattedTime = year + '-' + month + '-' + day + ' ' + hours + ':' + minutes + ':' + seconds;
    document.getElementById('waktu').value = formattedTime;
}

// Panggil fungsi pertama kali
updateRealTime();

// Fungsi untuk memperbarui waktu setiap detik
setInterval(updateRealTime, 1000);