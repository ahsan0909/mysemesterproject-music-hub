<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusicHub </title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="authScreen" class="auth-container">
        <div class="auth-box">
            <img src="logopic.jpeg" alt="Logo" class="auth-logo rotating-pic">
            <div id="loginForm">
                <h2>Login to MusicHub</h2>
                <input type="email" id="loginEmail" placeholder="Email Address" required>
                <input type="password" id="loginPass" placeholder="Password" required>
                <button class="auth-btn" onclick="handleAuth()">Login</button>
                <p>New here? <a href="#" onclick="toggleAuth('signup')">Create Account</a></p>
            </div>
            <div id="signupForm" style="display: none;">
                <h2>Create Account</h2>
                <input type="text" placeholder="Full Name" required>
                <input type="email" placeholder="Email Address" required>
                <input type="password" placeholder="Password" required>
                <button class="auth-btn" onclick="handleAuth()">Sign Up</button>
                <p>Have an account? <a href="#" onclick="toggleAuth('login')">Login</a></p>
            </div>
        </div>
    </div>

    <div id="mainApp" style="display: none;">
        <header>
            <div class="header-content">
                <div class="logo-area">
                    <span class="logo-text">MusicHub Pro</span>
                </div>
                <div class="search-container">
                    <input type="text" id="userInput" placeholder="Search Songs..."
                        onkeypress="if(event.key==='Enter') startUniversalSearch()">
                    <button onclick="startUniversalSearch()">GO</button>
                </div>
                <button class="logout-btn" onclick="logout()">LOGOUT</button>
            </div>
        </header>

        <div class="tabs">
            <button class="tab-btn" onclick="quickSearch('New Hindi Songs 2026')">New Hindi</button>
            <button class="tab-btn" onclick="quickSearch('Punjabi Trending Songs')">Punjabi</button>
            <button class="tab-btn" onclick="quickSearch('Sidhu Moose Wala All Songs')">Sidhu Moose Wala</button>
            <button class="tab-btn" onclick="quickSearch('Arijit Singh Best Songs')">Arijit Singh</button>
            <button class="tab-btn" onclick="quickSearch('Lofi Relaxing Music')">Lofi</button>
            <button class="tab-btn" onclick="quickSearch('urdu song')">urdu</button>
            <button class="tab-btn" onclick="quickSearch('saraiki music song')">saraiki</button>
        </div>

        <div class="content">
            <div class="grid" id="mainGrid">
                <div id="welcomeScreen" class="welcome-screen">
                    <img src="logopic.jpeg" alt="Music Hub" class="rotating-pic">
                    <h1 class="welcome-text"><span class="typing-text"></span><span class="cursor">|</span></h1>
                    <p>Search for your favorite songs to start listening!</p>
                </div>
            </div>
        </div>

        <div id="player-strip">
            <div class="player-info">
                <b id="pText">Playing...</b>
            </div>
            <div id="audioFrame"></div>
            <button onclick="closePlayer()" class="close-player">✕</button>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>