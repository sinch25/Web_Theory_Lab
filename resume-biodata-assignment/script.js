// Display the current year in the page footer.
document.querySelectorAll("#year").forEach(function (element) {
  element.textContent = new Date().getFullYear();
});
