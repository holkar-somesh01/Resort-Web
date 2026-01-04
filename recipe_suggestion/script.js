document.addEventListener("DOMContentLoaded", function() {
    document.querySelector("form").addEventListener("submit", function(event) {
        let ingredients = document.getElementById("ingredients").value.trim();
        if (ingredients === "") {
            alert("Please enter at least one ingredient.");
            event.preventDefault();
        }
    });
});