</div>
</div>
</div>
<script>
    const btn = document.getElementById('themeToggle');
    if (btn) {
        const apply = (t) => { document.body.classList.toggle('dark', t === 'dark'); btn.textContent = (t === 'dark') ? '☀️' : '🌙'; };
        const saved = localStorage.getItem('theme') || 'light'; apply(saved);
        btn.onclick = () => { const next = document.body.classList.contains('dark') ? 'light' : 'dark'; localStorage.setItem('theme', next); apply(next); };
    }
</script>
</body>

</html>