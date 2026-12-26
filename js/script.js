
// =====================================
// RENT EASE - JAVASCRIPT & JQUERY
// =====================================

$(document).ready(function () {

    // PROPERTY SEARCH AND FILTER
    function filterProperties() {

        let searchText = $("#searchProperty").val().toLowerCase();
        let selectedType = $("#filterType").val();
        let selectedBudget = Number($("#filterBudget").val());

        let visibleCount = 0;

        $(".property-card[data-name]").each(function () {

            let name = $(this).data("name").toLowerCase();
            let location = $(this).data("location").toLowerCase();
            let type = $(this).data("type");
            let price = Number($(this).data("price"));

            let matchesSearch =
                name.includes(searchText) ||
                location.includes(searchText);

            let matchesType =
                selectedType === "" || type === selectedType;

            let matchesBudget =
                selectedBudget === 0 || price < selectedBudget;

            if (matchesSearch && matchesType && matchesBudget) {
                $(this).fadeIn(200);
                visibleCount++;
            } else {
                $(this).hide();
            }

        });

        $("#resultCount").text(visibleCount + " properties found");

        if (visibleCount === 0) {
            $("#noResults").show();
        } else {
            $("#noResults").hide();
        }
    }

    $("#searchProperty").on("input", filterProperties);
    $("#filterType, #filterBudget").on("change", filterProperties);


    // READ SEARCH VALUES FROM HOME PAGE
    const params = new URLSearchParams(window.location.search);

    if (params.has("location") || params.has("type") || params.has("budget")) {

        $("#searchProperty").val(params.get("location") || "");
        $("#filterType").val(params.get("type") || "");
        $("#filterBudget").val(params.get("budget") || "");

        filterProperties();
    }


    // CONTACT FORM VALIDATION
    $("#contactForm").on("submit", function (event) {

        event.preventDefault();

        let name = $("#contactName").val().trim();
        let email = $("#contactEmail").val().trim();
        let subject = $("#contactSubject").val();
        let message = $("#contactMessage").val().trim();

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (name === "" || email === "" ||
            subject === "" || message === "") {

            $("#contactStatus")
                .css("color", "#e05278")
                .text("Please fill in all the fields!");

            return;
        }

        if (!emailPattern.test(email)) {

            $("#contactStatus")
                .css("color", "#e05278")
                .text("Please enter a valid email address!");

            return;
        }

        $("#contactStatus")
            .css("color", "#249879")
            .text("Thank you, " + name + "! Your message has been received.");

        $("#contactForm")[0].reset();
    });

});


// HOME PAGE SEARCH FUNCTION
function searchHome() {

    let location = document.getElementById("homeLocation").value;
    let type = document.getElementById("homeType").value;
    let budget = document.getElementById("homeBudget").value;

    let query = new URLSearchParams();

    if (location) query.set("location", location);
    if (type) query.set("type", type);
    if (budget) query.set("budget", budget);

    window.location.href = "properties.html?" + query.toString();
}
