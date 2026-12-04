<script>
{literal}
const searchInput = document.getElementById('live-search');
const resultsList = document.getElementById('ajax-results');
let timer;

searchInput.addEventListener('input', function() {
    clearTimeout(timer);
    const query = this.value.trim();
    
    timer = setTimeout(() => {
        if (query.length === 0) {
            resultsList.innerHTML = '';
            return;
        }

        fetch('search_ajax.php?q=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                resultsList.innerHTML = '';
                if (data.length === 0) {
                    resultsList.innerHTML = '<li><em>No matches found</em></li>';
                    return;
                }
                data.forEach(book => {
                    const li = document.createElement('li');
                    li.innerHTML = `<strong>${book.title}</strong> — ${book.author}`;
                    li.onclick = () => window.location.href = `editbook.php?id=${book.id}`;
                    resultsList.appendChild(li);
                });
            })
            .catch(err => console.error('Error:', err));
    }, 300);
});
{/literal}
</script>