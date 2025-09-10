// وظيفة البحث
document.getElementById('search-bar').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const articles = document.querySelectorAll('.news-article');

    articles.forEach(article => {
        const title = article.querySelector('h2').textContent.toLowerCase();
        const description = article.querySelector('p').textContent.toLowerCase();
        
        // تحقق مما إذا كان العنوان أو الوصف يحتويان على النص المدخل
        if (title.includes(query) || description.includes(query)) {
            article.style.display = 'block'; // إظهار المقالة
        } else {
            article.style.display = 'none'; // إخفاء المقالة
        }
    });
});

// وظيفة تصنيف المقالات
document.getElementById('category-filter').addEventListener('change', function() {
    const selectedCategory = this.value;
    const articles = document.querySelectorAll('.news-article');

    articles.forEach(article => {
        const category = article.getAttribute('data-category');

        if (selectedCategory === 'all' || category === selectedCategory) {
            article.style.display = 'block'; // إظهار المقالة
        } else {
            article.style.display = 'none'; // إخفاء المقالة
        }
    });
});


