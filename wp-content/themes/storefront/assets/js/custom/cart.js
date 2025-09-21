const content1 = document.querySelector(".modal-content1");
const content2 = document.querySelector(".modal-content2");
const btnAdd = document.querySelector(".add"); // nút Thêm địa chỉ

// Mặc định chỉ hiển thị modal-content1
content2.style.display = "none";

// Khi nhấn Thêm địa chỉ
btnAdd.addEventListener("click", function(e) {
    e.preventDefault();
    content1.style.display = "none";
    content2.style.display = "block";
    console.log('clik')
});

// Ví dụ: thêm nút quay lại trong modal-content2
const backBtn = document.createElement("button");
backBtn.textContent = "Quay lại";
backBtn.className = "btn btn-secondary";
content2.appendChild(backBtn);

backBtn.addEventListener("click", function() {
    content2.style.display = "none";
    content1.style.display = "block";
});