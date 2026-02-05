

<footer class="footer">
  <p>&copy; <?= date('Y') ?> <?=$sys->systemname ?>. All rights reserved.</p>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const long = position.coords.longitude;

            // Set cookies for backend access (reliable for all requests)
            document.cookie = "user_lat=" + lat + "; path=/; max-age=86400";
            document.cookie = "user_long=" + long + "; path=/; max-age=86400";

            // Add to all existing forms (backup)
            document.querySelectorAll('form').forEach(form => {
                addHiddenInput(form, 'lat', lat);
                addHiddenInput(form, 'long', long);
            });

            // Monitor for new forms (optional, for dynamic content)
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeName === 'FORM') {
                            addHiddenInput(node, 'lat', lat);
                            addHiddenInput(node, 'long', long);
                        } else if (node.querySelectorAll) {
                            node.querySelectorAll('form').forEach(form => {
                                addHiddenInput(form, 'lat', lat);
                                addHiddenInput(form, 'long', long);
                            });
                        }
                    });
                });
            });
            
            observer.observe(document.body, { childList: true, subtree: true });

        }, function(error) {
            console.log("Geolocation error:", error);
            // Optional: Handle error by setting a flag or default
        });
    }

    function addHiddenInput(form, name, value) {
        if (!form.querySelector(`input[name="${name}"]`)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        }
    }
});
</script>
</body>
</html>