<?php
// Configuration
$pageTitle = "Heart Animation";
$primaryColor = "#e63946"; // Deep vibrant red
$heartMessage = "I LOVE YOU!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0d0d11;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
        }

        .container {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
        }

        /* Heart Container & Pulsating Animation */
        .heart-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
            animation: heartbeat 1.2s infinite ease-in-out;
            cursor: pointer;
        }

        .heart {
            position: relative;
            width: 100px;
            height: 100px;
            background-color: <?php echo $primaryColor; ?>;
            transform: rotate(-45deg);
            margin: 30px auto;
            box-shadow: 0 0 40px <?php echo $primaryColor; ?>,
                        0 0 80px <?php echo $primaryColor; ?>88;
        }

        .heart::before,
        .heart::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            background-color: <?php echo $primaryColor; ?>;
            border-radius: 50%;
        }

        .heart::before {
            top: -50px;
            left: 0;
        }

        .heart::after {
            left: 50px;
            top: 0;
        }

        /* Pulse Keyframes */
        @keyframes heartbeat {
            0% {
                transform: scale(1);
            }
            14% {
                transform: scale(1.2);
            }
            28% {
                transform: scale(1);
            }
            42% {
                transform: scale(1.15);
            }
            70% {
                transform: scale(1);
            }
        }

        .title {
            margin-top: 60px;
            font-size: 1.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #f1faee;
            text-shadow: 0 0 10px rgba(230, 57, 70, 0.5);
        }

        /* Floating Background Particles */
        .particle {
            position: absolute;
            bottom: -50px;
            background-color: <?php echo $primaryColor; ?>;
            opacity: 0.6;
            border-radius: 50%;
            pointer-events: none;
            animation: floatUp linear infinite;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(0.8);
                opacity: 0;
            }
            50% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-105vh) scale(1.2);
                opacity: 0;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="heart-wrapper">
            <div class="heart"></div>
        </div>
        <h1 class="title"><?php echo htmlspecialchars($heartMessage); ?></h1>
    </div>

    <!-- Generate Dynamic Floating Particles via PHP -->
    <?php
    $particleCount = 25;
    for ($i = 0; $i < $particleCount; $i++) {
        $size = rand(4, 12);
        $left = rand(0, 100);
        $duration = rand(5, 12);
        $delay = rand(0, 8);
        
        echo "<div class='particle' style='
            width: {$size}px;
            height: {$size}px;
            left: {$left}vw;
            animation-duration: {$duration}s;
            animation-delay: {$delay}s;
        '></div>";
    }
    ?>

</body>
</html>