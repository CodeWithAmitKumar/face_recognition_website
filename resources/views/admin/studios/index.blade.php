
@section('title', 'Manage Studios')


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@if(session('success'))
    <div class="success-message">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="error-message">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
@endif

<div class="header">
    <h1><i class="fas fa-building"></i> Manage Studios ({{ $studios->count() }})</h1>
    <a href="{{ url('/admin/studios/create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create New Studio
    </a>
</div>

@if($studios->count() > 0)
<div class="studios-table">
    <table>
        <thead>
            <tr>
                <th>Studio Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Albums</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($studios as $studio)
            <tr>
                <td class="studio-name">{{ $studio->studio_name }}</td>
                <td>
                    <i class="fas fa-envelope" style="color: #667eea; margin-right: 5px;"></i>
                    {{ $studio->email }}
                </td>
                <td>
                    <i class="fas fa-phone" style="color: #667eea; margin-right: 5px;"></i>
                    {{ $studio->contact_no }}
                </td>
                <td>
                    <span class="badge badge-albums">
                        <i class="fas fa-folder"></i> {{ $studio->album_count }} Albums
                    </span>
                </td>
                <td>
                    <label class="toggle-switch">
                        <input type="checkbox" 
                               class="status-toggle" 
                               data-id="{{ $studio->studio_id }}"
                               {{ $studio->status === 'active' ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                    <div class="status-label status-{{ $studio->status }}" 
                         id="status-label-{{ $studio->studio_id }}">
                        {{ ucfirst($studio->status) }}
                    </div>
                </td>
                <td>{{ \Carbon\Carbon::parse($studio->created_at)->format('M d, Y') }}</td>
                <td>
                    <div class="action-buttons">

                        <a href="{{ url('/admin/studios/' . $studio->studio_id . '/albums') }}" 
                           class="btn-small btn-info">
                            <i class="fas fa-eye"></i>
                        </a>


                        <!-- <a href="{{ url('/admin/studios/' . $studio->studio_id . '/edit') }}" 
                           class="btn-small btn-edit">
                            <i class="fas fa-edit"></i>
                        </a> -->

                        <a href="{{ route('admin.studios.edit', $studio->studio_id) }}"
   class="btn-small btn-edit">
    <i class="fas fa-edit"></i>
</a>


                        <button onclick="confirmDelete({{ $studio->studio_id }}, '{{ addslashes($studio->studio_name) }}', {{ $studio->album_count }})" 
                                class="btn-small btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="empty-state">
    <i class="fas fa-building"></i>
    <h3>No Studios Yet</h3>
    <p>Create your first studio to get started!</p>
    <a href="{{ url('/admin/studios/create') }}" class="btn btn-primary" style="margin-top: 30px;">
        <i class="fas fa-plus"></i> Create First Studio
    </a>
</div>
@endif

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeDeleteModal()">×</button>
        <div class="modal-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3>Delete Studio?</h3>
        <p>Are you sure you want to delete "<strong id="studioNameText"></strong>"?</p>
        <div class="warning-box">
            <strong>⚠️ Warning:</strong> This will permanently delete:
            <ul>
                <li>All customers of this studio</li>
                <li><span id="albumCount">0</span> albums</li>
                <li>All images in these albums</li>
                <li>All search logs</li>
            </ul>
            <strong>This action cannot be undone!</strong>
        </div>
        <div class="modal-actions">
            <button onclick="closeDeleteModal()" class="btn btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </button>
            <form id="deleteForm" method="POST" action="" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-confirm">
                    <i class="fas fa-trash"></i> Delete Permanently
                </button>
            </form>
        </div>
    </div>
</div>

<style>
/* COMPLETE STYLING - Exactly like your PHP reference */
* { margin: 0; padding: 0; box-sizing: border-box; }

body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }

.header {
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

.header h1 { color: #333; font-size: 28px; margin: 0; }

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
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.success-message, .error-message {
    padding: 15px 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.5s ease;
    font-size: 15px;
    transition: opacity 0.5s ease;
}

.success-message {
    background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    color: white;
}

.error-message {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.studios-table {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
}

table { width: 100%; border-collapse: collapse; }

thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

th {
    padding: 20px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
}

td {
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
}

tr:hover { background: #f8f9fa; }

.studio-name { font-weight: 600; color: #333; }

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge-albums {
    background: #e8f0ff;
    color: #667eea;
}

/* PERFECT TOGGLE SWITCH - Exactly like your PHP */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 30px;
    margin-right: 10px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ff6b6b;
    transition: .4s;
    border-radius: 30px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .toggle-slider {
    background-color: #2ecc71;
}

input:checked + .toggle-slider:before {
    transform: translateX(30px);
}

.status-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    margin-top: 5px;
    text-align: center;
}

.status-active { color: #2ecc71; }
.status-inactive { color: #ff6b6b; }

.action-buttons { display: flex; gap: 10px; }

.btn-small {
    padding: 8px 15px;
    font-size: 13px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-weight: 600;
    width: 40px;
    height: 40px;
    justify-content: center;
}

.btn-info {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
}

.btn-edit {
    background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
    color: white;
}

.btn-delete {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
}

.btn-info:hover, .btn-edit:hover, .btn-delete:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* MODAL & EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 80px;
    margin-bottom: 20px;
    opacity: 0.3;
    color: #667eea;
}

.empty-state h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #666;
}

.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    padding: 40px;
    border-radius: 20px;
    text-align: center;
    max-width: 500px;
    margin: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: zoomIn 0.3s ease;
    position: relative;
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.modal-icon {
    font-size: 60px;
    margin-bottom: 20px;
    color: #ff6b6b;
}

.modal-content h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 15px;
}

.modal-content p {
    color: #666;
    margin-bottom: 20px;
    font-size: 16px;
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #f0f0f0;
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    color: #666;
    transition: all 0.3s ease;
}

.close-btn:hover {
    background: #e0e0e0;
    transform: rotate(90deg);
}

.modal-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.btn-cancel {
    background: #e0e0e0;
    color: #666;
}

.btn-confirm {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
}

.btn-cancel:hover, .btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.warning-box {
    background: #fff3cd;
    padding: 15px;
    border-radius: 10px;
    margin: 15px 0;
    color: #856404;
    font-size: 14px;
    text-align: left;
}

.warning-box ul { margin: 10px 0 10px 30px; }

@media (max-width: 768px) {
    .studios-table { overflow-x: auto; }
    table { min-width: 900px; }
}
</style>

<script>
let deleteStudioId = null;

document.querySelectorAll('.status-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const studioId = this.dataset.id;
        const wasChecked = !this.checked;
        
        fetch("{{ route('admin.studios.toggle') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ studio_id: studioId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const statusLabel = document.getElementById('status-label-' + studioId);
                statusLabel.textContent = data.status;
                statusLabel.className = 'status-label status-' + data.status;
                showNotification('Studio status updated successfully!');
            } else {
                this.checked = wasChecked;
            }
        })
        .catch(() => {
            this.checked = wasChecked;
        });
    });
});

function confirmDelete(studioId, studioName, albumCount) {
    deleteStudioId = studioId;
    document.getElementById('studioNameText').textContent = studioName;
    document.getElementById('albumCount').textContent = albumCount;
    document.getElementById('deleteForm').action = "{{ url('/admin/studios') }}/" + studioId;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

window.onclick = function(event) {
    if (event.target.id === 'deleteModal') closeDeleteModal();
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') closeDeleteModal();
});

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.remove(), 3000);
}

// Auto-hide session messages
document.addEventListener('DOMContentLoaded', function() {
    const success = document.querySelector('.success-message');
    if (success) {
        setTimeout(() => {
            success.style.opacity = '0';
            setTimeout(() => {
                success.remove();
            }, 500);
        }, 3000);
    }

    const error = document.querySelector('.error-message');
    if (error) {
        setTimeout(() => {
            error.style.opacity = '0';
            setTimeout(() => {
                error.remove();
            }, 500);
        }, 3000);
    }
});
</script>

<style>
@keyframes slideIn {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
}
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 9999;
    animation: slideIn 0.5s ease;
    font-weight: 500;
}
</style>