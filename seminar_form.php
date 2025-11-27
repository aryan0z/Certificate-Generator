<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seminar Registration Form</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('background.jpg') center center/cover no-repeat fixed;
            min-height: 100vh;
            width: 100vw;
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
            background: rgba(18, 32, 47, 0.75);
            z-index: 0;
        }
        .form-container {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(255,255,255,0.97) 60%, rgba(191,161,74,0.10) 100%);
            padding: 44px 38px 36px 38px;
            border-radius: 20px;
            box-shadow: 0 8px 40px 0 rgba(26,34,54,0.18), 0 0 0 4px rgba(191,161,74,0.10);
            border: 2px solid rgba(191,161,74,0.22);
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        .header h2 {
            color: #1a2236;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 6px;
            text-shadow: 0 2px 8px rgba(191,161,74,0.10);
            border-bottom: 2px solid #bfa14a;
            display: inline-block;
            padding-bottom: 4px;
        }
        .header p {
            color: #555;
            font-size: 15px;
            margin-bottom: 18px;
        }
        h2 {
            text-align: center;
            margin-bottom: 18px;
            color: #1a2236;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 7px;
            color: #1a2236;
            letter-spacing: 0.2px;
        }
        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1.5px solid #bfa14a;
            border-radius: 8px;
            font-size: 15px;
            background: rgba(255,255,255,0.95);
            color: #1a2236;
            transition: border 0.2s, box-shadow 0.2s;
            box-shadow: 0 1px 4px rgba(191,161,74,0.06);
        }
        input[type="text"]:focus,
        input[type="date"]:focus {
            border: 1.5px solid #1a2236;
            outline: none;
            box-shadow: 0 2px 8px rgba(191,161,74,0.13);
        }
        button {
            width: 100%;
            padding: 13px 0;
            background: linear-gradient(90deg, #1a2236 80%, #bfa14a 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, box-shadow 0.3s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(18,32,47,0.10);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        button::after {
            content: '';
            position: absolute;
            left: 0; top: 0; right: 0; bottom: 0;
            background: linear-gradient(120deg, rgba(191,161,74,0.18) 0%, rgba(26,34,54,0.10) 100%);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 0;
        }
        button:hover {
            background: linear-gradient(90deg, #bfa14a 0%, #1a2236 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 24px rgba(191,161,74,0.18);
        }
        button:hover::after {
            opacity: 1;
        }
        .footer {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #888;
            letter-spacing: 0.2px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="header" style="text-align:center; margin-bottom:20px;">
            <h2>Certificate Hub</h2>
            <p>Fill the seminar details below to generate your certificate</p>
        </div>
        <form action="submit_seminar.php" method="POST">
            <label for="name">Student Name</label>
            <input type="text" name="name" id="name" required>

            <label for="topic">Seminar Topic</label>
            <input type="text" name="topic" id="topic" required>

            <label for="date">Seminar Date</label>
            <input type="date" name="date" id="date" required>

            <label for="location">Location</label>
            <input type="text" name="location" id="location" required>

            <label for="coordinator">Seminar Coordinator</label>
            <input type="text" name="coordinator" id="coordinator" required>

            <button type="submit">Submit & Download Certificate</button>
        </form>
        <div class="footer">Powered by Oracle & PHP</div>
    </div>
</body>
</html>
