import { product3 } from "./glide.js"
import { thumbsActiveFunc } from "./single-product/thumbsActive.js"
import zoomFunc from "./single-product/zoom.js"
import colorsFunc from "./single-product/colors.js"
import valuesFunc from "./single-product/values.js"
import tabsFunc from "./single-product/tabs.js"
import commentsfunc from "./single-product/comments.js"

const glide = new Glide("#thumb-glide", {
    type: "carousel",
    perView: 4,
    gap: 10,
    focusAt: "center"
});
const mainImage = document.getElementById("single-image");
const thumbnails = document.querySelectorAll(".thum-product-single img");
thumbnails.forEach((thumb, index) => {
    thumb.addEventListener("click", () => {
        updateMainImage(index);
        glide.go("=" + index);
    });
});
glide.on("run.after", () => {
    const index = glide.index;
    updateMainImage(index);
});

function updateMainImage(index) {
    mainImage.src = thumbnails[index].src;

    thumbnails.forEach(t => t.classList.remove("active-thumb"));
    thumbnails[index].classList.add("active-thumb");
}
glide.mount();
updateMainImage(0);