    </main>
    <footer class="site-footer">
        <div class="container">
            <small>Simple CMS Test - Ambiente de teste</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        (function () {
            var pAmount = window.innerWidth < 768 ? 25 : 50;
            particlesJS("particles-js", {
                "particles": {
                    "number": { "value": pAmount, "density": { "enable": true, "value_area": 800 } },
                    "color": { "value": ["#ff3333", "#ffd27d"] },
                    "opacity": { "value": 0.4, "random": true },
                    "size": { "value": 3, "random": true },
                    "line_linked": { "enable": false },
                    "move": { "enable": true, "speed": 1, "direction": "top", "random": true, "out_mode": "out" }
                },
                "interactivity": { "events": { "onhover": { "enable": false } } }
            });
        })();
    </script>
</body>
</html>