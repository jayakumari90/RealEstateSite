<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NestVault')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        input:focus, select:focus { outline: none; }
        .input-field {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            font-size: 14px;
            color: #1a1a2e;
            background: #FAFAFA;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }
        .input-field:focus {
            border-color: #7C3AED;
            box-shadow: 0 0 0 3px rgba(124,58,237,0.08);
            background: #fff;
        }
        .input-field::placeholder { color: #9CA3AF; }
        .btn-primary {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            color: white;
            font-weight: 800;
            font-size: 15px;
            background: linear-gradient(135deg, #7C3AED, #6D28D9);
            transition: opacity 0.2s, transform 0.1s;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }
        .btn-primary:hover { opacity: 0.92; }
        .btn-primary:active { transform: scale(0.98); }
        .strength-bar { height: 3px; border-radius: 2px; transition: width 0.3s, background 0.3s; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
