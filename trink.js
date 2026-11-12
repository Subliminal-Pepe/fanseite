console.log("js ist geladen!");
const text = document.getElementById('trink');
const range = 16;

function updateShadow(event) {
    const x = Math.round(event.pageX * range / window.innerWidth) - range / 4;
    const y = Math.round(event.pageY * range / window.innerHeight) - range / 4;
    gsap.to(text, {
        '--x': x,
        '--y': y,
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