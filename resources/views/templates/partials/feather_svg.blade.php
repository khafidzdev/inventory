<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (typeof feather === 'undefined' || !feather.icons) return;

    function convertIcons(root) {
      (root || document).querySelectorAll('i.fe').forEach(function (el) {
        var iconClass = Array.from(el.classList).find(function (cls) {
          return cls.indexOf('fe-') === 0 && !/^fe-\d+$/.test(cls);
        });
        if (!iconClass) return;

        var name = iconClass.slice(3);
        var icon = feather.icons[name];
        if (!icon) return;

        var existingStyle = el.getAttribute('style') || '';
        var style = (existingStyle ? existingStyle + '; ' : '') + 'vertical-align: -0.125em;';
        el.outerHTML = icon.toSvg({
          class: el.className,
          style: style,
          width: '1em',
          height: '1em'
        });
      });
    }

    convertIcons(document);
  });
</script>

