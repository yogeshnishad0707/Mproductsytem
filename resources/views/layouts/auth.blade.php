<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Medical Product System')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Auth Card Split Layout */
        .auth-card-split {
            display: flex;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            min-height: 600px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Side (Left) */
        .form-side {
            flex: 1;
            padding: 50px;
            display: flex;
            align-items: center;
            background: white;
        }

        .form-content {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Logo Section */
        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-badge {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Welcome Section */
        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .welcome-subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }

        /* Form Labels */
        .form-label-custom {
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }

        /* Form Inputs */
        .form-control-custom {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #1e293b;
        }

        .form-control-custom::placeholder {
            color: #94a3b8;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        }

        .form-control-custom.is-invalid {
            border-color: #ef4444;
        }

        /* Forgot Password Link */
        .forgot-link {
            font-size: 14px;
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #0284c7;
        }

        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Divider */
        .divider-section {
            position: relative;
            text-align: center;
            margin: 20px 0;
        }

        .divider-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e2e8f0;
        }

        .divider-text {
            position: relative;
            background: white;
            padding: 0 16px;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
        }

        /* Google Button */
        .btn-google {
            width: 100%;
            padding: 12px;
            background: white;
            color: #334155;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-google:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        /* Register Text */
        .register-text {
            font-size: 14px;
            color: #64748b;
        }

        .register-link {
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link:hover {
            color: #0284c7;
        }

        /* Image Side (Right) */
        .image-side {
            flex: 1;
            position: relative;
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            overflow: hidden;
        }

        .side-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.8) 0%, rgba(37, 99, 235, 0.8) 100%);
            z-index: 1;
        }

        .image-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            text-align: center;
        }

        .stethoscope-icon {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: float 3s ease-in-out infinite;
        }

        .stethoscope-icon i {
            font-size: 50px;
            color: white;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Invalid Feedback */
        .invalid-feedback {
            font-size: 13px;
            color: #ef4444;
            margin-top: 6px;
        }

        /* Loading Spinner */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .auth-card-split {
                flex-direction: column;
            }

            .image-side {
                min-height: 250px;
                order: -1;
            }

            .form-side {
                padding: 40px 30px;
            }
        }

        @media (max-width: 576px) {
            .form-side {
                padding: 30px 20px;
            }

            .welcome-title {
                font-size: 24px;
            }

            .auth-card-split {
                border-radius: 16px;
                margin: 10px;
            }

            .logo-text {
                font-size: 20px;
            }

            .stethoscope-icon {
                width: 90px;
                height: 90px;
            }

            .stethoscope-icon i {
                font-size: 40px;
            }
        }

        /* Container */
        .container {
            max-width: 1200px;
            padding: 0 15px;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>
