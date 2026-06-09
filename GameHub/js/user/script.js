const steamCards = document.querySelectorAll(".steam-card");

steamCards.forEach(card => {

    card.addEventListener("mousemove", (e) => {

        const rect = card.getBoundingClientRect();

        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        card.style.background = `
        radial-gradient(
            circle at ${x}px ${y}px,
            rgba(59,130,246,0.18),
            rgba(15,23,42,0.96)
        )
        `;
    });

    card.addEventListener("mouseleave", () => {

        card.style.background = `
        linear-gradient(
            135deg,
            rgba(15,23,42,0.95),
            rgba(30,41,59,0.92)
        )
        `;
    });

});