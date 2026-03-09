<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('/img/mapafondo.png') no-repeat center center fixed;
background-size: cover;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Capa oscura encima de la imagen */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 0;
        }

        h1 {
            margin: 10px 0;
            font-size: 3rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            animation: fadeInDown 1s ease forwards;
            z-index: 1;
        }

        h1:nth-child(2) {
            animation-delay: 0.3s;
        }

        a button {
            background: linear-gradient(45deg, #ff7f50, #ff6347);
            border: none;
            padding: 15px 35px;
            margin-top: 25px;
            font-size: 1.2rem;
            color: #fff;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
            position: relative;
            z-index: 1;
        }

        a button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        a {
            text-decoration: none;
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <h1>Bienvenido a</h1>
    <h1>Hermez La Paz</h1>

    <a href="/mapa">
        <button>Ir a Mapa</button>
    </a>
</body>
</html>
