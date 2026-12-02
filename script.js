console.log("js ist geladen!");

const fakten = [
    "Sobalt du Spezi trinkst wirst du Super kräfte haben",
    "Es gibt sie Überall",
    "Spezi ist so alt wie deine mom",
    "Oh wow ich fühle mich unfassbar Glücklich, du nicht auch?",
    "Probier doch mall na komm, nur einen Schluck"
];

function appendValue(val) {
    document.getElementById("result").value += val;
}
function clearDisplay() {
    document.getElementById("result").value = "";
}
function calculateResult() {
    let exp = document.getElementById("result").value;
    document.getElementById("result").value = eval(exp);
}

const faktText = document.getElementById("fakt");
const faktButton = document.getElementById("fakt-button");

if (faktText && faktButton) {
    faktButton.addEventListener("click", function () {
        const zufall = Math.floor(Math.random() * fakten.length);
        faktText.textContent = fakten[zufall];
    });
}


const text = document.getElementById("trink");
const range = 16;

function updateShadow(event) {
    if (!text || typeof gsap === "undefined") return;

    const x = Math.round((event.pageX * range) / window.innerWidth - range / 2);
    const y = Math.round((event.pageY * range) / window.innerHeight - range / 2);

    gsap.to(text, {
        "--x": x,
        "--y": y,
        duration: 0.4
    });
}

document.body.addEventListener("mousemove", updateShadow);