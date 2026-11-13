let clicks = 0;

const button = document.getElementById("img-button");
const score = document.getElementById("trink-score");

if (button && score) {
    button.addEventListener("click", function () {
        clicks++;
        score.textContent = clicks;
        score.classList.add("visible");
    });
}