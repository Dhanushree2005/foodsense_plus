document.addEventListener("DOMContentLoaded", function () {

    const hearts = document.querySelectorAll(".heart-btn");

    hearts.forEach(heart => {
        heart.addEventListener("click", function () {

            const foodId = this.dataset.id;

            fetch("../my_account/add.php?id=" + foodId)
                .then(res => res.text())
                .then(() => {
                    this.innerHTML = "💖";
                    this.classList.add("saved");
                })
                .catch(() => alert("Error saving food"));
        });
    });

});
