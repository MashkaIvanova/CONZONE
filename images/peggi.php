<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONZONE | JPEGMAFIA</title>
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
                    <input type="text" id="main-search" placeholder="JPEGMAFIA" value="JPEGMAFIA">

                    <div class="search-results-dropdown" id="search-dropdown">
                        <div class="result-block">
                            <div class="result-header">
                                <span class="res-label">ARTIST</span>
                                <div class="res-line"></div>
                            </div>
                            <div class="res-value">JPEGMAFIA</div>
                        </div>
                        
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

        <div class="artist-vertical">
            <a href="#" class="artist-card-wide">
                <div class="artist-card-content">
                    <div class="artist-text-block">
                        <div class="label">ARTIST</div>
                        <h3>JPEGMAFIA</h3>
                        <p class="artist-description">
                            Born in New York City to Jamaican parents, but bouncing from place to place due to rough circumstances at home. JPEGMAFIA...
                        </p>
                    </div>
                    <div class="artist-img-block">
                        <img src="images/1.png" class="artist-img-wide">
                    </div>
                </div>
            </a>

            <a href="lyrics-auth.html" class="artist-card-wide">
                <div class="artist-card-content">
                    <div class="artist-text-block">
                        <div class="label">LYRICS</div>
                        <h3>Kingdom Hearts Key</h3>
                        <p class="artist-description">
                            Read the lyrics to JPEGMAFIA's song 'Kingdom Hearts Key'.
                        </p>
                    </div>
                    <div class="artist-img-block">
                        <img src="images/2.png" class="artist-img-wide">
                    </div>
                </div>
            </a>

            <a href="genres-auth.html" class="artist-card-wide">
                <div class="artist-card-content">
                    <div class="artist-text-block">
                        <div class="label">GENRES</div>
                        <h3>EXPERIMENTAL HIP-HOP</h3>
                        <p class="artist-description">
                            Alternative hip-hop, experimental, glitch, industrial hip-hop.
                        </p>
                    </div>
                    <div class="artist-img-block">
                        <img src="images/3.png" class="artist-img-wide">
                    </div>
                </div>
            </a>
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