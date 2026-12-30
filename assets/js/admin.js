/* ==========================================================================
   PortForge — admin panel scripts
   Off-canvas navigation, confirm dialogs, media previews, color sync,
   ad-format toggles and dynamic download-link rows.
   ========================================================================== */
(function () {
    'use strict';

    function $(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }

    function $all(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }

    /* ------------------------------------------------------ sidebar menu */
    var side = $('#adminSide');
    var scrim = $('#adminScrim');
    var menuBtn = $('#adminMenuBtn');

    function setSide(open) {
        if (!side) {
            return;
        }
        side.classList.toggle('is-open', open);
        if (scrim) {
            scrim.hidden = !open;
        }
        if (menuBtn) {
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (menuBtn && side) {
        menuBtn.addEventListener('click', function () {
            setSide(!side.classList.contains('is-open'));
        });
    }
    if (scrim) {
        scrim.addEventListener('click', function () {
            setSide(false);
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && side && side.classList.contains('is-open')) {
            setSide(false);
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 1024 && side && side.classList.contains('is-open')) {
            setSide(false);
        }
    });

    /* ---------------------------------------------------- confirm dialogs */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.getAttribute) {
            return;
        }
        var message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    /* ------------------------------------------------------- color inputs */
    $all('.acolor-input input[type="color"]').forEach(function (colorInput) {
        var textInput = colorInput.parentElement ? colorInput.parentElement.querySelector('input[type="text"]') : null;
        if (!textInput) {
            return;
        }
        colorInput.addEventListener('input', function () {
            textInput.value = colorInput.value;
        });
    });

    /* ------------------------------------------------------ image preview */
    $all('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.getElementById(input.getAttribute('data-preview'));
            var file = input.files && input.files[0];
            if (!target || !file || !/^image\//.test(file.type)) {
                return;
            }
            var reader = new FileReader();
            reader.onload = function (ev) {
                var img = target.querySelector('img');
                if (!img) {
                    target.innerHTML = '';
                    img = document.createElement('img');
                    img.alt = 'Preview';
                    target.appendChild(img);
                }
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    });

    /* --------------------------------------------------- ad format toggle */
    var adGroups = $all('[data-format]');
    if (adGroups.length) {
        var formatRadios = $all('input[name="format"]');
        var syncFormat = function () {
            var checked = formatRadios.filter(function (r) {
                return r.checked;
            })[0];
            var value = checked ? checked.value : 'image';
            adGroups.forEach(function (group) {
                group.hidden = group.getAttribute('data-format') !== value;
            });
        };
        formatRadios.forEach(function (radio) {
            radio.addEventListener('change', syncFormat);
        });
        syncFormat();
    }

    /* -------------------------------------------------- download link rows */
    var addLinkBtn = $('#addLinkRow');
    var linksNew = $('#linksNew');
    var linkTpl = $('#linkRowTpl');
    if (addLinkBtn && linksNew && linkTpl) {
        addLinkBtn.addEventListener('click', function () {
            var next = parseInt(linksNew.getAttribute('data-next-index'), 10) || 0;
            var html = linkTpl.innerHTML
                .replace(/__INDEX__/g, String(next))
                .replace(/__ORDER__/g, String(10 + next));
            var holder = document.createElement('div');
            holder.innerHTML = html.trim();
            var row = holder.firstElementChild;
            if (row) {
                linksNew.appendChild(row);
                var firstInput = row.querySelector('input[type="text"]');
                if (firstInput) {
                    firstInput.focus();
                }
                row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            linksNew.setAttribute('data-next-index', String(next + 1));
        });
    }

    document.addEventListener('click', function (e) {
        var removeBtn = e.target.closest ? e.target.closest('[data-remove-link]') : null;
        if (!removeBtn) {
            return;
        }
        var row = removeBtn.closest('[data-link-row]');
        if (row && row.parentElement) {
            row.parentElement.removeChild(row);
        }
    });

    /* ----------------------------------------- settings section highlight */
    var settingsNav = $('.asettings-nav');
    if (settingsNav) {
        var links = $all('a[href^="#"]', settingsNav);
        links.forEach(function (link) {
            link.addEventListener('click', function () {
                links.forEach(function (l) {
                    l.classList.remove('is-current');
                });
                link.classList.add('is-current');
            });
        });
    }
})();
