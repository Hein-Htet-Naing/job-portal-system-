const form = document.getElementById('filterForm');

document.querySelectorAll('#filterForm select').forEach(select => {
      select.addEventListener('change', () => {
            form.submit();
      })
})

let timeout = null;
document.getElementById("search").addEventListener('input', function () {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
            form.submit();
      }, 1000);
});