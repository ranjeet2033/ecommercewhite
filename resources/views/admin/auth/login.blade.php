<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign In — {{ $brand['name'] }}</title>
    <link rel="icon" href="{{ $brand['favicon'] }}">
    <link rel="shortcut icon" href="{{ $brand['favicon'] }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b0f19;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.18), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(56, 189, 248, 0.14), transparent 45%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            background: rgba(17, 24, 39, 0.88);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.25rem;
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #38bdf8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.1rem;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
        }
        .brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: 0.06em;
            color: #f8fafc;
        }
        .form-control {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.22);
            color: #f8fafc;
            padding: 0.72rem 0.95rem;
            border-radius: 8px;
        }
        .form-control:focus {
            background-color: #0f172a;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
            color: #f8fafc;
        }
        .input-group-text {
            background-color: #0b0f19;
            border-color: rgba(148, 163, 184, 0.22);
            color: #94a3b8;
        }
        .btn-admin-signin {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 0.78rem;
            border-radius: 8px;
            letter-spacing: 0.03em;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-admin-signin:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.4);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-pill">
                <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" style="width: 34px; height: 34px; object-fit: contain; border-radius: 50%;">
                <span class="brand-title">{{ $brand['name'] }}</span>
            </div>
            <h4 class="fw-bold mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">Admin Command Center</h4>
            <p class="text-secondary small mb-0">{{ $brand['full_name'] }} (<span class="text-info">{{ $brand['domain'] }}</span>) • {{ $brand['tagline'] }}</p>
        </div>
        
        @if($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-20 text-danger rounded-3 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">Admin Email</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" value="{{ old('email') }}" placeholder="admin@{{ $brand['domain'] }}" required autofocus>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-secondary" for="remember">Keep me signed in</label>
                </div>
            </div>
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-admin-signin">
                    Sign In to Dashboard <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </form>

        <div class="text-center pt-2 border-top border-secondary border-opacity-25">
            <a href="{{ route('home') }}" class="text-decoration-none small text-info"><i class="fas fa-arrow-left me-1"></i> Back to {{ $brand['name'] }} Storefront</a>
        </div>
    </div>
</body>
</html>
