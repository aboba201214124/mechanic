document.addEventListener('DOMContentLoaded', function() {
    // Получаем все элементы
    const checkboxes = document.querySelectorAll('.form-check-input');
    const container = document.getElementById('products-container');

    // Сохраняем все оригинальные карточки
    let allProducts = Array.from(container.children);

    // Добавляем обработчик на каждый чекбокс
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', filterProducts);
    });

    // Функция фильтрации
    function filterProducts() {
        // Получаем все выбранные категории
        const selectedBrands = [];
        checkboxes.forEach(cb => {
            if (cb.checked === true) {
                selectedBrands.push(cb.value);
            }
        });

        // Очищаем контейнер
        container.innerHTML = '';

        // Фильтруем товары
        let productsToShow;

        if (selectedBrands.length === 0) {
            // Если ничего не выбрано - показываем все товары
            productsToShow = allProducts;
        } else {
            // Иначе показываем только товары из выбранных категорий
            productsToShow = allProducts.filter(product => {
                const productBrand = String(product.dataset.brand);
                return selectedBrands.includes(productBrand);
            });
        }

        // Добавляем отфильтрованные товары в контейнер
        productsToShow.forEach(product => {
            // Используем cloneNode, чтобы создать копию элемента
            // Это важно, так как оригинальные элементы остаются в allProducts
            container.appendChild(product.cloneNode(true));
        });
    }
});
