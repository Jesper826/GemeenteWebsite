const languageButton = document.querySelector("#language-switch");
const language = new URLSearchParams(window.location.search).get("lang") === "en" ? "en" : "nl";

function setLanguage(selectedLanguage) {
    document.documentElement.lang = selectedLanguage;

    document.querySelectorAll("[data-nl][data-en]").forEach((element) => {
        element.textContent = element.dataset[selectedLanguage];
    });

    if (languageButton) {
        languageButton.textContent = selectedLanguage === "nl" ? "EN" : "NL";
        languageButton.setAttribute(
            "aria-label",
            selectedLanguage === "nl" ? "Switch to English" : "Schakel naar Nederlands"
        );
    }

    document.querySelectorAll(".page-link").forEach((link) => {
        const target = new URL(link.getAttribute("href"), window.location.href);
        target.searchParams.set("lang", selectedLanguage);
        link.href = `${target.pathname.split("/").pop()}?${target.searchParams.toString()}`;
    });

    document.querySelectorAll('.search-form input[name="lang"]').forEach((input) => {
        input.value = selectedLanguage;
    });

    const navigation = document.querySelector(".main-navigation");
    if (navigation) {
        navigation.setAttribute("aria-label", selectedLanguage === "nl" ? "Hoofdnavigatie" : "Main navigation");
    }
}

if (languageButton) {
    languageButton.addEventListener("click", () => {
        const nextLanguage = document.documentElement.lang === "nl" ? "en" : "nl";
        const target = new URL(window.location.href);
        target.searchParams.set("lang", nextLanguage);
        window.location.href = target.href;
    });
}

document.querySelectorAll(".static-form").forEach((form) => {
    form.querySelector('button[type="button"]').addEventListener("click", () => {
        if (form.reportValidity()) {
            form.querySelector(".form-notice").hidden = false;
        }
    });
});

const appointmentDate = document.querySelector("#appointment-date");
if (appointmentDate) {
    const today = new Date();
    appointmentDate.min = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, "0"),
        String(today.getDate()).padStart(2, "0"),
    ].join("-");
}

const searchInput = document.querySelector("#site-search");
const searchFeedback = document.querySelector("#search-feedback");
const searchResults = document.querySelector("#search-results");
setLanguage(language);

if (searchInput && searchFeedback && searchResults) {
    const query = new URLSearchParams(window.location.search).get("q") || "";
    searchInput.value = query;

    const normalizedQuery = query.trim().toLocaleLowerCase(language);
    const results = [...searchResults.querySelectorAll("[data-searchable]")];
    let visibleResults = 0;

    results.forEach((result) => {
        result.hidden = normalizedQuery !== "" && !result.textContent.toLocaleLowerCase(language).includes(normalizedQuery);
        if (!result.hidden) visibleResults += 1;
    });

    if (normalizedQuery !== "") {
        searchFeedback.textContent = language === "nl"
            ? `${visibleResults} resultaat${visibleResults === 1 ? "" : "en"} gevonden.`
            : `${visibleResults} result${visibleResults === 1 ? "" : "s"} found.`;
    } else {
        searchFeedback.textContent = language === "nl" ? "Vul een zoekterm in." : "Enter a search term.";
    }
}
