// JavaScript tạo hành vi tương tác; strict mode giúp bắt một số lỗi cú pháp/biến.
"use strict";

// Chờ DOM sẵn sàng trước khi tìm phần tử HTML.
document.addEventListener("DOMContentLoaded", () => {
  // querySelector trả về phần tử đầu tiên khớp selector hoặc null.
  const form = document.querySelector("form");

  // Kiểm tra phần tử tồn tại để tránh lỗi khi script dùng trên trang không có form.
  if (!form) return;

  // addEventListener đăng ký xử lý sự kiện submit, không cần inline onclick.
  form.addEventListener("submit", (event) => {
    // Demo này chỉ minh họa sự kiện; bỏ dòng preventDefault nếu muốn gửi form tới PHP.
    // Khi preventDefault được gọi, trình duyệt không gửi form theo action/method.
    event.preventDefault();

    // Lấy input theo name; value là nội dung người dùng đã nhập.
    const nameInput = form.elements.namedItem("fullname");
    const emailInput = form.elements.namedItem("email");

    // trim loại bỏ khoảng trắng đầu/cuối.
    const name = nameInput ? nameInput.value.trim() : "";
    const email = emailInput ? emailInput.value.trim() : "";

    // Tạo thông báo bằng textContent để tránh diễn giải dữ liệu nhập thành HTML.
    let message = document.querySelector("#form-message");
    if (!message) {
      message = document.createElement("p"); // Tạo phần tử mới.
      message.id = "form-message";
      form.appendChild(message);             // Gắn phần tử vào DOM.
    }

    message.textContent = `Đã nhận dữ liệu demo của ${name} (${email}).`;
  });
});

/**
 * Hàm mẫu tính điểm trung bình có trọng số.
 * Trả null nếu dữ liệu không phải số hoặc nằm ngoài khoảng 0–10.
 */
function calculateWeightedScore(a, b, c) {
  const values = [a, b, c];

  if (values.some(value => !Number.isFinite(value) || value < 0 || value > 10)) {
    return null;
  }

  return a * 0.6 + b * 0.3 + c * 0.1;
}
