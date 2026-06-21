<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register – Cabs24</title>
  <meta name="description" content="Create an account to book your next ride." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('cabx/style.css') }}" />
  
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="{{ asset('manifest.json') }}" />
  <meta name="theme-color" content="#f5c518" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="apple-mobile-web-app-title" content="Cabs24" />
  <link rel="apple-touch-icon" href="{{ asset('pwa/icon-192x192.png') }}" />
  <meta name="mobile-web-app-capable" content="yes" />
<style>
.auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    padding: 100px 20px;
}
.auth-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 500px;
    padding: 40px;
    text-align: center;
}
.auth-logo {
    font-size: 2rem;
    font-weight: 900;
    color: var(--primary);
    margin-bottom: 5px;
}
.auth-logo span { color: var(--text-dark); }
.auth-desc { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 30px; }
.auth-group {
    margin-bottom: 20px;
    text-align: left;
}
.auth-group label {
    display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;
}
.auth-group input {
    width: 100%; padding: 12px 16px; font-size: 0.95rem; border: 1.5px solid var(--border);
    border-radius: 8px; font-family: var(--font); color: var(--text-dark); background: var(--bg-light); transition: 0.3s;
}
.auth-group input:focus { border-color: var(--primary); outline: none; }
.auth-btn {
    width: 100%; padding: 14px; font-size: 1rem; font-weight: 700; color: #1a1a2e;
    background: var(--primary); border: none; border-radius: 8px; cursor: pointer; transition: 0.3s;
}
.auth-btn:hover { background: #e0b100; }
.auth-footer { margin-top: 25px; font-size: 0.9rem; color: var(--text-muted); }
.auth-footer a { color: var(--primary); font-weight: 600; text-decoration: none; }
.auth-error { background: rgba(239,68,68,0.1); color: #dc2626; padding: 10px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px; text-align: left; border: 1px solid rgba(239,68,68,0.25);}
.auth-row { display: flex; gap: 15px; }
.auth-row .auth-group { flex: 1; }

@media (max-width: 576px) {
    .auth-row {
        flex-direction: column;
        gap: 0;
    }
    .auth-card {
        padding: 30px 20px;
    }
    .auth-wrapper {
        padding: 80px 15px;
    }
}
</style>
</head>
<body>

<nav id="navbar" class="scrolled">
  <div class="container nav-inner">
    <a href="{{ route('home') }}" class="nav-logo">CAB<span>X</span></a>
    <ul class="nav-menu">
      <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
    </ul>
    <div class="nav-actions">
      <a href="{{ route('login') }}" class="btn-outline" style="padding: 8px 16px; font-size: 0.85rem;"><i class="fas fa-lock"></i> Admin/Driver</a>
    </div>
  </div>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">CAB<span>X</span></div>
        <p class="auth-desc">Create your account to start booking rides instantly.</p>

        @if($errors->any())
            <div class="auth-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('traveller.register.submit') }}" method="POST">
            @csrf
            <div class="auth-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe" autofocus>
            </div>
            
            <div class="auth-row">
                <div class="auth-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com">
                </div>
                <div class="auth-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="e.g. 9876543210">
                </div>
            </div>

            <div class="auth-row">
                <div class="auth-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Minimum 6 chars">
                </div>
                <div class="auth-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Retype password">
                </div>
            </div>
            
            <button type="submit" class="auth-btn">Register</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="{{ route('traveller.login') }}">Login here</a>
        </div>
    </div>
</div>

<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('/sw.js');
    });
  }
</script>
</body>
</html>
