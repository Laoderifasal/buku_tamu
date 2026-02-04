$(document).ready(function () {
    const cameraContainer = document.getElementById('cameraContainer');
    const imageDataInput = document.getElementById('imageData');
    const ambilFotoButton = document.getElementById('ambilFoto');
    const retakeFotoButton = document.getElementById('retakeFoto');
    const hasilFotoDiv = document.getElementById('hasilFoto');
    const hasilTangkapanImg = document.getElementById('hasilTangkapan');

    navigator.mediaDevices.getUserMedia({
            video: true
        })
        .then(function (stream) {
            const video = document.createElement('video');
            video.setAttribute('autoplay', '');
            video.srcObject = stream;
            cameraContainer.appendChild(video);
            cameraContainer.hasilFotoDiv;

            ambilFotoButton.addEventListener('click', function () {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                const imageData = canvas.toDataURL('image/png');
                imageDataInput.value = imageData;
                hasilTangkapanImg.src = imageData;
                cameraContainer.style.display = 'none';
                hasilFotoDiv.style.display = 'block';
                retakeFotoButton.style.display = 'inline-block';
                ambilFotoButton.style.display = 'none';
            });

            retakeFotoButton.addEventListener('click', function () {
                imageDataInput.value = '';
                hasilTangkapanImg.src = '';
                cameraContainer.style.display = 'inline-block';
                hasilFotoDiv.style.display = 'none';
                retakeFotoButton.style.display = 'none';
                ambilFotoButton.style.display = 'inline-block';
            });
        })
        .catch(function (err) {
            console.error('Tidak bisa mengakses kamera:', err);
        });
});