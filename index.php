<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate Hub | Home</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('background.jpg') center center/cover no-repeat fixed;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(18, 32, 47, 0.75); /* deep blue overlay */
            z-index: 0;
        }
        .container {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(255,255,255,0.97) 60%, rgba(191,161,74,0.10) 100%);
            padding: 54px 44px 44px 44px;
            border-radius: 22px;
            box-shadow: 0 8px 40px 0 rgba(26,34,54,0.18), 0 0 0 4px rgba(191,161,74,0.10);
            border: 2px solid rgba(191,161,74,0.22);
            text-align: center;
            width: 90%;
            max-width: 520px;
            margin: auto;
        }
        h1 {
            font-size: 38px;
            color: #1a2236;
            margin-bottom: 14px;
            letter-spacing: 1.2px;
            font-weight: 800;
            text-shadow: 0 2px 8px rgba(191,161,74,0.10);
            border-bottom: 2px solid #bfa14a;
            display: inline-block;
            padding-bottom: 6px;
            margin-bottom: 18px;
        }
        p {
            color: #3a3a3a;
            font-size: 17px;
            margin-bottom: 32px;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 13px 32px;
            font-size: 17px;
            font-weight: 600;
            background: linear-gradient(90deg, #1a2236 80%, #bfa14a 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s, box-shadow 0.3s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(18,32,47,0.10);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        .btn::after {
            content: '';
            position: absolute;
            left: 0; top: 0; right: 0; bottom: 0;
            background: linear-gradient(120deg, rgba(191,161,74,0.18) 0%, rgba(26,34,54,0.10) 100%);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 0;
        }
        .btn:hover {
            background: linear-gradient(90deg, #bfa14a 0%, #1a2236 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 8px 24px rgba(191,161,74,0.18);
        }
        .btn:hover::after {
            opacity: 1;
        }
        .footer {
            margin-top: 36px;
            font-size: 13px;
            color: #888;
            letter-spacing: 0.2px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Certificate Hub</h1>
        <p>Welcome to Certificate Hub!<br>Generate your official seminar participation certificate in just one click.</p>
        <div class="btn-group">
            <a href="seminar_form.php" class="btn">Let's Go ➜</a>
            <a href="review_form.php" class="btn">Leave a Review</a>
        </div>
        <div class="footer">© 2025 Certificate Hub • Powered by Oracle & PHP</div>
    </div>
</body>
</html>
