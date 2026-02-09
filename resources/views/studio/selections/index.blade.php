@php
    $stats = $stats ?? (object) [
        'total_submitted' => 0,
        'pending_approval' => 0,
        'approved' => 0,
    ];
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f6fa;
    }
    
    .container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 0 20px;
    }
    
    .page-header {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .page-header h1 {
        color: #333;
        font-size: 32px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .page-header p {
        color: #666;
        font-size: 16px;
    }
    
    .info-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .info-box i {
        font-size: 32px;
    }
    
    .info-box-content h3 {
        font-size: 18px;
        margin-bottom: 5px;
    }
    
    .info-box-content p {
        font-size: 14px;
        opacity: 0.9;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
    }
    
    .stat-icon.total { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-icon.pending { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); }
    .stat-icon.approved { background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); }
    
    .stat-details h3 {
        color: #333;
        font-size: 32px;
        margin-bottom: 5px;
    }
    
    .stat-details p {
        color: #666;
        font-size: 14px;
    }
    
    .success {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.5s ease;
    }
    
    .error {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .albums-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }
    
    .album-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
    }
    
    .album-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .album-cover {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
    }
    
    .album-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    
    .status-submitted {
        background: #f39c12;
        color: white;
    }
    
    .status-approved {
        background: #2ecc71;
        color: white;
    }
    
    .album-info {
        padding: 25px;
    }
    
    .album-title {
        color: #333;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .customer-info {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .customer-info p {
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .selection-stats {
        display: flex;
        gap: 20px;
        padding: 15px 0;
        border-top: 1px solid #e0e0e0;
        border-bottom: 1px solid #e0e0e0;
        margin: 15px 0;
    }
    
    .stat-item {
        flex: 1;
        text-align: center;
    }
    
    .stat-item .number {
        font-size: 24px;
        font-weight: 700;
        color: #667eea;
    }
    
    .stat-item .label {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
    }
    
    .btn {
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
        border: none;
        cursor: pointer;
        font-size: 14px;
        width: 100%;
        justify-content: center;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        color: white;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
    }
    
    .btn-info {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
    }
    
    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }
    
    .empty-state {
        background: white;
        padding: 80px 40px;
        border-radius: 15px;
        text-align: center;
        color: #999;
    }
    
    .empty-state i {
        font-size: 80px;
        margin-bottom: 20px;
        opacity: 0.3;
    }
    
    .empty-state h3 {
        font-size: 24px;
        margin-bottom: 10px;
    }
    
    @media (max-width: 768px) {
        .albums-grid {
            grid-template-columns: 1fr;
        }
    }
     /* Back button style */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 73, 94, 0.4);
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
</style>

<div class="container">
    <!-- Back to Dashboard Button -->
    <div style="margin-bottom: 30px;">
        <a href="{{ route('studio.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    <div class="page-header">
        <h1><i class="fas fa-heart"></i> Customer Photo Selections</h1>
        <p>Review and approve customer's favorite photos. Non-selected photos will be removed.</p>
    </div>

    <div class="info-box">
        <i class="fas fa-info-circle"></i>
        <div class="info-box-content">
            <h3>How it works</h3>
            <p>Customers select their favorite photos. When you approve, <strong>only selected photos are kept</strong> and all others are permanently deleted from the album.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            <i class="fas fa-check-circle" style="font-size: 24px;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            <i class="fas fa-exclamation-circle" style="font-size: 24px;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $stats->total_submitted }}</h3>
                <p>Total Submissions</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $stats->pending_approval }}</h3>
                <p>Pending Approval</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon approved">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $stats->approved }}</h3>
                <p>Approved</p>
            </div>
        </div>
    </div>

    @if($albums->count())
        <div class="albums-grid">
            @foreach($albums as $album)
                <div class="album-card">
                    <div class="album-cover">
                        <img src="{{ asset('uploads/covers/'.$album->cover_image) }}" 
                             alt="{{ $album->album_name }}">

                        <div class="status-badge {{ $album->selection_status === 'submitted' ? 'status-submitted' : 'status-approved' }}">
                            {{ $album->selection_status === 'submitted' ? '⏳ Pending Approval' : '✓ Approved' }}
                        </div>
                    </div>

                    <div class="album-info">
                        <h3 class="album-title">{{ $album->album_name }}</h3>

                        <div class="customer-info">
                            <p><i class="fas fa-user"></i> {{ $album->customer_name }}</p>
                            <p><i class="fas fa-envelope"></i> {{ $album->customer_email }}</p>
                            <p><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($album->created_at)->format('M d, Y') }}</p>
                        </div>

                        <div class="selection-stats">
                            <div class="stat-item">
                                <div class="number">{{ $album->selected_count }}</div>
                                <div class="label">Selected</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">{{ $album->total_photos - $album->selected_count }}</div>
                                <div class="label">To Remove</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">{{ $album->total_photos }}</div>
                                <div class="label">Total</div>
                            </div>
                        </div>

                        @if($album->selection_status === 'submitted')
                            <form method="POST"
                                  action="{{ route('studio.selections.approve', $album->album_id) }}"
                                  onsubmit="return confirm('⚠️ Approve selection?\n\n✓ Keep: {{ $album->selected_count }} photo(s)\n✗ Delete: {{ $album->total_photos - $album->selected_count }} photo(s)\n\nThis cannot be undone!');">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Approve Selection
                                </button>
                            </form>
                        @else
                            <a href="{{ route('studio.albums.upload.form', $album->album_id) }}"
                               class="btn btn-info">
                                <i class="fas fa-folder-open"></i> View Album
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-heart-broken"></i>
            <h3>No Submissions Yet</h3>
            <p>No customers have submitted their photo selections.</p>
        </div>
    @endif
</div>