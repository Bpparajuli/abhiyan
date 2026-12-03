@auth
    <script>
        (function () {
            var timeoutMs = {{ (int) config('session.lifetime', 15) }} * 60 * 1000;
            var logoutUrl = @json(route('logout'));
            var tokenMeta = document.querySelector('meta[name="csrf-token"]');
            var token = tokenMeta ? tokenMeta.getAttribute('content') : '';
            var timer = null;

            function logout() {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = logoutUrl;

                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = '_token';
                input.value = token;
                form.appendChild(input);

                document.body.appendChild(form);
                form.submit();
            }

            function resetTimer() {
                if (timer) {
                    clearTimeout(timer);
                }
                timer = setTimeout(logout, timeoutMs);
            }

            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (event) {
                window.addEventListener(event, resetTimer, { passive: true });
            });

            resetTimer();
        })();
    </script>
@endauth
