$(function () {
  var $address = $("#address");
  var updateCount = function () {
    $("#character-count").text($address.val().length);
  };
  updateCount();
  $address.on("input", updateCount);

  $("#registration-form").on("submit", function (event) {
    var form = this;
    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
    }
  });
});
