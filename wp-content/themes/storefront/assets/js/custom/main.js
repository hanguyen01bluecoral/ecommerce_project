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