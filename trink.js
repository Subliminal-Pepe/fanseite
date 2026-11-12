const text_spiel = document.getElementById('trink');
const range_spiel = 16;

function updateShadow(event) {
    const xx = Math.round(event.pageX * range_spiel / window.innerWidth) - range_spiel / 4;
    const yy = Math.round(event.pageY * range_spiel / window.innerHeight) - range_spiel / 4;
    gsap.to(text_spiel, {
        '--xx': xx,
        '--yy': yy,
    });
}

document.body.addEventListener('mousemove', updateShadow);


let clicks = 0;

const button = document.getElementById('img-button');
const score = document.getElementById('trink-score');

button.addEventListener('click', function () {
    console.log("button was pressed");

    clicks++;

    score.textContent = clicks;

    // Make counter permanently visible after first click
    score.classList.add('visible');
});