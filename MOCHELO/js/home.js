
// Load Header and Footer

async function loadComponent(elementId, filePath) {

    try {

        const response = await fetch(filePath);

        if (!response.ok) {
            throw new Error("Could not load " + filePath);
        }

        const content = await response.text();

        document.getElementById(elementId).innerHTML = content;

    } catch (error) {

        console.error(error);

    }
}
 // 0. إغلاق شريط كود الخصم الطافي
    if (closePromoBtn) {
        closePromoBtn.addEventListener("click", () => {
            document.getElementById("floating-promo").style.display = "none";
        });
    }


// Highlight Current Page

function setActiveLink() {

    const currentPage = window.location.pathname.split("/").pop();

    const links = document.querySelectorAll(".navbar a");

    links.forEach(link => {

        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {
            link.classList.add("active");
        }

    });

}


// Hero Image Slideshow

function startSlideshow() {

    const heroImage = document.getElementById("hero-slideshow");

    if (!heroImage) {
        return;
    }

    const images = [

        "assets/images/hero.jpg",
        "assets/images/matcha.jpg",
        "assets/images/desserts.jpg"

    ];

    let currentIndex = 0;

    setInterval(() => {

        currentIndex = (currentIndex + 1) % images.length;

        heroImage.src = images[currentIndex];

    }, 4000);

}


// Load Components When Page Starts

document.addEventListener("DOMContentLoaded", async () => {

    await loadComponent(
        "header-placeholder",
        "includes/header.html"
    );

    await loadComponent(
        "footer-placeholder",
        "includes/footer.html"
    );

    setActiveLink();

    startSlideshow();

});