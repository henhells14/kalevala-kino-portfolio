window.addEventListener('load', function() {
    setTimeout(function() {
        document.querySelector('.landing-text').classList.add('appear');
    }, 3000); // Pieni viive ilmestymisen pehmentämiseksi
});


// Musiikkinappi: soittaa tai pysäyttää <audio>-elementin
const music = document.getElementById('music');
const musicButton = document.getElementById('toggle-music-btn');

musicButton.addEventListener('click', function() {
    if (music.paused) {
        music.play();
    } else {
        music.pause();
    }
});

// Napin teksti seuraa sitä, mitä soitin oikeasti tekee
music.addEventListener('play', function() {
    musicButton.textContent = 'Musiikki pois';
});
music.addEventListener('pause', function() {
    musicButton.textContent = 'Musiikki päälle';
});
