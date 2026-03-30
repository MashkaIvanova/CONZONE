<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONZONE | YE - BULLY</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="header-inner">
            <div class="logo-wrapper">
                <a href="index-auth.html"><img src="images/conzone.jpg" alt="CONZONE" class="logo"></a>
            </div>
            
            <div class="search-wrapper">
                <div class="search-container">
                    <img src="images/search.png" alt="search" class="search-icon-img">
                    <input type="text" id="main-search" placeholder="Search lyrics and more...">

                    <div class="search-results-dropdown" id="search-dropdown">
                        <a href="peggi-auth.html" class="result-block" style="text-decoration: none; display: block;">
                            <div class="result-header">
                                <span class="res-label">ARTIST</span>
                                <div class="res-line"></div>
                            </div>
                            <div class="res-value">JPEGMAFIA</div>
                        </a>
                        
                        <div class="result-block">
                            <div class="result-header">
                                <span class="res-label">LYRICS</span>
                                <div class="res-line"></div>
                            </div>
                            <div class="res-value">‘Kingdom Hearts Key’</div>
                        </div>

                        <div class="result-block">
                            <div class="result-header">
                                <span class="res-label">GENRES</span>
                                <div class="res-line"></div>
                            </div>
                            <div class="res-value">Alternative hip-hop</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="auth-group">
                <a href="account-auth.html" class="user-info">
                    <img src="images/userwomen.png" class="user-avatar" alt="avatar">
                    <span class="username">CHAMPOCHA</span>
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <nav class="nav-bar">
            <div class="nav-content">
                <a href="lyrics-auth.html" class="nav-btn">LYRICS</a>
                <div class="nav-divider"></div>
                <a href="artists-auth.html" class="nav-btn">ARTISTS</a>
                <div class="nav-divider"></div>
                <a href="genres-auth.html" class="nav-btn">GENRES</a>
            </div>
        </nav>

        <!-- ШИРОКАЯ НОВОСТЬ -->
        <div class="news-wide">
            <div class="news-wide-header">
                <div class="label">EXCLUSIVE</div>
                <h1>YE RETURNS WITH 'BULLY'</h1>
                <div class="meta">BY YE / NOVEMBER 13, 2025</div>
            </div>

            <!-- ГАЛЕРЕЯ: 3 КАРТИНКИ В РЯД -->
            <div class="gallery-row">
                <div class="gallery-item">
                    <img src="images/ye.png" alt="Bully cover">
                </div>
                <div class="gallery-item">
                    <img src="images/texts.png" alt="Tracklist">
                </div>
                <div class="gallery-item">
                    <img src="images/kanye.jpg" alt="Bully cover">
                </div>
            </div>

            <!-- ТЕКСТ В ДВЕ КОЛОНКИ -->
            <div class="text-columns">
                <p><span class="dropcap">K</span>anye West returns with his 14th studio album 'BULLY' — 18 tracks of raw, unfiltered emotion. From the aggressive opener "Sisters and Brothers" to the haunting closer "Last Breath", the album spans gospel, trap, and orchestral arrangements.</p>
                <p>Travis Scott features on "Father". The album was preceded by live premieres of "Preacher Man" in China and "Beauty and the Beast" recorded live from Haikou.</p>
            </div>

            <!-- ВЫДЕЛЕННЫЕ ТРЕКИ -->
            <div class="highlights-row">
                <a href="preacher-man.html" class="highlight" style="text-decoration: none;">
                    <div class="highlight-label">PREACHER MAN</div>
                    <div class="highlight-text">The first officially presented track, premiered at the concert in China.</div>
                </a>
                <a href="beauty-and-the-beast.html" class="highlight" style="text-decoration: none;">
                    <div class="highlight-label">BEAUTY AND THE BEAST</div>
                    <div class="highlight-text">The second composition, which Ye called "live from Haikou".</div>
                </a>
                <a href="damn.html" class="highlight" style="text-decoration: none;">
                    <div class="highlight-label">DAMN</div>
                    <div class="highlight-text">The explosive third single, already sparking widespread discussion.</div>
                </a>
            </div>

            <!-- ВИДЕО С АВТОВОСПРОИЗВЕДЕНИЕМ И ЗАЦИКЛИВАНИЕМ -->
            <div class="video-section">
                <div class="section-label-sm">OFFICIAL VISUALIZER</div>
                <div class="video-container">
                    <video class="bully-video" autoplay loop muted playsinline>
                        <source src="images/bully.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>

            <div class="credits-light">
                <span>Produced by YE, Mike Dean, The Alchemist</span>
                <span>•</span>
                <span>Feat. Travis Scott on "Father"</span>
            </div>
        </div>
    </main>

    <script>
        const input = document.getElementById('main-search');
        const dropdown = document.getElementById('search-dropdown');

        input.addEventListener('input', () => {
            if (input.value.length > 0) {
                dropdown.classList.add('show');
            } else {
                dropdown.classList.remove('show');
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-container')) {
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>