/**
 * Accessibility tool
 *
 * @version 2.0.1 (2026-11-26)
 *
 * @param {object}       opts
 * @param {string}       opts.parentSelector            - element the skip links menu is added to
 * @param {string}       opts.navSelector               - main navigation (target of the "to main menu" skip link)
 * @param {string}       opts.mainSelector              - main content (target of the "to main content" skip link)
 * @param {string|false} [opts.linkSelector='h1']       - extra skip links to these elements, false = none
 * @param {string}       [opts.lng]                     - translations key, default is <html lang>; add more in translations.json
 * @param {string[]}     [opts.hideSelectors=['img']]   - elements hidden in the text version
 * @param {function[]}   [opts.textVersionOnCallbacks]  - called when the text version is turned on
 * @param {function[]}   [opts.textVersionOffCallbacks] - called when the text version is turned off
 */

const accessibility = async opts => {
    let { parentSelector, navSelector, mainSelector, linkSelector = 'h1', lng = document.querySelector('html').getAttribute('lang'), hideSelectors = ['img'], textVersionOnCallbacks = [], textVersionOffCallbacks = [] } = opts;

    function ef(type, attr, ...children) {
        const el = document.createElement(type);

        for (const key in attr) {
            if (key === 'event') {
                el.addEventListener(attr[key].type, attr[key].callback);
            } else {
                el.setAttribute(key, attr[key]);
            }
        }

        children.map(function (child) {
            if (typeof child === 'string' || typeof child === 'number') {
                el.appendChild(document.createTextNode(child));
            } else {
                el.appendChild(child);
            }
        });
        return el;
    }
    if (!parentSelector || !navSelector || !mainSelector) {
        throw new Error('"parentSelector" or "navSelector" or "mainSelector" are not set');
    }
    let translations = { [lng]: {} };
    const url = [...document.getElementsByTagName('script')].find(e => e.src.match(/accessibility.*.js/)).src.replace(/accessibility[^\/]*.js/, 'translations.json');

    try {
        const res = await fetch(url);
        translations = await res.json();
    } catch (error) {
        console.log(new Error('Transalations could not be loaded!!!'));
    }

    const defaultTexts = {
        bg: {
            a11yTools: 'Инструменти за достъпност',
            changeContrast: 'Промени контраста',
            fontUp: 'Увеличи шрифта',
            dyslexic: 'За хора с дислексия',
            text: 'Текстова версия',
            reset: 'Нулирай',
            yellow: 'Жълта тема',
            dark: 'Тъмна тема',
            blue: 'Синя тема',
            highContrast: 'Висок контраст',
            default: 'Оригинална тема',
            toNav: 'Към главното меню',
            toMain: 'Към основното съдържание',
            toA11yMenu: 'Към инструментите за достъпност',
            skipLinks: 'Бързи връзки',
            logoText: '© Информационно обслужване АД'
        },
        en: {
            a11yTools: 'Accessibility tools',
            changeContrast: 'Change contrast',
            fontUp: 'Increase font size',
            dyslexic: 'Dyslexia friendly font',
            text: 'Text version',
            reset: 'Reset',
            yellow: 'Yellow theme',
            dark: 'Dark theme',
            blue: 'Blue theme',
            highContrast: 'High contrast',
            default: 'Original theme',
            toNav: 'Skip to main menu',
            toMain: 'Skip to main content',
            toA11yMenu: 'Skip to accessibility tools',
            skipLinks: 'Skip links',
            logoText: '© Information Services Jsc'
        }
    };

    const t = key => {
        if (translations[lng] && translations[lng][key]) {
            return translations[lng][key];
        }
        if (defaultTexts[lng] && defaultTexts[lng][key]) {
            return defaultTexts[lng][key];
        }
        return defaultTexts.en[key] || '';
    };

    const parent = document.querySelector(parentSelector);
    const hideSelectorsElements = hideSelectors.flatMap(e => [...document.querySelectorAll(e)]);
    const html = document.querySelector('html');
    const body = document.querySelector('body');
    const main = document.querySelector(mainSelector);
    const nav = document.querySelector(navSelector);
    if (!parent || !main || !nav) {
        throw new Error(`ACCESSIBILITY-TOOL: Element not found for 1 or more selectors : ${parentSelector}, ${navSelector}, ${mainSelector}`);
    }
    if (linkSelector && !document.querySelectorAll(linkSelector).length) {
        console.warn(`ACCESSIBILITY-TOOL: No link elements found with selector ${linkSelector}`);
    }

    const increaseFontSize = () => {
        html.classList.toggle('font-resize');
        localStorage.setItem('accesibility.fontSize', Number(html.classList.contains('font-resize')));
        updateStates();
    };

    const toggleDyslexicFont = () => {
        html.classList.toggle('dyslectic-font');
        body.classList.toggle('dyslectic-font');
        localStorage.setItem('accesibility.dyslectic', Number(body.classList.contains('dyslectic-font')));
        updateStates();
    };

    let currentTheme = null;

    const iconMaxSize = 64;
    const svgCache = {};
    let changedElements = [];
    let recolourRun = 0;

    const isSvgUrl = url => /\.svg([?#]|$)/i.test(url) || /^data:image\/svg\+xml/i.test(url);

    const recolourSvg = async (url, color) => {
        const key = url + '|' + color;
        if (svgCache[key]) {
            return svgCache[key];
        }

        let text = '';
        if (url.startsWith('data:')) {
            const comma = url.indexOf(',');
            const meta = url.slice(0, comma);
            const data = url.slice(comma + 1);
            text = meta.includes(';base64') ? atob(data) : decodeURIComponent(data);
        } else {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error('SVG could not be loaded: ' + url);
            }
            text = await response.text();
        }

        const svgDoc = new DOMParser().parseFromString(text, 'image/svg+xml');
        const svg = svgDoc.documentElement;
        if (svg.nodeName.toLowerCase() !== 'svg') {
            throw new Error('Not an SVG: ' + url);
        }

        const keepValue = value => value === null || value === 'none' || value.startsWith('url(');
        const paintable = [svg, ...svg.querySelectorAll('*')];

        paintable.map(el => {
            if (!keepValue(el.getAttribute('fill'))) {
                el.setAttribute('fill', color);
            }
            if (!keepValue(el.getAttribute('stroke'))) {
                el.setAttribute('stroke', color);
            }
            const inlineStyle = el.getAttribute('style');
            if (inlineStyle) {
                el.setAttribute('style', inlineStyle.replace(/(fill|stroke)\s*:\s*(?!none|url)[^;]+/gi, '$1:' + color));
            }
        });

        if (svg.getAttribute('fill') === null) {
            svg.setAttribute('fill', color);
        }

        svgDoc.querySelectorAll('style').forEach(styleEl => {
            styleEl.textContent = styleEl.textContent.replace(/(fill|stroke)\s*:\s*(?!none|url)[^;}]+/gi, '$1:' + color);
        });

        const result = 'data:image/svg+xml,' + encodeURIComponent(new XMLSerializer().serializeToString(svg));
        svgCache[key] = result;
        return result;
    };

    const restoreImages = () => {
        recolourRun++;

        changedElements.map(el => {
            if (el.dataset.a11ySrc !== undefined) {
                el.src = el.dataset.a11ySrc;
                if (el.dataset.a11ySrcset) {
                    el.srcset = el.dataset.a11ySrcset;
                }
                delete el.dataset.a11ySrc;
                delete el.dataset.a11ySrcset;
            }
            if (el.dataset.a11yBg !== undefined) {
                el.style.backgroundImage = el.dataset.a11yBg;
                delete el.dataset.a11yBg;
            }
            el.classList.remove('a11y-no-bg', 'a11y-mono-icon');
        });
        changedElements = [];
    };

    const recolourImages = async () => {
        restoreImages();
        const run = recolourRun;

        const color = getComputedStyle(html).getPropertyValue('--a11y-fg').trim();
        if (!color) {
            return;
        }
        const jobs = [];
        const elements = document.querySelectorAll('body *');

        for (let i = 0; i < elements.length; i++) {
            const el = elements[i];

            if (el.closest('.a11y-controls, .accessibility-content, .a11y-keep-colors')) {
                continue;
            }

            const rect = el.getBoundingClientRect();
            const isIcon = rect.width > 0 && rect.width <= iconMaxSize && rect.height <= iconMaxSize;

            if (el.tagName === 'IMG') {
                const src = el.currentSrc || el.src;
                if (isIcon && isSvgUrl(src)) {
                    jobs.push({ el: el, type: 'img', url: src });
                } else if (isIcon && el.closest('a, button, [role="button"]')) {
                    jobs.push({ el: el, type: 'mono', url: '' });
                }
                continue;
            }

            const elStyle = getComputedStyle(el);
            const backgroundImage = elStyle.backgroundImage;
            if (backgroundImage === 'none') {
                continue;
            }

            const match = backgroundImage.match(/^url\(["']?(.+?)["']?\)$/);
            const notRepeated = elStyle.backgroundRepeat.includes('no-repeat');

            if (match && isSvgUrl(match[1]) && (isIcon || notRepeated)) {
                jobs.push({ el: el, type: 'bg', url: match[1] });
                continue;
            }

            if (!isIcon) {
                jobs.push({ el: el, type: 'drop', url: '' });
            }
        }

        const urls = [];
        jobs.map(job => {
            if (job.url && !urls.includes(job.url)) {
                urls.push(job.url);
            }
        });

        const results = await Promise.allSettled(urls.map(url => recolourSvg(url, color)));

        const recolouredByUrl = {};
        results.map((result, i) => {
            if (result.status === 'fulfilled') {
                recolouredByUrl[urls[i]] = result.value;
            } else {
                console.warn('ACCESSIBILITY-TOOL:', result.reason.message);
            }
        });

        if (run !== recolourRun) {
            return;
        }

        jobs.map(job => {
            const el = job.el;

            if (job.type === 'drop') {
                el.classList.add('a11y-no-bg');
                changedElements.push(el);
                return;
            }

            if (job.type === 'mono') {
                el.classList.add('a11y-mono-icon');
                changedElements.push(el);
                return;
            }

            const recoloured = recolouredByUrl[job.url];
            if (!recoloured) {
                if (job.type === 'img' && el.closest('a, button, [role="button"]')) {
                    el.classList.add('a11y-mono-icon');
                    changedElements.push(el);
                }
                return;
            }

            if (job.type === 'img') {
                el.dataset.a11ySrc = el.getAttribute('src') || '';
                el.dataset.a11ySrcset = el.getAttribute('srcset') || '';
                el.removeAttribute('srcset');
                el.src = recoloured;
            } else {
                el.dataset.a11yBg = el.style.backgroundImage;
                el.style.backgroundImage = 'url("' + recoloured + '")';
            }
            changedElements.push(el);
        });
    };
    window.addEventListener('load', () => {
        if (currentTheme) {
            recolourImages();
        }
    });

    const themeChange = theme => {
        const classlist = ['a11y-theme', 'accessibility-yellow', 'accessibility-dark', 'accessibility-blue', 'accessibility-contrast'];
        classlist.map(e => html.classList.remove(e));

        currentTheme = theme;

        if (theme) {
            html.classList.add('a11y-theme');
            html.classList.add('accessibility-' + theme);
            localStorage.setItem('accesibility.theme', theme);
            recolourImages();
        } else {
            localStorage.removeItem('accesibility.theme');
            restoreImages();
        }

        updateStates();
    };

    const isToolStylesheet = sheet => {
        if (!sheet.href) {
            return false;
        }
        return /accessibility[^\/]*\.css/.test(sheet.href);
    };

    let textOnly = false;

    const runCallbacks = callbacks => {
        callbacks.filter(cb => typeof cb === 'function').map(cb => {
            try {
                cb();
            } catch (error) {
                console.warn('ACCESSIBILITY-TOOL: text version callback failed', error);
            }
        });
    };

    const textVersion = () => {
        const turnOn = !textOnly;

        for (let i = 0; i < document.styleSheets.length; i++) {
            const sheet = document.styleSheets.item(i);

            if (!sheet || isToolStylesheet(sheet)) {
                continue;
            }

            sheet.disabled = turnOn;
        }

        textOnly = turnOn;
        localStorage.setItem('accesibility.textOnly', Number(textOnly));

        if (textOnly) {
            hideSelectorsElements.map(e => (e.style.display = 'none'));
            runCallbacks(textVersionOnCallbacks);
        } else {
            hideSelectorsElements.map(e => (e.style.display = ''));
            runCallbacks(textVersionOffCallbacks);
        }

        updateStates();
    };

    const reset = () => {
        const lc = ['fontSize', 'dyslectic', 'theme', 'textOnly'];
        lc.map(e => {
            localStorage.removeItem('accesibility.' + e);
        });

        try {
            themeChange(null);
            html.classList.remove('dyslectic-font');
            body.classList.remove('dyslectic-font');
            html.classList.remove('font-resize');
            if (textOnly) {
                textVersion();
            }
        } finally {
            updateStates();
        }
    };

    const getSettings = () => {
        Number(localStorage.getItem('accesibility.fontSize')) && increaseFontSize();
        Number(localStorage.getItem('accesibility.dyslectic')) && toggleDyslexicFont();

        const savedTheme = localStorage.getItem('accesibility.theme');
        if (savedTheme && savedTheme !== 'null') {
            themeChange(savedTheme);
        } else {
            localStorage.removeItem('accesibility.theme');
        }

        Number(localStorage.getItem('accesibility.textOnly')) && textVersion();
        updateStates();
    };

    const buttonsData = [
        ['a11y__item a11y__item--increase', t('fontUp'), increaseFontSize, true],
        ['a11y__item a11y__item--dyslexic', t('dyslexic'), toggleDyslexicFont, true],
        ['a11y__item a11y__item--textonly', t('text'), textVersion, true],
        ['a11y__item a11y__item--clear', t('reset'), reset, false]
    ];

    const themeButtonsData = [
        ['a11y__btn a11y__btn--c a11y__btn--yellow', t('yellow'), themeChange.bind(null, 'yellow'), 'yellow'],
        ['a11y__btn a11y__btn--c a11y__btn--dark', t('dark'), themeChange.bind(null, 'dark'), 'dark'],
        ['a11y__btn a11y__btn--c a11y__btn--blue', t('blue'), themeChange.bind(null, 'blue'), 'blue'],
        ['a11y__btn a11y__btn--c a11y__btn--contrast', t('highContrast'), themeChange.bind(null, 'contrast'), 'contrast'],
        ['a11y__btn a11y__btn--c a11y__btn--clear', t('default'), themeChange.bind(null, null), '']
    ];

    const panelId = 'a11y-tools-panel';
    const panelTitleId = 'a11y-tools-title';

    const themeButtons = themeButtonsData.map(([className, label, callback, theme]) => {
        return ef(
            'button',
            {
                type: 'button',
                class: className,
                'aria-label': label,
                title: label,
                'aria-pressed': 'false',
                'data-theme': theme,
                event: { type: 'click', callback: callback }
            },
            ef('span', { 'aria-hidden': 'true' }, 'C')
        );
    });

    const optionItems = buttonsData.map(([className, label, callback, isToggle]) => {
        const buttonAttr = {
            type: 'button',
            class: 'a11y__item__button',
            event: { type: 'click', callback: () => callback() }
        };

        if (isToggle) {
            buttonAttr['aria-pressed'] = 'false';
        }

        return ef('li', { class: className }, ef('button', buttonAttr, ef('span', {}, label)));
    });

    const controlPanelNav = ef(
        'div',
        {
            class: 'a11y-tools__nav',
            role: 'group',
            'aria-labelledby': panelTitleId
        },
        ef(
            'ul',
            { class: 'a11y-tools__list' },
            ef('li', {}, ef('h3', { class: 'a11y-tools__title' }, t('changeContrast')), ef('div', { class: 'a11y-tools__contrast' }, ...themeButtons)),
            ...optionItems
        ),
        ef('h2', { class: 'a11y-tools__heading', id: panelTitleId }, t('a11yTools')),
        ef('p', { class: 'a11y-tools__credits' }, t('logoText'))
    );

    const controlPanel = ef('div', { class: 'accessibility-controls a11y-tools', id: panelId }, controlPanelNav);

    const updateStates = () => {
        const fontButton = controlPanel.querySelector('.a11y__item--increase button');
        const dyslexicButton = controlPanel.querySelector('.a11y__item--dyslexic button');
        const textButton = controlPanel.querySelector('.a11y__item--textonly button');

        fontButton.setAttribute('aria-pressed', String(html.classList.contains('font-resize')));
        dyslexicButton.setAttribute('aria-pressed', String(body.classList.contains('dyslectic-font')));
        textButton.setAttribute('aria-pressed', String(textOnly));

        themeButtons.map(button => {
            const buttonTheme = button.dataset.theme || null;
            button.setAttribute('aria-pressed', String(buttonTheme === currentTheme));
        });

        if (isMenuOpen()) {
            resizePending = true;
            requestUpdate();

            document.fonts.ready.then(() => {
                resizePending = true;
                requestUpdate();
            });
        }
    };

    let a11yControlBtn = document.querySelector('.a11y-tools__button');
    const a11yControlsWrapper = document.createElement('div');
    a11yControlsWrapper.classList.add('a11y-controls');

    if (a11yControlBtn) {
        a11yControlBtn.parentNode.insertBefore(a11yControlsWrapper, a11yControlBtn);
        a11yControlsWrapper.appendChild(a11yControlBtn);
    } else {
        a11yControlBtn = document.createElement('button');
        a11yControlBtn.type = 'button';
        a11yControlBtn.classList.add('a11y-tools__button');

        a11yControlsWrapper.classList.add('a11y-controls--fixed');
        a11yControlsWrapper.appendChild(a11yControlBtn);
        body.appendChild(a11yControlsWrapper);
    }

    a11yControlBtn.setAttribute('aria-controls', panelId);

    if (!a11yControlBtn.hasAttribute('aria-expanded')) {
        a11yControlBtn.setAttribute('aria-expanded', 'false');
    }

    if (!a11yControlBtn.querySelector('.a11y-tools__icon')) {
        a11yControlBtn.textContent = '';
        a11yControlBtn.appendChild(ef('span', { class: 'a11y-tools__icon', 'aria-hidden': 'true' }));
    }

    a11yControlBtn.setAttribute('aria-label', t('a11yTools'));

    a11yControlsWrapper.insertAdjacentElement('beforeend', controlPanel);

    const gap = 8;
    const edge = 8;

    const slideDuration = 400;
    const slideTransition = 'transform ' + slideDuration + 'ms ease';
    let slideDistance = 0;

    const positionMenu = () => {
        const ribbon = controlPanel.querySelector('.a11y-tools__heading');

        controlPanel.style.top = '0px';
        controlPanel.style.left = '0px';
        controlPanel.style.maxWidth = '';
        controlPanel.style.maxHeight = '';
        controlPanel.style.transition = 'none';
        controlPanel.style.transform = '';
        a11yControlBtn.style.transition = 'none';
        a11yControlBtn.style.transform = '';
        slideDistance = 0;

        const viewportWidth = document.documentElement.clientWidth;
        const viewportHeight = document.documentElement.clientHeight;
        const btnRect = a11yControlBtn.getBoundingClientRect();
        const btnCenterX = btnRect.left + btnRect.width / 2;
        const btnCenterY = btnRect.top + btnRect.height / 2;

        if (btnCenterY > viewportHeight / 2) {
            a11yControlsWrapper.dataset.mode = 'connected';
            a11yControlsWrapper.dataset.placement = 'top';

            let align = 'start';
            if (btnCenterX <= viewportWidth / 2) {
                align = 'end';
            }
            a11yControlsWrapper.dataset.align = align;

            const panelRect = controlPanel.getBoundingClientRect();
            const ribbonRect = ribbon.getBoundingClientRect();
            const panelWidth = panelRect.width;
            const panelHeight = panelRect.height;
            const ribbonCenter = ribbonRect.top - panelRect.top + ribbonRect.height / 2;

            let x = viewportWidth - panelWidth;
            if (align === 'end') {
                x = 0;
            }

            const y = btnCenterY - ribbonCenter;

            const fitsTop = y >= edge;
            const fitsBottom = y + panelHeight <= viewportHeight - edge;
            const fitsWidth = panelWidth <= viewportWidth;

            if (fitsTop && fitsBottom && fitsWidth) {
                const wrapperRect = a11yControlsWrapper.getBoundingClientRect();
                controlPanel.style.left = x - wrapperRect.left + 'px';
                controlPanel.style.top = y - wrapperRect.top + 'px';

                if (align === 'start') {
                    slideDistance = x - btnRect.left;
                } else {
                    slideDistance = x + panelWidth - btnRect.right;
                }
                return;
            }
        }

        a11yControlsWrapper.dataset.mode = 'detached';
        delete a11yControlsWrapper.dataset.align;

        const maxWidth = viewportWidth - edge * 2;
        if (controlPanel.offsetWidth > maxWidth) {
            controlPanel.style.maxWidth = maxWidth + 'px';
        }

        const menuWidth = controlPanel.offsetWidth;
        let menuHeight = controlPanel.offsetHeight;

        const spaceAbove = btnRect.top - gap - edge;
        const spaceBelow = viewportHeight - btnRect.bottom - gap - edge;
        const spaceLeft = btnRect.left - gap - edge;
        const spaceRight = viewportWidth - btnRect.right - gap - edge;

        let placement = '';
        if (menuHeight <= spaceBelow) {
            placement = 'bottom';
        } else if (menuHeight <= spaceAbove) {
            placement = 'top';
        } else if (menuWidth <= spaceRight) {
            placement = 'right';
        } else if (menuWidth <= spaceLeft) {
            placement = 'left';
        } else if (spaceBelow >= spaceAbove) {
            placement = 'bottom';
        } else {
            placement = 'top';
        }
        a11yControlsWrapper.dataset.placement = placement;

        let maxHeight = viewportHeight - edge * 2;
        if (placement === 'bottom') {
            maxHeight = spaceBelow;
        }
        if (placement === 'top') {
            maxHeight = spaceAbove;
        }
        if (menuHeight > maxHeight) {
            controlPanel.style.maxHeight = maxHeight + 'px';
            menuHeight = maxHeight;
        }

        let x = 0;
        let y = 0;

        if (placement === 'bottom' || placement === 'top') {
            if (placement === 'bottom') {
                y = btnRect.bottom + gap;
            } else {
                y = btnRect.top - gap - menuHeight;
            }

            x = btnRect.left;

            if (x + menuWidth > viewportWidth - edge) {
                x = btnRect.right - menuWidth;
            }
        } else {
            if (placement === 'right') {
                x = btnRect.right + gap;
            } else {
                x = btnRect.left - gap - menuWidth;
            }

            y = btnRect.top;

            if (y + menuHeight > viewportHeight - edge) {
                y = btnRect.bottom - menuHeight;
            }
        }

        x = Math.min(x, viewportWidth - edge - menuWidth);
        x = Math.max(x, edge);
        y = Math.min(y, viewportHeight - edge - menuHeight);
        y = Math.max(y, edge);

        const wrapperRect = a11yControlsWrapper.getBoundingClientRect();
        controlPanel.style.left = x - wrapperRect.left + 'px';
        controlPanel.style.top = y - wrapperRect.top + 'px';
    };

    const isMenuOpen = () => a11yControlBtn.getAttribute('aria-expanded') === 'true';

    const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const applyOpenState = () => {
        controlPanel.style.transform = '';
        a11yControlBtn.style.transform = slideDistance ? 'translateX(' + slideDistance + 'px)' : '';
    };

    let isSliding = false;
    let slideTimer = null;
    let frameRequested = false;
    let resizePending = false;
    let lastBtnRect = null;

    const sameRect = (a, b) => {
        if (!a || !b) {
            return false;
        }
        return a.top === b.top && a.left === b.left && a.width === b.width && a.height === b.height;
    };

    const updatePosition = () => {
        frameRequested = false;

        if (!isMenuOpen() || isSliding) {
            return;
        }

        const btnRect = a11yControlBtn.getBoundingClientRect();

        if (!resizePending && sameRect(btnRect, lastBtnRect)) {
            return;
        }

        resizePending = false;
        positionMenu();
        applyOpenState();
        lastBtnRect = a11yControlBtn.getBoundingClientRect();
    };

    const requestUpdate = () => {
        if (!isMenuOpen() || frameRequested) {
            return;
        }
        frameRequested = true;
        requestAnimationFrame(updatePosition);
    };

    const openMenu = () => {
        a11yControlBtn.setAttribute('aria-expanded', 'true');
        a11yControlsWrapper.classList.add('is-open');

        positionMenu();

        if (!slideDistance || reduceMotion()) {
            applyOpenState();
            lastBtnRect = a11yControlBtn.getBoundingClientRect();
            return;
        }

        controlPanel.style.transform = 'translateX(' + -slideDistance + 'px)';
        a11yControlBtn.style.transform = '';

        void controlPanel.offsetWidth;

        controlPanel.style.transition = slideTransition;
        a11yControlBtn.style.transition = slideTransition;
        applyOpenState();

        isSliding = true;
        clearTimeout(slideTimer);
        slideTimer = setTimeout(() => {
            isSliding = false;
            lastBtnRect = a11yControlBtn.getBoundingClientRect();

            if (resizePending) {
                requestUpdate();
            }
        }, slideDuration);
    };

    let closeTimer = null;

    const closeMenu = () => {
        a11yControlBtn.setAttribute('aria-expanded', 'false');
        isSliding = false;
        clearTimeout(slideTimer);

        if (!slideDistance || reduceMotion()) {
            a11yControlsWrapper.classList.remove('is-open');
            a11yControlBtn.style.transform = '';
            return;
        }

        controlPanel.style.transition = slideTransition;
        a11yControlBtn.style.transition = slideTransition;
        controlPanel.style.transform = 'translateX(' + -slideDistance + 'px)';
        a11yControlBtn.style.transform = '';

        clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
            if (!isMenuOpen()) {
                a11yControlsWrapper.classList.remove('is-open');
                controlPanel.style.transform = '';
            }
        }, slideDuration);
    };

    a11yControlBtn.addEventListener('click', () => {
        if (isMenuOpen()) {
            closeMenu();
        } else {
            clearTimeout(closeTimer);
            openMenu();
        }
    });

    window.addEventListener('resize', () => {
        resizePending = true;
        requestUpdate();
    });
    window.addEventListener('scroll', requestUpdate, { passive: true });

    document.addEventListener('click', e => {
        if (!isMenuOpen()) {
            return;
        }

        if (a11yControlsWrapper.contains(e.target)) {
            return;
        }

        closeMenu();
    });

    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') {
            return;
        }

        if (!isMenuOpen()) {
            return;
        }

        closeMenu();
        a11yControlBtn.focus();
    });

    a11yControlsWrapper.addEventListener('focusout', e => {
        if (!isMenuOpen()) {
            return;
        }

        if (e.relatedTarget === null) {
            return;
        }

        if (a11yControlsWrapper.contains(e.relatedTarget)) {
            return;
        }

        closeMenu();
    });

    const ensureId = (element, fallbackId) => {
        if (!element.id) {
            element.id = fallbackId;
        }
        return element.id;
    };

    const goToTarget = target => {
        if (!target.hasAttribute('tabindex')) {
            target.setAttribute('tabindex', '-1');

            target.addEventListener(
                'blur',
                () => {
                    target.removeAttribute('tabindex');
                },
                { once: true }
            );
        }

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        target.focus({ preventScroll: true });
        target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    };

    const createSkipLink = (target, label) => {
        const link = ef('a', { href: '#' + target.id, class: 'a11y-skip-link' }, label);

        link.addEventListener('click', ev => {
            ev.preventDefault();
            goToTarget(target);
        });

        return ef('li', {}, link);
    };

    const skipItems = [];
    ensureId(main, 'a11y-main-content');
    ensureId(nav, 'a11y-main-nav');
    skipItems.push(createSkipLink(main, t('toMain')));
    skipItems.push(createSkipLink(nav, t('toNav')));

    ensureId(a11yControlBtn, 'a11y-tools-toggle');

    const toolLink = ef('a', { href: '#' + a11yControlBtn.id, class: 'a11y-skip-link' }, t('toA11yMenu'));

    toolLink.addEventListener('click', ev => {
        ev.preventDefault();
        a11yControlBtn.focus();
    });

    const toolItem = ef('li', {}, toolLink);

    if (linkSelector) {
        const sectionTargets = [...document.querySelectorAll(linkSelector)];
        const sectionItems = [];

        sectionTargets.map((target, i) => {
            if (a11yControlsWrapper.contains(target)) {
                return;
            }

            const label = target.textContent.replace(/\s+/g, ' ').trim();

            if (!label) {
                return;
            }

            ensureId(target, 'a11y-section-' + (i + 1));
            sectionItems.push(createSkipLink(target, label));
        });

        if (sectionItems.length) {
            skipItems.push(ef('li', { class: 'ally-click' }, ef('ul', {}, ...sectionItems)));
        }
    }

    skipItems.push(toolItem);

    const leftContent = ef('nav', { class: 'accessibility-content', 'aria-label': t('skipLinks') }, ef('ul', { class: 'innerUl' }, ...skipItems));
    parent.insertAdjacentElement('afterbegin', leftContent);

    getSettings();
};
