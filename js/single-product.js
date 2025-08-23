import { product3 } from "./glide.js"
import { thumbsActiveFunc } from "./single-product/thumbsActive.js"
import zoomFunc from "./single-product/zoom.js"
import colorsFunc from "./single-product/colors.js"
import valuesFunc from "./single-product/values.js"
import tabsFunc from "./single-product/tabs.js"
import commentsfunc from "./single-product/comments.js"

// const mainImage = document.getElementById("single-image");
// const thumbnails = document.querySelectorAll(".thum-product-single img");

// thumbnails.forEach(thumb => {
//     thumb.addEventListener("click", () => {
//         // đổi ảnh chính
//         mainImage.src = thumb.src;

//         // highlight thumbnail đang active
//         thumbnails.forEach(t => t.classList.remove("active-thumb"));
//         thumb.classList.add("active-thumb");
//     });
// });

const glide = new Glide("#thumb-glide", {
    type: "carousel", // loop vô hạn
    perView: 4,
    gap: 10,
    focusAt: "center"
});

const mainImage = document.getElementById("single-image");
const thumbnails = document.querySelectorAll(".thum-product-single img");

// gán click cho thumbnail
thumbnails.forEach((thumb, index) => {
    thumb.addEventListener("click", () => {
        updateMainImage(index);
        glide.go("=" + index); // nhảy slide đến thumbnail đó
    });
});

// lắng nghe khi slide thay đổi bằng nút mũi tên / autoplay
glide.on("run.after", () => {
    const index = glide.index; // index hiện tại
    updateMainImage(index);
});

// hàm đổi ảnh chính + active thumbnail
function updateMainImage(index) {
    mainImage.src = thumbnails[index].src;

    thumbnails.forEach(t => t.classList.remove("active-thumb"));
    thumbnails[index].classList.add("active-thumb");
}

// mount glide
glide.mount();

// set mặc định ban đầu
updateMainImage(0);