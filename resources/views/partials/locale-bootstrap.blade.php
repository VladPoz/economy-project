<script>
    (function () {
        try {
            var supported = ['kk', 'ru', 'en'];
            var current = @json(app()->getLocale());
            var switchUrl = @json(route('locale.switch', ['locale' => '__locale__']));
            var stored = localStorage.getItem('locale');

            if (!stored || supported.indexOf(stored) === -1) {
                if (stored) {
                    localStorage.removeItem('locale');
                }

                return;
            }

            if (stored !== current) {
                if (!sessionStorage.getItem('locale_sync')) {
                    sessionStorage.setItem('locale_sync', '1');
                    window.location.replace(switchUrl.replace('__locale__', stored));
                }
            } else {
                sessionStorage.removeItem('locale_sync');
            }
        } catch (exception) {
            // Ignore storage errors in restricted browsers.
        }
    })();
</script>
