<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <meta name="theme-color" content="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <!-- <meta name="msapplication-TileImage" content="./styles/images/favicon_io/mstile-150x150.png"> -->
    <link rel="icon" href="./styles/images/favicon_io/favicon.ico">
    <link rel="shortcut icon" href="./styles/images/favicon_io/favicon.ico">
    <link rel="manifest" href="./styles/images/favicon_io/site.webmanifest">
    <!-- <link rel="mask-icon" href="./styles/images/favicon_io/safari-pinned-tab.svg" color="#000000"> -->
    <link rel="apple-touch-icon" sizes="180x180" href="./styles/images/favicon_io/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="./styles/images/favicon_io/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./styles/images/favicon_io/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="192x192" href="./styles/images/favicon_io/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="./styles/images/favicon_io/android-chrome-512x512.png">

    <!-- Title -->
    <title>Expanse</title>

    <!-- Bootstrap css -->
    <link href="./styles/bootstrap/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="./styles/bootstrap/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap Js -->
    <script src="./styles/bootstrap/bootstrap.bundle.min.js"></script>

    <!-- Google Font Domine -->
    <link href="./styles/fonts/Domine.css" rel="stylesheet">

    <!-- Jquery min -->
    <!-- <script src="./styles/jquery/jquery.min.js"></script> -->

    <!-- Jquery full -->
    <script src="./styles/jquery/jquery.js"></script>

    <!-- Datatable -->
    <link href="./styles/DataTables/datatables.min.css" rel="stylesheet">
    <script src="./styles/DataTables/datatables.min.js"></script>

    <!-- Custom Style -->
    <link href="./styles/style.css" rel="stylesheet">
    <link href="./styles/tabstyle.css" rel="stylesheet">
    <link href="./styles/mobilestyle.css" rel="stylesheet">

    <style>
        .powder-loader {
            position: absolute;
            width: 150px;
            height: 150px;
            margin: 40px auto;
            top: 45dvh;
            left: 45dvw;
            /* border: 2px solid black; */
        }

        .powder {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 7px;
            height: 7px;
            /*border-radius: 50%;*/
            animation: spread 2s ease-out infinite;
        }

        @keyframes spread {
            0% {
                transform: translate(-50%, -50%) scale(0.3);
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                transform:
                    translate(calc(-50% + var(--x)),
                        calc(-50% + var(--y))) scale(0);
                opacity: 0;
            }
        }
    </style>
</head>

<body style="position: relative;">

    <h1 class="text-danger">Hello Ambi</h1>

    <!-- <img src="./styles/images/logo.jpeg" alt=""> -->


    <div class="powder-loader" id="powderLoader"></div>

    

    <script>
        const loader = document.getElementById("powderLoader");

        const colors = [
            "#ff1744", "#ff9100", "#ddcf31",
            "#00e676", "#00b0ff", "#d500f9",
            "#ff4081"
        ];

        function createPowder() {
            loader.innerHTML = "";
            let color = Math.floor(Math.random() * colors.length);
            for (let i = 0; i < 100; i++) {
                const particle = document.createElement("span");
                particle.className = "powder";
                const angle = Math.random() * Math.PI * 2;
                // const angle = Math.floor(Math.random() * (90 - 0 + 1)) + 0;
                const distance = 0 + Math.random() * 50;
                particle.style.setProperty("--x", `${Math.cos(angle) * distance}px`);
                particle.style.setProperty("--y", `${Math.sin(angle) * distance}px`);
                particle.style.background = colors[color];
                particle.style.animationDelay = `${Math.random() * 0.5}s`;
                loader.appendChild(particle);
            }
        }
        createPowder();
        setInterval(createPowder, 1500);
    </script>
</body>

</html>