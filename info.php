<script>
document.querySelector('.win').addEventListener('click', function () {
  fetch('info.php?offer=' + encodeURIComponent('https://denaturevid.click/'))
    .then(r => r.json())
    .then(data => window.location.href = data.url);
});
</script>
