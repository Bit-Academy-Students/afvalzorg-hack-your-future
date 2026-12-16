
const btnNl = document.getElementById("btnNl");
const btnEn = document.getElementById("btnEn");
const btnDe = document.getElementById("btnDe");

const body = document.getElementById("body");

const elementen = body ? body.querySelectorAll("h1, p, footer, a, button") : [];
const origineleTeksten = [];

elementen.forEach(function(element) {
    origineleTeksten.push(element.textContent);
});

async function vertaalPagina(taal) {
    try {
        if (taal === "nl") {
            elementen.forEach(function(element, index) {
                element.textContent = origineleTeksten[index];
            });
            return; 
        }

        const translator = await Translator.create({
            sourceLanguage: "nl",
            targetLanguage: taal
        });

        for (let i = 0; i < elementen.length; i++) {
            const vertaling = await translator.translate(
                origineleTeksten[i]
            );

            elementen[i].textContent = vertaling;
        }

    } catch (error) {
        console.error("Vertaling mislukt:", error);
    }
}

if (btnNl) {
    btnNl.addEventListener("click", () => vertaalPagina("nl"));
}

if (btnEn) {
    btnEn.addEventListener("click", () => vertaalPagina("en"));
}

if (btnDe) {
    btnDe.addEventListener("click", () => vertaalPagina("de"));
}
