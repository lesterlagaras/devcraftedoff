const searchBar = document.getElementById('searchBar');
const pluginGrid = document.getElementById('pluginGrid');
const plugins = pluginGrid.getElementsByClassName('plugin-card');

searchBar.addEventListener('input', function() {
    const filter = searchBar.value.toLowerCase();
    Array.from(plugins).forEach(plugin => {
        const name = plugin.querySelector('h3').textContent.toLowerCase();
        const desc = plugin.querySelector('p').textContent.toLowerCase();
        if (name.includes(filter) || desc.includes(filter)) {
            plugin.style.display = '';
        } else {
            plugin.style.display = 'none';
        }
    });
});