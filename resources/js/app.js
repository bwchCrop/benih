import Aos from "aos";
import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import BlazeSlider from "blaze-slider";
import { elementExist } from "./utils";
import "blaze-slider/dist/blaze.css";
import "aos/dist/aos.css";
import "./bootstrap";

Alpine.plugin(collapse);
window.Alpine = Alpine;
Aos.init();

document.addEventListener("alpine:init", () => {
    Alpine.directive(
        "tooltip",
        (el, { modifiers, expression }, { cleanup }) => {
            let tooltipText = expression;
            let tooltipArrow = modifiers.includes("noarrow") ? false : true;
            let tooltipPosition = "top";
            let tooltipId =
                "tooltip-" +
                Date.now().toString(36) +
                Math.random().toString(36).substr(2, 5);
            let positions = ["top", "bottom", "left", "right"];
            let elementPosition = getComputedStyle(el).position;

            for (let position of positions) {
                if (modifiers.includes(position)) {
                    tooltipPosition = position;
                    break;
                }
            }

            if (!elementPosition.includes(["relative", "absolute", "fixed"])) {
                el.style.position = "relative";
            }

            let tooltipHTML = `
                <div id="${tooltipId}" x-data="{ tooltipVisible: false, tooltipText: '${tooltipText}', tooltipArrow: ${tooltipArrow}, tooltipPosition: '${tooltipPosition}' }" x-ref="tooltip" x-init="setTimeout(function(){ tooltipVisible = true; }, 1);" x-show="tooltipVisible" :class="{ '-top-3/4 left-1/2 -translate-x-1/2 -mt-0.5 -translate-y-1/4 md:translate-y-1/2' : tooltipPosition == 'top', 'top-1/2 -translate-y-1/2 -ml-1.5 left-0 -translate-x-full' : tooltipPosition == 'left', 'bottom-0 left-1/2 -translate-x-1/2 -mb-0.5 translate-y-full' : tooltipPosition == 'bottom', 'top-1/2 -translate-y-1/2 -mr-1.5 right-0 translate-x-full' : tooltipPosition == 'right' }" class="absolute  w-auto text-base font-lato" x-cloak>
                    <div x-show="tooltipVisible" x-transition class="relative px-8 py-4 text-black bg-gray-200 rounded-lg bg-opacity-90">
                        <p x-text="tooltipText" class="flex-shrink-0 block text-xs whitespace-nowrap"></p>
                        <div x-ref="tooltipArrow" x-show="tooltipArrow" :class="{ 'bottom-0 -translate-x-1/2 left-1/2 w-2.5 translate-y-full' : tooltipPosition == 'top', 'right-0 -translate-y-1/2 top-1/2 h-2.5 -mt-px translate-x-full' : tooltipPosition == 'left', 'top-0 -translate-x-1/2 left-1/2 w-2.5 -translate-y-full' : tooltipPosition == 'bottom', 'left-0 -translate-y-1/2 top-1/2 h-2.5 -mt-px -translate-x-full' : tooltipPosition == 'right' }" class="absolute inline-flex items-center justify-center overflow-hidden">
                            <div :class="{ 'origin-top-left -rotate-45' : tooltipPosition == 'top', 'origin-top-left rotate-45' : tooltipPosition == 'left', 'origin-bottom-left rotate-45' : tooltipPosition == 'bottom', 'origin-top-right -rotate-45' : tooltipPosition == 'right' }" class="w-3 h-3 transform bg-gray-200 bg-opacity-90"></div>
                        </div>
                    </div>
                </div>
            `;

            el.dataset.tooltip = tooltipId;

            let mouseEnter = function (event) {
                el.querySelector("div:last-child").innerHTML += tooltipHTML;
            };

            let mouseLeave = function (event) {
                document.getElementById(event.target.dataset.tooltip).remove();
            };

            el.addEventListener("mouseenter", mouseEnter);
            el.addEventListener("mouseleave", mouseLeave);

            cleanup(() => {
                el.removeEventListener("mouseenter", mouseEnter);
                el.removeEventListener("mouseleave", mouseLeave);
            });
        }
    );
});

Alpine.start();

/* ****************************************************** */
const handleSliderButtonElement = (buttonElement, pageIndex, hideIndex) => {
    if (pageIndex == hideIndex) {
        buttonElement.classList.add(
            "invisible",
            "pointer-events-none",
            "cursor-default"
        );
    } else {
        buttonElement.classList.remove(
            "invisible",
            "pointer-events-none",
            "cursor-default"
        );
    }
};

if(elementExist(document.getElementById("banner-slider"))) {
    const bannerSlider = document.getElementById("banner-slider");
    new BlazeSlider(bannerSlider, {
        all: {
            enableAutoplay: true,
            autoplayInterval: 5000,
            loop: true,
            slideGap: '0px'
        }
    });
}

if(elementExist(document.getElementById("banner-slider-responsive"))) {
    const bannerSliderRes = document.getElementById("banner-slider-responsive");
    new BlazeSlider(bannerSliderRes, {
        all: {
            enableAutoplay: true,
            autoplayInterval: 5000,
            loop: true,
            slideGap: '0px'
        }
    });
}

if (elementExist(document.getElementById("dr-slider"))) {
    const drSliderElement = document.getElementById("dr-slider");
    const drSliderPrevArrow = drSliderElement.querySelector(".blaze-prev");
    const drSliderNextArrow = drSliderElement.querySelector(".blaze-next");
    const drSlider = new BlazeSlider(drSliderElement, {
        all: {
            enableAutoplay: false,
            slidesToShow: 4,
            loop: false,
            slideGap: "1rem",
        },
        "(max-width: 900px)": {
            slidesToShow: 2,
        },
        "(max-width: 600px)": {
            slidesToShow: 1,
        },
    });

    handleSliderButtonElement(drSliderPrevArrow, drSlider.stateIndex, 0);

    handleSliderButtonElement(
        drSliderNextArrow,
        drSlider.stateIndex,
        drSlider.states.length - 1
    );

    const unsubscribeDrSlider = drSlider.onSlide(
        (pageIndex, firstSlideIndex, lastSlideIndex) => {
            // prev button
            handleSliderButtonElement(drSliderPrevArrow, pageIndex, 0);

            // next button
            handleSliderButtonElement(
                drSliderNextArrow,
                lastSlideIndex,
                drSlider.totalSlides - 1
            );
        }
    );
}

if (elementExist(document.getElementById("promotion-slider"))) {
    const promotionSliderElement = document.getElementById("promotion-slider");
    // const promotionSliderPrevArrow = drSliderElement.querySelector(".blaze-prev");

    const promotionSlider = new BlazeSlider(promotionSliderElement, {
        all: {
            // enableAutoplay: true,
            autoplayInterval: 20000,
            transitionDuration: 300,
            slidesToShow: 3,
            slideGap: "1rem",
        },
        "(max-width: 1023px)": {
            slidesToShow: 2,
        },
        "(max-width: 600px)": {
            slidesToShow: 1,
        },
    });
}


// Hide Bottom Bar
if(document.getElementById('bottom-bar')) {
    window.addEventListener('scroll', function() {
        let floatMenu = document.getElementById('bottom-bar');

        if(window.scrollY >= 4200) {
            floatMenu.classList.add('invisible');
        } else {
            floatMenu.classList.remove('invisible');
            floatMenu.classList.add('visible');
        }
    })
}

// Show/Hide Nav on Scrolling
let lastScrollTop = 0;
let nav = document.querySelector('.navbar');
let home = document.querySelector('#home');

document.addEventListener('DOMContentLoaded', () => {
    let st = window.pageYOffset || document.documentElement.scrollTop;
    if (st != 0) {
        nav.classList.add('scrolled');
        // home.classList.add('pt-23');
    }else{
        nav.classList.remove('scrolled');
        // home.classList.remove('pt-23');
    }
})

window.addEventListener("scroll", function() {
    let st = window.pageYOffset || document.documentElement.scrollTop;
    if (st > lastScrollTop) {
        nav.classList.add('scrolled');
        // home.classList.remove('pt-32');
    } else if (st < lastScrollTop) {
        nav.classList.remove('scrolled');
        // home.classList.add('pt-32');
    } // else was horizontal scroll
    lastScrollTop = st <= 0 ? 0 : st; // For Mobile or negative scrolling
}, false);
