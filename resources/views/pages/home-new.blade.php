<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaineb - Artistic World</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Lora:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0a1a 100%);
            color: #f5f5f5;
            font-family: 'Lora', serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-y: auto;
            overflow-x: hidden;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .background-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            opacity: 0.3;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, #ff0000 0%, transparent 70%);
        }

        .circle1 {
            width: 400px;
            height: 400px;
            top: -200px;
            right: -200px;
            animation: float 8s ease-in-out infinite;
        }

        .circle2 {
            width: 300px;
            height: 300px;
            bottom: -150px;
            left: -150px;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }

        .container {
            text-align: center;
            padding: 60px 40px;
            max-width: 1000px;
            z-index: 10;
            position: relative;
            width: 100%;
        }

        .brand {
            font-size: 1rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #ff3333;
            font-weight: 500;
            margin-bottom: 30px;
            font-family: 'Arial', sans-serif;
            animation: fadeInDown 1s ease-out;
        }

        .main-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 900;
            line-height: 1.2;
            margin: 30px 0;
            color: #ffffff;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .accent-red {
            color: #ff3333;
        }

        .divider {
            height: 3px;
            width: 150px;
            background: linear-gradient(90deg, transparent, #ff3333, transparent);
            margin: 40px auto;
            animation: fadeIn 1s ease-out 0.4s both;
        }

        .subtitle {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #d0d0d0;
            margin: 40px 0;
            font-weight: 300;
            font-style: italic;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .artistic-text {
            margin-top: 50px;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 51, 51, 0.3);
            animation: fadeInUp 1s ease-out 0.8s both;
        }

        .artistic-text p {
            font-size: 0.95rem;
            line-height: 1.9;
            color: #b0b0b0;
            margin: 15px 0;
            letter-spacing: 0.5px;
        }

        .artistic-text .highlight {
            color: #ff3333;
            font-weight: 500;
        }

        .footer-accent {
            margin-top: 60px;
            font-size: 2rem;
            color: #ff3333;
            opacity: 0.6;
            animation: fadeIn 1.5s ease-out 1s both;
        }

        .content-wrapper {
            display: flex;
            align-items: center;
            gap: 60px;
            margin-top: 40px;
        }

        .text-content {
            flex: 1;
            text-align: left;
        }

        .image-container {
            flex: 0 0 280px;
            animation: fadeInRight 1s ease-out 1s both;
        }

        .image-container img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            border: 3px solid #ff3333;
            box-shadow: 0 10px 40px rgba(255, 51, 51, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .image-container img:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 50px rgba(255, 51, 51, 0.4);
        }

        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
                gap: 30px;
            }

            .image-container {
                flex: 0 0 200px;
            }

            .text-content {
                text-align: center;
            }

            .main-title {
                font-size: 2.5rem;
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="background-elements">
        <div class="circle circle1"></div>
        <div class="circle circle2"></div>
    </div>

    <div class="container">
        <div class="brand">✦ Zaineb's Artistic World ✦</div>
        
        <h1 class="main-title">
            Where <span class="accent-red">Creativity</span> Meets <span class="accent-red">Canvas</span>
        </h1>

        <div class="divider"></div>

        <p class="subtitle">
            Exploring the boundless realm of artistic expression
        </p>

        <div class="content-wrapper">
            <div class="text-content">
                <div class="artistic-text">
                    <p>
                        Art is the soul's whisper to the world. In this space, we celebrate the <span class="highlight">vision</span>, 
                        the <span class="highlight">passion</span>, and the <span class="highlight">courage</span> it takes to create.
                    </p>
                    <p>
                        Every brushstroke tells a story. Every creation is a conversation between the artist's heart 
                        and the infinite possibilities of imagination.
                    </p>
                    <p>
                        Welcome to <span class="highlight">Zaineb's Project</span> — a sanctuary for those who dare to dream 
                        in color, form, and emotion.
                    </p>
                </div>
            </div>

            <div class="image-container">
                <img src="{{ asset('images/zaineb-portrait.jpg') }}" alt="Zaineb - Artist & Creator">
            </div>
        </div>

        <div class="footer-accent">★ ✦ ★</div>
    </div>
</body>
</html>
