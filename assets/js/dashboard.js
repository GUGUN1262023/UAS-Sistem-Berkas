document.addEventListener("DOMContentLoaded", function () {
  const input = document.getElementById("searchInput");

  input.addEventListener("keyup", function () {
    let filter = input.value.toLowerCase();

    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(function (row) {
      let nama = row.cells[1].textContent.toLowerCase();

      if (nama.indexOf(filter) > -1) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });
  });
});
