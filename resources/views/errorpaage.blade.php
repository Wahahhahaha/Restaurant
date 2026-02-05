<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap');

        :root {
            --beige: #fdf9f5;
            --warm-beige: #e8d5c4;
            --brown: #7a5e4b;
            --light-brown: #9c8a7d;
            --sand: #f8f4f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--beige);
            color: var(--brown);
            line-height: 1.6;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .error-container {
            text-align: center;
            max-width: 520px;
            width: 100%;
        }

        .error-icon {
            font-size: 80px;
            color: var(--warm-beige);
            margin-bottom: 24px;
        }

        .error-code {
            font-family: 'Playfair Display', serif;
            font-size: 8rem;
            font-weight: 700;
            color: var(--brown);
            margin: 0;
            line-height: 1;
            letter-spacing: -4px;
        }

        .error-message {
            font-size: 18px;
            color: var(--light-brown);
            margin: 24px 0 32px;
            line-height: 1.6;
        }

        .home-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: var(--warm-beige);
            color: var(--brown);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(232, 213, 196, 0.35);
        }

        .home-link:hover {
            background: #d9bfa5;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(232, 213, 196, 0.45);
        }

        @media (max-width: 576px) {
            .error-code {
                font-size: 6rem;
                letter-spacing: -3px;
            }
            .error-message {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <h1 class="error-code">404</h1>
        <p class="error-message">Sorry, the page you are looking for was not found.</p>
        <a href="{{ url('/home') }}" class="home-link">
            <i class="bi bi-house-door"></i> Return to Homepage
        </a>
    </div>
</body>
</html>