import "./bootstrap";
import xSelector from "./xSelector";

window.xSelector = xSelector;

document.addEventListener("livewire:navigated", function () {
    /**
     * sub navigation item active
     **/
    const navItems = document.querySelectorAll(".nav-item");
    if (navItems) {
        navItems.forEach((navItem) => {
            navItem.addEventListener("click", (e) => {
                e.stopPropagation();

                const subNav = e.target.parentElement.children[1];
                const navLink = e.target;
                const arrow = navLink.children[1];

                const subNavs = document.querySelectorAll(".sub-nav");
                subNavs.forEach((nav) => {
                    nav.style.maxHeight = null;
                });

                const arrows = document.querySelectorAll(".nav-icon-indicator");
                arrows.forEach((ar) => {
                    ar.classList.add("-rotate-90");
                });

                if (!subNav) return;

                subNav.style.maxHeight = subNav.scrollHeight + "px";
                arrow.classList.remove("-rotate-90");
            });
        });
    }

    /**
     * sidebar show hide
     */
    const menuBtn = document.querySelector(".menu-btn");
    const sidebar = document.querySelector(".sidebar");
    menuBtn?.addEventListener("click", () => {
        const screenWidth = window.innerWidth;
        if (screenWidth < 1280) {
            sidebar.style.maxWidth = screenWidth + "px";
        }
    });
    sidebar?.addEventListener("click", (e) => {
        if (sidebar.style.maxWidth) {
            sidebar.style.maxWidth = null;
        }
    });

    /**
     * popup navigation
     */
    const popupNavBtn = document.querySelector(".popup-nav-btn");
    const popupNav = document.querySelector(".popup-nav");
    popupNavBtn?.addEventListener("click", () => {
        if (popupNav.style.maxWidth) {
            popupNav.style.maxWidth = null;
            popupNav.style.maxHeight = null;
        } else {
            popupNav.style.width = "208px";
            popupNav.style.maxWidth = "208px";
            popupNav.style.maxHeight = popupNav.scrollHeight + "px";
        }
    });

    /**
     * notice panel toggle
     */
    const noticeBtn = document.querySelectorAll(".notice-btn");
    noticeBtn.forEach((btn) => {
        const noticePopup = btn.children[1];
        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            const noticeNavs = document.querySelectorAll(".notice-nav");
            noticeNavs.forEach((nav) => {
                // nav.classList.remove("rotate-x-90");
            });

            const noticeNav = e.target.nextElementSibling;
            if (noticeNav.classList.contains("active")) {
                noticeNav.classList.remove("active");
                noticeNav.classList.add("rotate-x-90");
            } else {
                noticeNav.classList.add("active");
                noticeNav.classList.remove("rotate-x-90");
            }

            popupNav.style.maxWidth = null;
            popupNav.style.maxHeight = null;
        });
    });

    /**
     * click outside hidden all open panel
     */
    document.addEventListener("click", (e) => {
        const noticeNavs = document.querySelectorAll(".notice-nav");
        noticeNavs.forEach((nav) => {
            nav.classList.add("rotate-x-90");
        });

        if (popupNav) {
            if (
                !popupNav?.contains(e.target) &&
                !popupNavBtn?.contains(e.target)
            ) {
                popupNav.style.maxWidth = null;
                popupNav.style.maxHeight = null;
            }
        }
    });

    /**
     * Touch spin
     */
    document.querySelectorAll(".touch-spin").forEach((spin) => {
        const decrease = spin.querySelector(".decrease");
        const increase = spin.querySelector(".increase");
        const valueEl = spin.querySelector(".touch-spin-value");

        let value = parseInt(valueEl.textContent);

        increase.addEventListener("click", () => {
            value++;
            valueEl.textContent = value;
        });

        decrease.addEventListener("click", () => {
            if (value > 0) {
                value--;
                valueEl.textContent = value;
            }
        });
    });

    document
        .querySelectorAll(".custom-color-field > input")
        .forEach((input) => {
            const parent = input.closest(".custom-color-field");
            const updateColor = () => {
                parent.style.borderColor = input.value;
            };
            input.addEventListener("input", function () {
                const inputValue = input.value;
                updateColor;
            });

            updateColor();
        });

    // OPEN MODAL (EVENT DELEGATION)
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".modal-btn");
        if (!btn) return;

        const modal = document.querySelector(`#${btn.dataset.modal}`);

        if (modal) {
            modal.classList.add("!scale-100");
        }
    });

    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".modal-close");
        if (!btn) return;

        const modal = btn.closest(".modal");

        if (modal) {
            modal.classList.remove("!scale-100");
        }
    });

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".tab-link").forEach((link) => {
            link.addEventListener("click", function (e) {
                e.preventDefault();

                const tabId = this.dataset.tab;
                const container = this.closest(".tab");
                const tabContent = container.querySelector(`#${tabId}`);

                if (!tabContent)
                    return console.error(tabId + " not found in container");

                container
                    .querySelectorAll(".tab-link")
                    .forEach((tab) => tab.classList.remove("active"));

                container
                    .querySelectorAll(".tab-content")
                    .forEach((content) => content.classList.remove("active"));

                this.classList.add("active");

                tabContent.classList.add("active");
            });
        });
    });

    document.querySelectorAll(".accordion-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            const item = this.parentElement;
            const content = item.querySelector(".accordion-collapsed");

            // check if already open
            const isOpen = this.classList.contains("active");

            // close all items (single-open accordion)
            document.querySelectorAll(".accordion-btn").forEach((b) => {
                b.classList.remove("active");
                b.parentElement
                    .querySelector(".accordion-collapsed")
                    .classList.remove("active");
                b.querySelector("svg").style.transform = "rotate(0deg)";
            });

            if (!isOpen) {
                this.classList.add("active");
                content.classList.add("active");
                this.querySelector("svg").style.transform = "rotate(180deg)";
            }
        });
    });

    // OTP input validation & focus
    const inputs = document.querySelectorAll(".otp-input");

    inputs.forEach((input, index) => {
        // Allow only digits & move next
        input.addEventListener("input", () => {
            input.value = input.value.replace(/[^0-9]/g, "");

            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        // Backspace → previous input
        input.addEventListener("keydown", (e) => {
            if (e.key === "Backspace" && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    document
        .querySelector("#permission_all")
        ?.addEventListener("change", function (e) {
            const allChecked = e.target.checked;
            const inputs = document.querySelectorAll(".permission");
            let selected = [];

            inputs.forEach((input) => {
                input.checked = allChecked;
            });
        });

    // OTP input validation & focus
    document.addEventListener("livewire:navigated", function () {
        const inputs = document.querySelectorAll(".otp-input");

        inputs.forEach((input, index) => {
            // Allow only digits & move next
            input.addEventListener("input", () => {
                input.value = input.value.replace(/[^0-9]/g, "");

                if (input.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // Backspace → previous input
            input.addEventListener("keydown", (e) => {
                if (e.key === "Backspace" && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
});

window.printPurchase = function(idName) {
    const content = document.getElementById(idName).innerHTML;

    const originalContent = document.body.innerHTML;

    document.body.innerHTML = content;

    window.print();

    document.body.innerHTML = originalContent;

    location.reload();
}

window.addEventListener("open-modal", (event) => {
    document.getElementById(event.detail.id).classList.add("!scale-100");
});

window.addEventListener("close-modal", (event) => {
    document.getElementById(event.detail.id).classList.remove("!scale-100");
});

window.addEventListener("focus-input", (event) => {
    document.getElementById(event.detail.id)?.focus();
});

document.addEventListener("copy-to-clipboard", function (event) {
    navigator.clipboard
        .writeText(event.detail.text)
        .then(() => {
            alert("Copied: " + event.detail.text);
        })
        .catch((err) => {
            console.error("Copy failed", err);
        });
});
