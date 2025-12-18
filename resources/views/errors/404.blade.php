<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 - Mauvaise Fréquence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;900&family=Outfit:wght@300&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0a0a0a;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Unbounded', sans-serif;
            color: #fff;
        }

        .spotlight-container {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
            animation: light-flicker 4s infinite steps(1, end);
        }

        .light-cone {
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, rgba(20, 20, 20, 0) 60%);
            border-radius: 50%;
            pointer-events: none;
            mix-blend-mode: screen;
        }

        .content {
            z-index: 10;
            text-align: center;
            position: relative;
            animation: text-dim 4s infinite steps(1, end);
        }

        .silver-glitch {
            font-size: clamp(8rem, 20vw, 15rem);
            font-weight: 900;
            line-height: 0.85;
            margin-bottom: 20px;

            background: linear-gradient(
                    to bottom,
                    #ffffff 0%,
                    #d7d7d7 20%,
                    #6e6e6e 50%,
                    #ffffff 51%,
                    #a0a0a0 100%
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;

            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.3));
        }

        .message {
            font-family: '', sans-serif;
            font-size: 1.5rem;
            color: #b0b0b0;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 50px;
        }

        .btn-silver {
            display: inline-block;
            padding: 15px 40px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-silver:hover {
            background: #fff;
            color: #000;
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.6);
        }


        @keyframes light-flicker {
            0%   { opacity: 1; }
            2%   { opacity: 0.4; }
            4%   { opacity: 1; }
            5%   { opacity: 0.1; }
            6%   { opacity: 1; }

            40%  { opacity: 1; }

            41%  { opacity: 0; }
            43%  { opacity: 0; }

            44%  { opacity: 0.2; }
            45%  { opacity: 1; }
            46%  { opacity: 0.5; }
            47%  { opacity: 1; }

            80%  { opacity: 1; }

            82%  { opacity: 0.3; }
            83%  { opacity: 1; }
            84%  { opacity: 0; }
            85%  { opacity: 1; }
            100% { opacity: 1; }
        }

        @keyframes text-dim {
            0%   { filter: brightness(1); }
            41%  { filter: brightness(0.2) grayscale(1); }
            43%  { filter: brightness(0.2) grayscale(1); }
            44%  { filter: brightness(1); }
            100% { filter: brightness(1); }
        }

    </style>
</head>
<body>

<div class="spotlight-container">
    <div class="light-cone"></div>
</div>

<div class="content">
    <h1 class="silver-glitch">404</h1>

    <p class="message">Signal Perdu</p>

    <a href="{{ route('homepage') }}" class="btn-silver">
        Relancer la piste
    </a>
</div>

</body>
</html>