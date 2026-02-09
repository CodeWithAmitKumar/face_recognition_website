{{-- resources/views/studio/albums/upload_images.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Upload Images - {{ $album->album_name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #333;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .navbar-brand i {
            font-size: 1.75rem;
        }

        .navbar-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-links a:hover {
            opacity: 0.8;
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Album Header */
        .album-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .album-header h1 {
            font-size: 28px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .album-stats {
            display: flex;
            gap: 20px;
            color: #666;
            font-size: 14px;
        }

        .album-stats span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .album-stats i {
            color: #667eea;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
        }

        .alert-error {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }

        /* QR Code Section */
        .qr-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 15px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .qr-section h3 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .qr-code-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .qr-code-container img {
            width: 200px;
            height: 200px;
        }

        .qr-link {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            word-break: break-all;
            font-size: 0.95rem;
        }

        .qr-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .qr-btn {
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            background: white;
            color: #667eea;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .qr-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }

        /* Upload Card */
        .upload-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .upload-card h2 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Drag & Drop Zone */
        .drop-zone {
            border: 3px dashed #e0e0e0;
            border-radius: 15px;
            padding: 60px 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: #667eea;
            background: #f0f4ff;
            transform: scale(1.02);
        }

        .drop-zone-icon {
            font-size: 60px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .drop-zone-text {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .drop-zone-hint {
            font-size: 16px;
            color: #666;
        }

        .drop-zone input[type="file"] {
            display: none;
        }

        /* File Preview */
        .file-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }

        .file-preview-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            background: #fff;
        }

        .file-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-preview-item .remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.9);
            border: none;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .file-preview-item:hover .remove-btn {
            opacity: 1;
        }

        /* Upload Button */
        .upload-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .upload-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .upload-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Existing Images */
        .images-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .images-section h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .image-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .image-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .image-card .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            padding: 15px;
            opacity: 0;
            transition: 0.3s;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
        }

        .image-card:hover .overlay {
            opacity: 1;
        }

        .image-date {
            color: white;
            font-size: 12px;
        }

        .overlay-actions {
            display: flex;
            gap: 0.5rem;
        }

        .overlay-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .overlay-btn:hover {
            transform: scale(1.1);
        }

        .overlay-btn.view {
            background: rgba(59, 130, 246, 0.9);
            color: #fff;
        }

        .overlay-btn.delete {
            background: rgba(239, 68, 68, 0.9);
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: rgba(16, 185, 129, 0.95);
            color: #fff;
            border-radius: 10px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 9999;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 15px;
            }

            .album-header {
                flex-direction: column;
                text-align: center;
            }

            .images-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .qr-code-container img {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('studio.dashboard') }}" class="navbar-brand">
            <i class="fas fa-camera"></i>
            <span>Studio Dashboard</span>
        </a>
        <div class="navbar-links">
            <a href="{{ route('studio.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            @if($album->shareable_link)
            <a href="{{  route('studio.albums.index') }}" >
                <i class="fas fa-eye"></i>
                <span>View Album</span>
            </a>
            @endif
        </div>
    </nav>

    <div class="container">
        <!-- Album Header -->
        <div class="album-header">
            <div>
                <h1><i class="fas fa-folder-open"></i> {{ $album->album_name }}</h1>
                <div class="album-stats">
                    <span><i class="fas fa-images"></i> {{ $images->count() }} photos</span>
                    <span><i class="fas fa-calendar"></i> Created {{ date('M d, Y', strtotime($album->created_at)) }}</span>
                </div>
            
        </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

      <!-- QR Code Section -->
@if(!empty($album->qr_code))
<div class="qr-section">
    <h3>
        <i class="fas fa-qrcode"></i> Share This Album
    </h3>

    <div class="qr-code-container">
        <img
            src="{{ asset('storage/' . $album->qr_code) }}"
            alt="Album QR Code"
            loading="lazy"
        >
    </div>

    <!-- <div class="qr-link">
        <input
            type="text"
            id="albumShareLink"
            value="{{ $album->shareable_link }}"
            readonly
            onclick="this.select()"
        >
    </div> -->

    <div class="qr-actions">
        <button type="button" class="qr-btn" onclick="copyAlbumLink()">
            <i class="fas fa-copy"></i> Copy Link
        </button>

        <a
            href="{{ asset('storage/' . $album->qr_code) }}"
            download="album-{{ $album->album_id }}-qr.png"
            class="qr-btn"
        >
            <i class="fas fa-download"></i> Download QR
        </a>
    </div>
</div>
@endif

        <!-- Upload Card -->
        <div class="upload-card">
            <h2><i class="fas fa-cloud-upload-alt"></i> Upload Photos</h2>

            <form action="{{ route('studio.albums.upload.images', $album->album_id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf

                <div class="drop-zone" id="dropZone">
                    <div class="drop-zone-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <p class="drop-zone-text">Click to select or drag & drop photos</p>
                    <p class="drop-zone-hint">JPG, JPEG, PNG, GIF • Max 5MB per file • Multiple files allowed</p>
                    <input type="file" name="images[]" id="fileInput" multiple accept="image/jpeg,image/jpg,image/png,image/gif">
                </div>

                <div class="file-preview" id="filePreview"></div>

                <button type="submit" class="upload-btn" id="uploadBtn" disabled>
                    <i class="fas fa-upload"></i>
                    <span>Upload Photos</span>
                </button>
            </form>
        </div>

        <!-- Existing Images -->
        <div class="images-section">
            <h2><i class="fas fa-images"></i> Album Photos ({{ $images->count() }})</h2>

            @if($images->count() > 0)
                <div class="images-grid">
                    @foreach($images as $image)
                        <div class="image-card">
                            <img src="{{ asset('storage/albums/' . $album->album_id . '/' . $image->image_path) }}" alt="Image">
                            <div class="overlay">
                                <div class="image-date">
                                    <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($image->uploaded_at)->format('M d, Y') }}
                                </div>
                                <div class="overlay-actions">
                                    <a href="{{ asset('storage/albums/' . $album->album_id . '/' . $image->image_path) }}" target="_blank" class="overlay-btn view">
                                        <i class="fas fa-expand"></i>
                                    </a>
                                    <form action="{{ route('studio.albums.images.destroy', $image->image_id
) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="overlay-btn delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-image"></i>
                    <h3>No Photos Yet</h3>
                    <p>Upload photos to this album to get started!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <i class="fas fa-check"></i>
        <span id="toastMessage">Link copied!</span>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');
        const uploadBtn = document.getElementById('uploadBtn');
        const uploadForm = document.getElementById('uploadForm');

        let selectedFiles = [];

        dropZone.addEventListener('click', () => fileInput.click());

        ['dragenter', 'dragover'].forEach(event => {
            dropZone.addEventListener(event, (e) => {
                e.preventDefault();
                dropZone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(event => {
            dropZone.addEventListener(event, (e) => {
                e.preventDefault();
                dropZone.classList.remove('dragover');
            });
        });

        dropZone.addEventListener('drop', (e) => {
            const files = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
            addFiles(files);
        });

        fileInput.addEventListener('change', () => {
            const files = Array.from(fileInput.files);
            addFiles(files);
        });

        function addFiles(files) {
            files.forEach(file => {
                // Allow any size - server will auto-resize images over 5MB
                if (!selectedFiles.some(f => f.name === file.name && f.size === file.size)) {
                    selectedFiles.push(file);
                }
            });
            updatePreview();
            updateFileInput();
        }

        function updatePreview() {
            filePreview.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'file-preview-item';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);

                const removeBtn = document.createElement('button');
                removeBtn.className = 'remove-btn';
                removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                removeBtn.onclick = (e) => {
                    e.stopPropagation();
                    selectedFiles.splice(index, 1);
                    updatePreview();
                    updateFileInput();
                };

                div.appendChild(img);
                div.appendChild(removeBtn);
                filePreview.appendChild(div);
            });

            uploadBtn.disabled = selectedFiles.length === 0;
        }

        function updateFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            fileInput.files = dt.files;
        }

        uploadForm.addEventListener('submit', function(e) {
            if (selectedFiles.length === 0) {
                e.preventDefault();
                return;
            }
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
        });

        function copyAlbumLink() {
            const url = "{{ $album->shareable_link ?? '' }}";
            if (!url) {
                showToast('No shareable link available yet', 'error');
                return;
            }
            
            navigator.clipboard.writeText(url).then(() => {
                showToast('Album link copied to clipboard!');
            }).catch(() => {
                showToast('Failed to copy link', 'error');
            });
        }

        function confirmDelete() {
            return confirm('Are you sure you want to delete this image? This action cannot be undone.');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');

            toastMessage.textContent = message;
            toast.style.background = type === 'error' ? 'rgba(239, 68, 68, 0.95)' : 'rgba(16, 185, 129, 0.95)';
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    
</body>
</html>