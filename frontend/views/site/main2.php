<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Квест - Лендинг (Карта)</title>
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
            color: #000080;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Шапка с картой */
        header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 0;
            position: relative;
            z-index: 10;
            /* Карта */
            background-image: url('/frontend/web/img/header-map.jpg');
            background-size: cover;
            background-position: center top; /* Прижимаем к верху карты */
            background-attachment: fixed; /* ФИКСИРУЕМ ФОН */
            border-bottom: 3px solid #5a3c1e;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            /* Добавляем затемнение, чтобы текст читался */
            background-color: rgba(253, 245, 211, 0.5);
            background-blend-mode: overlay;
        }

        /* Убираем псевдоэлемент, так как затемнение теперь на фоне */
        header::before {
            display: none;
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

        /* Основная часть */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: stretch;
            position: relative;
            /* Та же карта */
            background-image: url('/frontend/web/img/header-map.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* ФИКСИРУЕМ ФОН */
            background-repeat: no-repeat;
            /* Легкое затемнение для фона */
            background-color: rgba(0, 0, 0, 0.1);
            background-blend-mode: overlay;
        }

        /* Центральная колонка с контентом */
        .content-box {
            width: 50%;
            background-color: #fdf5d3;
            padding: 60px 40px 20px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            border-left: 2px solid #b89b5e;
            border-right: 2px solid #b89b5e;
            border-bottom: 2px solid #b89b5e;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            z-index: 5;
            min-height: 100%;
        }

        .content-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            flex: 1;
            justify-content: center;
        }

        .hero-text {
            text-align: center;
            font-size: 28px;
            line-height: 1.5;
            margin-bottom: 40px;
            font-weight: 700;
        }

        /* Стили для селекта городов */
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
        }

        .fallout-select:focus {
            border-color: #000080;
        }

        .register-link {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            text-decoration: none;
            color: #000080;
            display: block;
            transition: color 0.3s ease;
            margin-bottom: 40px;
        }

        .register-link:hover {
            color: #5a3c1e;
            text-decoration: underline;
        }

        /* Ссылки внизу колонки */
        .content-footer-links {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            font-size: 14px;
            font-weight: 700;
            width: 100%;
            padding-top: 20px;
            border-top: 1px solid #b89b5e;
        }

        .content-footer-links a {
            text-decoration: none;
            color: #000080;
            transition: color 0.3s ease;
        }

        .content-footer-links a:hover {
            color: #5a3c1e;
            text-decoration: underline;
        }

        /* Подвал (декоративная полоса) */
        footer {
            height: 60px;
            /* ТУТ ТОЖЕ КАРТА */
            background-image: url('/frontend/web/img/header-map.jpg');
            background-size: cover;
            background-position: bottom; /* В футере оставим низ карты (там обычно корабли или компас) */
            position: relative;
            z-index: 10;
        }

        /* Адаптив для маленьких экранов */
        @media (max-width: 768px) {
            .header-inner, .content-box {
                width: 80%;
            }
            .logo-img {
                height: 60px;
            }
            .slogan {
                font-size: 24px;
            }
            .header-content {
                gap: 15px;
            }
            .hero-text {
                margin-top: 50px;
                font-size: 24px;
            }
            .content-footer-links {
                flex-direction: column;
                gap: 15px;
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