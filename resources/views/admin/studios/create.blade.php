<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Studio</title>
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
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
        }
        
        .navbar-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        
        .navbar-menu a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .navbar-menu a:hover {
            opacity: 0.8;
        }
        
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .card-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .card-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .card-header p {
            color: #666;
        }
        
        .success {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
            animation: slideDown 0.5s;
            line-height: 1.8;
            font-size: 15px;
        }
        
        .error {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.5s;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        label i {
            color: #667eea;
            margin-right: 5px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .section-title {
            color: #667eea;
            font-size: 18px;
            font-weight: 600;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .required {
            color: #e74c3c;
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            .navbar-menu {
                flex-direction: column;
                gap: 10px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <i class="fas fa-user-shield"></i> Admin Panel
    </div>
    <div class="navbar-menu">
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ url('/admin/studios/create') }}"><i class="fas fa-plus"></i> Create Studio</a>
        <a href="{{ url('/admin/studios') }}"><i class="fas fa-store"></i> Manage Studios</a>
        <a href="{{ route('admin.logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h1><i class="fas fa-store"></i> Create New Studio</h1>
            <p>Fill in the details below to create a new studio account</p>
        </div>
        
        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="success">
                <i class="fas fa-check-circle" style="font-size: 32px; display: block; margin-bottom: 15px;"></i>
                {!! session('success') !!}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if($errors->any())
            <div class="error">
                <i class="fas fa-exclamation-circle" style="font-size: 24px;"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.studios.store') }}">
            @csrf

            <div class="section-title">
                <i class="fas fa-user"></i> Owner & Studio Details
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Owner Name <span class="required">*</span></label>
                    <input type="text" name="owner_name" value="{{ old('owner_name') }}" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-store"></i> Studio Name <span class="required">*</span></label>
                    <input type="text" name="studio_name" value="{{ old('studio_name') }}" required>
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email (User ID) <span class="required">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="studio@example.com">
            </div>
            
            <div class="section-title">
                <i class="fas fa-map-marker-alt"></i> Address Details
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-home"></i> Address (At) <span class="required">*</span></label>
                <input type="text" name="address_at" value="{{ old('address_at') }}" placeholder="Village/Town" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-mail-bulk"></i> Post Office (PO)</label>
                    <input type="text" name="address_po" value="{{ old('address_po') }}">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-city"></i> District <span class="required">*</span></label>
                    <input type="text" name="district" value="{{ old('district') }}" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-map"></i> State <span class="required">*</span></label>
                    <input type="text" name="state" value="{{ old('state') }}" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-hashtag"></i> PIN Code <span class="required">*</span></label>
                    <input type="text" name="pin_code" value="{{ old('pin_code') }}" pattern="[0-9]{6}" maxlength="6" required placeholder="000000">
                </div>
            </div>
            
            <div class="section-title">
                <i class="fas fa-phone"></i> Contact Details
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fab fa-whatsapp"></i> WhatsApp Number <span class="required">*</span></label>
                    <input type="tel" name="whatsapp_no" value="{{ old('whatsapp_no') }}" pattern="[0-9]{10}" maxlength="10" required placeholder="9876543210">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Contact Number <span class="required">*</span></label>
                    <input type="tel" name="contact_no" value="{{ old('contact_no') }}" pattern="[0-9]{10}" maxlength="10" required placeholder="9876543210">
                </div>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Create Studio & Send Credentials via Email
            </button>
        </form>
    </div>
</div>

</body>
</html>
