$(function () {
  $("#regForm").on("submit", function (e) {
    var errors = [];
    if ($.trim($("#name").val()).length < 3) errors.push("Enter your full name (at least 3 characters).");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($("#email").val())) errors.push("Enter a valid email address.");
    if (!/^[6-9]\d{9}$/.test($("#phone").val())) errors.push("Enter a 10-digit mobile number.");
    if (errors.length) {
      e.preventDefault();
      $("#errors").html(errors.join("<br>"));
      window.scrollTo(0, 0);
    }
  });
});

// Empty every field, including values refilled by PHP after an error
$(function () {
  $("#clear").on("click", function () {
    $("#regForm").find("input, select, textarea").not(":radio, :checkbox").val("");
    $("#regForm").find(":radio, :checkbox").prop("checked", false);
    $("#errors").empty();
    $("#name").focus();
  });
});
