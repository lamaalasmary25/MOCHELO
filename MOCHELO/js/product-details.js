
document.addEventListener("DOMContentLoaded", function () {

    const addButton = document.querySelector(".details-add-btn");

    if (!addButton) return;

    addButton.addEventListener("click", function () {

        // بيانات المنتج
        const product = {
            id: addButton.dataset.id,
            name: addButton.dataset.name,
            price: Number(addButton.dataset.price),
            image: addButton.dataset.image,
            category: addButton.dataset.category,
            quantity: 1
        };

        // قراءة السلة
        let cart = JSON.parse(localStorage.getItem("mocheloCart")) || [];

        // التأكد من وجود المنتج
        const existingProduct = cart.find(function (item) {
            return item.id === product.id;
        });

        if (existingProduct) {
            existingProduct.quantity += 1;
        } else {
            cart.push(product);
        }

        // حفظ التغييرات
        localStorage.setItem("mocheloCart", JSON.stringify(cart));

        alert(product.name + " added to cart!");

    });

});
