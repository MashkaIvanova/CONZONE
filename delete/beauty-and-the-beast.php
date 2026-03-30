<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONZONE | Beauty and the Beast</title>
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
                            <div class="result-header"><span class="res-label">ARTIST</span><div class="res-line"></div></div>
                            <div class="res-value">JPEGMAFIA</div>
                        </a>
                        <div class="result-block">
                            <div class="result-header"><span class="res-label">LYRICS</span><div class="res-line"></div></div>
                            <div class="res-value">‘Kingdom Hearts Key’</div>
                        </div>
                        <div class="result-block">
                            <div class="result-header"><span class="res-label">GENRES</span><div class="res-line"></div></div>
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

        <div class="song-page beauty-page">
            <div class="song-header">
                <a href="news-bully.html" class="back-link">← BACK TO ALBUM</a>
                <div class="label">BULLY / TRACK 16</div>
                <h1>BEAUTY AND THE BEAST</h1>
                <div class="song-meta">YE | LIVE FROM HAIKOU</div>
            </div>

            <div class="song-two-columns">
                <!-- ЛЕВАЯ КОЛОНКА: КАРТИНКА + ОПИСАНИЕ + ВИДЕО -->
                <div class="song-left">
                    <div class="song-cover">
                        <img src="images/ye.png" alt="BULLY">
                    </div>
                    <div class="artist-info">
        <a href="artists-auth.html" class="artist-link">
            <img src="images/kanye.jpg" class="artist-icon" alt="YE">
            <span class="artist-name">YE (KANYE WEST)</span>
        </a>
        <div class="social-links">
            <a href="#" class="social-link">🐦 TWITTER</a>
            <a href="#" class="social-link">📸 INSTAGRAM</a>
            <a href="#" class="social-link">🎵 SPOTIFY</a>
            <a href="#" class="social-link">💿 DISCOGS</a>
        </div>
    </div>
                    <div class="song-description-short">
                        <p>The second composition from 'BULLY', which Ye called "live from Haikou" — a live recording captured during his China performance. The track juxtaposes fragile piano melodies with distorted, industrial percussion. Lyrically, it explores the duality of fame: the beauty of success and the beast of public expectation. The live version captures the raw energy of the moment, with crowd reactions woven into the mix.</p>
                    </div>

                    <!-- ДВА ВИДЕО ДРУГ ПОД ДРУГОМ -->
                    <div class="videos-stack">
                        <div class="video-item">
                            <div class="video-label">LEFT FRAME</div>
                            <div class="video-container-half">
                                <video class="video-left-half" autoplay loop muted playsinline>
                                    <source src="images/beauty.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                        <div class="video-item">
                            <div class="video-label">RIGHT FRAME</div>
                            <div class="video-container-half">
                                <video class="video-right-half" autoplay loop muted playsinline>
                                    <source src="images/beauty.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ПРАВАЯ КОЛОНКА: ТЕКСТ ПЕСНИ -->
                <div class="song-right">
                    <div class="lyrics-container">
                        <div class="lyric-section">
                            <div class="section-label">PRE-CHORUS</div>
                            <div class="lyric-line">It's been a long time coming</div>
                            <div class="lyric-line">Fresh new tires, I'm still running</div>
                            <div class="lyric-line">It's a few things I'm overcoming</div>
                            <div class="lyric-line">Man, the checks still clear, still</div>
                        </div>

                        <div class="lyric-section">
                            <div class="section-label">CHORUS</div>
                            <div class="lyric-line">Think about it every night and day</div>
                            <div class="lyric-line">To try to stay away, to keep my audience</div>
                            <div class="lyric-line">So don't take this as disrespect, I'm sitting here trying to redirect them</div>
                            <div class="lyric-line">Think about it every night and day</div>
                            <div class="lyric-line">To try to stay away, to keep my audience</div>
                            <div class="lyric-line">So don't take this as disrespect, I'm still here in a trifecta</div>
                        </div>

                        <div class="lyric-section">
                            <div class="section-label">PRE-CHORUS</div>
                            <div class="lyric-line">It's been a long time coming</div>
                            <div class="lyric-line">Fresh new tires, I'm still running</div>
                            <div class="lyric-line">It's a few things I'm overcoming</div>
                            <div class="lyric-line">Man, the checks still clear, still</div>
                        </div>

                        <div class="lyric-section">
                            <div class="section-label">CHORUS</div>
                            <div class="lyric-line">Think about it every night and day</div>
                            <div class="lyric-line">To try to stay away, to keep my audience</div>
                            <div class="lyric-line">So don't take this as disrespect, I'm sitting here trying to redirect them</div>
                            <div class="lyric-line">Think about it every night and day</div>
                            <div class="lyric-line">To try to stay away, to keep my audience</div>
                            <div class="lyric-line">So don't take this as disrespect, I'm still here in a trifecta</div>
                        </div>

                        <div class="lyric-section">
                            <div class="section-label">OUTRO</div>
                            <div class="lyric-line">Never put me down, put me down, put me down</div>
                            <div class="lyric-line">Down, down</div>
                            <div class="lyric-line">Never put me down, put me down, put me down</div>
                            <div class="lyric-line">Down, down</div>
                            <div class="lyric-line">Any—</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const input = document.getElementById('main-search');
        const dropdown = document.getElementById('search-dropdown');
        input.addEventListener('input', () => {
            if (input.value.length > 0) dropdown.classList.add('show');
            else dropdown.classList.remove('show');
        });
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-container')) dropdown.classList.remove('show');
        });
    </script>
</body>
</html>