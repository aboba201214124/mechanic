document.getElementById('sort').addEventListener('change', function() {
    const container = document.getElementById('products-container');
    const products = Array.from(container.children);
    const sortType = this.value;

    if (sortType === 'default') {
        // Сортируем по ID (как пришло с сервера)
        products.sort((a, b) => {
            return a.dataset.id - b.dataset.id;
        });
    } else if (sortType === '2') {
        products.sort((a, b) => {
            return a.dataset.price - b.dataset.price;
        });
    } else if (sortType === '1') {
        products.sort((a, b) => {
            return b.dataset.price - a.dataset.price;
        });
    }

    // Очищаем и заново добавляем отсортированные элементы
    container.innerHTML = '';
    products.forEach(product => container.appendChild(product));
});
