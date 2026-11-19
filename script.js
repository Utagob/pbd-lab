const playPauseBtn = document.getElementById('playPauseBtn');
const progressBar = document.querySelector('.progress-bar');
const currentTimeSpan = document.getElementById('currentTime');
const durationSpan = document.getElementById('duration');
const nextBtn = document.getElementById('nextBtn');

let audios = [
    'mp3/AC-DC-Back-In-Black(mp3).mp3',
    'mp3/AC-DC-Thunderstrack(mp3).mp3'
]

let audioId = 0;
let audio = new Audio(audios[audioId]);
let isPlaying = false;

function togglePlayPause() {
    if (isPlaying) {
        audio.pause();
        playPauseBtn.innerHTML = '<i class="bi bi-play"></i>';
    } else {
        audio.play();
        playPauseBtn.innerHTML = '<i class="bi bi-pause"></i>';
    }
    isPlaying = !isPlaying;
}

function loadTrack(index){
    audio.pause();
    audioId = index;
    audio = new Audio(audios[audioId]);

    audio.addEventListener('timeupdate', updateProgress);

    if(isPlaying) audio.play();
}

function updateProgress() {
    const progress = (audio.currentTime / audio.duration) * 100;
    progressBar.style.width = `${progress}%`;
    progressBar.setAttribute('aria-valuenow', progress);
    
    currentTimeSpan.textContent = formatTime(audio.currentTime);
    durationSpan.textContent = isNaN(audio.duration) ? "0:00" : formatTime(audio.duration);
}

function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = Math.floor(seconds % 60);
    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
}

function nextAudio(){
    let nextIndex = (audioId + 1) % audios.length;
    loadTrack(nextIndex);
    
    currentTimeSpan.textContent = "0:00";
    progressBar.style.width = "0%";
}

playPauseBtn.addEventListener('click', togglePlayPause);
audio.addEventListener('timeupdate', updateProgress);
nextBtn.addEventListener('click', nextAudio);