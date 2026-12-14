<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Квест - Лендинг (Карта и Свиток)</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        /* Сброс стилей */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Playfair Display', serif;
            background-color: #fdf5d3;
            color: #3b1f0b; /* Темно-коричневый цвет для текста */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- ШАПКА --- */
        header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 0;
            position: relative;
            z-index: 10;
            background-image: url('/frontend/web/img/map-bg.jpg');
            background-size: cover;
            background-position: center top;
            background-attachment: fixed;
            border-bottom: 3px solid #5a3c1e;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            background-color: rgba(253, 245, 211, 0.6);
            background-blend-mode: overlay;
        }

        .header-inner {
            width: 50%;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 2;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            width: 100%;
        }

        .logo-img {
            height: 90px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.5));
        }

        .slogan {
            font-size: 36px;
            font-style: italic;
            color: #3b1f0b;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
        }

        /* --- ОСНОВНАЯ ЧАСТЬ (КАРТА) --- */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: stretch;
            position: relative;
            background-image: url('/frontend/web/img/map-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-color: rgba(0, 0, 0, 0.1);
            background-blend-mode: overlay;
            padding: 60px 20px; /* Отступы по бокам на случай узких экранов */
        }

        /* --- СВИТОК --- */
        .content-box {
            width: 50%;
            max-width: 800px;

            /* Настройка свитка (9-slice) */
            border-style: solid;
            border-width: 80px 40px; /* Толщина валиков (верх/низ и бока) */
            border-image: url('/frontend/web/img/scroll.png') 80 40 fill / 80px 40px stretch;

            /* Внутренние отступы для контента внутри свитка */
            padding: 20px 30px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 5;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.6));
            min-height: 600px;
            background-color: transparent;
        }

        .content-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            flex: 1;
            justify-content: center;
            text-align: center;
        }

        .hero-text {
            font-size: 32px;
            line-height: 1.5;
            margin-bottom: 40px;
            font-weight: 700;
            color: #3b1f0b;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
        }

        /* Селект городов */
        .dropdown-label {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 700;
            color: #3b1f0b;
        }

        .fallout-select {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #3b1f0b;
            background-color: rgba(253, 245, 211, 0.8);
            border: 2px solid #5a3c1e;
            border-radius: 4px;
            outline: none;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235a3c1e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
            margin-bottom: 30px;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
        }

        .fallout-select:focus {
            border-color: #000080;
        }

        .register-link {
            font-size: 22px;
            font-weight: 700;
            text-decoration: none;
            color: #5a3c1e;
            display: block;
            transition: color 0.3s ease;
            margin-bottom: 40px;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
        }

        .register-link:hover {
            color: #000080;
            text-decoration: underline;
        }

        /* Ссылки внизу свитка */
        .content-footer-links {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            font-size: 14px;
            font-weight: 700;
            width: 100%;
            padding-top: 10px;
            padding-bottom: 30px;
            border-top: 1px solid rgba(90, 60, 30, 0.3);
            position: relative;
            z-index: 7;
        }

        .content-footer-links a {
            text-decoration: none;
            color: #5a3c1e;
            transition: color 0.3s ease;
        }

        .content-footer-links a:hover {
            color: #000080;
            text-decoration: underline;
        }

        /* --- ПОДВАЛ --- */
        footer {
            height: 60px;
            background-image: url('/frontend/web/img/map-bg.jpg');
            background-size: cover;
            background-position: bottom;
            position: relative;
            z-index: 10;
        }

        /* --- АДАПТИВНОСТЬ --- */

        /* Планшеты (от 769px до 1024px) */
        @media (max-width: 1024px) {
            .header-inner, .content-box {
                width: 70%;
            }
        }

        /* Мобильные устройства (до 768px) */
        @media (max-width: 768px) {
            .header-inner, .content-box {
                width: 90%; /* Свиток занимает почти всю ширину */
            }

            .header-content {
                flex-direction: column; /* Лого и слоган в колонку */
                gap: 10px;
                text-align: center;
            }

            .logo-img {
                height: 60px;
            }

            .slogan {
                font-size: 20px;
            }

            /* Уменьшаем толщину валиков свитка для мобилок, чтобы не съедали место */
            .content-box {
                border-width: 60px 20px;
                border-image: url('/frontend/web/img/scroll.png') 60 20 fill / 60px 20px stretch;
                padding: 10px 15px;
                min-height: 500px;
            }

            .hero-text {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .dropdown-label {
                font-size: 16px;
            }

            .fallout-select {
                font-size: 16px;
                padding: 10px;
            }

            .register-link {
                font-size: 18px;
                margin-bottom: 20px;
            }

            /* Ссылки внизу в колонку */
            .content-footer-links {
                flex-direction: column;
                gap: 10px;
                padding-top: 15px;
            }

            /* Мобильные устройства (до 768px) */
            @media (max-width: 768px) {
                .header-inner {
                    padding: 0 10px; /* <-- добавь */
                }

                /* ... остальное ... */

                .content-footer-links {
                    flex-direction: column;
                    gap: 10px;
                    padding-top: 15px;
                    padding-bottom: 20px; /* <-- добавь */
                }
            }
        }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <div class="header-content">
            <img src="/frontend/web/img/logo.png" alt="Логотип" class="logo-img">
            <div class="slogan">Приключения в реальности</div>
        </div>
    </div>
</header>

<main>
    <div class="content-box">
        <div class="content-inner">
            <div class="hero-text">Добро пожаловать</div>

            <label for="city-select" class="dropdown-label">Выберите город</label>
            <select id="city-select" data-url="<?= \yii\helpers\Url::to(['/site/change-city']) ?>" class="fallout-select">
                <?php if (!$city): ?>
                    <option value="" disabled selected>— Выберите город из списка —</option>
                <?php else: ?>
                    <?php foreach ($city as $c): ?>
                        <option value="<?= $c->id ?>"><?= $c->name ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <a href="#" class="register-link">Регистрация</a>
        </div>

        <div class="content-footer-links">
            <a href="#">О проекте</a>
            <a href="#">Заказать квест</a>
            <a href="#">Франшиза</a>
        </div>
    </div>
</main>

<footer></footer>

</body>
</html>