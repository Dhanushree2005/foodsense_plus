function filterFood(type) {

    const cards = document.querySelectorAll(".food-card");

    cards.forEach(card => {

        if (type === "all") {
            card.style.display = "inline-block";
        }
        else if (card.dataset.type === type) {
            card.style.display = "inline-block";
        }
        else {
            card.style.display = "none";
        }

    });
}
