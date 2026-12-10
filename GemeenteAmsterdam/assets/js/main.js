const languageButton = document.querySelector("#language-switch");
const language = new URLSearchParams(window.location.search).get("lang") === "en" ? "en" : "nl";

function setLanguage(selectedLanguage) {
    document.documentElement.lang = selectedLanguage;

    document.querySelectorAll("[data-nl][data-en]").forEach((element) => {
        element.textContent = element.dataset[selectedLanguage];
    });

    document.querySelectorAll("[data-placeholder-nl][data-placeholder-en]").forEach((element) => {
        element.placeholder = element.dataset[`placeholder${selectedLanguage === "nl" ? "Nl" : "En"}`];
    });

    if (languageButton) {
        languageButton.textContent = selectedLanguage === "nl" ? "EN" : "NL";
        languageButton.setAttribute(
            "aria-label",
            selectedLanguage === "nl" ? "Switch to English" : "Schakel naar Nederlands"
        );
    }

    document.querySelectorAll(".page-link").forEach((link) => {
        const href = link.getAttribute("href");
        const target = new URL(href, window.location.href);
        target.searchParams.set("lang", selectedLanguage);
        const path = href.split(/[?#]/)[0];
        link.setAttribute("href", `${path}?${target.searchParams.toString()}${target.hash}`);
    });

    document.querySelectorAll('.search-form input[name="lang"], .hero-search input[name="lang"]').forEach((input) => {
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
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        const notice = form.querySelector(".form-notice");
        if (notice) {
            notice.hidden = false;
            notice.focus();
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

const queryParameters = new URLSearchParams(window.location.search);
const searchInput = document.querySelector("#site-search");
const searchFeedback = document.querySelector("#search-feedback");
const searchResults = document.querySelector("#search-results");
setLanguage(language);

if (searchInput && searchFeedback && searchResults) {
    const query = queryParameters.get("q") || "";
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
            ? `${visibleResults} ${visibleResults === 1 ? "resultaat" : "resultaten"} gevonden.`
            : `${visibleResults} result${visibleResults === 1 ? "" : "s"} found.`;
        if (visibleResults === 0) {
            const emptyMessage = document.querySelector("#search-empty");
            if (emptyMessage) emptyMessage.hidden = false;
        }
    } else {
        searchFeedback.textContent = language === "nl" ? "Vul een zoekterm in." : "Enter a search term.";
    }
}

const serviceList = document.querySelector("#service-results");
const serviceFeedback = document.querySelector("#service-feedback");
if (serviceList && serviceFeedback) {
    const themeFilter = document.querySelector("#service-theme");
    const audienceFilter = document.querySelector("#service-audience");
    const queryFilter = (queryParameters.get("q") || "").trim().toLocaleLowerCase(language);
    const serviceCards = [...serviceList.querySelectorAll("[data-service]")];

    function filterServices() {
        let visibleServices = 0;
        serviceCards.forEach((card) => {
            const matchesTheme = !themeFilter || themeFilter.value === "all" || card.dataset.theme === themeFilter.value;
            const matchesAudience = !audienceFilter || audienceFilter.value === "all" || card.dataset.audience === audienceFilter.value;
            const matchesQuery = queryFilter === "" || card.textContent.toLocaleLowerCase(language).includes(queryFilter);
            card.hidden = !(matchesTheme && matchesAudience && matchesQuery);
            if (!card.hidden) visibleServices += 1;
        });

        serviceFeedback.textContent = language === "nl"
            ? `${visibleServices} dienst${visibleServices === 1 ? "" : "en"} gevonden.`
            : `${visibleServices} service${visibleServices === 1 ? "" : "s"} found.`;
    }

    themeFilter?.addEventListener("change", filterServices);
    audienceFilter?.addEventListener("change", filterServices);
    filterServices();
}
