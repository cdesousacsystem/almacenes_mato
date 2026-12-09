<?php
session_start();

// Función para verificar si la sesión está iniciada
function check_session()
{
    // Si la variable de sesión "username" no está establecida, redirigir al usuario al inicio de sesión
    if (!isset($_SESSION["username"])) {
        return false; // Finaliza la ejecución del script después de redirigir
    }
    return true;
}

// Ejemplo de uso: verifica la sesión en todas las páginas
if (check_session()) {
    header("Location: inicio.php");
}
?>
<?php

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio Sesión</title>
    <link rel="icon" href="img/favico.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* ============================================
           FUTURISTIC LOGIN - CSYSTEM PRO
           Color Scheme: Gold #D4AF37, Black #0a0a0a, White #ffffff
        ============================================ */

        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #D4AF37;
            --light-gold: #E8C547;
            --dark-gold: #B8960C;
            --accent-gold: #C9A227;
            --black: #0a0a0a;
            --dark-gray: #141414;
            --mid-gray: #1e1e1e;
            --white: #ffffff;
            --text-light: #f5f5f5;
            --text-muted: #a0a0a0;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: var(--black);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* ============================================
           BACKGROUND IMAGE
        ============================================ */

        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('img/fondo_login.png') center center / cover no-repeat;
            z-index: -3;
        }

        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: -2;
        }

        /* ============================================
           SUBTLE ANIMATED EFFECTS
        ============================================ */

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: var(--primary-gold);
            border-radius: 50%;
            animation: float-particle linear infinite;
            box-shadow: 0 0 6px var(--primary-gold);
            opacity: 0.6;
        }

        @keyframes float-particle {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 0.6;
            }
            90% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-100vh) scale(1);
                opacity: 0;
            }
        }

        /* Circuit Lines - Subtle */
        .circuit-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .circuit-line {
            position: absolute;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
            height: 1px;
            opacity: 0.15;
            animation: circuit-pulse 4s ease-in-out infinite;
        }

        .circuit-line.horizontal {
            width: 150px;
        }

        .circuit-line.vertical {
            width: 1px;
            height: 150px;
            background: linear-gradient(180deg, transparent, var(--primary-gold), transparent);
        }

        @keyframes circuit-pulse {
            0%, 100% { opacity: 0.08; }
            50% { opacity: 0.25; }
        }

        /* ============================================
           MAIN CONTAINER
        ============================================ */

        .limiter {
            width: 100%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        .container-login100 {
            width: 100%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* ============================================
           LOGIN CARD
        ============================================ */

        .wrap-login100 {
            width: 100%;
            max-width: 420px;
            background: linear-gradient(145deg, rgba(20, 20, 20, 0.92), rgba(10, 10, 10, 0.96));
            border-radius: 16px;
            padding: 35px 30px 40px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(25px);
            border: 1px solid rgba(212, 175, 55, 0.25);
            box-shadow:
                    0 0 50px rgba(0, 0, 0, 0.5),
                    0 0 30px rgba(212, 175, 55, 0.08),
                    inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Corner Accents */
        .corner-decoration {
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid var(--primary-gold);
            opacity: 0.5;
        }

        .corner-decoration.top-left {
            top: 12px;
            left: 12px;
            border-right: none;
            border-bottom: none;
        }

        .corner-decoration.top-right {
            top: 12px;
            right: 12px;
            border-left: none;
            border-bottom: none;
        }

        .corner-decoration.bottom-left {
            bottom: 12px;
            left: 12px;
            border-right: none;
            border-top: none;
        }

        .corner-decoration.bottom-right {
            bottom: 12px;
            right: 12px;
            border-left: none;
            border-top: none;
        }

        /* ============================================
           LOGO & HEADER
        ============================================ */

        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 25px;
        }

        .logo-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 5px;
        }

        /* Spinning Ring Around Logo */
        .logo-ring {
            position: absolute;
            border: 1px solid transparent;
            border-radius: 50%;
            opacity: 0.4;
        }

        .logo-ring:nth-child(1) {
            width: 100%;
            height: 100%;
            border-top-color: var(--primary-gold);
            animation: ring-spin 6s linear infinite;
        }

        .logo-ring:nth-child(2) {
            width: 88%;
            height: 88%;
            border-right-color: var(--light-gold);
            animation: ring-spin 4s linear infinite reverse;
        }

        @keyframes ring-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .logo-img {
            width: 100px;
            height: auto;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.4));
        }

        /* Typewriter Text */
        .typewriter-container {
            margin-top: 15px;
            padding: 10px 15px;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.08), transparent);
            border-left: 2px solid var(--primary-gold);
            border-right: 2px solid var(--primary-gold);
        }

        .typewriter-text {
            font-family: 'Orbitron', monospace;
            font-size: 11px;
            color: var(--text-light);
            text-align: center;
            letter-spacing: 2px;
            text-transform: uppercase;
            min-height: 18px;
            text-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
        }

        .cyber-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px 0;
            gap: 8px;
        }

        .cyber-divider span {
            height: 1px;
            flex: 1;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
            opacity: 0.4;
        }

        .cyber-divider::before,
        .cyber-divider::after {
            content: '◆';
            color: var(--primary-gold);
            font-size: 6px;
            opacity: 0.6;
        }

        /* ============================================
           FORM ELEMENTS
        ============================================ */

        .login100-form {
            width: 100%;
        }

        .wrap-input100 {
            position: relative;
            margin-bottom: 20px;
        }

        .input100 {
            width: 100%;
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(212, 175, 55, 0.25);
            border-radius: 8px;
            padding: 16px 18px 16px 50px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            font-weight: 500;
            color: var(--white);
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .input100::placeholder {
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 2px;
        }

        .input100:focus {
            outline: none;
            border-color: var(--primary-gold);
            background: rgba(40, 40, 40, 0.95);
            box-shadow:
                    0 0 15px rgba(212, 175, 55, 0.15),
                    inset 0 0 10px rgba(212, 175, 55, 0.03);
        }

        /* Input Bottom Line */
        .wrap-input100::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--dark-gold), var(--light-gold), var(--dark-gold));
            transition: width 0.4s ease;
            border-radius: 0 0 8px 8px;
        }

        .wrap-input100:focus-within::after {
            width: 100%;
        }

        /* ============================================
           MESSAGES
        ============================================ */

        .mensaje {
            text-align: center;
            font-family: 'Orbitron', monospace;
            font-size: 11px;
            letter-spacing: 1px;
            padding: 8px;
            margin: 8px 0;
            border-radius: 4px;
            min-height: 18px;
            color: var(--text-muted);
        }

        .text-danger {
            color: #ff6b6b !important;
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.25);
        }

        /* ============================================
           SUBMIT BUTTON
        ============================================ */

        .container-login100-form-btn {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .login100-form-btn {
            width: 100%;
            padding: 16px 28px;
            font-family: 'Orbitron', monospace;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--black);
            background: linear-gradient(135deg, var(--light-gold), var(--primary-gold), var(--dark-gold));
            border: none;
            border-radius: 8px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow:
                    0 4px 20px rgba(212, 175, 55, 0.35),
                    inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        .login100-form-btn:hover {
            transform: translateY(-2px);
            box-shadow:
                    0 8px 30px rgba(212, 175, 55, 0.45),
                    inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        .login100-form-btn:active {
            transform: translateY(0);
        }

        /* Button Shine Effect */
        .login100-form-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .login100-form-btn:hover::before {
            left: 100%;
        }

        /* ============================================
           STATUS INDICATOR
        ============================================ */

        .status-bar {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            background: #4ade80;
            border-radius: 50%;
            animation: status-blink 2s ease-in-out infinite;
            box-shadow: 0 0 8px #4ade80;
        }

        @keyframes status-blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .status-text {
            font-family: 'Orbitron', monospace;
            font-size: 9px;
            color: var(--text-muted);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ============================================
           DATA STREAM FOOTER
        ============================================ */

        .data-stream {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Orbitron', monospace;
            font-size: 8px;
            color: white;
            letter-spacing: 1px;
            overflow: hidden;
            white-space: nowrap;
            width: 85%;
            text-align: center;
            opacity: 0.8;
        }

        .data-stream span {
            display: inline-block;
            animation: data-scroll 15s linear infinite;
        }

        @keyframes data-scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        /* ============================================
           RESPONSIVE
        ============================================ */

        @media (max-width: 576px) {
            .wrap-login100 {
                padding: 30px 22px 35px;
                margin: 15px;
            }

            .logo-wrapper {
                width: 120px;
                height: 120px;
            }

            .logo-img {
                width: 85px;
            }

            .typewriter-text {
                font-size: 10px;
            }

            .login100-form-btn {
                font-size: 13px;
                padding: 14px 22px;
            }

            .input100 {
                padding: 14px 16px 14px 45px;
                font-size: 15px;
            }
        }

        /* Hide input for caps lock detection */
        #input-dummy {
            opacity: 0;
            position: absolute;
            left: -9999px;
        }

        /* Validation Styles */
        .validate-input {
            position: relative;
        }

        /* Hidden elements for compatibility */
        #dropDownSelect1 { display: none; }
    </style>
</head>
<body>

<!-- Background Image -->
<div class="bg-image"></div>
<div class="bg-overlay"></div>

<!-- Circuit Lines -->
<div class="circuit-container" id="circuits"></div>

<!-- Floating Particles -->
<div class="particles" id="particles"></div>

<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">
            <!-- Corner Decorations -->
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>

            <!-- Status Bar -->
            <div class="status-bar">
                <div class="status-dot"></div>
                <span class="status-text">Online</span>
            </div>

            <form action="login.php" method="post" class="login100-form validate-form">
                <!-- Logo Section -->
                <div class="logo-container">
                    <div class="logo-wrapper">
                        <div class="logo-ring"></div>
                        <div class="logo-ring"></div>
                        <img src="img/nuevo_logo_software.png" class="logo-img" alt="CSystem Pro Logo">
                    </div>

                    <div class="typewriter-container">
                        <p class="typewriter-text" id="typewriter">Soluciones que impulsan</p>
                    </div>
                </div>

                <div class="cyber-divider"><span></span></div>

                <div class="wrap-input100 validate-input" data-validate="Enter username">
                    <input class="input100" type="text" name="username" placeholder="Usuario" autocomplete="off">
                </div>

                <div class="wrap-input100 validate-input" data-validate="Enter password">
                    <input class="input100" type="password" name="pass" placeholder="Contraseña" autocomplete="off">
                </div>

                <?php if (isset($_GET['mensaje'])): ?>
                    <h6 class="mensaje text-danger" id="mensaje"><?php echo htmlspecialchars($_GET["mensaje"]); ?></h6>
                <?php endif; ?>
                <h6 class="mensaje" id="mensaje2"></h6>

                <div class="container-login100-form-btn">
                    <button class="login100-form-btn" type="submit">
                        Acceder
                    </button>
                </div>
            </form>

            <!-- Data Stream -->
            <div class="data-stream">
                <span>CSYSTEM PRO | SOLUCIONES QUE IMPULSAN | CSYSTEM.ES</span>
            </div>
        </div>
    </div>
</div>

<input type="text" id="input-dummy" style="opacity: 0; position: absolute; left: -9999px;">
<div id="dropDownSelect1"></div>

<script>
    // ============================================
    // CIRCUIT LINES
    // ============================================
    function createCircuits() {
        const container = document.getElementById('circuits');
        const numLines = 12;

        for (let i = 0; i < numLines; i++) {
            const line = document.createElement('div');
            line.className = 'circuit-line ' + (Math.random() > 0.5 ? 'horizontal' : 'vertical');
            line.style.left = Math.random() * 100 + '%';
            line.style.top = Math.random() * 100 + '%';
            line.style.animationDelay = (Math.random() * 4) + 's';
            container.appendChild(line);
        }
    }

    // ============================================
    // FLOATING PARTICLES
    // ============================================
    function createParticles() {
        const container = document.getElementById('particles');
        const numParticles = 20;

        for (let i = 0; i < numParticles; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDuration = (Math.random() * 12 + 8) + 's';
            particle.style.animationDelay = (Math.random() * 6) + 's';
            particle.style.width = (Math.random() * 3 + 2) + 'px';
            particle.style.height = particle.style.width;
            container.appendChild(particle);
        }
    }

    // ============================================
    // TYPEWRITER EFFECT (ORIGINAL FUNCTIONALITY)
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        createCircuits();
        createParticles();

        const typewriterElement = document.getElementById('typewriter');
        const text = typewriterElement.textContent;

        function typeWriter() {
            typewriterElement.textContent = '';
            let index = 0;

            function type() {
                if (index < text.length) {
                    typewriterElement.textContent += text.charAt(index);
                    index++;
                    setTimeout(type, 100);
                } else {
                    setTimeout(typeWriter, 6000);
                }
            }

            type();
        }

        typeWriter();
    });

    // ============================================
    // CAPS LOCK DETECTION (ORIGINAL FUNCTIONALITY)
    // ============================================
    document.addEventListener('DOMContentLoaded', function () {
        const mensaje = document.getElementById('mensaje2');
        const inputDummy = document.getElementById('input-dummy');
        const allInputs = document.querySelectorAll('input');

        // Función para verificar el estado de Caps Lock
        function verificarCapsLock(e) {
            if (e.getModifierState('CapsLock')) {
                mensaje.innerText = 'Block Mayúsculas activado';
            } else {
                mensaje.innerText = '';
            }
        }

        // Detectar eventos de teclado en cualquier campo de entrada
        allInputs.forEach(input => {
            input.addEventListener('keydown', verificarCapsLock);
            input.addEventListener('keyup', verificarCapsLock);
        });

        // Mantener el enfoque en el input oculto solo si ningún otro input está enfocado
        document.addEventListener('click', function () {
            if (document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'SELECT') {
                inputDummy.focus();
            }

            // Enfocar el campo invisible una vez se seleccione alguna opcion del select
            const userTypeSelect = document.getElementById('userType');
            if (userTypeSelect) {
                userTypeSelect.addEventListener('change', function() {
                    inputDummy.focus();
                });
            }
        });

        // Enfocar el input invisible al cargar la página
        inputDummy.focus();
        inputDummy.dispatchEvent(new KeyboardEvent('keydown', { key: 'a' }));
    });
</script>

</body>
</html>