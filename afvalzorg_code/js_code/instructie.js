const sluitPopup = document.getElementById("sluitPopup");
const loc1 = document.getElementById("locatieButton1");
const loc2 = document.getElementById("locatieButton2");
const loc3 = document.getElementById("locatieButton3");
const loc4 = document.getElementById("locatieButton4");
const loc5 = document.getElementById("locatieButton5");
const loc6 = document.getElementById("locatieButton6");
const loc7 = document.getElementById("locatieButton7");
const loc8 = document.getElementById("locatieButton8");
const loc9 = document.getElementById("locatieButton9");


loc1.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc2.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc3.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc4.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc5.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc6.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc7.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc8.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

loc9.addEventListener('click', (event) => {
  document.getElementById('instructiepopup').style.display = 'flex';
});

sluitPopup.addEventListener('click', function() {
  document.getElementById('instructiepopup').style.display = 'none';
});

//translate


const btnNl = document.getElementById("btnNl");
const btnEn = document.getElementById("btnEn");
const btnDe = document.getElementById("btnDe");

const popUpNl = document.getElementById("popUpNl");
const popUpEn = document.getElementById("popUpEn");
const popUpDe = document.getElementById("popUpDe")

const body = document.getElementById("body");

const elementen = body.querySelectorAll("h1, p, footer, a, .ondertekenen, #sluitPopup, #btnNl, #btnEn, #btnDe, #dropbtn, h2, video");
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

btnNl.addEventListener("click", function() {
    vertaalPagina("nl");
});

btnEn.addEventListener("click", function() {
    vertaalPagina("en");
    console.log("Translator" in self);
});

btnDe.addEventListener("click", function() {
    vertaalPagina("de");
});