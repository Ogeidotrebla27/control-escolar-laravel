<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-md mx-auto" data-upload-url="" data-csrf-token="">
    <!-- Estado: Cámara activa -->
    <div id="camera-active" class="space-y-4">
        <div class="relative aspect-[3/4] w-full max-w-xs mx-auto bg-black rounded-lg overflow-hidden shadow-lg border-2 border-blue-900">
            <div class="absolute inset-0 border-4 border-white/60 pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-white"></div>
                <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-white"></div>
                <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-white"></div>
                <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-white"></div>
            </div>
            <video id="camera-video" class="w-full h-full object-cover" autoplay playsinline muted></video>
            <canvas id="camera-canvas" class="absolute inset-0 w-full h-full hidden"></canvas>
        </div>
        <p class="text-xs text-gray-500 text-center">Proporción tamaño infantil (3:4)</p>
        <div class="flex gap-3 justify-center">
            <button id="btn-capture" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow transition disabled:opacity-50 disabled:cursor-not-allowed">
                📸 Capturar
            </button>
            <button id="btn-switch-camera" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-4 py-2.5 rounded-lg shadow transition">
                🔄 Cambiar Cámara
            </button>
        </div>
        <div id="camera-loading" class="hidden flex justify-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>
    </div>

    <!-- Estado: Foto capturada (previsualización) -->
    <div id="camera-preview" class="hidden space-y-4">
        <div class="relative aspect-[3/4] w-full max-w-xs mx-auto bg-black rounded-lg overflow-hidden shadow-lg border-2 border-blue-900">
            <img id="preview-image" class="w-full h-full object-cover" alt="Foto capturada">
            <div class="absolute inset-0 border-4 border-green-400/60 pointer-events-none"></div>
        </div>
        <p class="text-xs text-green-600 font-semibold text-center">Foto lista para subir</p>
        <div class="flex gap-3 justify-center">
            <button id="btn-retake" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold px-4 py-2.5 rounded-lg shadow transition">
                🔄 Volver a tomar
            </button>
            <button id="btn-upload" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow transition">
                ✅ Subir Foto
            </button>
        </div>
        <!-- Subida tradicional de archivo -->
        <div class="mt-4 pt-4 border-t border-gray-100">
            <label class="block text-xs text-gray-500 font-semibold mb-2 uppercase tracking-wider">O subir archivo:</label>
            <input type="file" id="camera-file-input" accept="image/*" class="block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-blue-50 file:text-blue-700
                hover:file:bg-blue-100">
        </div>

        <input type="hidden" id="camera-photo-data" name="foto_data">
    </div>

    <!-- Estado: Error -->
    <div id="camera-error" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 text-sm text-red-700">
        <p class="font-semibold">Error al acceder a la cámara</p>
        <p id="camera-error-message" class="mt-1">No se pudo iniciar la cámara.</p>
        <button id="btn-retry-camera" class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-semibold">Reintentar</button>
    </div>

    <!-- Estado: Éxito -->
    <div id="camera-success" class="hidden bg-green-50 border border-green-200 rounded-lg p-4 text-sm text-green-700">
        <p class="font-semibold">✅ Foto guardada correctamente</p>
    </div>
</div>

<script>
    (function() {
        const video = document.getElementById('camera-video');
        const canvas = document.getElementById('camera-canvas');
        const previewImage = document.getElementById('preview-image');
        const photoDataInput = document.getElementById('camera-photo-data');

        const cameraActive = document.getElementById('camera-active');
        const cameraPreview = document.getElementById('camera-preview');
        const cameraError = document.getElementById('camera-error');
        const cameraSuccess = document.getElementById('camera-success');
        const cameraLoading = document.getElementById('camera-loading');
        const cameraErrorMessage = document.getElementById('camera-error-message');

        const btnCapture = document.getElementById('btn-capture');
        const btnSwitchCamera = document.getElementById('btn-switch-camera');
        const btnRetake = document.getElementById('btn-retake');
        const btnUpload = document.getElementById('btn-upload');
        const btnRetryCamera = document.getElementById('btn-retry-camera');

        let stream = null;
        let currentFacingMode = 'environment';
        let isCapturing = false;

        async function startCamera() {
            try {
                cameraLoading.classList.remove('hidden');
                cameraError.classList.add('hidden');

                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }

                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentFacingMode,
                        width: { ideal: 1280 },
                        height: { ideal: 1600 }
                    }
                });

                video.srcObject = stream;
                await video.play();

                cameraLoading.classList.add('hidden');
                cameraError.classList.add('hidden');
                btnCapture.disabled = false;
            } catch (err) {
                console.error('Error accediendo a la cámara:', err);
                cameraLoading.classList.add('hidden');
                cameraError.classList.remove('hidden');
                cameraErrorMessage.textContent = err.message || 'No se pudo acceder a la cámara.';
                btnCapture.disabled = true;
            }
        }

        btnSwitchCamera.addEventListener('click', () => {
            currentFacingMode = currentFacingMode === 'environment' ? 'user' : 'environment';
            startCamera();
        });

        btnCapture.addEventListener('click', () => {
            if (isCapturing) return;
            isCapturing = true;

            const ctx = canvas.getContext('2d');
            const width = 450;
            const height = 600;
            canvas.width = width;
            canvas.height = height;

            const videoWidth = video.videoWidth;
            const videoHeight = video.videoHeight;
            const videoAspect = videoWidth / videoHeight;
            const targetAspect = width / height;

            let sx, sy, sw, sh;

            if (videoAspect > targetAspect) {
                sh = videoHeight;
                sw = videoHeight * targetAspect;
                sx = (videoWidth - sw) / 2;
                sy = 0;
            } else {
                sw = videoWidth;
                sh = videoWidth / targetAspect;
                sx = 0;
                sy = (videoHeight - sh) / 2;
            }

            ctx.drawImage(video, sx, sy, sw, sh, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
            previewImage.src = dataUrl;
            photoDataInput.value = dataUrl;

            cameraActive.classList.add('hidden');
            cameraPreview.classList.remove('hidden');
            cameraSuccess.classList.add('hidden');

            isCapturing = false;
        });

        btnRetake.addEventListener('click', () => {
            cameraPreview.classList.add('hidden');
            cameraActive.classList.remove('hidden');
            photoDataInput.value = '';
            cameraSuccess.classList.add('hidden');
        });

        btnUpload.addEventListener('click', () => {
            const dataUrl = photoDataInput.value;
            if (!dataUrl) return;

            const container = document.querySelector('[data-upload-url]');
            const uploadUrl = container ? container.dataset.uploadUrl : '';
            const csrfToken = container ? container.dataset.csrfToken : '';

            if (!uploadUrl) {
                console.error('[Foto] No se encontró data-upload-url');
                alert('Error: URL de subida no configurada');
                btnUpload.disabled = false;
                btnUpload.innerHTML = '✅ Subir Foto';
                return;
            }

            btnUpload.disabled = true;
            btnUpload.innerHTML = '⏳ Subiendo...';

            fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ foto_data: dataUrl })
            })
            .then(response => response.json())
            .then(result => {
                console.log('[Foto] Respuesta:', result);
                if (result.success) {
                    cameraActive.classList.add('hidden');
                    cameraPreview.classList.add('hidden');
                    cameraSuccess.classList.remove('hidden');

                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    alert(result.message || 'Error al guardar la foto');
                    btnUpload.disabled = false;
                    btnUpload.innerHTML = '✅ Subir Foto';
                }
            })
            .catch(err => {
                console.error('[Foto] Error:', err);
                alert('Error de conexión al subir la foto');
                btnUpload.disabled = false;
                btnUpload.innerHTML = '✅ Subir Foto';
            });
        });

        // Subida tradicional de archivo
        const fileInput = document.getElementById('camera-file-input');
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                const container = document.querySelector('[data-upload-url]');
                const uploadUrl = container ? container.dataset.uploadUrl : '';
                const csrfToken = container ? container.dataset.csrfToken : '';

                if (!uploadUrl) {
                    console.error('[Foto] No se encontró data-upload-url');
                    alert('Error: URL de subida no configurada');
                    return;
                }

                const formData = new FormData();
                formData.append('foto', file);

                const btnFileUpload = this;
                btnFileUpload.disabled = true;

                fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    console.log('[Foto] Respuesta archivo:', result);
                    if (result.success) {
                        cameraActive.classList.add('hidden');
                        cameraPreview.classList.add('hidden');
                        cameraSuccess.classList.remove('hidden');

                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        alert(result.message || 'Error al guardar la foto');
                        btnFileUpload.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('[Foto] Error archivo:', err);
                    alert('Error de conexión al subir el archivo');
                    btnFileUpload.disabled = false;
                });
            });
        }

        btnRetryCamera.addEventListener('click', startCamera);

        document.addEventListener('DOMContentLoaded', startCamera);

        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    })();
</script>
