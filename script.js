// 1. DATA
const featured = [
   
];

// 2. AUTH LOGIC
function toggleAuth(type) {
    document.getElementById('loginForm').style.display = type === 'signup' ? 'none' : 'block';
    document.getElementById('signupForm').style.display = type === 'signup' ? 'block' : 'none';
}


function handleAuth() {
    // Show Main App, Hide Auth
    document.getElementById('authScreen').style.display = 'none';
    document.getElementById('mainApp').style.display = 'block';
    
    // Initialize Music Content
    render(featured);
    typeEffect();
}

function logout() {
    document.getElementById('mainApp').style.display = 'none';
    document.getElementById('authScreen').style.display = 'flex';
}

// 3. RENDER MUSIC
function render(data) {
    const grid = document.getElementById('mainGrid');
    // Keep welcome screen, but clear previous results if any
    const welcome = document.getElementById('welcomeScreen');
    grid.innerHTML = ""; 
    if(welcome) grid.appendChild(welcome);

    data.forEach(s => {
        const card = document.createElement('div');
        card.className = 'song-card';
        const cleanTitle = s.title.replace(/'/g, "");
        card.innerHTML = `
            <div class="thumbnail">
                <img src="https://img.youtube.com/vi/${s.id}/mqdefault.jpg">
                <button class="play-btn" onclick="playSong('${s.id}', '${cleanTitle}')">▶</button>
            </div>
            <div class="info">
                <div class="name">${s.title}</div>
                <div class="dl-group">
                    <button class="listen-btn" onclick="playSong('${s.id}', '${cleanTitle}')">LISTEN</button>
                    <a href="https://www.y2mate.com/search/${s.id}" target="_blank" class="dl-btn">DOWNLOAD</a>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

// 4. PLAYER & SEARCH
function playSong(id, title) {
    document.getElementById('player-strip').style.display = 'flex';
    document.getElementById('pText').innerText = "Now Playing: " + title;
    document.getElementById('audioFrame').innerHTML = `<iframe src="https://www.youtube.com/embed/${id}?autoplay=1" width="1" height="1" style="display:none" allow="autoplay"></iframe>`;
}

function closePlayer() {
    document.getElementById('player-strip').style.display = 'none';
    document.getElementById('audioFrame').innerHTML = '';
}

function startUniversalSearch() {
    const query = document.getElementById('userInput').value;
    if (!query) return;
    window.open(`https://www.youtube.com/results?search_query=${encodeURIComponent(query + " song")}`, '_blank');
}

function quickSearch(term) {
    document.getElementById('userInput').value = term;
    startUniversalSearch();
}

// 5. TYPING EFFECT
const text = "Welcome to Music Hub";
let index = 0;
let isDeleting = false;

function typeEffect() {
    const textElement = document.querySelector(".typing-text");
    if(!textElement || document.getElementById('mainApp').style.display === 'none') return;

    const currentText = text.substring(0, index);
    textElement.textContent = currentText;

    let speed = isDeleting ? 100 : 150;

    if (!isDeleting && index < text.length) {
        index++;
    } else if (isDeleting && index > 0) {
        index--;
    } else {
        isDeleting = !isDeleting;
        speed = 1000; 
    }
    setTimeout(typeEffect, speed);
}