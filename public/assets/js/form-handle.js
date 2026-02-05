$(document).ready(function () {
  $("#triminh_form_btn").on("click", function (e) {
    e.preventDefault(); // Ngăn chặn việc gửi form mặc định
    var validationRules = {
      rules: {
        fullname: "required",
        email: {
          required: true,
          email: true,
        },
        phonenumber: {
          required: true,
          minlength: 9,
          maxlength: 12,
        },
        subject: {
          required: true,
        },
        message: {
          required: true,
        },
      },
      messages: {
        fullname: "Vui lòng nhập tên!",
        email: {
          required: "Vui lòng nhập vào email!",
          email: "Email sai định dạng, hãy nhập lại!",
        },
        phonenumber: {
          required: "Vui lòng nhập số điện thoại!",
          minlength: "Độ dài số điện thoại tối thiểu 9 kí tự!",
          maxlength: "Độ dài số điện thoại tối đa 12 kí tự!",
        },
        subject: {
          required: "Vui lòng nhập tiêu đề",
        },
        message: {
          required: "Vui lòng nhập lời nhắn",
        },
      },
    };

    // Áp dụng xác thực
    var isValid = $("#form_sidebar").validate(validationRules).form();
    if (!isValid) {
      return;
    }

    $("#triminh_form_btn").hide();
    $(".spinner-box").show();

    var data = $("#form_sidebar").serialize();
    $.ajax({
      type: "POST",
      url: formHandleUrl,
      data: data,
      success: function (response) {
        console.log(response);
        $("#form_sidebar").html(response);
      },
      error: function (xhr, status, error) {
        console.error("Lỗi: " + status + " - " + error);
      },
    });

    return false;
  });
});
