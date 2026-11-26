<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="theme-color" content="#D95D39">
    <title>Tempat Bicara - Ruang Cerita, Skrining & Ketenangan</title>

    <!-- Favicon Resmi Tempat Bicara -->
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg?v=2">
    <link rel="shortcut icon" type="image/svg+xml" href="assets/favicon.svg?v=2">
    <link rel="apple-touch-icon" href="assets/favicon.svg?v=2">
    <link rel="manifest" href="manifest.json">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        terracotta: {
                            50:  'var(--theme-pri-50, #FDF5F2)',
                            100: 'var(--theme-pri-100, #FAE8E1)',
                            200: 'var(--theme-pri-200, #F4CFC1)',
                            300: 'var(--theme-pri-300, #ECAC94)',
                            400: 'var(--theme-pri-400, #E2805F)',
                            500: 'var(--theme-pri-500, #D95D39)',
                            600: 'var(--theme-pri-600, #C04A28)',
                            700: 'var(--theme-pri-700, #9F3B1F)',
                        },
                        sage: {
                            50:  '#F4F7F5',
                            100: '#E4ECE7',
                            200: '#C8D8CE',
                            400: '#8AA696',
                            500: '#678574',
                            600: '#506B5C',
                            700: '#3F5549',
                            800: '#33453B',
                        },
                        ivory: {
                            50:  '#FAF7F2',
                            100: '#F3EDE3',
                            200: '#E7DEC8',
                        }
                    }
                }
            }
        };
    </script>

    <style>
        :root,
        [data-theme="terracotta"],
        [data-theme="default"] {
            --theme-pri-50:  #FDF5F2;
            --theme-pri-100: #FAE8E1;
            --theme-pri-200: #F4CFC1;
            --theme-pri-300: #ECAC94;
            --theme-pri-400: #E2805F;
            --theme-pri-500: #D95D39;
            --theme-pri-600: #C04A28;
            --theme-pri-700: #9F3B1F;
        }

        [data-theme="sage"],
        [data-theme="forest"] {
            --theme-pri-50:  #F2F8F4;
            --theme-pri-100: #E0EFE6;
            --theme-pri-200: #BFE0CD;
            --theme-pri-300: #91C9A9;
            --theme-pri-400: #5BAE81;
            --theme-pri-500: #359463;
            --theme-pri-600: #27784E;
            --theme-pri-700: #1F5F3E;
        }

        [data-theme="ocean"],
        [data-theme="sky"] {
            --theme-pri-50:  #F0F7FF;
            --theme-pri-100: #E0EFFE;
            --theme-pri-200: #BAE0FD;
            --theme-pri-300: #7CC5FB;
            --theme-pri-400: #38A5F5;
            --theme-pri-500: #1582D8;
            --theme-pri-600: #0D67B5;
            --theme-pri-700: #0E5392;
        }

        [data-theme="lavender"],
        [data-theme="purple"] {
            --theme-pri-50:  #F6F3FF;
            --theme-pri-100: #EDE7FE;
            --theme-pri-200: #DCD0FD;
            --theme-pri-300: #C2ACFB;
            --theme-pri-400: #A17DF6;
            --theme-pri-500: #8354EC;
            --theme-pri-600: #6D3CD8;
            --theme-pri-700: #5A2FB5;
        }

        [data-theme="amber"],
        [data-theme="sunset"] {
            --theme-pri-50:  #FFF9EB;
            --theme-pri-100: #FEF0C7;
            --theme-pri-200: #FDE08A;
            --theme-pri-300: #FBC94D;
            --theme-pri-400: #F7AE1E;
            --theme-pri-500: #E08E0B;
            --theme-pri-600: #BE6F07;
            --theme-pri-700: #97520B;
        }

        html, body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            color: #292524;
            overflow-x: hidden;
            max-width: 100%;
            -webkit-tap-highlight-color: transparent;
        }

        .surface-card {
            background-color: #FFFFFF;
            border: 1px solid rgba(231, 229, 228, 0.85);
            box-shadow: 0 2px 14px rgba(0, 0, 0, 0.02);
        }

        .brand-logo-box {
            background: linear-gradient(135deg, var(--theme-pri-500, #D95D39) 0%, #466356 100%);
        }

        .mission-header-bg {
            background: linear-gradient(135deg, var(--theme-pri-500, #D95D39) 0%, #EA580C 100%);
        }

        /* Slider Pemutar Musik yang Ramah Sentuhan Mobile */
        .player-slider {
            -webkit-appearance: none;
            appearance: none;
            height: 6px;
            border-radius: 9999px;
            background: #E7E5E4;
            accent-color: var(--theme-pri-500, #D95D39);
            cursor: pointer;
            touch-action: none;
        }
        .player-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            background: var(--theme-pri-500, #D95D39);
            border: 2px solid #FFFFFF;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }
        .player-slider::-moz-range-thumb {
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            background: var(--theme-pri-500, #D95D39);
            border: 2px solid #FFFFFF;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }

        @keyframes modalPopIn {
            from { opacity: 0; transform: translateY(6px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal {
            animation: modalPopIn 0.2s ease-out;
        }
    </style>
</head>