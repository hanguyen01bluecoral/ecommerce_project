import headerFunc from "./header.js"
import productFunc from "./product.js"
import searchFunc from "./search.js"
//! add product to localstorage start

(async function() {

    const products = await fetch("js/data.json") //get data
    const data = await products.json() // to json


    data ? localStorage.setItem("products", JSON.stringify(data)) : [] // json to string
    productFunc(data)
    searchFunc(data)

})()


//! add product to localstorage end



//! add cartItem to localstorage start

// const cartItem = document.querySelector(".header-cart-count")

// cartItem.innerHTML = localStorage.getItem("cart") ?
//     JSON.parse(localStorage.getItem("cart")).length :
//     "0"

//! add cartItem to localstorage end


//! modal dialog start

const modal = document.querySelector(".modal-dialog")
const modalContent = document.querySelector(".modal-dialog .modal-content")
const btnModalClose = document.querySelector(".modal-dialog .modal-close")


if (btnModalClose) {
    btnModalClose.addEventListener("click", () => {
        modal.classList.remove("show")
    })
}


if (modal) {
    document.addEventListener("click", (e) => {
        if (!e.composedPath().includes(modalContent)) {
            modal.classList.remove("show")
        }
    })
}


if (modal) {
    setTimeout(() => {
        modal.classList.add("show")
    }, 3000)
}



//! modal dialog end

//accordion
const accordionItemh = document.querySelectorAll(".ko-accordion-item-header");
accordionItemh.forEach((accordionItemh) => {
    accordionItemh.addEventListener("click", (event) => {
        accordionItemh.classList.toggle("active");
        const accordionItemBody = accordionItemh.nextElementSibling;
        if (accordionItemh.classList.contains("active")) {
            accordionItemBody.style.maxHeight = accordionItemBody.scrollHeight + "px";
        } else {
            accordionItemBody.style.maxHeight = 0;
        }
    });
});

function accordion(section, heading, list) {
    document.querySelectorAll(section).forEach(function(sec) {
        const head = sec.querySelector(heading);
        const lst = sec.querySelector(list);

        head.addEventListener("click", function() {
            head.classList.toggle("plus");

            if (lst.style.maxHeight) {
                lst.style.maxHeight = null;
            } else {
                lst.style.maxHeight = lst.scrollHeight + "px";
            }
        });
    });
}

accordion(".filter-item", ".filter-item-inner-heading", ".filter-attribute-list");

new WOW().init();

var swiper = new Swiper(".mySwiper", {
    freeMode: true,
    loop: true,
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 30,
    speed: 6000,
    autoplay: {
        delay: 1,
        disableOnInteraction: false,
    },
});
var swiper = new Swiper(".mySwiper1", {
    freeMode: true,
    loop: true,
    slidesPerView: "auto",
    spaceBetween: 30,
    speed: 3000,
    autoplay: {
        delay: 0,
    },
});

var swiper = new Swiper(".mySwiper3", {
    // loop: true,
    slidesPerView: 2,
    // centeredSlides: true,
    spaceBetween: 20,
    speed: 2000,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        768: {
            slidesPerView: 2,
            spaceBetween: 20
        },
        1024: {
            slidesPerView: 4,
            "spaceBetween": 20
        },
        1280: {
            "slidesPerView": 4,
            "spaceBetween": 20
        }
    }
});

//zoom
document.addEventListener("DOMContentLoaded", function() {
    const singleImage = document.querySelector("#single-image")
    const singleImageWrapper = document.querySelector(".single-image-wrapper")

    singleImageWrapper.addEventListener("mousemove", function(e) {
        const x = e.clientX - e.target.offsetLeft
        const y = e.clientY - e.target.offsetTop

        singleImage.style.transformOrigin = `${x}px ${y}px`
        singleImage.style.transform = "scale(2)"
    })

    singleImageWrapper.addEventListener("mouseleave", function(e) {
        singleImage.style.transformOrigin = "center"
        singleImage.style.transform = "scale(1)"
    })

});


//thum 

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

const thumbs = document.querySelectorAll(".gallery-thumbs .img-fluid")
const singlImage = document.querySelector("#single-image")

thumbs.forEach((item) => {
    item.addEventListener("click", () => {
        thumbs.forEach((image) => {
            image.classList.remove("active")
        })
        singlImage.src = item.src
        item.classList.add("active")
    })
});