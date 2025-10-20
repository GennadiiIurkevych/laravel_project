<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>МАКЕТ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .aquaman {
            width: 1240px;
            height: 380px;
        }
        body {
            background-image: url("{{ asset('images/background-poster.png') }}");
            background-repeat: repeat-y;
            width: 1920px;
            height: 1080px;
        }
        .content {
            display: flex;
            justify-content: center;
        }
        .info_container {
            display: flex;
            align-items: center;
            margin: auto;
            width: 1240px;
            height: 92px;
            background-color: rgba(18, 61, 75, 1);
        }
        .info {
            display: flex;
            flex-direction: row;
            width: 1184px;
            height: 45px;
            color: white;
        }
        .ticket {
            width: 169px;
            height: 45px;
            margin-left: 25px;
        }
        .adress, .adress_footer {
            font-weight: 400;
            font-style: normal;
            width: 120px;
            height: 45px;
            margin-left: 96px;
            margin-top: 6px;
            line-height: 100%;
        }
        .country {
            width: 78px;
            height: 19px;
            font-size: 16px;
        }
        .street {
            color: #a0aec0;
            margin-top: 2px;
            width: 116px;
            height: 15px;
            font-size: 13px;
        }
        .phone, .phone_footer {
            margin-left: 116px;
            margin-top: 6px;
            width: 60px;
        }
        .number {
            display: flex;
            flex-direction: row;
            width: 160px;
        }
        .phone_text {
            margin-top: 2px;
            color: #a0aec0;
            font-size: 13px;
        }
        .arrow {
            width: 16px;
            margin-left: 5px;
            height: 14px;
        }
        .messengers {
            display: flex;
            flex-direction: row;
            gap: 12px;
            margin-top: 8px;
            margin-left: 274px;
        }
        .facebook, .instagram, .youtube, .vk {
            display: flex;
            position: relative;
            width: 32px;
            height: 32px;
            background-color: rgba(160, 174, 183, 1);
            border-radius: 50%;
            justify-content: center;
            align-items: center;
        }
        .face_icon, .instagram_icon, .youtube_icon, .vk_icon {
            position: absolute;
        }
        .get_ticket, .response, .enter, .sessions {
            width: 156px;
            height: 32px;
            background-color: rgba(233, 43, 67, 1);
            color: white;
            border-radius: 16px;
            margin-left: 12px;
            margin-top: 10px;
            border: none;
        }
        .header {
            display: flex;
            gap: 34px;
            background-color: white;
            width: 1240px;
            height: 48px;
            align-items: center;
            margin: auto;
            padding-left: 62px;
        }
        .response, .enter, .sessions {
            margin-top: 2px;
        }
        .header_a {
            font-size: 14px;
        }
        .enter {
            width: 72px;
            margin-left: -12px;
        }
        .response {
            margin-left: -2px;
        }
        .active {
            margin-top: 17px;
            margin-left: -10px;
            text-decoration: none;
            padding-bottom: 12px;
            padding-left: 11px;
            width: 64px;
            border-bottom: 4px solid rgba(233, 43, 67, 1);
        }
        .header_a::after:active {
            content: "";
            text-decoration: rgba(233, 43, 67, 1);
        }
        .week {
            display: flex;
            flex-direction: row;
            width: 1240px;
            gap: 14px;
            background-color: rgba(242, 242, 245, 1);
            height: 48px;
            align-items: center;
            margin: auto;
            padding-left: 51px;
        }
        .btn-week, .btn-week-monday {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 16px;
            height: 32px;
            padding: 15px;
            font-size: 14px;
        }
        .btn-week-monday {
            background-color: rgba(233, 43, 67, 1);
            color: white;
        }
        .main_section {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            background-color: white;
            width: 1240px;
            height: 1342px;
            align-items: center;
            margin-left: auto;
            margin-right: auto;
            padding-left: 48px;
        }
        .movie_poster {
            width: 268px;
            height: 621px;
        }
        .poster-1 {
            height: 400px;
            margin-top: -3px;
        }
        .poster-5 {
            display: flex;
            position: relative;
            background-color: rgba(18, 61, 75, 1);
        }
        .poster-5_img {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 265px;
            height: 384px;
            background-color: rgba(18, 61, 75, 1);
            margin-top: 3px;
        }
        .premiere, .premiere_poster-6 {
            display: flex;
            position: absolute;
            justify-content: center;
            align-items: center;
            width: 90px;
            height: 25px;
            font-size: 15px;
            color: white;
            background-color: rgba(233, 43, 67, 1);
            margin-left: 169px;
        }
        .premiere {
            margin-top: -374px;
            margin-left: 166px;
        }
        .premiere_poster-6 {
            margin-top: -382px;
        }
        .movie_name {
            font-size: 24px;
            margin-left: 2px;
        }
        .genres, .flag_container {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 6px;
            margin-left: 2px;
        }
        span {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 20px;
            color: rgba(114, 114, 118, 1);
            background: rgba(242, 242, 245, 1);
            font-size: 12px;
            padding: 4px;
            border-radius: 3px;
        }
        .flag_container {
            margin-top: 14px;
        }
        .info_time {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 66px;
            height: 32px;
            background-color: rgba(233, 43, 67, 1);
            color: white;
            font-size: 15px;
            border-top-left-radius: 2px;
            border-top-right-radius: 2px;
        }
        .price {
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            width: 66px;
            height: 23px;
            border: 1px solid rgba(233, 43, 67, 1);
            border-bottom-left-radius: 2px;
            border-bottom-right-radius: 2px;
        }
        .price_span {
            background-color: white;
            font-size: 10px;
        }
        .hall {
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
            margin-top: 4px;
        }
        .sessions {
            border-radius: 5px;
            margin-left: 0;
            width: 152px;
        }
        footer {
            margin-left: auto;
            margin-right: auto;
            width: 1240px;
            height: 403px;
            background-color: rgba(12, 53, 66, 1);
        }
        .footer-info {
            width: 1240px;
            height: 109px;
            background-color: rgba(18, 61, 75, 1);
        }
        .adress_footer {
            margin-top: 0;
            margin-left: 192px;
        }
        .phone_footer {
            margin-top: 0;
            margin-left: 192px;
        }
        .schedule {
            margin-left: 270px;
        }
        .footer-menu {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            height: 200px;
            color: white;
            margin-top: 24px;
            border-bottom: 1px solid rgba(160, 174, 183, 1);
        }
        .nav-menu {
            margin-left: 52px;
        }
        .payment {
            font-size: 16px;
            margin-right: 128px;
        }
        .card_text {
            font-size: 13px;
            color: rgba(160, 174, 183, 1);
            margin-top: 58px;
        }
        li {
            margin-top: 4px;
            list-style-type: none;
            color: rgba(160, 174, 183, 1);
        }
        ul {
            margin-top: 20px;
        }
        .card {
            display: flex;
            align-items: center;
            margin-top: 6px;
        }
        .visa {
            margin-left: 20px;
        }
        .img_text {
            margin-top: 42px;
            margin-left: -48px;
        }
        .footer-finish {
            display: flex;
            align-items: center;
            height: 62px;
            margin-left: -224px;
        }
        .finish-text {
            color: rgba(160, 174, 183, 1);
            font-size: 14px;
            margin-top: 10px;
            margin-left: 760px;
        }
    </style>
</head>
<body>
    <div class="content">
        <img class='aquaman' src="{{ asset('images/Aquaman.jpg') }}" alt="test">
    </div>
    <div class="info_container">
        <div class="info">
            <div class="ticket">
                <img class="ticket" src="{{ asset('images/img.png') }}" alt="test">
            </div>
            <div class="adress">
                <p class="country">Казахстан</p>
                <p class="street">улица Тестовая, 1</p>
            </div>
            <div class="phone">
                <p class="number">+7(775) 000 00 01
                    <a><img class="arrow" src="{{ asset('images/down-chevron.png') }}" alt="arrow"></a>
                </p>
                <p class="phone_text">Касса</p>
            </div>
            <div class="messengers">
                <div class="facebook">
                    <img class="face_icon" src="{{ asset('images/Facebook.png') }}" alt="face_icon">
                </div>
                <div class="instagram">
                    <img class="instagram_icon" src="{{ asset('images/Instagram.png') }}" alt="instagram_icon">
                </div>
                <div class="youtube">
                    <img class="youtube_icon" src="{{ asset('images/Youtube.png') }}" alt="youtube_icon">
                </div>
                <div class="vk">
                    <img class="vk_icon" src="{{ asset('images/vk.png') }}" alt="vk_icon">
                </div>
            </div>
            <button class="get_ticket">Мне пришел билет</button>
        </div>
    </div>

    @yield('nav_menu')

    <header>
        <div class="header">
            <a class="header_a active">Афиша</a>
            <a class="header_a">Сеансы</a>
            <a class="header_a">Кинотеатр</a>
            <a class="header_a">Контакты</a>
            <button class="enter">Войти</button>
            <button class="response">Написать отзыв</button>
        </div>
    </header>
    <div class="week">
        <div class="btn-week-monday">Сегодня</div>
        <div class="btn-week">Завтра</div>
        <div class="btn-week">Воскресенье, 10 сент.</div>
        <div class="btn-week">Понедельник, 11 сент.</div>
        <div class="btn-week">Вторник, 12 сент.</div>
        <div class="btn-week">Среда, 13 сент.</div>
    </div>
    <div class="main_section">
        <div class="movie_poster">
            <img class="poster-1" src="{{ asset('images/poster_1.png') }}" alt="poster-1">
            <p class="movie_name">Праздники</p>
            <div class="genres">
                <span>комедия</span>
            </div>
            <div class="flag_container">
                <div class="flag_time">
                    <div class="info_time">15:35</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1233 ₸</span>
                    </div>
                    <div class="hall">Зал 3</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">17:40</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">3080 ₸</span>
                    </div>
                    <div class="hall">Зал 6 VIP</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">19:15</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1700 ₸</span>
                    </div>
                    <div class="hall">Зал 4</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">21:05</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1700 ₸</span>
                    </div>
                    <div class="hall">Зал 3</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">21:40</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">4030 ₸</span>
                    </div>
                    <div class="hall">Зал 6 VIP</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">22:45</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1700 ₸</span>
                    </div>
                    <div class="hall">Зал 3</div>
                </div>
            </div>
        </div>
        <div class="movie_poster">
            <img class="poster-2" src="{{ asset('images/poster_2.png') }}" alt="poster-2">
            <p class="movie_name">Мег2: Бездна</p>
            <div class="genres">
                <span>экшен</span>
                <span>триллер</span>
            </div>
            <div class="flag_container">
                <div class="flag_time">
                    <div class="info_time">15:35</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">4030 ₸</span>
                    </div>
                    <div class="hall">Зал 6 VIP</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">17:40</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">3080 ₸</span>
                    </div>
                    <div class="hall">Зал 2 Aero</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">19:15</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1700 ₸</span>
                    </div>
                    <div class="hall">Зал 4</div>
                </div>
            </div>
        </div>
        <div class="movie_poster">
            <img class="poster-3" src="{{ asset('images/poster_3.png') }}" alt="poster-3">
            <p class="movie_name">Заложники</p>
            <div class="genres">
                <span>экшен</span>
                <span>триллер</span>
            </div>
            <div class="flag_container">
                <div class="flag_time">
                    <div class="info_time">16:10</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">4030 ₸</span>
                    </div>
                    <div class="hall">Зал 1</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">21:30</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">3080 ₸</span>
                    </div>
                    <div class="hall">Зал 1</div>
                </div>
            </div>
        </div>
        <div class="movie_poster">
            <img class="poster-4" src="{{ asset('images/poster_4.png') }}" alt="poster-4">
            <p class="movie_name">Леди Баг и Супер-Кот: Пробуждение силы</p>
            <div class="genres">
                <span>фентези</span>
                <span>боевик</span>
                <span>мелодрама</span>
                <span>мультфильм</span>
                <span>комедия</span>
            </div>
            <div class="flag_container">
                <div class="flag_time">
                    <div class="info_time">16:10</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">4030 ₸</span>
                    </div>
                    <div class="hall">Зал 1</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">21:30</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">3080 ₸</span>
                    </div>
                    <div class="hall">Зал 1</div>
                </div>
            </div>
        </div>
        <div class="movie_poster">
            <div class="poster-5_img">
                <img class="poster-5" src="{{ asset('images/poster_5.png') }}" alt="poster-5">
            </div>
            <div class="premiere">ПРЕМЬЕРА</div>
            <p class="movie_name">Когда не загрузилась афиша</p>
            <div class="genres">
                <span>комедия</span>
            </div>
            <div class="flag_container">
                <div class="flag_time">
                    <div class="info_time">15:35</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">1233 ₸</span>
                    </div>
                    <div class="hall">Зал 3</div>
                </div>
                <div class="flag_time">
                    <div class="info_time">17:40</div>
                    <div class="price">
                        <span class="price_span">2D</span>
                        <span class="price_span">3080 ₸</span>
                    </div>
                    <div class="hall">Зал 6 VIP</div>
                </div>
            </div>
        </div>
        <div class="movie_poster">
            <img class="poster-6" src="{{ asset('images/poster_6.png') }}" alt="poster-6">
            <div class="premiere_poster-6">ПРЕМЬЕРА</div>
            <p class="movie_name">Руслан и Людмила. Больше, чем сказка</p>
            <div class="genres">
                <span>анимационное приключение</span>
            </div>
            <div class="flag_container">
                <button class="sessions">Сеансы на Завтра</button>
            </div>
        </div>
    </div>
    <footer>
        <div class="info_container footer-info">
            <div class="info">
                <div class="ticket">
                    <img class="ticket" src="{{ asset('images/img.png') }}" alt="test">
                </div>
                <div class="adress_footer">
                    <p class="country email">admin@example.com</p>
                    <p class="country email">ticket@example.com</p>
                    <p class="street">улица Тестовая, 1</p>
                </div>
                <div class="phone_footer">
                    <p class="number">+7(775) 000 00 01
                        <a><img class="arrow" src="{{ asset('images/down-chevron.png') }}" alt="arrow"></a>
                    </p>
                    <p class="phone_text">Касса</p>
                </div>
                <div class="schedule">
                    <p class="schedule-work">08:00 - 22:00 с пн.-пт.</p>
                    <p class="phone_text">График работы</p>
                </div>

            </div>
        </div>
        <div class="footer-menu">
            <div class="nav-menu">
                <p>Меню</p>
                <ul>
                    <li>Афиша</li>
                    <li>Сеансы</li>
                    <li>Пушкинская карта</li>
                    <li>Кинотеатр</li>
                    <li>Контакты</li>
                </ul>
            </div>
            <div class="payment">
                <p>Способы оплаты</p>
                <div class="card">
                    <img class="symbol" src="{{ asset('images/Symbol.png') }}" alt="symbol">
                    <img class="img_text" src="{{ asset('images/Text.png') }}" alt="img_text">
                    <img class="visa" src="{{ asset('images/Visa.png') }}" alt="visa">
                </div>
                <p class="card_text">Все сеансы начинаются с рекламно-информационного блока.<br>
                    Точную продолжительность сеансов можно уточнить в кинотеатре</p>
            </div>
        </div>
        <div class="footer-finish">
            <div class="messengers">
                <div class="facebook">
                    <img class="face_icon" src="{{ asset('images/Facebook.png') }}" alt="face_icon">
                </div>
                <div class="instagram">
                    <img class="instagram_icon" src="{{ asset('images/Instagram.png') }}" alt="instagram_icon">
                </div>
                <div class="youtube">
                    <img class="youtube_icon" src="{{ asset('images/Youtube.png') }}" alt="youtube_icon">
                </div>
                <div class="vk">
                    <img class="vk_icon" src="{{ asset('images/vk.png') }}" alt="vk_icon">
                </div>
                <div class="finish-text">
                    © 2025 Все права защищены
                </div>
            </div>
        </div>
    </footer>





</body>
</html>


