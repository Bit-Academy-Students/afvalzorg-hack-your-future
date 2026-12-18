// Dit script bestuurt het sluiten van het instructievenster.

const sluitPopup = document.getElementById("sluitPopup");
const sluitPopupSecondary = document.getElementById("sluitPopupSecondary");

function closePopup() {
  const popup = document.getElementById('instructiepopup');

  if (popup) {
    popup.style.display = 'none';
  }
}

if (sluitPopup) {
  sluitPopup.addEventListener('click', closePopup);
}

if (sluitPopupSecondary) {
  sluitPopupSecondary.addEventListener('click', closePopup);
}