<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Find Your Photos - {{ $album->album_name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 50px auto;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .header-icon {
            font-size: 70px;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 15px;
        }
        
        .album-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .studio-name {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .upload-section {
            max-width: 600px;
            margin: 0 auto 50px;
        }
        
        .preview-container {
            display: none;
            margin-bottom: 30px;
            text-align: center;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .preview-container.active {
            display: block;
        }
        
        .preview-header {
            font-size: 18px;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .preview-image-wrapper {
            position: relative;
            display: inline-block;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        #previewImage {
            max-width: 100%;
            max-height: 400px;
            display: block;
            border-radius: 15px;
        }
        
        .remove-preview-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        
        .remove-preview-btn:hover {
            background: #c0392b;
            transform: scale(1.1);
        }
        
        .preview-filename {
            margin-top: 15px;
            padding: 10px 20px;
            background: #f8f9fa;
            border-radius: 20px;
            color: #666;
            font-size: 14px;
            display: inline-block;
        }
        
        .upload-container {
            position: relative;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            transition: all 0.3s ease;
            border: 4px dashed rgba(255,255,255,0.5);
        }
        
        .upload-container:hover {
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
            border-color: white;
        }
        
        .upload-container.dragover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            border-color: white;
        }
        
        .file-input-wrapper {
            position: relative;
            cursor: pointer;
            display: block;
        }
        
        input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            cursor: pointer;
        }
        
        .upload-icon {
            font-size: 80px;
            color: white;
            margin-bottom: 20px;
        }
        
        .upload-text {
            color: white;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .upload-subtext {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            margin-bottom: 25px;
        }
        
        .btn-search {
            width: 100%;
            padding: 18px;
            background: white;
            color: #667eea;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-search:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 25px rgba(0,0,0,0.3);
        }
        
        .btn-search:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .error {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 16px;
            box-shadow: 0 5px 20px rgba(255, 107, 107, 0.4);
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .results-section {
            margin-top: 50px;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .results-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            border-radius: 15px;
            color: white;
        }
        
        .results-header h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .results-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .download-all-btn {
            margin-top: 15px;
            padding: 12px 30px;
            background: white;
            color: #27ae60;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .download-all-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .result-card {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: zoomIn 0.5s ease;
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .result-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }
        
        .result-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }
        
        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .result-card:hover .image-overlay {
            opacity: 1;
        }
        
        .match-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        
        .download-btn {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: white;
            color: #667eea;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            opacity: 0;
            transform: translateY(10px);
        }
        
        .result-card:hover .download-btn {
            opacity: 1;
            transform: translateY(0);
        }
        
        .download-btn:hover {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }
        
        .no-match {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 20px;
        }
        
        .no-match-icon {
            font-size: 100px;
            margin-bottom: 25px;
            opacity: 0.3;
        }
        
        .no-match h3 {
            font-size: 28px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .no-match p {
            font-size: 16px;
            color: #999;
            line-height: 1.6;
        }
        
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            flex-direction: column;
        }
        
        .loading.active {
            display: flex;
        }
        
        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: white;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 600;
        }

        #cameraMode video {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
                margin: 20px auto;
            }
            h1 {
                font-size: 28px;
            }
            .results-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="loading" id="loading">
        <div class="spinner"></div>
        <div class="loading-text">Searching for your face...</div>
    </div>
    
    <div class="container">
        <div class="header">
            <div class="header-icon">🔍</div>
            <h1>Find Your Photos</h1>
            <div class="album-badge">
                <i class="fas fa-folder-open"></i> {{ $album->album_name }}
            </div>
            <div class="studio-name">
                <i class="fas fa-camera"></i> {{ $album->studio_name }}
            </div>
        </div>
        
        <div class="upload-section">
            <div class="preview-container" id="previewContainer">
                <div class="preview-header">
                    <i class="fas fa-eye"></i> Preview
                </div>
                <div class="preview-image-wrapper">
                    <img id="previewImage" src="" alt="Preview">
                    <button type="button" class="remove-preview-btn" onclick="removePreview()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="preview-filename" id="previewFilename"></div>
            </div>
            
            <form method="POST" 
                  action="{{ route('user.search.run', ['album' => $album->album_id]) }}" 
                  enctype="multipart/form-data" 
                  id="searchForm">
                @csrf

                <div style="text-align:center; margin-bottom:20px;">
                    <button type="button" onclick="useCamera()" class="btn-search" style="width:auto; padding:10px 20px; margin-right:10px;">
                        <i class="fas fa-video"></i> Use Camera
                    </button>
                    <button type="button" onclick="useFileUpload()" class="btn-search" style="width:auto; padding:10px 20px;">
                        <i class="fas fa-upload"></i> Upload Image
                    </button>
                </div>

                <div id="cameraMode" style="display:none; text-align:center; margin-bottom:30px;">
                    <video id="cameraVideo" autoplay playsinline></video>
                    <br><br>
                    <button type="button" onclick="captureFromCamera()" class="btn-search" style="width:auto; padding:10px 25px;">
                        <i class="fas fa-camera"></i> Capture Photo
                    </button>
                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                </div>

                <div class="upload-container" id="uploadContainer">
                    <label class="file-input-wrapper">
                        <input type="file" id="user_photo" name="user_photo" accept="image/*" onchange="handleFileSelect(event)">
                        <div class="upload-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div class="upload-text">Upload Your Photo</div>
                        <div class="upload-subtext">Click or drag & drop your photo here</div>
                    </label>
                </div>

                <button type="submit" class="btn-search" id="submitBtn" disabled>
                    <i class="fas fa-search"></i> Search for Matches
                </button>
            </form>
        </div>
        
        @if($searched && $error)
            <div class="error">
                <i class="fas fa-exclamation-triangle" style="font-size: 24px;"></i>
                <span>{{ $error }}</span>
            </div>
        @endif

        @if($searched && !$error)
            @if(count($matches) > 0)
                <div class="results-section">
                    <div class="results-header">
                        <h2><i class="fas fa-check-circle"></i> Match Found!</h2>
                        <p>We found {{ count($matches) }} photo{{ count($matches) > 1 ? 's' : '' }} with your face</p>
                        <button onclick="downloadAll()" class="download-all-btn">
                            <i class="fas fa-download"></i> Download All ({{ count($matches) }})
                        </button>
                    </div>
                    <div class="results-grid">
                        @foreach($matches as $index => $match)
                            <div class="result-card" style="animation-delay: {{ $index * 0.1 }}s">
                                <img src="{{ asset('storage/albums/'.$album->album_id.'/'.$match) }}" 
                                     alt="Match {{ $index + 1 }}" 
                                     class="match-image">
                                <div class="image-overlay"></div>
                                <div class="match-badge">
                                    <i class="fas fa-check"></i> Match {{ $index + 1 }}
                                </div>
                                <a href="{{ asset('storage/albums/'.$album->album_id.'/'.$match) }}" 
                                   download 
                                   class="download-btn"
                                   title="Download Image">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="no-match">
                    <div class="no-match-icon">😔</div>
                    <h3>No Matching Photos Found</h3>
                    <p>We couldn't find any photos with your face in this album.<br>Try uploading or capturing a different photo with a clear view of your face.</p>
                </div>
            @endif
        @endif
    </div>

    <script>
        let selectedBlob = null;
        let previewUrl = null;
        let cameraStream = null;

        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const previewFilename = document.getElementById('previewFilename');
        const submitBtn = document.getElementById('submitBtn');
        const loading = document.getElementById('loading');
        const form = document.getElementById('searchForm');
        const fileInput = document.getElementById('user_photo');
        const uploadContainer = document.getElementById('uploadContainer');
        const cameraMode = document.getElementById('cameraMode');
        const video = document.getElementById('cameraVideo');
        const canvas = document.getElementById('cameraCanvas');

        function showPreview(blob, filename) {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(blob);
            previewImage.src = previewUrl;
            previewFilename.innerHTML = '<i class="fas fa-file-image"></i> ' + filename;
            previewContainer.classList.add('active');
            submitBtn.disabled = false;
        }

        function removePreview() {
            selectedBlob = null;
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }
            previewImage.src = '';
            previewFilename.innerHTML = '';
            previewContainer.classList.remove('active');
            submitBtn.disabled = true;
            fileInput.value = '';
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith('image/')) {
                selectedBlob = file;
                showPreview(file, file.name);
            } else {
                alert('Please select a valid image file!');
                removePreview();
            }
        }

        function captureFromCamera() {
            if (!cameraStream) {
                alert('Camera not active');
                return;
            }
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);
            canvas.toBlob(blob => {
                if (blob) {
                    selectedBlob = blob;
                    showPreview(blob, 'Captured from camera');
                }
            }, 'image/jpeg', 0.95);
        }

        function useCamera() {
            cameraMode.style.display = 'block';
            uploadContainer.style.display = 'none';
            removePreview();
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
                    .then(stream => {
                        cameraStream = stream;
                        video.srcObject = stream;
                    })
                    .catch(err => {
                        alert('Cannot access camera: ' + err.message);
                        useFileUpload();
                    });
            } else {
                alert('Camera not supported');
                useFileUpload();
            }
        }

        function useFileUpload() {
            cameraMode.style.display = 'none';
            uploadContainer.style.display = 'block';
            removePreview();
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
                video.srcObject = null;
            }
        }

        // Drag & drop
        uploadContainer.addEventListener('dragover', e => {
            e.preventDefault();
            e.stopPropagation();
            uploadContainer.classList.add('dragover');
        });
        uploadContainer.addEventListener('dragleave', e => {
            e.preventDefault();
            e.stopPropagation();
            uploadContainer.classList.remove('dragover');
        });
        uploadContainer.addEventListener('drop', e => {
            e.preventDefault();
            e.stopPropagation();
            uploadContainer.classList.remove('dragover');
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect({ target: { files: e.dataTransfer.files } });
            }
        });

        // Prevent default drag behaviors
        document.addEventListener('dragover', e => e.preventDefault());
        document.addEventListener('drop', e => e.preventDefault());

        // Form submit with AJAX-style replace
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!selectedBlob) {
                alert('Please select or capture a photo first!');
                return;
            }
            loading.classList.add('active');

            const formData = new FormData();
            formData.append('user_photo', selectedBlob, selectedBlob.name || 'photo.jpg');

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(html => {
                document.open();
                document.write(html);
                document.close();
                window.scrollTo(0, 0);
            })
            .catch(err => {
                loading.classList.remove('active');
                alert('Error: ' + err.message);
            });
        });

        function downloadAll() {
            const images = document.querySelectorAll('.match-image');
            images.forEach((img, index) => {
                setTimeout(() => {
                    const link = document.createElement('a');
                    link.href = img.src;
                    link.download = 'photo_' + (index + 1) + '.jpg';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }, index * 300);
            });
        }

        // Start in upload mode by default
        useFileUpload();
    </script>
</body>
</html>