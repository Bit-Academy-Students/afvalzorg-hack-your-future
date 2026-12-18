// Dit script voegt de taalkeuze toe en vertaalt alle zichtbare tekst op elke pagina.

const LANGUAGE_STORAGE_KEY = "afvalzorg-language";
const TRANSLATION_CACHE_KEY = "afvalzorg-translations";
const originalEntries = [];
let translationRequestId = 0;

function addLanguageStyles() {
    if (document.querySelector('link[data-language-styles]')) {
        return;
    }

    const stylesheet = document.createElement("link");
    stylesheet.rel = "stylesheet";
    stylesheet.href = "../css_code/language.css";
    stylesheet.dataset.languageStyles = "true";
    document.head.appendChild(stylesheet);
}

function createLanguageSwitcher() {
    const existingSwitcher = document.getElementById("btnNl");

    if (existingSwitcher) {
        return;
    }

    const switcher = document.createElement("div");
    switcher.id = "languageSwitcher";
    switcher.className = "dropdown language-switcher";
    switcher.innerHTML = `
        <button class="dropbtn" type="button">Taal</button>
        <div class="dropdown-content">
            <button id="btnNl" type="button">Nederlands</button>
            <button id="btnDe" type="button">Deutsch</button>
            <button id="btnEn" type="button">English</button>
        </div>
    `;

    const navbar = document.querySelector(".navbar");
    if (navbar) {
        navbar.appendChild(switcher);
    } else {
        document.body.appendChild(switcher);
    }
}

function captureTextEntries() {
    const walker = document.createTreeWalker(
        document.body,
        NodeFilter.SHOW_TEXT,
        {
            acceptNode(node) {
                const parent = node.parentElement;
                if (!parent || parent.closest("script, style, .language-switcher")) {
                    return NodeFilter.FILTER_REJECT;
                }
                return node.textContent.trim()
                    ? NodeFilter.FILTER_ACCEPT
                    : NodeFilter.FILTER_REJECT;
            }
        }
    );

    let node;
    while ((node = walker.nextNode())) {
        const textNode = node;
        const originalText = textNode.textContent;
        originalEntries.push({
            original: originalText,
            restore: () => {
                textNode.textContent = originalText;
            },
            translate: text => {
                textNode.textContent = text;
            }
        });
    }

    document.querySelectorAll(
        "[placeholder], [alt], [aria-label], [title], input[type='submit'][value], input[type='button'][value]"
    ).forEach(function(element) {
        ["placeholder", "alt", "aria-label", "title", "value"].forEach(function(attribute) {
            if (!element.hasAttribute(attribute)) {
                return;
            }

            const original = element.getAttribute(attribute);
            if (!original.trim()) {
                return;
            }

            originalEntries.push({
                original,
                restore: () => element.setAttribute(attribute, original),
                translate: text => element.setAttribute(attribute, text)
            });
        });
    });

    const originalTitle = document.title;
    originalEntries.push({
        original: originalTitle,
        restore: () => {
            document.title = originalTitle;
        },
        translate: text => {
            document.title = text;
        }
    });
}

async function translatePage(language) {
    sessionStorage.setItem(LANGUAGE_STORAGE_KEY, language);

    if (language === "nl") {
        originalEntries.forEach(entry => entry.restore());
        document.documentElement.lang = "nl";
        return;
    }

    const requestId = ++translationRequestId;
    const languageButton = document.querySelector(".language-switcher .dropbtn");
    if (languageButton) {
        languageButton.textContent = "Vertalen...";
    }

    try {
        const uniqueTexts = [...new Set(originalEntries.map(entry => entry.original))];
        const translations = await translateTexts(uniqueTexts, language);

        if (requestId !== translationRequestId) {
            return;
        }

        const translationsByText = new Map(
            uniqueTexts.map((text, index) => [text, translations[index]])
        );

        for (const entry of originalEntries) {
            entry.translate(translationsByText.get(entry.original));
        }

        document.documentElement.lang = language;
    } catch (error) {
        showTranslationError(error);
    } finally {
        if (requestId === translationRequestId && languageButton) {
            languageButton.textContent = "Taal";
        }
    }
}

async function translateTexts(texts, language) {
    const cache = readTranslationCache();
    const uncachedTexts = texts.filter(text => cache[language]?.[text] === undefined);

    if (uncachedTexts.length > 0) {
        const response = await fetchTranslationProxy(uncachedTexts, language);

        if (!cache[language]) {
            cache[language] = {};
        }

        uncachedTexts.forEach((text, index) => {
            cache[language][text] = response[index];
        });
        sessionStorage.setItem(TRANSLATION_CACHE_KEY, JSON.stringify(cache));
    }

    return texts.map(text => cache[language]?.[text]);
}

async function fetchTranslationProxy(texts, language) {
    const url = new URL("translation_proxy.php", window.location.href);

    const response = await fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            q: texts,
            lang: language
        })
    });

    if (!response.ok) {
        throw new Error(`Vertaalservice gaf status ${response.status}.`);
    }

    const result = await response.json();
    if (
        Number(result.responseStatus) !== 200 ||
        !Array.isArray(result.translations) ||
        result.translations.length !== texts.length
    ) {
        throw new Error(result.responseDetails || "Vertaalservice kon tekst niet vertalen.");
    }

    return result.translations;
}

function readTranslationCache() {
    try {
        return JSON.parse(sessionStorage.getItem(TRANSLATION_CACHE_KEY)) || {};
    } catch {
        return {};
    }
}

function showTranslationError(error) {
    const languageButton = document.querySelector(".language-switcher .dropbtn");
    if (languageButton) {
        languageButton.textContent = "Vertalen mislukt";
        languageButton.title = error.message;
    }
    console.error("Vertaling mislukt:", error);
}

function bindLanguageButtons() {
    const languageButtons = {
        nl: document.getElementById("btnNl"),
        de: document.getElementById("btnDe"),
        en: document.getElementById("btnEn")
    };

    Object.entries(languageButtons).forEach(function([language, button]) {
        if (button) {
            button.addEventListener("click", () => translatePage(language));
        }
    });
}

function initializeLanguageSwitcher() {
    addLanguageStyles();
    createLanguageSwitcher();
    captureTextEntries();
    bindLanguageButtons();

    const savedLanguage = sessionStorage.getItem(LANGUAGE_STORAGE_KEY);
    if (savedLanguage && savedLanguage !== "nl") {
        translatePage(savedLanguage);
    }
}

document.addEventListener("DOMContentLoaded", initializeLanguageSwitcher);
