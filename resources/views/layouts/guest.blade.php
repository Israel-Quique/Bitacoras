<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VitácoraAGBO') }}</title>

        <!-- Bootstrap 5.3 CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome 6.4 -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        
        <style>
            /* corporate guest layout */
            @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap');

            body {
                background-color: #ecf0f1;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Open Sans', sans-serif;
                color: #4a4a4a;
            }
            .auth-container {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.1);
                padding: 36px 48px;
                max-width: 460px;
                width: 100%;
            }
            .auth-header {
                text-align: center;
                margin-bottom: 24px;
            }
            .auth-header h1 {
                font-size: 26px;
                font-weight: 700;
                color: #2c3e50;
                margin-bottom: 8px;
            }
            .auth-header p {
                color: #7f8c8d;
                font-size: 13px;
            }
            .form-label {
                font-weight: 600;
                color: #2c3e50;
                margin-bottom: 6px;
            }
            .form-control {
                border: 1px solid #bdc3c7;
                border-radius: 4px;
                padding: 10px 14px;
                font-size: 14px;
            }
            .form-control:focus {
                border-color: #3498db;
                box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            }
            .btn-login {
                background-color: #3498db;
                border: none;
                color: #fff;
                font-weight: 600;
                padding: 10px 0;
                border-radius: 4px;
                width: 100%;
                margin-top: 20px;
                transition: background-color 0.2s ease;
            }
            .btn-login:hover {
                background-color: #2980b9;
            }
            .auth-links {
                text-align: center;
                margin-top: 18px;
            }
            .auth-links a {
                color: #3498db;
                text-decoration: none;
                font-size: 13px;
            }
            .auth-links a:hover {
                text-decoration: underline;
            }
            .alert {
                border-radius: 4px;
                margin-bottom: 18px;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            {{ $slot }}
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

