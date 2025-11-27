<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Review</title>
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
        h2 {
            text-align: center;
            color: #1a2236;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 18px;
            text-shadow: 0 2px 8px rgba(191,161,74,0.10);
            border-bottom: 2px solid #bfa14a;
            display: inline-block;
            padding-bottom: 4px;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 7px;
            color: #1a2236;
            letter-spacing: 0.2px;
        }
        input[type="text"],
        input[type="number"],
        textarea {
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
            resize: vertical;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border: 1.5px solid #1a2236;
            outline: none;
            box-shadow: 0 2px 8px rgba(191,161,74,0.13);
        }
        input[type="submit"] {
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
        input[type="submit"]::after {
            content: '';
            position: absolute;
            left: 0; top: 0; right: 0; bottom: 0;
            background: linear-gradient(120deg, rgba(191,161,74,0.18) 0%, rgba(26,34,54,0.10) 100%);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 0;
        }
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #bfa14a 0%, #1a2236 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 24px rgba(191,161,74,0.18);
        }
        input[type="submit"]:hover::after {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Feedback Form</h2>
        <form id="reviewForm" action="submit_review.php" method="POST">
            <label for="reviewer_name">Name:</label>
            <input type="text" name="reviewer_name" id="reviewer_name" required>

            <label for="experience_rating">Experience Rating (1 to 5):</label>
            <input type="number" name="experience_rating" id="experience_rating" min="1" max="5" required>

            <label for="good_feedback">What was good?</label>
            <textarea name="good_feedback" id="good_feedback" rows="4" required></textarea>

            <label for="bad_feedback">What could be better?</label>
            <textarea name="bad_feedback" id="bad_feedback" rows="4" required></textarea>

            <input type="submit" value="Submit Review">
        </form>
    </div>
    <script>
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            fetch('submit_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.ok ? response.text() : Promise.reject('Server error'))
            .then(() => {
                alert('Thanks for your review!');
                form.reset();
            })
            .catch(() => {
                alert('There was a problem submitting your review. Please try again.');
            });
        });
    </script>
</body>
</html>
