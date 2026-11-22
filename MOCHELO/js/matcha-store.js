
document.addEventListener("DOMContentLoaded", function () {

    // أزرار إضافة المنتجات للسلة
    const addButtons = document.querySelectorAll(".add-btn");

    addButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            // بيانات المنتج
            const product = {
                id: button.dataset.id,
                name: button.dataset.name,
                price: Number(button.dataset.price),
                image: button.dataset.image,
                category: button.dataset.category,
                quantity: 1
            };

            // قراءة السلة الحالية
            let cart = JSON.parse(localStorage.getItem("mocheloCart")) || [];

            // البحث عن المنتج إذا كان موجودًا
            const existingProduct = cart.find(function (item) {
                return item.id === product.id;
            });

            if (existingProduct) {
                existingProduct.quantity += 1;
            } else {
                cart.push(product);
            }

            // حفظ السلة
            localStorage.setItem("mocheloCart", JSON.stringify(cart));

            alert(product.name + " added to cart!");

        });

    });

});
