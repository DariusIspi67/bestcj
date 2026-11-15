<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BEST Courses in Spring 2027</title>
    <link rel="icon" type="image/png" href="/images/roata.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Press+Start+2P&display=swap"
        rel="stylesheet">
    <style>
        /* ===== Top bar logo sizes: change these two numbers (phones use 70% of them automatically) ===== */
        :root {
            --logo-courses-height: 32px;
            /* BEST Courses logo */
            --logo-best-height: 66px;
            /* BEST Cluj-Napoca logo */
        }

        [hidden] {
            display: none !important;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            background: #0b0b17;
            color: #fff;
            font-family: 'Press Start 2P', monospace;
        }

        body.game {
            height: 100%;
            overflow: hidden;
        }

        body.classic {
            overflow: auto;
        }

        img {
            display: block;
        }

        /* ================= INTRO ================= */
        #intro {
            position: fixed;
            inset: 0;
            display: grid;
            place-items: center;
            background: #0b0b17;
            z-index: 10;
        }

        .scene {
            position: relative;
            width: min(100vw, 200vh);
        }

        .scene img {
            width: 100%;
        }

        #bubble,
        #hint {
            background: #f4f1de;
            color: #14142b;
            border: 4px solid #14142b;
            box-shadow: 4px 4px 0 #14142b;
            text-align: center;
            line-height: 1.6;
        }

        #bubble {
            position: absolute;
            left: 15%;
            top: 4%;
            transform: translateX(-50%);
            width: 20%;
            min-height: 15%;
            height: auto;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 2%;
            font-size: clamp(8px, 1.5vw, 16px);
            line-height: 1.6;
            overflow-wrap: break-word;
            text-align: center;
        }

        .actions {
            position: absolute;
            left: 50%;
            bottom: 5%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            width: 90%;
        }

        .pbtn {
            font-family: 'Press Start 2P', monospace;
            font-size: clamp(8px, 1.4vw, 14px);
            cursor: pointer;
            background: #f4c430;
            color: #14142b;
            border: 4px solid #14142b;
            box-shadow: 4px 4px 0 #14142b;
            padding: 12px 16px;
        }

        .pbtn.alt {
            background: #f4f1de;
        }

        .pbtn:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0 #14142b;
        }

        .stack {
            display: none;
        }

        .panel {
            display: block;
        }

        /* Portrait phones / tablets: stack the two halves of the scene vertically */
        @media (max-aspect-ratio: 3/4) {
            .scene {
                --s: min(calc(100vw - 32px), calc((100vh - 210px) / 2));
                --s: min(calc(100vw - 32px), calc((100dvh - 210px) / 2));
                width: var(--s);
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0;
            }

            .scene .scene-wide {
                display: none;
            }

            .stack {
                order: 1;
                display: block;
                width: var(--s);
                background: #0b0b17;
                border: 4px solid #14142b;
                box-shadow: 4px 4px 0 #14142b;
                overflow: hidden;
            }

            .panel {
                width: 100%;
                aspect-ratio: 1;
                background-color: #0b0b17;
                background-image: url('/images/intro-scene.svg');
                background-position: 0 0;
                background-size: 200% 100%;
                background-repeat: no-repeat;
                image-rendering: pixelated;
            }

            .panel-glass {
                background-position: 100% 0;
            }

            .scene #bubble {
                order: 0;
                margin-bottom: 22px;
                position: relative;
                left: auto;
                top: auto;
                transform: none;
                width: 100%;
                min-height: 64px;
                padding: 12px 14px;
                font-size: clamp(11px, 2.8vw, 16px);
                line-height: 1.6;
            }

            .scene #bubble::after {
                content: '';
                position: absolute;
                left: 28%;
                bottom: -14px;
                border: 10px solid transparent;
                border-top-color: #14142b;
                border-bottom: 0;
            }

            .scene .actions {
                order: 2;
                position: static;
                transform: none;
                width: 100%;
                margin-top: 20px;
            }

            .scene .pbtn {
                font-size: clamp(10px, 2.8vw, 14px);
                padding: 12px 14px;
            }
        }

        /* ================= GAME (map) ================= */
        #sea {
            position: fixed;
            inset: 0;
            background: #1b6ca8 url('/images/sea.svg') 0 0 / 128px 128px;
            image-rendering: pixelated;
            touch-action: none;
            cursor: none;
        }

        .island {
            position: absolute;
            transform: translate(-50%, -50%);
            background: none;
            border: 0;
            padding: 0;
            cursor: pointer;
            color: #fff;
            font: inherit;
            font-size: 10px;
            text-shadow: 2px 2px 0 #14142b;
            text-align: center;
        }

        .island img {
            width: clamp(64px, 10vw, 110px);
            margin: 0 auto 6px;
        }

        #lens {
            position: fixed;
            width: clamp(240px, 38vmin, 420px);
            aspect-ratio: 1;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 5;
        }

        #lens::before {
            content: '';
            position: absolute;
            inset: 8.6%;
            border-radius: 50%;
            box-shadow: 0 0 0 200vmax rgba(5, 5, 15, .94);
        }

        #lens img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        #hint {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 6;
            width: auto;
            max-width: 90vw;
            padding: 10px 16px;
            font-size: clamp(9px, 1.4vw, 14px);
            line-height: 1.5;
            pointer-events: none;
        }

        #to-classic {
            position: fixed;
            right: 14px;
            bottom: 14px;
            z-index: 6;
            cursor: pointer;
        }


        #card {
            position: fixed;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            z-index: 20;
            width: min(92vw, 420px);
            background: #f4f1de;
            color: #14142b;
            border: 4px solid #14142b;
            box-shadow: 4px 4px 0 #14142b;
            padding: 16px;
            font-size: 11px;
            line-height: 1.7;
        }

        #card h3 {
            margin: 0 0 8px;
            font-size: 13px;
        }

        #card p {
            margin: 4px 0;
        }

        #card .row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        #card a {
            display: inline-block;
            margin-top: 0;
            background: #f4c430;
            color: #14142b;
            text-decoration: none;
            border: 4px solid #14142b;
            box-shadow: 3px 3px 0 #14142b;
            padding: 8px 12px;
            font-family: 'Press Start 2P', monospace;
            font-size: 9px;
        }

        #close {
            position: absolute;
            top: 4px;
            right: 8px;
            background: none;
            border: 0;
            font: inherit;
            font-size: 16px;
            cursor: pointer;
            color: #14142b;
        }

        /* ================= CLASSIC (serious) ================= */
        #classic {
            background: #f4f1de;
            color: #14142b;
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
        }

        #classic h1,
        #classic h2,
        #classic h3 {
            font-family: 'Press Start 2P', monospace;
            line-height: 1.5;
        }

        .top {
            position: sticky;
            top: 0;
            z-index: 30;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 10px 20px;
            background: #0b0b17;
            color: #fff;
            border-bottom: 4px solid #f4c430;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
            text-decoration: none;
        }

        .brand img {
            display: block;
            width: auto;
            max-width: 100%;
            image-rendering: auto;
        }

        .logo-courses {
            height: var(--logo-courses-height);
        }

        .logo-best {
            height: var(--logo-best-height);
        }

        .top nav {
            display: flex;
            gap: 18px;
            margin-left: auto;
        }

        .top nav a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .top nav a:hover {
            color: #f4c430;
        }

        .btn {
            display: inline-block;
            font-family: 'Inter', system-ui, sans-serif;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            background: #f4c430;
            color: #14142b;
            border: 3px solid #14142b;
            box-shadow: 3px 3px 0 #14142b;
            padding: 9px 14px;
        }

        .btn.alt {
            background: #fff;
        }

        .btn:active {
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 #14142b;
        }

        .hero {
            background: #1b6ca8 url('/images/sea.svg') 0 0 / 96px 96px;
            color: #fff;
            padding: 64px 20px;
            image-rendering: pixelated;
        }

        .hero-in {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
        }

        .hero h1 {
            font-size: clamp(20px, 4vw, 38px);
            margin: 0 0 16px;
            text-shadow: 3px 3px 0 #14142b;
        }

        .hero p {
            max-width: 480px;
            font-size: 17px;
            line-height: 1.6;
            text-shadow: 1px 1px 0 #14142b;
            margin: 0;
        }

        .chips {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 18px 0 22px;
        }

        .chip {
            background: #0b0b17;
            color: #fff;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            border: 2px solid #14142b;
        }

        .hero-img {
            width: clamp(120px, 22vw, 220px);
            flex: none;
        }

        .block {
            max-width: 1000px;
            margin: 0 auto;
            padding: 48px 20px;
            scroll-margin-top: 70px;
        }

        .block h2 {
            font-size: clamp(14px, 2.4vw, 20px);
            margin: 0 0 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        .course {
            background: #fff;
            border: 4px solid #14142b;
            box-shadow: 4px 4px 0 #14142b;
            padding: 16px;
            display: flex;
            flex-direction: column;
        }

        .course h3 {
            font-size: 12px;
            margin: 0 0 10px;
        }

        .course .where {
            font-weight: 700;
            margin: 0 0 6px;
        }

        .course p {
            margin: 2px 0;
            font-size: 14px;
            line-height: 1.5;
        }

        .course .row {
            margin-top: auto;
            padding-top: 14px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .steps {
            counter-reset: s;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            padding: 0;
            list-style: none;
            margin: 0;
        }

        .steps li {
            counter-increment: s;
            background: #fff;
            border: 4px solid #14142b;
            padding: 16px 16px 16px 60px;
            position: relative;
            font-size: 15px;
            line-height: 1.5;
        }

        .steps li::before {
            content: counter(s);
            position: absolute;
            left: 14px;
            top: 12px;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            background: #f4c430;
            border: 3px solid #14142b;
            font-family: 'Press Start 2P', monospace;
            font-size: 12px;
        }

        .steps b {
            display: block;
            margin-bottom: 4px;
        }

        /* TESTIMONIALS */
        .stories {
            background: #0b0b17;
            color: #fff;
            width: 100%;
        }

        .stories .block {
            padding-top: 48px;
            padding-bottom: 48px;
        }

        .story {
            background: #14142b;
            border: 4px solid #8fd0f2;
            padding: 16px;
            font-size: 14px;
            line-height: 1.6;
        }

        .story strong {
            display: block;
            color: #f4c430;
            margin-bottom: 6px;
        }

        .stories .block {
            padding-top: 48px;
            padding-bottom: 48px;
        }

        .story-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }

        .story {
            flex: 0 1 calc((100% - 36px) / 3);
            min-width: 240px;
            background: #14142b;
            border: 4px solid #8fd0f2;
            padding: 16px;
            font-size: 14px;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .story strong {
            display: block;
            color: #f4c430;
            margin-bottom: 2px;
        }

        .story .where {
            margin: 0;
            font-size: 12px;
            color: #8fd0f2;
        }

        .story .quote {
            margin: 0;
        }

        .story-photo {
            display: block;
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            object-position: center top;
            border-radius: 12px;
            background: #0b0b17;
            image-rendering: auto;
        }

        .story-avatar {
            width: 100%;
            aspect-ratio: 1 / 1;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #0b0b17;
            border: 3px dashed #8fd0f2;
            color: #f4c430;
            font-family: 'Press Start 2P', monospace;
            font-size: 40px;
        }

        @media (max-width: 600px) {
            .story {
                flex-basis: 100%;
            }
        }

        /* FAQ */
        .faq-intro {
            margin: -8px 0 22px;
            font-size: 16px;
            line-height: 1.6;
        }

        .faq-list {
            max-width: 820px;
            display: grid;
            gap: 14px;
            margin-bottom: 26px;
        }

        .faq-item {
            background: #fff;
            border: 4px solid #14142b;
            box-shadow: 4px 4px 0 #14142b;
        }

        .faq-item summary {
            list-style: none;
            cursor: pointer;
            position: relative;
            padding: 14px 62px 14px 16px;
            font-weight: 700;
            font-size: 16px;
            line-height: 1.4;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: '+';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            background: #f4c430;
            border: 3px solid #14142b;
            font-family: 'Press Start 2P', monospace;
            font-size: 14px;
        }

        .faq-item[open] summary::after {
            content: '-';
        }

        .faq-item summary:focus-visible {
            outline: 3px solid #1b6ca8;
            outline-offset: -6px;
        }

        .faq-item p {
            margin: 0;
            padding: 0 16px 16px;
            font-size: 15px;
            line-height: 1.6;
        }

        .contact {
            font-size: 15px;
            line-height: 1.8;
        }

        .contact b {
            display: inline-block;
            min-width: 110px;
        }

        .contact-person {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .contact-photo {
            flex: none;
            width: 150px;
            height: 190px;
            object-fit: cover;
            object-position: center top;
            border: 4px solid #14142b;
            border-radius: 24px;
            box-shadow: 4px 4px 0 #14142b;
        }

        .contact-info b {
            min-width: 170px;
        }

        .contact-best {
            margin-top: 32px;
        }

        .contact-col,
        .contact-best {
            width: fit-content;
            max-width: 100%;
        }

        .contact-title {
            text-align: center;
        }

        .contact .contact-title b {
            display: inline;
            min-width: 0;
        }

        @media (min-width: 980px) {
            .contact-grid {
                display: grid;
                grid-template-columns: 3fr 2fr;
                gap: 48px;
                align-items: start;
                justify-items: center;
            }

            .contact-best {
                margin-top: 0;
            }
        }

        @media (max-width: 650px) {
            .contact-person {
                flex-direction: column;
                align-items: flex-start;
            }

            .contact-photo {
                order: -1;
                align-self: center;
                width: 130px;
                height: 165px;
            }
        }

        footer.foot {
            background: #0b0b17;
            color: #8fd0f2;
            text-align: center;
            padding: 22px 20px;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            #bubble {
                width: 25%;
                min-height: 12%;
                padding: 1%;
                font-size: 6px;
                line-height: 1.4;
            }

            .top {
                flex-wrap: wrap;
                gap: 8px 10px;
                padding: 10px 14px;
            }

            .brand {
                gap: 10px;
            }

            .logo-courses {
                height: calc(var(--logo-courses-height) * 0.7);
            }

            .logo-best {
                height: calc(var(--logo-best-height) * 0.7);
            }

            .top .play {
                margin-left: auto;
                font-size: 12px;
                padding: 8px 10px;
            }

            .top nav {
                order: 3;
                width: 100%;
                margin-left: 0;
                gap: 6px;
                justify-content: space-between;
            }

            .top nav a {
                font-size: 13px;
                white-space: nowrap;
            }

            .hero {
                padding: 40px 20px;
            }

            .hero-in {
                flex-direction: column-reverse;
                align-items: flex-start;
            }

            .hero-img {
                width: 110px;
            }
        }
    </style>
</head>

<body class="game">

    {{-- ============ 1. INTRO ============ --}}
    <section id="intro">
        <div class="scene">
            <img class="scene-wide" src="/images/intro-scene.svg" alt="Pirate on a ship looking through a spyglass">
            <div class="stack" aria-hidden="true">
                <div class="panel panel-ship"></div>
                <div class="panel panel-glass"></div>
            </div>
            <div id="bubble"><span id="speech"></span></div>
            <div class="actions">
                <button class="pbtn" id="go" hidden>Let's sail!</button>
                <button class="pbtn alt" id="skip">Classic site</button>
            </div>
        </div>
    </section>

    {{-- ============ 2. GAME ============ --}}
    <section id="sea" hidden>
        <div id="hint">Move the spyglass and find the islands ⚓</div>

        @foreach ($courses as $i => $c)
            <button class="island" data-i="{{ $i }}"
                style="left: {{ $c['x'] }}%; top: {{ $c['y'] }}%">
                <img src="/images/island.svg" alt="">
                {{ $c['city'] }}
            </button>
        @endforeach

        <div id="lens"><img src="/images/lens-ring.svg" alt=""></div>
        <button class="pbtn alt" id="to-classic">Classic site</button>
    </section>

    <div id="card" hidden>
        <button id="close" aria-label="Close">×</button>
        <h3 id="c-name"></h3>
        <p id="c-where"></p>
        <p id="c-dates"></p>
        <p id="c-deadline"></p>
        <p id="c-price"></p>
        <div class="row">
            <a id="c-link" href="#" target="_blank" rel="noopener">Explore</a>
            <a id="c-apply" href="#" target="_blank" rel="noopener">Apply</a>
        </div>
    </div>

    {{-- ============ 3. CLASSIC ============ --}}
    <div id="classic" hidden>
        <header class="top">
            <a class="brand" href="#top">
                <img class="logo-courses" src="/images/BESTcourses.png" alt="BEST Courses">
                <img class="logo-best" src="/images/BESTlogo.png" alt="BEST Cluj-Napoca">
            </a>
            <nav>
                <a href="#courses">Courses</a>
                <a href="#apply">How to apply</a>
                <a href="#stories">Stories</a>
                <a href="#faq">FAQ</a>
                <a href="#contact">Contact</a>
            </nav>
            <button class="btn play" id="to-game">Play the pirate game</button>
        </header>

        <main id="top">
            <section class="hero">
                <div class="hero-in">
                    <div>
                        <h1>Spring Courses</h1>
                        <p>Pick a city, spend a couple of days learning something new and meet students from all over
                            Europe.</p>
                        <div class="chips">
                            <span class="chip">{{ count($courses) }} courses</span>
                            <span class="chip">{{ collect($courses)->pluck('country')->unique()->count() }}
                                countries</span>
                        </div>
                        <a class="btn" href="#courses">See all courses</a>
                    </div>
                    <img class="hero-img" src="/images/island.svg" alt="">
                </div>
            </section>

            <section class="block" id="courses">
                <h2>All courses</h2>
                <div class="grid">
                    @foreach ($courses as $c)
                        <article class="course">
                            <h3>{{ $c['name'] }}</h3>
                            <p class="where">{{ $c['city'] }}, {{ $c['country'] }}</p>
                            <p>{{ $c['dates'] }}</p>
                            <p>Apply by {{ $c['deadline'] }}</p>
                            <p>Price: {{ $c['price'] }}</p>
                            <div class="row">
                                <a class="btn" href="{{ $c['apply'] ?? '#' }}">Apply</a>
                                <a class="btn alt" target="_blank" rel="noopener"
                                    href="https://www.google.com/maps/@?api=1&map_action=pano&viewpoint={{ $c['lat'] }},{{ $c['lng'] }}">
                                    View</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="block" id="apply">
                <h2>How to apply</h2>
                <ol class="steps">
                    <li><b>Choose a course</b>Browse the list and pick the topic and city you like.</li>
                    <li><b>Write a motivational letter</b>Tell us why you want to go and what you will bring.</li>
                    <li><b>Apply and wait</b>Send your application before the deadline and wait for the selection
                        results.</li>
                </ol>
            </section>

            <section class="stories" id="stories">
                <div class="block">
                    <h2>Stories</h2>

                    {{-- Edit the stories here. 'photo' is optional: leave it null (or the file missing) and a letter avatar is shown. --}}
                    @php
                        $stories = [
                            [
                                'name' => 'Sabina Bucea',
                                'where' => 'Barcelona, Spain',
                                'photo' => 'images/Sabina.jpg.jpeg',
                                'quote' =>
                                    '„Un curs BEST înseamnă mult mai mult decât partea academică. De la activitățile organizate până la serile petrecute împreună cu ceilalți participanți, fiecare zi a fost diferită și plină de surprize. Am plecat cu prieteni din toate colțurile Europei și cu dorința de a participa la cât mai multe cursuri!”',
                            ],
                            [
                                'name' => 'Alexia Adam',
                                'where' => 'Isparta, Turkey',
                                'photo' => 'images/alexia.jpeg',
                                'quote' =>
                                    '„Mi-a plăcut enorm faptul că am putut combina învățatul cu explorarea unui oraș nou. Am vizitat locuri superbe, am încercat mâncăruri tradiționale și am cunoscut cultura locală alături de oameni minunați. A fost genul de experiență din care nu vrei să te mai întorci acasă!”',
                            ],
                            [
                                'name' => 'Catinca Iacob',
                                'where' => 'Porto, Portugal',
                                'photo' => 'images/catinca.jpeg',
                                'quote' =>
                                    '„A fost prima mea experiență de acest gen și sincer nu știam exact la ce să mă aștept. Mi-am făcut curaj să aplic și a fost una dintre cele mai bune decizii! Am descoperit un oraș nou, am cunoscut oameni extraordinari și am învățat o mulțime de lucruri, atât în cadrul cursurilor, cât și despre mine.”',
                            ],
                            [
                                'name' => 'Alex Magerusan',
                                'where' => 'Barcelona, Spain',
                                'photo' => 'images/Tudor.jpg',
                                'quote' =>
                                    '„Nu mă așteptam ca în doar câteva zile să cunosc atât de mulți oameni din țări diferite și să ajung să mă simt atât de apropiat de ei. A fost o experiență care mi-a schimbat perspectiva asupra călătoriilor și mi-a demonstrat că uneori cele mai frumoase amintiri apar atunci când ieși din zona de confort.”',
                            ],
                            [
                                'name' => 'Capitan Dragos',
                                'where' => 'Isparta, Turkey',
                                'photo' => 'images/capitan.jpg',
                                'quote' =>
                                    '„Cel mai mult mi-a plăcut atmosfera. Chiar dacă la început nu cunoșteam pe nimeni, am ajuns foarte repede să mă simt parte dintr-o comunitate. Toată lumea era deschisă, prietenoasă și dornică să descopere lucruri noi. BEST mi-a arătat cât de frumoasă poate fi experiența universitară dincolo de facultate.”',
                            ],
                        ];
                    @endphp

                    <div class="story-list">
                        @foreach ($stories as $s)
                            <article class="story">
                                @if (!empty($s['photo']) && file_exists(public_path($s['photo'])))
                                    <img class="story-photo" src="/{{ $s['photo'] }}" alt="{{ $s['name'] }}"
                                        loading="lazy">
                                @else
                                    <div class="story-avatar" aria-hidden="true">
                                        {{ strtoupper(mb_substr($s['name'], 0, 1)) }}</div>
                                @endif
                                <div>
                                    <strong>{{ $s['name'] }}</strong>
                                    <p class="where">{{ $s['where'] }}</p>
                                </div>
                                <p class="quote">{{ $s['quote'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>


            <section class="block" id="faq">
                <h2>FAQ</h2>
                <p class="faq-intro">Got a question and not sure who to ask? Start here.</p>

                {{-- Edit the questions here: 'q' is the question, 'a' the answer. Add or remove lines freely. --}}
                @php
                    $faqs = [
                        [
                            'q' => 'Why are the courses so cheap?',
                            'a' =>
                                'BEST groups look for funding from partners such as universities, companies and, in some countries, student unions. This support is what keeps the participation fee low for students.',
                        ],
                        [
                            'q' => 'Why do some events have a fee and others do not?',
                            'a' =>
                                'The fee mostly depends on the situation of the organising BEST group and on how much support it gets from its university and student union.',
                        ],
                        [
                            'q' => 'What is the maximum fee for a BEST event?',
                            'a' =>
                                'The maximum is 10 euro per day and never more than 100 euro in total. Whether you pay the full or the reduced fee depends on the country where you study. The price of each course is shown on its card.',
                        ],
                        [
                            'q' => 'How is the selection done?',
                            'a' =>
                                'The organisers look at regional diversity (usually no more than one participant per city or country), your motivation letter and, sometimes, your educational background. They also try to keep a balance between male and female participants.',
                        ],
                        [
                            'q' => 'Can I apply for every event?',
                            'a' =>
                                'Yes, you can, but it is not always a good idea. Some courses need previous knowledge, and a beginner course in your own field may feel too basic for you.',
                        ],
                        [
                            'q' => 'How many events can I apply for in one season?',
                            'a' =>
                                'Up to three BEST Courses and three other educational or leisure events per season. You can be accepted to only one BEST Course per season.',
                        ],
                        [
                            'q' => 'What should I do after I am accepted?',
                            'a' =>
                                "Follow the instructions you get from the organisers and read BEST's Never Alone Guide, which explains the next steps.",
                        ],
                        [
                            'q' => 'What is the BEST Spirit?',
                            'a' =>
                                'It is hard to explain and much easier to feel. The best way to find out is to apply for a course and experience it yourself.',
                        ],
                        [
                            'q' => 'What if I catch the BEST Spirit?',
                            'a' =>
                                'You will probably want to go to more events, and you may even join your local BEST group to organise events yourself.',
                        ],
                        [
                            'q' => 'What if I am not accepted?',
                            'a' =>
                                'Do not give up. You can apply again in any later season (Winter, Spring, Summer or Autumn), or join BEST and take part in internal events.',
                        ],
                        [
                            'q' => 'Can I get ECTS credits for a BEST event?',
                            'a' =>
                                'After the final examination you receive a BEST Certificate that describes the content of the course. Your home university decides whether it gives you credits for it.',
                        ],
                    ];
                @endphp

                <div class="faq-list">
                    @foreach ($faqs as $f)
                        <details class="faq-item">
                            <summary>{{ $f['q'] }}</summary>
                            <p>{{ $f['a'] }}</p>
                        </details>
                    @endforeach
                </div>

                <a class="btn" href="#contact">Contact us</a>
            </section>

            <section class="block contact" id="contact">
                <div class="contact-grid">
                    <div class="contact-col">
                        <p class="contact-title"><b>Contact</b></p>
                        <div class="contact-person">
                            <div class="contact-info">
                                <p><b>Vivaldi Responsible:</b> Pohl Adam</p>
                                <p><b>Email:</b> adam.pohl@bestcj.ro</p>
                                <p><b>Phone:</b> +40 771 567 623</p>
                                <p><b>Instagram:</b> adam._.pohl2411</p>
                            </div>

                            <img src="/images/adam.jpg" alt="Pohl Adam - Main Organiser" class="contact-photo">
                        </div>
                    </div>

                    <div class="contact-best">
                        <p class="contact-title"><b>BEST Cluj-Napoca</b></p>
                        <p>Str. Constantin Daicoviciu Nr. 15, Bloc turn, Cam. 708</p>
                        <p>400020 Cluj-Napoca, jud. Cluj</p>
                        <p>C.P. 821 O.P. 12</p>
                        <p>ROMANIA</p>
                        <p>cluj@BEST.eu.org</p>
                        <p>Web page: bestcj.ro</p>
                    </div>
                </div>
            </section>

        </main>

        <footer class="foot">BEST Cluj-Napoca · Courses</footer>
    </div>

    <script>
        const courses = @json($courses);
        const $ = (s) => document.querySelector(s);
        const lens = $('#lens');

        function moveLens(x, y) {
            lens.style.left = x + 'px';
            lens.style.top = y + 'px';
        }

        // mode: 'intro' | 'game' | 'classic'
        function show(mode) {
            $('#intro').hidden = mode !== 'intro';
            $('#sea').hidden = mode !== 'game';
            $('#classic').hidden = mode !== 'classic';
            $('#card').hidden = true;
            document.body.className = mode === 'classic' ? 'classic' : 'game';
            window.scrollTo(0, 0);
            if (mode === 'game') moveLens(innerWidth / 2, innerHeight / 2);
            history.replaceState(null, '', mode === 'classic' ? '#classic' : location.pathname);
        }

        // pirate dialog, letter by letter
        const text = 'AHOY! AHOY! Welcome to BEST Courses aboard!';
        let n = 0;
        const timer = setInterval(() => {
            $('#speech').textContent = text.slice(0, ++n);
            if (n >= text.length) {
                clearInterval(timer);
                $('#go').hidden = false;
            }
        }, 45);

        $('#go').onclick = () => show('game');
        $('#skip').onclick = () => show('classic');
        $('#to-classic').onclick = () => show('classic');
        $('#to-game').onclick = () => {
            show('intro');
            $('#go').hidden = false;
            $('#speech').textContent = text;
        };

        // spyglass follows the mouse / finger
        const sea = $('#sea');
        sea.addEventListener('pointermove', (e) => moveLens(e.clientX, e.clientY));
        sea.addEventListener('pointerdown', (e) => moveLens(e.clientX, e.clientY));

        // click an island -> card
        document.querySelectorAll('.island').forEach((b) => {
            b.onclick = () => {
                const c = courses[b.dataset.i];
                $('#c-name').textContent = c.name;
                $('#c-where').textContent = c.city + ', ' + c.country;
                $('#c-dates').textContent = c.dates;
                $('#c-deadline').textContent = 'Apply by ' + c.deadline;
                $('#c-price').textContent = 'Price: ' + c.price;
                $('#c-link').textContent = 'Explore';
                $('#c-link').href = 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' + c.lat +
                    ',' + c.lng;

                $('#c-apply').href = c.apply || '#';
                $('#card').hidden = false;
            };
        });
        $('#close').onclick = () => {
            $('#card').hidden = true;
        };

        // direct link to the serious version: /#classic
        if (location.hash === '#classic') show('classic');
    </script>
</body>

</html>
