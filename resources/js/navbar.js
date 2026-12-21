import { animate, stagger } from "motion";

const navbar = document.getElementById("navbar");

if (navbar) {

    const menuButton = document.getElementById("menu-button");
    const mobileMenu = document.getElementById("mobile-menu");
    const menuLines = document.querySelectorAll(".menu-line");
    const mobileLinks = document.querySelectorAll(".mobile-link");

    const accountButton = document.getElementById("account-button");
    const accountMenu = document.getElementById("account-menu");
    const accountContainer = document.getElementById("account-container");

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    // Navbar entrance animation

    if (!reducedMotion.matches) {
        animate(
            navbar,
            {
                opacity: [0, 1],
                y: [-15, 0],
            },
            {
                duration: 0.5,
                ease: "easeOut",
            }
        );
    }

    // Navbar scroll effect

    function handleScroll() {
        navbar.classList.toggle("scrolled", window.scrollY > 20);
    }

    window.addEventListener("scroll", handleScroll, {
        passive: true,
    });

    handleScroll();

    // Mobile menu

    function toggleMobileMenu(open) {

        mobileMenu.hidden = !open;

        menuButton.setAttribute("aria-expanded", String(open));

        menuButton.setAttribute(
            "aria-label",
            open ? "Close navigation" : "Open navigation"
        );

        const duration = reducedMotion.matches ? 0 : 0.25;

        // Hamburger to X

        animate(
            menuLines[0],
            {
                rotate: open ? 45 : 0,
                y: open ? 8 : 0,
            },
            { duration }
        );

        animate(
            menuLines[1],
            {
                opacity: open ? 0 : 1,
            },
            { duration }
        );

        animate(
            menuLines[2],
            {
                rotate: open ? -45 : 0,
                y: open ? -8 : 0,
            },
            { duration }
        );

        if (open && !reducedMotion.matches) {

            animate(
                mobileMenu,
                {
                    opacity: [0, 1],
                    y: [-10, 0],
                },
                {
                    duration: 0.25,
                    ease: "easeOut",
                }
            );

            animate(
                mobileLinks,
                {
                    opacity: [0, 1],
                    y: [-8, 0],
                },
                {
                    duration: 0.25,
                    delay: stagger(0.04),
                }
            );
        }
    }

    menuButton.addEventListener("click", () => {
        toggleMobileMenu(mobileMenu.hidden);
    });

    mobileLinks.forEach((link) => {
        link.addEventListener("click", () => {
            toggleMobileMenu(false);
        });
    });

    // Account dropdown

    function toggleAccountMenu(open) {

        if (!accountMenu) return;

        accountMenu.hidden = !open;

        accountButton.setAttribute(
            "aria-expanded",
            String(open)
        );

        if (open && !reducedMotion.matches) {
            animate(
                accountMenu,
                {
                    opacity: [0, 1],
                    y: [-8, 0],
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );
        }
    }

    accountButton?.addEventListener("click", () => {
        toggleAccountMenu(accountMenu.hidden);
    });

    // Close menus when clicking outside

    document.addEventListener("click", (event) => {

        if (!navbar.contains(event.target) && !mobileMenu.hidden) {
            toggleMobileMenu(false);
        }

        if (
            accountContainer &&
            !accountContainer.contains(event.target)
        ) {
            toggleAccountMenu(false);
        }
    });

    // Close menus with Escape

    document.addEventListener("keydown", (event) => {

        if (event.key === "Escape") {

            if (!mobileMenu.hidden) {
                toggleMobileMenu(false);
                menuButton.focus();
            }

            if (accountMenu && !accountMenu.hidden) {
                toggleAccountMenu(false);
                accountButton.focus();
            }
        }
    });

    // Reset menus when changing screen size

    const desktop = window.matchMedia("(min-width: 1024px)");

    desktop.addEventListener("change", () => {
        toggleMobileMenu(false);
        toggleAccountMenu(false);
    });
}