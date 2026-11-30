document.addEventListener("DOMContentLoaded", function() {
    const searchToggle = document.getElementById("search-toggle");
    const searchContainer = document.getElementById("search-container");

    if (searchToggle && searchContainer) {
        searchToggle.addEventListener("click", function(e) {
            e.preventDefault();
            searchContainer.classList.toggle("active");
        });
    }
});
