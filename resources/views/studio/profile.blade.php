<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .card-header h2 {
            color: #333;
            font-size: 24px;
        }
        
        .success {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        input[type="tel"],
        input[type="password"] {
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
        
        input:disabled {
            background: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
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
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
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
</head>
<body>

<div class="container">

    <!-- Back to Dashboard Button -->
    <div style="margin-bottom: 30px;">
        <a href="{{ route('studio.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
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

    {{-- PROFILE UPDATE --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-user-edit"></i> Update Profile</h2>
        </div>

        <form method="POST" action="{{ route('studio.profile.update') }}">
            @csrf

            <div class="section-title">
                <i class="fas fa-user"></i> Basic Information
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Owner Name</label>
                    <input type="text" name="owner_name" value="{{ old('owner_name', $studio->owner_name) }}" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-store"></i> Studio Name</label>
                    <input type="text" name="studio_name" value="{{ old('studio_name', $studio->studio_name) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email (Login ID)</label>
                <input type="email" value="{{ $studio->email }}" disabled>
                <small style="color: #999;">Email cannot be changed</small>
            </div>

            <div class="section-title">
                <i class="fas fa-map-marker-alt"></i> Address
            </div>

            <div class="form-group">
                <label><i class="fas fa-home"></i> Address (At)</label>
                <input type="text" name="address_at" value="{{ old('address_at', $studio->address_at) }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-mail-bulk"></i> Post Office (PO)</label>
                    <input type="text" name="address_po" value="{{ old('address_po', $studio->address_po) }}">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-city"></i> District</label>
                    <input type="text" name="district" value="{{ old('district', $studio->district) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-map"></i> State</label>
                    <input type="text" name="state" value="{{ old('state', $studio->state) }}" required>
                </div>
                <div class="form-group">
">
                    <label><i class="fas fa-hashtag"></i> PIN Code</label>
                    <input type="text" name="pin_code" value="{{ old('pin_code', $studio->pin_code) }}" pattern="[0-9]{6}" maxlength="6" required>
                </div>
            </div>

            <div class="section-title">
                <i class="fas fa-phone"></i> Contact
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fab fa-whatsapp"></i> WhatsApp Number</label>
                    <input type="tel" name="whatsapp_no" value="{{ old('whatsapp_no', $studio->whatsapp_no) }}" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Contact Number</label>
                    <input type="tel" name="contact_no" value="{{ old('contact_no', $studio->contact_no) }}" pattern="[0-9]{10}" maxlength="10" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Update Profile
            </button>
        </form>
    </div>

    {{-- PASSWORD CHANGE --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-key"></i> Change Password</h2>
        </div>

        <form method="POST" action="{{ route('studio.profile.password') }}">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Current Password</label>
                <input type="password" name="current_password" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> New Password</label>
                <input type="password" name="new_password" minlength="6" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Confirm New Password</label>
                <input type="password" name="new_password_confirmation" minlength="6" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-key"></i> Change Password
            </button>
        </form>
    </div>

</div>

</body>
</html>