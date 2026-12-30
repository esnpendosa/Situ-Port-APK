/* ==========================================================================
   PortForge — public site scripts
   Theme toggle, mobile navigation, async catalog, rating, comments,
   gallery lightbox, download gate countdown and ad impression tracking.
   ========================================================================== */
(function () {
    'use strict';

    var PF = window.PF || {};
    var root = document.documentElement;

    function t(key, fallback) {
        var strings = PF.strings || {};
        return Object.prototype.hasOwnProperty.call(strings, key) ? strings[key] : (fallback || key);
    }

    function tf(key, fallback, vars) {
        var out = t(key, fallback);
        Object.keys(vars || {}).forEach(function (name) {
            out = out.split('{' + name + '}').join(String(vars[name]));
        });
        return out;
    }

    function tn(n, singularKey, pluralKey, singularFallback, pluralFallback) {
        return t(n === 1 ? singularKey : pluralKey, n === 1 ? singularFallback : pluralFallback);
    }

    function meta(name) {
        var el = document.querySelector('meta[name="' + name + '"]');
        return el ? el.getAttribute('content') || '' : '';
    }

    var csrfParam = meta('csrf-param') || '_csrf';
    var csrfToken = meta('csrf-token') || '';
    var baseUrl = (PF.base || '').replace(/\/+$/, '');

    function url(path) {
        if (/^https?:\/\//i.test(path)) {
            return path;
        }
        return baseUrl + '/' + String(path).replace(/^\/+/, '');
    }

    function $(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }

    function $all(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }

    /* ------------------------------------------------------------- helpers */
    function escapeHtml(str) {
        return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function toast(message, type) {
        type = type || 'info';
        var stack = $('#toasts');
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'toast-stack';
            stack.id = 'toasts';
            stack.setAttribute('aria-live', 'polite');
            document.body.appendChild(stack);
        }
        var el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.setAttribute('role', 'status');
        el.innerHTML = '<span class="toast-msg">' + escapeHtml(message) + '</span>' +
            '<button type="button" class="toast-x" aria-label="' + escapeHtml(t('dismiss', 'Dismiss')) + '"><svg class="ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
        var remove = function () {
            el.classList.add('is-leaving');
            window.setTimeout(function () {
                if (el.parentNode) {
                    el.parentNode.removeChild(el);
                }
            }, 260);
        };
        el.querySelector('.toast-x').addEventListener('click', remove);
        stack.appendChild(el);
        window.setTimeout(remove, 5200);
    }

    function postForm(path, data) {
        var body = new URLSearchParams();
        body.set(csrfParam, csrfToken);
        Object.keys(data || {}).forEach(function (k) {
            body.set(k, data[k]);
        });
        return fetch(url(path), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfToken,
                'Accept': 'application/json'
            },
            body: body.toString()
        }).then(function (res) {
            return res.json().catch(function () {
                return { ok: false, error: tf('unexpectedResponse', 'Unexpected server response ({status}).', { status: res.status }) };
            }).then(function (json) {
                if (!res.ok && json && !json.error) {
                    json.error = tf('requestFailed', 'Request failed ({status}).', { status: res.status });
                }
                return json;
            });
        });
    }

    /* --------------------------------------------------------- theme toggle */
    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        document.cookie = 'pf_theme=' + theme + '; path=/; max-age=31536000; SameSite=Lax';
        var btn = $('#themeToggle');
        if (btn) {
            btn.setAttribute('aria-label', theme === 'dark' ? t('switchToLight', 'Switch to light mode') : t('switchToDark', 'Switch to dark mode'));
            btn.setAttribute('title', theme === 'dark' ? t('switchToLight', 'Switch to light mode') : t('switchToDark', 'Switch to dark mode'));
        }
    }

    var themeBtn = $('#themeToggle');
    if (themeBtn) {
        applyTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');
        themeBtn.addEventListener('click', function () {
            applyTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
        });
    }

    /* -------------------------------------------------------- mobile menu */
    var menuBtn = $('#menuToggle');
    var mainNav = $('#mainNav');
    if (menuBtn && mainNav) {
        var setMenu = function (open) {
            mainNav.classList.toggle('is-open', open);
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            menuBtn.setAttribute('aria-label', open ? t('closeMenu', 'Close menu') : t('openMenu', 'Open menu'));
        };
        menuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            setMenu(!mainNav.classList.contains('is-open'));
        });
        document.addEventListener('click', function (e) {
            if (mainNav.classList.contains('is-open') && !mainNav.contains(e.target) && !menuBtn.contains(e.target)) {
                setMenu(false);
            }
        });
        $all('a', mainNav).forEach(function (a) {
            a.addEventListener('click', function () {
                setMenu(false);
            });
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024) {
                setMenu(false);
            }
        });
    }

    /* -------------------------------------------------- catalog load more */
    var loadMoreBtn = $('#loadMore');
    if (loadMoreBtn) {
        var lmLabel = $('.lm-label', loadMoreBtn);
        var lmCount = $('#loadMoreCount');
        var lmMsg = $('#loadMoreMsg');
        var lmWrap = $('#loadMoreWrap');

        loadMoreBtn.addEventListener('click', function () {
            if (loadMoreBtn.classList.contains('is-loading')) {
                return;
            }
            var nextPage = (parseInt(loadMoreBtn.getAttribute('data-page'), 10) || 1) + 1;
            var pages = parseInt(loadMoreBtn.getAttribute('data-pages'), 10) || 1;
            var total = parseInt(loadMoreBtn.getAttribute('data-total'), 10) || 0;
            var per = parseInt(loadMoreBtn.getAttribute('data-per'), 10) || 12;

            var params = new URLSearchParams();
            params.set('page', String(nextPage));
            params.set('sort', loadMoreBtn.getAttribute('data-sort') || 'new');
            if (loadMoreBtn.getAttribute('data-genre')) {
                params.set('genre', loadMoreBtn.getAttribute('data-genre'));
            }
            if (loadMoreBtn.getAttribute('data-q')) {
                params.set('q', loadMoreBtn.getAttribute('data-q'));
            }

            loadMoreBtn.classList.add('is-loading');
            loadMoreBtn.setAttribute('aria-busy', 'true');
            if (lmLabel) {
                lmLabel.textContent = t('loadingPorts', 'Loading ports…');
            }
            if (lmMsg) {
                lmMsg.textContent = '';
            }

            fetch(loadMoreBtn.getAttribute('data-endpoint') + '?' + params.toString(), {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).then(function (res) {
                if (!res.ok) {
                    throw new Error(tf('serverResponded', 'Server responded with {status}', { status: res.status }));
                }
                return res.json();
            }).then(function (json) {
                if (!json || !json.ok) {
                    throw new Error((json && json.error) || t('couldNotLoadPorts', 'Could not load more ports.'));
                }
                var grid = $('#port-grid');
                if (grid && json.html) {
                    var tpl = document.createElement('template');
                    tpl.innerHTML = json.html.trim();
                    var added = Array.prototype.slice.call(tpl.content.children);
                    added.forEach(function (node) {
                        grid.appendChild(node);
                    });
                    trackAds(grid);
                }

                var page = parseInt(json.page, 10) || nextPage;
                loadMoreBtn.setAttribute('data-page', String(page));

                var hasMore = !!json.has_more && page < pages;
                if (hasMore) {
                    var remaining = Math.max(0, total - page * per);
                    if (lmCount) {
                        lmCount.textContent = tf('remaining', '{n} remaining', { n: remaining });
                    }
                    if (lmLabel) {
                        lmLabel.textContent = t('loadMorePorts', 'Load more ports');
                    }
                } else {
                    if (lmWrap) {
                        lmWrap.hidden = true;
                    }
                    if (lmMsg) {
                        lmMsg.textContent = t('endOfCatalog', 'You have reached the end of the catalog.');
                    }
                }
            }).catch(function (err) {
                if (lmMsg) {
                    lmMsg.textContent = (err && err.message) ? err.message : t('couldNotLoadPortsRetry', 'Could not load more ports. Please try again.');
                }
                if (lmLabel) {
                    lmLabel.textContent = t('loadMorePorts', 'Load more ports');
                }
            }).then(function () {
                loadMoreBtn.classList.remove('is-loading');
                loadMoreBtn.removeAttribute('aria-busy');
            });
        });
    }

    /* -------------------------------------------------------------- rating */
    var rateBox = $('#rateBox');
    if (rateBox) {
        var rateStars = $all('.rate-star', rateBox);
        var rateAvg = $('#rateAvg');
        var rateCount = $('#rateCount');
        var rateMsg = $('#rateMsg');
        var paintStars = function (score) {
            rateStars.forEach(function (star) {
                var n = parseInt(star.getAttribute('data-score'), 10) || 0;
                star.classList.toggle('is-on', n <= Math.round(score));
            });
        };

        rateStars.forEach(function (star) {
            star.addEventListener('click', function () {
                if (rateBox.getAttribute('data-busy') === '1') {
                    return;
                }
                var score = parseInt(star.getAttribute('data-score'), 10) || 0;
                rateBox.setAttribute('data-busy', '1');
                if (rateMsg) {
                    rateMsg.textContent = t('savingRating', 'Saving your rating…');
                }
                postForm(rateBox.getAttribute('data-url'), {
                    port_id: rateBox.getAttribute('data-port'),
                    score: score
                }).then(function (json) {
                    var avg = parseFloat(json && json.avg);
                    if (json && json.ok) {
                        if (rateAvg) {
                            rateAvg.textContent = json.full || json.avg;
                        }
                        if (rateCount) {
                            rateCount.textContent = json.count + ' ' + tn(json.count, 'vote', 'votes', 'vote', 'votes');
                        }
                        paintStars(isNaN(avg) ? score : avg);
                        if (rateMsg) {
                            rateMsg.textContent = t('ratingSavedThanks', 'Thanks! Your rating was saved.');
                        }
                        toast(t('ratingSavedToast', 'Rating saved — thank you!'), 'success');
                    } else if (json && json.error === 'already') {
                        if (!isNaN(avg) && rateAvg) {
                            rateAvg.textContent = json.avg;
                        }
                        if (json.count != null && rateCount) {
                            rateCount.textContent = json.count + ' ' + tn(json.count, 'vote', 'votes', 'vote', 'votes');
                        }
                        if (!isNaN(avg)) {
                            paintStars(avg);
                        }
                        if (rateMsg) {
                            rateMsg.textContent = t('alreadyRated', 'You have already rated this port.');
                        }
                    } else {
                        if (rateMsg) {
                            rateMsg.textContent = (json && json.error) || t('couldNotSaveRating', 'Could not save your rating.');
                        }
                    }
                }).catch(function () {
                    if (rateMsg) {
                        rateMsg.textContent = t('networkError', 'Network error — please try again.');
                    }
                }).then(function () {
                    rateBox.removeAttribute('data-busy');
                });
            });
        });
    }

    /* ---------------------------------------------------- comments loader */
    var commentsBtn = $('#loadMoreComments');
    if (commentsBtn) {
        var commentList = $('#commentList');
        var commentsWrap = $('#loadMoreCommentsWrap');
        var commentsLabel = $('.lm-label', commentsBtn);
        var commentsSmall = $('small', commentsBtn);

        commentsBtn.addEventListener('click', function () {
            if (commentsBtn.classList.contains('is-loading')) {
                return;
            }
            var nextPage = parseInt(commentsBtn.getAttribute('data-next'), 10) || 2;
            var pages = parseInt(commentsBtn.getAttribute('data-pages'), 10) || 2;
            var total = commentList ? parseInt(commentList.getAttribute('data-total'), 10) || 0 : 0;
            var params = new URLSearchParams();
            params.set('port_id', commentList ? commentList.getAttribute('data-port') || '0' : '0');
            params.set('page', String(nextPage));
            params.set('type', commentList ? commentList.getAttribute('data-type') || '' : '');

            commentsBtn.classList.add('is-loading');
            commentsBtn.setAttribute('aria-busy', 'true');
            if (commentsLabel) {
                commentsLabel.textContent = t('loadingComments', 'Loading comments…');
            }

            fetch(commentsBtn.getAttribute('data-endpoint') + '?' + params.toString(), {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).then(function (res) {
                if (!res.ok) {
                    throw new Error(tf('serverResponded', 'Server responded with {status}', { status: res.status }));
                }
                return res.json();
            }).then(function (json) {
                if (!json || !json.ok) {
                    throw new Error((json && json.error) || t('couldNotLoadComments', 'Could not load more comments.'));
                }
                if (commentList && json.html) {
                    var tpl = document.createElement('template');
                    tpl.innerHTML = json.html.trim();
                    var nodes = Array.prototype.slice.call(tpl.content.childNodes);
                    nodes.forEach(function (node) {
                        commentList.appendChild(node);
                        if (node.nodeType === 1 && node.classList.contains('comment')) {
                            node.style.animation = 'fadeIn .3s ease both';
                        }
                    });
                }
                var page = parseInt(json.page, 10) || nextPage;
                var hasMore = !!json.has_more && page < pages;
                if (hasMore) {
                    commentsBtn.setAttribute('data-next', String(page + 1));
                    if (commentsLabel) {
                        commentsLabel.textContent = t('loadMoreComments', 'Load more comments');
                    }
                    if (commentsSmall) {
                        var remaining = Math.max(0, total - page * 8);
                        commentsSmall.textContent = tf('remaining', '{n} remaining', { n: remaining });
                    }
                } else if (commentsWrap) {
                    commentsWrap.hidden = true;
                }
            }).catch(function () {
                if (commentsLabel) {
                    commentsLabel.textContent = t('loadMoreComments', 'Load more comments');
                }
                toast(t('couldNotLoadCommentsRetry', 'Could not load more comments. Please try again.'), 'error');
            }).then(function () {
                commentsBtn.classList.remove('is-loading');
                commentsBtn.removeAttribute('aria-busy');
            });
        });
    }

    /* ------------------------------------------------------------ lightbox */
    var lb = $('#lightbox');
    if (lb) {
        var lbImg = $('#lbImg');
        var lbCaption = $('#lbCaption');
        var shots = $all('[data-lightbox]');
        var current = 0;

        var showShot = function (index) {
            if (!shots.length) {
                return;
            }
            current = ((index % shots.length) + shots.length) % shots.length;
            var shot = shots[current];
            var src = shot.getAttribute('data-lightbox') || '';
            var caption = shot.getAttribute('data-caption') || '';
            if (lbImg) {
                lbImg.src = src;
                lbImg.alt = caption || t('screenshot', 'Screenshot');
            }
            if (lbCaption) {
                lbCaption.textContent = caption || (current + 1 + ' / ' + shots.length);
            }
        };

        var openLb = function (index) {
            showShot(index);
            lb.hidden = false;
            document.body.style.overflow = 'hidden';
            var closeBtn = $('#lbClose');
            if (closeBtn) {
                closeBtn.focus();
            }
        };

        var closeLb = function () {
            lb.hidden = true;
            document.body.style.overflow = '';
            if (shots[current]) {
                shots[current].focus();
            }
        };

        shots.forEach(function (shot, index) {
            shot.addEventListener('click', function () {
                openLb(index);
            });
        });

        var lbClose = $('#lbClose');
        var lbPrev = $('#lbPrev');
        var lbNext = $('#lbNext');
        if (lbClose) {
            lbClose.addEventListener('click', closeLb);
        }
        if (lbPrev) {
            lbPrev.addEventListener('click', function () {
                showShot(current - 1);
            });
        }
        if (lbNext) {
            lbNext.addEventListener('click', function () {
                showShot(current + 1);
            });
        }
        lb.addEventListener('click', function (e) {
            if (e.target === lb) {
                closeLb();
            }
        });
        document.addEventListener('keydown', function (e) {
            if (lb.hidden) {
                return;
            }
            if (e.key === 'Escape') {
                closeLb();
            } else if (e.key === 'ArrowLeft') {
                showShot(current - 1);
            } else if (e.key === 'ArrowRight') {
                showShot(current + 1);
            }
        });
    }

    /* -------------------------------------------------- ad impressions */
    var trackedAds = {};
    function trackAds(scope) {
        $all('[data-ad-id]', scope || document).forEach(function (el) {
            var id = el.getAttribute('data-ad-id');
            if (!id || trackedAds[id]) {
                return;
            }
            trackedAds[id] = true;
            var body = new URLSearchParams();
            body.set(csrfParam, csrfToken);
            body.set('id', id);
            try {
                fetch(url('/api/ad-impression'), {
                    method: 'POST',
                    credentials: 'same-origin',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': csrfToken
                    },
                    body: body.toString()
                }).catch(function () {});
            } catch (e) {
                /* ignore tracking failures */
            }
        });
    }
    trackAds(document);

    /* ------------------------------------------------- download gate timer */
    var gate = $('#gate');
    if (gate) {
        var waitEl = $('#gateWait');
        var readyEl = $('#gateReady');
        var numEl = $('#gateNum');
        var ringEl = $('#gateRing');
        var barEl = $('#gateBar');
        var ctaEl = $('#gateCta');
        var seconds = parseInt(gate.getAttribute('data-seconds'), 10);
        if (isNaN(seconds)) {
            seconds = parseInt(PF.countdown, 10);
        }
        if (isNaN(seconds) || seconds < 0) {
            seconds = 0;
        }

        var revealReady = function () {
            if (waitEl) {
                waitEl.hidden = true;
            }
            if (readyEl) {
                readyEl.hidden = false;
            }
            if (ctaEl) {
                try {
                    ctaEl.focus({ preventScroll: true });
                } catch (e) {
                    /* older browsers */
                }
            }
        };

        if (seconds === 0) {
            revealReady();
        } else {
            var totalMs = seconds * 1000;
            var startedAt = null;
            var finished = false;
            var originalTitle = document.title;

            var tick = function (now) {
                if (finished) {
                    return;
                }
                if (startedAt === null) {
                    startedAt = now;
                }
                var elapsed = Math.min(totalMs, Math.max(0, now - startedAt));
                var progress = Math.min(100, (elapsed / totalMs) * 100);
                var remaining = Math.max(0, Math.ceil((totalMs - elapsed) / 1000));

                if (numEl) {
                    numEl.textContent = String(remaining);
                }
                if (ringEl) {
                    ringEl.style.setProperty('--p', progress.toFixed(1));
                }
                if (barEl) {
                    barEl.style.width = progress.toFixed(1) + '%';
                }
                if (remaining > 0) {
                    document.title = '(' + remaining + 's) ' + originalTitle;
                }

                if (elapsed >= totalMs) {
                    finished = true;
                    document.title = originalTitle;
                    revealReady();
                    return;
                }
                window.requestAnimationFrame(tick);
            };
            window.requestAnimationFrame(tick);
        }
    }

    /* ------------------------------------------------ generic niceties */
    // External links open safely
    $all('.prose a[href^="http"]').forEach(function (a) {
        if (!a.hasAttribute('rel')) {
            a.setAttribute('rel', 'noopener nofollow');
        }
    });

    // Newsletter form: lightweight client validation
    $all('form.news-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var input = $('input[type="email"]', form);
            if (input && !input.checkValidity()) {
                e.preventDefault();
                input.focus();
                toast(t('invalidEmail', 'Please enter a valid email address.'), 'error');
            }
        });
    });

    // Expose a tiny helper for inline handlers / debugging
    window.PortForge = { toast: toast, url: url };
})();
