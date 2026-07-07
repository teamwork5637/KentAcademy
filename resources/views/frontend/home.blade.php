<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ __('site.page_title') }}</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
    background: linear-gradient(
        135deg,
        #020B2D 0%,
        #071B4A 50%,
        #020B2D 100%
    );
    color:white;
    min-height:100vh;
    background-attachment:fixed;
}

.container{
width:90%;
max-width:1200px;
margin:auto;
}

header{
padding:20px 0;
border-bottom:1px solid rgba(255,255,255,.1);
}

.nav{
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:28px;
font-weight:bold;
color:#f59e0b;
}

.hero{
    padding:100px 0;
    position:relative;
    overflow:hidden;
    min-height:750px;

    background:
    linear-gradient(
        rgba(0,15,70,.55),
        rgba(0,15,70,.55)
    ),
    url('/images/baku-bg.png');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

.hero .container{
    position:relative;
    z-index:2;
    max-width:650px;
    padding-top:20px;
}

.hero::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(245,166,35,.15);
    filter:blur(100px);
    top:-100px;
    right:-100px;
    border-radius:50%;
}

.hero::after{
    content:'';
    position:absolute;
    left:0;
    right:0;
    bottom:-1px;
    height:60px;

    background:linear-gradient(
        to bottom,
        rgba(2,24,87,0) 0%,
        rgba(2,24,87,.5) 40%,
        #021857 100%
    );

    pointer-events:none;
}

.hero h1{
font-size:52px;
margin-bottom:20px;
}

.hero p{
font-size:18px;
color:#cbd5e1;
margin-bottom:40px;
max-width:520px;
}

.btn{
display:block;
padding:14px 28px;
background:#f59e0b;
color:white;
text-decoration:none;
border-radius:8px;
font-weight:bold;
font-size:18px;
width:100%
max-width:340px;
}

.section{
padding:40px 0;
}

.hero-cta-text{
    margin-top:24px;
    margin-bottom:16px;
    text-align:center;
    color:#ffffff;
    font-size:18px;
    font-weight:600;
}

.section-title{
text-align:center;
font-size:36px;
margin-bottom:50px;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

.card{
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    padding:30px;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    border-color:#F5A623;
    box-shadow:0 15px 40px rgba(245,166,35,.15);
}

.card h3{
    margin-bottom:15px;
    color:#F5A623;
    font-size:24px;
}

.card p{
    color:#cbd5e1;
    line-height:1.7;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:25px;
    margin-top:60px;
}

.stat{
    background:#1e293b;
    padding:30px;
    border-radius:12px;
    text-align:center;
}

.stat h3{
    font-size:42px;
    font-weight:800;
    color:#f5a623;
    margin-bottom:10px;
}

.stat p{
    font-size:14px;
    opacity:.85;
    margin:0;
    color:white;
}

.contact-form{
    max-width:600px;
    margin:0 auto;
    text-align:center;
}

.contact-form h2{
    margin-bottom:30px;
    font-size:32px;
}

.contact-form input{
    width:100%;
    padding:15px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
    font-size:16px;
    background:rgba(255,255,255,.08);
color:white;
border:1px solid rgba(255,255,255,.1);
}

.contact-form button{
    width:100%;
    padding:15px;
    background:#f59e0b;
    color:white;
    border:none;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}

.contact-form button:hover{
    opacity:0.9;
}

.service-card{
background:rgba(255,255,255,.05);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,.08);
border-radius:20px;
transition:.3s;
}

.service-card:hover{
transform:translateY(-5px);
border-color:#F5A623;
}

.universities-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-top:40px;
}

.university-card{
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    overflow:hidden;
    transition:.3s;
}

.university-card:hover{
    transform:translateY(-5px);
    border-color:#F5A623;
}

.university-card img{
    width:100%;
    height:220px;
    object-fit:cover;
    display:block;
}

.university-card h3{
    padding:20px;
    text-align:center;
    color:#fff;
}

.contact-form input{
border-radius:16px;
border:1px solid rgba(255,255,255,.1);
transition:.3s;
}

.contact-form input:focus{
border-color:#F5A623;
box-shadow:0 0 20px rgba(245,166,35,.3);
}

.btn{
transition:.3s;
}

.btn:hover{
transform:translateY(-3px);
box-shadow:0 10px 30px rgba(245,166,35,.4);
}

footer{
padding:40px 0;
text-align:center;
border-top:1px solid rgba(255,255,255,.1);
color:#94a3b8;
}

@media(max-width:768px){

 .hero{
        min-height:900px;
}

.hero h1{
font-size:28px;
line-height:1.15;
}

.hero p{
font-size:18px;
}

.hero .container{
    padding-left:24px;
    padding-right:24px;
}

.advantages div{
background:#1e293b;
padding:12px 18px;
border-radius:8px;
font-size:16px;
}

}

.whatsapp-button{
position:fixed;
right:20px;
bottom:20px;
width:70px;
height:70px;
background:#25D366;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:32px;
text-decoration:none;
z-index:99999;
box-shadow:0 0 25px rgba(37,211,102,.5);
}

.whatsapp-button:hover{
transform:scale(1.12);
transition:all .3s ease;
}

.whatsapp-button{
animation:whatsappPulse 2.5s infinite;
}

@keyframes whatsappPulse{

0%{
box-shadow:0 0 0 0 rgba(37,211,102,.7);
}

70%{
box-shadow:0 0 0 25px rgba(37,211,102,0);
}

100%{
box-shadow:0 0 0 0 rgba(37,211,102,0);
}

}

.whatsapp-button{
animation:
whatsappPulse 2.5s infinite,
whatsappShake 6s infinite;
}

@keyframes whatsappShake{

0%{
transform:rotate(0deg);
}

2%{
transform:rotate(-12deg);
}

4%{
transform:rotate(12deg);
}

6%{
transform:rotate(-12deg);
}

8%{
transform:rotate(12deg);
}

10%{
transform:rotate(0deg);
}

100%{
transform:rotate(0deg);
}

}

@keyframes whatsappPulse{

0%{
box-shadow:0 0 0 0 rgba(37,211,102,.7);
}

70%{
box-shadow:0 0 0 25px rgba(37,211,102,0);
}

100%{
box-shadow:0 0 0 0 rgba(37,211,102,0);
}

}

.whatsapp-tooltip{
position:absolute;
right:90px;
white-space:nowrap;

background:#1e293b;
color:white;

padding:10px 15px;
border-radius:10px;

font-size:14px;
font-weight:600;

box-shadow:0 4px 15px rgba(0,0,0,.25);

animation:
    tooltipAttention 3s ease-in-out infinite,
    tooltipShowHide 17s infinite;

}


.language-dropdown{
    position:relative;
}

.language-btn{
    display:flex;
    align-items:center;
    gap:10px;

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    border-radius:12px;

    padding:10px 14px;

    color:white;

    cursor:pointer;

    transition:.3s;
}

.language-btn:hover{
    background:rgba(255,255,255,.08);
}

.language-btn img{
    width:24px;
    height:16px;
    border-radius:3px;
}

.language-menu{
    position:absolute;
    top:55px;
    right:0;

    min-width:220px;

    background:#1e293b;
    border:1px solid rgba(255,255,255,.08);

    border-radius:16px;

    padding:10px;

    opacity:0;
    visibility:hidden;
    transform:translateY(10px);

    transition:.3s;

    box-shadow:
    0 15px 40px rgba(0,0,0,.35);

    z-index:9999;
}

.language-menu.show{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}

.language-menu a{
    display:flex;
    align-items:center;

    gap:14px;

    padding:12px 14px;

    color:white;
    text-decoration:none;

    border-radius:12px;

    transition:.25s;
}

.language-menu a:hover{
    background:rgba(245,158,11,.15);
    color:#f59e0b;

    transform:translateX(4px);
}

.success-message {
    background: rgba(40, 167, 69, 0.15);
    color: #7CFF9A;
    border: 1px solid #28a745;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 16px;
    font-weight: 600;
    box-shadow: 0 0 12px rgba(40, 167, 69, 0.3);
}

.language-menu img{
    width:26px;
    height:18px;

    border-radius:4px;

    flex-shrink:0;
}
/*
.language-dropdown:hover .language-menu{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}
*/

}


@keyframes tooltipAttention{

    0%,100%{
        transform:translateY(0) scale(1);
    }

    50%{
        transform:translateY(-4px) scale(1.03);
    }
}

@keyframes tooltipShowHide{

    0%{
        opacity:0;
    }

    15%{
        opacity:1;
    }

    60%{
        opacity:1;
    }

    75%{
        opacity:0;
    }

    100%{
        opacity:0;
    }
}

@keyframes tooltipShow{

    0%{
        opacity:0;
        transform:translateY(-50%) translateX(20px);
    }

    10%{
        opacity:1;
        transform:translateY(-50%) translateX(0);
    }

    40%{
        opacity:1;
        transform:translateY(-50%) translateX(0);
    }

    50%{
        opacity:0;
        transform:translateY(-50%) translateX(20px);
    }

    100%{
        opacity:0;
        transform:translateY(-50%) translateX(20px);
    }
}

@keyframes tooltipFloat{

    0%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-4px);
    }

    100%{
        transform:translateY(0);
    }
}



@media(max-width:768px){

.whatsapp-button{
width:58px;
height:58px;
right:18px;
bottom:18px;
}

}

.universities{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.university-card{
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    overflow:hidden;
    transition:.3s;
}

.university-card:hover{
    transform:translateY(-5px);
    border-color:#F5A623;
    box-shadow:0 15px 40px rgba(245,166,35,.15);
}

.university-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.university-card h3{
    padding:20px;
    text-align:center;
    color:white;
}

.hero-badges{
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    gap:12px;
    margin-left:20px;
    margin-top:25px;
}

@media(min-width:769px){

    .hero-badges{
        flex-direction:row;
        justify-content:center;
        align-items:center;
        margin-left:0;
    }

}

.hero-badges span{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.15);
    width:auto;
    border-radius:50px;
    padding:14px 24px;
    color:#fff;
    font-size:14px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
}

.trust-section{
    margin-top:-50px;
    position:relative;
    z-index:10;
}

.trust-section h2{
    text-align:center;
    color:#fff;
    margin-bottom:40px;
}

.trust-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.trust-card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.1);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:30px;
    text-align:center;
    color:white;
    transition:all .3s ease;
}

.trust-card h3{
    font-size:36px;
    font-weight:800;
    color:#f5a623;
    margin:10px 0;
}

.trust-card p{
    font-size:14px;
    color:rgba(255,255,255,.85);
    margin:0;
    line-height:1.4;
}

.trust-card:hover{
    transform:translateY(-5px);
    border-color:#F5A623;
    box-shadow:0 15px 40px rgba(245,166,35,.15);
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin:40px 0 60px;
}

.process-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:16px;
    margin-top:50px;
}

@media(max-width:768px){

.trust-grid{
    grid-template-columns:1fr;
}
.services-grid{
    grid-template-columns:1fr;
}

.process-grid{
    grid-template-columns:1fr;
}

}

.service-card{
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
    border-radius:16px;
    padding:25px;
    text-align:center;
    transition:.3s;
}

.service-card:hover{
    transform:translateY(-5px);
}

.service-icon{
    font-size:32px;
    margin-bottom:15px;
}

.service-card h3{
    color:#fff;
    font-size:20px;
    margin-bottom:10px;
}

.service-card p{
    color:#bfc8d8;
    font-size:14px;
    line-height:1.5;
}

.process-section{
    padding:80px 0;
}


.process-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:24px;
    text-align:center;
}

.process-number{
    width:55px;
    height:55px;
    margin:0 auto 20px;
    border-radius:50%;
    background:#f5a623;
    color:#fff;
    font-size:24px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
}

.process-card h3{
    color:#fff;
    margin-bottom:12px;
    font-size:18px;
}

.process-card p{
    color:#b8c2d6;
    font-size:15px;
    line-height:1.5;
}

.azerbaijan-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
    margin-top:40px;
}

.azer-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(15px);
    border-radius:20px;
    padding:30px;
    text-align:center;
}

.azer-icon{
    font-size:42px;
    margin-bottom:15px;
}

.azer-card h3{
    color:#fff;
    margin-bottom:15px;
    font-size:24px;
}

.azer-card p{
    color:rgba(255,255,255,.75);
    line-height:1.6;
}

@media(max-width:768px){

    .azerbaijan-grid{
        grid-template-columns:1fr;
        gap:20px;
    }

    .azer-card{
        padding:25px;
    }

    .azer-card h3{
        font-size:22px;
    }
}

}

</style>
</head>
<body>

<header>
<div class="container nav">

<div class="logo">
KENT ACADEMY
</div>

@php
$flags = [
    'ru' => 'ru',
    'en' => 'gb',
    'tm' => 'tm',
    'az' => 'az',
    'kk' => 'kz',
    'tr' => 'tr',
    'ar' => 'sa'
];

$languageNames = [
    'ru' => 'Русский',
    'en' => 'English',
    'tm' => 'Türkmençe',
    'az' => 'Azərbaycan',
    'kk' => 'Қазақша',
    'tr' => 'Türkçe',
    'ar' => 'العربية'
];
@endphp

<div class="language-dropdown">
    <button class="language-btn">
        <img src="/flags/{{ $flags[app()->getLocale()] ?? 'ru' }}.svg" alt="">
        {{ strtoupper(app()->getLocale()) }}
        ▼
    </button>
<div class="language-menu">
    @foreach(['ru','en','tm','az','kk','tr','ar'] as $locale)
        <a href="/{{ $locale }}">
            <img src="/flags/{{ $flags[$locale] }}.svg" alt="">
            {{ $languageNames[$locale] }}
        </a>
    @endforeach
</div>

</div>

</header>

<section class="hero">

<div class="container">

<h1>{{ __('site.hero_title') }}</h1>

<p>
    {{ __('site.hero_description') }}
</p>

<div class="hero-badges">
    <span>Без экзаменов</span>
    <span>Помощь с документами</span>
    <span>Подбор университета</span>
</div>

<p class="hero-cta-text">
    Начните поступление уже сегодня
</p>

<a href="#contact" class="btn">
    {{ __('site.apply_button') }}
</a>

</section>

<section class="trust-section">
    <div class="container">

        <h2>Почему студенты выбирают Kent Academy?</h2>

        <div class="trust-grid">

            <div class="trust-card">
                🎓
                <h3>20+</h3>
                <p>Университетов-партнёров</p>
            </div>

            <div class="trust-card">
                📄
                <h3>500+</h3>
                <p>Поданных заявок</p>
            </div>

            <div class="trust-card">
                🌍
                <h3>15+</h3>
                <p>Стран студентов</p>
            </div>

            <div class="trust-card">
                🏆
                <h3>95%</h3>
                <p>Успешных поступлений</p>
            </div>

        </div>

    </div>
</section>

<section class="section">
<div class="container">

</div>
</section>

<section class="section">

<div class="container">

<h2 class="section-title">
{{ __('site.our_services') }}
</h2>

<div class="services-grid">

    <div class="service-card">
        <div class="service-icon">🎓</div>
        <h3>Поступление в университеты</h3>
        <p>Подбор программы и сопровождение до зачисления.</p>
    </div>

    <div class="service-card">
        <div class="service-icon">📄</div>
        <h3>Подготовка документов</h3>
        <p>Проверка и оформление полного пакета документов.</p>
    </div>

    <div class="service-card">
        <div class="service-icon">🛂</div>
        <h3>Помощь с ВНЖ</h3>
        <p>Сопровождение при оформлении студенческого статуса.</p>
    </div>

    <div class="service-card">
        <div class="service-icon">🏠</div>
        <h3>Помощь с проживанием</h3>
        <p>Консультация по общежитиям и аренде жилья.</p>
    </div>

    <div class="service-card">
        <div class="service-icon">✈️</div>
        <h3>Встреча в Баку</h3>
        <p>Помощь после приезда и адаптация студентов.</p>
    </div>

    <div class="service-card">
        <div class="service-icon">📚</div>
        <h3>Подбор университета</h3>
        <p>Подбираем вуз под бюджет и будущую специальность.</p>
    </div>

</div>

<section class="section process-section">
    <div class="container">

        <h2 class="section-title">Как проходит поступление?</h2>

        <div class="process-grid">

            <div class="process-card">
                <div class="process-number">1</div>
                <h3>Заявка</h3>
                <p>Оставляете заявку на сайте или в WhatsApp.</p>
            </div>

            <div class="process-card">
                <div class="process-number">2</div>
                <h3>Консультация</h3>
                <p>Подбираем университет и специальность.</p>
            </div>

            <div class="process-card">
                <div class="process-number">3</div>
                <h3>Документы</h3>
                <p>Помогаем собрать и оформить пакет документов.</p>
            </div>

            <div class="process-card">
                <div class="process-number">4</div>
                <h3>Подача</h3>
                <p>Подаём документы в выбранный университет.</p>
            </div>

            <div class="process-card">
                <div class="process-number">5</div>
                <h3>Зачисление</h3>
                <p>Получаете официальное приглашение на обучение.</p>
            </div>

            <div class="process-card">
                <div class="process-number">6</div>
                <h3>Переезд</h3>
                <p>Помогаем с приездом, ВНЖ и адаптацией в Баку.</p>
            </div>

        </div>

    </div>
</section>

<section id="apply" style="padding:60px 20px;">

<div class="contact-form">

    <h2>{{ __('site.get_consultation') }}</h2>

    <p style="margin-bottom:25px;color:#94a3b8;">
        {{ __('site.contact_description') }}
    </p>

    @if(session('success'))
<div class="success-message">
    {{ session('success') }}
</div>
@endif

<div id="successMessage" class="success-message" style="display:none;">
    ✅ <span id="successText"></span>
</div>

<form id="applicationForm" class="contact-form">
    @csrf

        <input
            type="text"
            name="full_name"
            placeholder="{{ __('site.your_name') }}"
            required
        >

        <br><br>

        <input
            type="text"
            name="phone"
            placeholder="{{ __('site.phone') }}"
            required
        >

        <br><br>

        <input
            type="text"
            name="country"
            placeholder="{{ __('site.country') }}"
        >

        <br><br>

        <input
            type="text"
            name="university"
            placeholder="{{ __('site.desired_university') }}"
        >

        <br><br>

        <button type="submit">
            <p>Получить консультацию бесплатно</p>
        </button>
<p class="whatsapp-note">
📱 Или напишите нам в WhatsApp и получите ответ быстрее
</p>

    </form>

<div style="margin-top:20px;color:#cbd5e1;text-align:left;">
✓ {{ __('site.free_consultation') }}<br>
✓ {{ __('site.answer_15_minutes') }}<br>
✓ {{ __('site.support_until_admission') }}
</div>

</div>

</section>

<section class="section">
    <div class="container">

        <h2 class="section-title">
            Почему иностранные студенты выбирают Азербайджан?
        </h2>

        <div class="azerbaijan-grid">

            <div class="azer-card">
                <div class="azer-icon">🎓</div>
                <h3>Международные дипломы</h3>
                <p>Дипломы азербайджанских университетов признаются во многих странах.</p>
            </div>

            <div class="azer-card">
                <div class="azer-icon">💰</div>
                <h3>Доступное обучение</h3>
                <p>Стоимость обучения значительно ниже, чем во многих странах Европы.</p>
            </div>

            <div class="azer-card">
                <div class="azer-icon">🌍</div>
                <h3>Безопасная среда</h3>
                <p>Комфортная и безопасная страна для иностранных студентов.</p>
            </div>

            <div class="azer-card">
                <div class="azer-icon">🏙️</div>
                <h3>Современный Баку</h3>
                <p>Развитая инфраструктура, транспорт и студенческая жизнь.</p>
            </div>

        </div>

    </div>
</section>

<section class="section">
    <div class="container">

        <h2 class="section-title">
            Университеты Азербайджана
        </h2>

        <div class="universities">

            <div class="university-card">
                <img src="/images/universities/ada.jpg" alt="ADA University">
                <h3>ADA University</h3>
            </div>

            <div class="university-card">
                <img src="/images/universities/khazar.jpg" alt="Khazar University">
                <h3>Khazar University</h3>
            </div>

            <div class="university-card">
                <img src="/images/universities/unec.jpg" alt="UNEC">
                <h3>UNEC</h3>
            </div>

            <div class="university-card">
                <img src="/images/universities/wcu.jpg" alt="Western Caspian">
                <h3>Western Caspian</h3>
            </div>

        </div>

    </div>

</section>

</div>

</section>

<section class="section">

<div class="container">

<h2 class="section-title">
{{ __('site.popular_universities') }}
</h2>

<div class="cards">

<div class="card">
<h3>ADA University</h3>
</div>

<div class="card">
<h3>UNEC</h3>
</div>

<div class="card">
<h3>Khazar University</h3>
</div>

<div class="card">
<h3>Baku Engineering University</h3>
</div>

</div>

</div>

</section>

<section class="section" id="contact">

<div class="container">

<h2 class="section-title">
{{ __('site.contact_us') }}
</h2>

<div class="card">

<p>Email: info@amirayglobal.com</p>

<br>

<p>WhatsApp: +994 10 226 69 28 </p>

</div>

</div>

</section>

<footer>

<div class="container">
© 2026 Kent Academy Consulting
</div>

</footer>

<a href="https://wa.me/994102266928?text=Здравствуйте!%20Меня%20интересует%20поступление%20в%20университеты%20Азербайджана."
   class="whatsapp-button"
   target="_blank">

<svg xmlns="http://www.w3.org/2000/svg"
     width="38"
     height="38"
     viewBox="0 0 24 24"
     fill="white">

<path d="M20.52 3.48A11.82 11.82 0 0 0 12.07 0C5.52 0 .19 5.33.19 11.88c0 2.09.55 4.13 1.59 5.93L0 24l6.36-1.67a11.84 11.84 0 0 0 5.71 1.46h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.23-6.15-3.44-8.43zM12.08 21.74a9.8 9.8 0 0 1-4.99-1.36l-.36-.21-3.78.99 1.01-3.68-.23-.38a9.77 9.77 0 0 1-1.5-5.22c0-5.41 4.4-9.81 9.82-9.81 2.62 0 5.08 1.02 6.92 2.87a9.74 9.74 0 0 1 2.88 6.94c0 5.41-4.4 9.82-9.77 9.82zm5.39-7.34c-.29-.14-1.72-.85-1.98-.95-.27-.1-.46-.14-.65.15-.19.28-.75.95-.91 1.14-.17.19-.34.21-.63.07-.29-.14-1.22-.45-2.33-1.45-.86-.76-1.44-1.69-1.61-1.98-.17-.28-.02-.43.13-.57.13-.13.29-.34.43-.5.14-.17.19-.29.29-.48.09-.19.05-.36-.02-.5-.07-.14-.65-1.57-.89-2.15-.24-.57-.48-.49-.65-.5h-.55c-.19 0-.5.07-.76.36-.26.28-1 1-.99 2.43 0 1.43 1.03 2.81 1.18 3 .14.19 2.03 3.11 4.92 4.36.69.3 1.23.48 1.65.62.69.22 1.32.19 1.82.12.56-.08 1.72-.7 1.96-1.38.24-.69.24-1.27.17-1.39-.07-.12-.26-.19-.55-.33z"/>

</svg>

<span class="whatsapp-tooltip">
📩 Ask on WhatsApp
</span>

</a>

<script>

const btn = document.querySelector('.language-btn');
const menu = document.querySelector('.language-menu');

btn.addEventListener('click', function(e){

    e.preventDefault();
    e.stopPropagation();

    menu.classList.toggle('show');

});

menu.addEventListener('click', function(e){
    e.stopPropagation();
});

document.addEventListener('click', function(){

    if(menu.classList.contains('show')){
        menu.classList.remove('show');
    }

});

</script>

<script>
document.getElementById('applicationForm').addEventListener('submit', function(e) {

    e.preventDefault();

    let form = this;

    let formData = new FormData(form);

    fetch("{{ LaravelLocalization::localizeUrl('/apply') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
            "Accept": "application/json"
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if(data.success){

            document.getElementById('successText').innerText = data.message;

            document.getElementById('successMessage').style.display = 'block';

            form.reset();

            document.getElementById('successMessage')
                .scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

        }

    })
    .catch(error => {
        console.error(error);
    });

});
</script>

</body>
</html>
