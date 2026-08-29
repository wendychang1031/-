document.addEventListener("DOMContentLoaded", () => {
  const inputs = document.querySelectorAll(".score-input");
  const totalDisplay = document.getElementById("total");

  function updateTotal() {
    let total = 0;
    inputs.forEach(input => {
      const max = parseInt(input.dataset.max);
      const val = parseInt(input.value) || 0;

      if (val > max) {
        input.nextElementSibling.textContent = `不得超過 ${max} 分`;
        input.classList.add("error");
      } else {
        input.nextElementSibling.textContent = "";
        input.classList.remove("error");
        total += val;
      }
    });
    totalDisplay.textContent = total;
  }

  inputs.forEach(input => {
    input.addEventListener("input", updateTotal);
  });

  updateTotal();
});
