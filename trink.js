let clicks = 0;

const moveX = gsap.quickTo(text, "--x", { duration: 0.4, ease: "power3.out" });
const moveY = gsap.quickTo(text, "--y", { duration: 0.4, ease: "power3.out" });

function updateShadow(event) {
    if (!text || typeof gsap === "undefined") return;
    const x = Math.round((event.pageX * range) / window.innerWidth - range / 2);
    const y = Math.round((event.pageY * range) / window.innerHeight - range / 2);
    moveX(x);
    moveY(y);
}