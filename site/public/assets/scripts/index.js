const notice = document.getElementById('notice');
const noticeCloseBtn = document.getElementById('noticeClose');

if (noticeCloseBtn) {
    noticeCloseBtn.addEventListener('click', () => notice.classList.add('d-none'));
}
const togglerBtns = [...document.querySelectorAll('.toggler-btn')];
const backBtns = [...document.querySelectorAll('.back-btn')];

const smallScreen = window.matchMedia('(max-width: 767.5px)').matches;
const maxMenuBreakPoint = window.matchMedia('(max-width: 991.5px)').matches;

const hamburgerBtn = document.querySelector('.main-nav__hamburger');
const mainNav = document.querySelector('.main-nav');

const ariaToggle = element => {
    if (element.getAttribute('aria-expanded') === 'false') {
        element.setAttribute('aria-expanded', 'true');
    } else {
        element.setAttribute('aria-expanded', 'false');
    }
};

const resetMenu = btn => {
    let els;

    if (btn.classList.contains('toggler-btn')) {
        const btnParent = btn.parentElement.parentElement.parentElement;
        els = [...btnParent.querySelectorAll('.toggler-btn')].filter(btn => btn.getAttribute('aria-expanded') === 'true');
    } else {
        els = [...document.querySelector('.main-nav').querySelectorAll('button')].filter(e => e.getAttribute('aria-expanded') === 'true');
    }
    els.map(e => {
        ariaToggle(e);
    });
};

const isMobile = () => {
    const isSmallScreen = window.innerWidth < 800;
    const hasTouch = window.matchMedia('(pointer: coarse)').matches;
    return isSmallScreen && hasTouch;
};

//Check for Zoom page with CTRL+/-
const checkZoom = () => {
    const isZoomedClass = 'is-zoomed-200';
    const zoomFontRatioThreshold = 2.2;
    const narrowWidthThreshold = 800;

    // check 1: narrow viewport width (works in Chrome)
    const isNarrowByWidth = !isMobile() && window.innerWidth < narrowWidthThreshold;

    // check 2: test element font-size drift (works in Firefox)
    let probe = document.getElementById('zoom-detector');
    if (!probe) {
        probe = document.createElement('div');
        probe.id = 'zoom-detector';
        probe.setAttribute('aria-hidden', 'true');
        probe.style.cssText = 'position: absolute; visibility: hidden; font-size: 1rem; width: 1em;';
        document.body.appendChild(probe);
    }
    const computedFontSize = parseFloat(window.getComputedStyle(probe).fontSize);
    const isNarrowByFontRatio = computedFontSize / 16 >= zoomFontRatioThreshold;

    if (isNarrowByWidth || isNarrowByFontRatio) {
        document.body.classList.add(isZoomedClass);
        return true;
    } else {
        document.body.classList.remove(isZoomedClass);
        return false;
    }

    window.matchMedia(`(resolution: ${window.devicePixelRatio}dppx)`).addEventListener('change', checkZoom, { once: true });
};

document.addEventListener('DOMContentLoaded', checkZoom);
window.addEventListener('resize', checkZoom);

if (mainNav) {
    const mainNavScrollThreshold = 200;

    //nav sticky
    if (!checkZoom()) {
        window.addEventListener('load', () => {
            if (window.scrollY > mainNavScrollThreshold || (isMobile() === true && window.scrollY > mainNavScrollThreshold)) {
                mainNav.classList.add('main-nav--sticky');
            }
        });
        window.addEventListener('scroll', () => {
            if (window.scrollY > mainNavScrollThreshold || (isMobile() === true && window.scrollY > mainNavScrollThreshold)) {
                mainNav.classList.add('main-nav--sticky');
            } else {
                mainNav.classList.remove('main-nav--sticky');
            }
        });
    }

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', e => {
            if (checkZoom()) {
                mainNav.style.setProperty('--mainNavBottom', `90px`);
            } else {
                const mainNavBottom = mainNav.getBoundingClientRect().bottom;
                mainNav.style.setProperty('--mainNavBottom', `${mainNavBottom}px`);
            }

            if (hamburgerBtn.getAttribute('aria-expanded') === 'true') {
                [...mainNav.querySelectorAll('button[aria-expanded="true"]')].filter(btn => btn !== hamburgerBtn).forEach(btn => ariaToggle(btn));
                return;
            }
        });

        document.addEventListener('click', e => {
            const navContent = document.getElementById('mainNav');
            if (!navContent || hamburgerBtn.getAttribute('aria-expanded') !== 'true') return;
            if (navContent.contains(e.target) || hamburgerBtn.contains(e.target)) return;

            bootstrap.Collapse.getOrCreateInstance(navContent, { toggle: false }).hide();
            resetMenu(hamburgerBtn);
            document.body.classList.remove('no-scroll');
        });
    }
}

if (togglerBtns) {
    togglerBtns.map(btn => {
        btn.addEventListener('click', () => {
            const wasExpanded = btn.getAttribute('aria-expanded') === 'true';
            resetMenu(btn);
            if (!wasExpanded) {
                ariaToggle(btn);
            }
        });
    });
}

//open/close sidebar
const sidebarTogglers = [...document.querySelectorAll('.sidebar__toggle')];
if (sidebarTogglers.length > 0) {
    sidebarTogglers.map(btn => {
        btn.addEventListener('click', e => {
            ariaToggle(e.target);
            //reset sidenav missing
        });
    });
}

//open/close search
const searchToggle = document.querySelector('.top-search-toggle');
if (searchToggle) {
    searchToggle.addEventListener('click', e => {
        ariaToggle(e.target);
    });
}

// Only for desktop
if (!maxMenuBreakPoint) {
    const closeOutside = e => {
        const insideClick = mainNav.contains(e.target);
        if (!insideClick) {
            resetMenu(e.target);
            document.removeEventListener('click', closeOutside);
        }
    };

    togglerBtns.map(btn => {
        if (btn.classList.contains('main-nav__toggler')) {
            btn.addEventListener('click', e => {
                document.addEventListener('click', closeOutside);
            });
        }
    });
}

// Only for mobile & smallscreens
if (maxMenuBreakPoint || checkZoom()) {
    const closeMobileNavBtn = document.querySelector('#mainNav > .u-btn-close');
    const moreToggler = document.querySelector('.more-nav__toggler');

    hamburgerBtn.addEventListener('click', () => {
        document.querySelector('body').classList.add('no-scroll');
    });

    closeMobileNavBtn.addEventListener('click', e => {
        resetMenu(e.target);
        closeMobileNavBtn.parentElement.classList.remove('show');
        document.querySelector('body').classList.remove('no-scroll');
    });

    if (moreToggler) {
        moreToggler.addEventListener('click', e => {
            ariaToggle(e.target);

            if (searchToggle.getAttribute('aria-expanded') === 'true') {
                ariaToggle(searchToggle);
            }
        });
    }

    backBtns.map(btn => {
        btn.addEventListener('click', e => {
            const subnavToggler = e.target.parentElement.previousElementSibling.querySelector('.toggler-btn');
            ariaToggle(e.target);
            ariaToggle(subnavToggler);
        });
    });

    searchToggle.addEventListener('click', e => {
        if (moreToggler.getAttribute('aria-expanded') === 'true') {
            ariaToggle(moreToggler);
        }
    });
}

accessibility({
    parentSelector: 'body',
    navSelector: '.main-nav',
    mainSelector: 'main',
    linkSelector: 'h2',
    lng: document.querySelector('html').getAttribute('lang'),
    hideSelectors: ['img', 'video', 'svg'],
    textVersionOnCallbacks: [''],
    textVersionOffCallbacks: [
        () => {
            msnryHandler();
        }
    ]
});

//filedrop
const dropArea = document.querySelector('.drop-area__container');
const fileInput = document.getElementById('fileInput');
const fileBtn = document.querySelector('button.drop-area__btn');
const fileList = document.querySelector('.documents-container');
const createNewUploadListElement = file => {
    const linkContainer = document.createElement('div');
    linkContainer.classList.add('document-upload');
    const linkEl = document.createElement('a');
    linkEl.textContent = file.name;

    const spanEl = document.createElement('span');
    const fileSize = Number((file.size / 1048576).toFixed(3));
    spanEl.innerText = `${fileSize}MB`;
    linkEl.appendChild(spanEl);

    const dataTypeAttr = document.createAttribute('data-type');
    dataTypeAttr.value = file.name.substring(file.name.lastIndexOf('.') + 1);
    linkEl.setAttributeNode(dataTypeAttr);

    const removeButton = document.createElement('button');
    removeButton.classList.add('btn-delete');
    const ariaLabel = document.createAttribute('aria-label');
    ariaLabel.value = `изтрий файл ${file.name}`;
    removeButton.setAttributeNode(ariaLabel);

    removeButton.addEventListener('click', () => {
        linkEl.parentElement.remove();
    });
    linkContainer.appendChild(linkEl);
    linkContainer.appendChild(removeButton);

    return linkContainer;
};
if (dropArea) {
    // area.addEventListener('click', e => {
    //     e.preventDefault();
    //     fileInput[i].click();
    // });

    fileInput.addEventListener('change', e => {
        const files = fileInput.files;
        // uploadFiles(files, i);

        if (fileInput.hasAttribute('multiple')) {
            [...files].forEach(file => {
                fileList.appendChild(createNewUploadListElement(file));
            });
        } else {
            //single file upload
            const documentUploadElArr = [...document.querySelectorAll('.document-upload')];

            if (documentUploadElArr.length === 0) {
                fileList.appendChild(createNewUploadListElement(files[0]));
            } else {
                const documentUploadEl = document.querySelector('.document-upload');
                documentUploadEl.remove();
                fileList.appendChild(createNewUploadListElement(files[0]));
            }
        }
    });
}

//scrollto top
const scrollTopTresshold = window.innerHeight;
const scrollBtn = document.getElementById('scrollToTop');
if (scrollBtn) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > scrollTopTresshold) {
            scrollBtn.classList.add('d-block');
        } else {
            scrollBtn.classList.remove('d-block');
        }
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

//scrollabale table
const pageContentContainer = document.querySelector('.page-content');
if (pageContentContainer) {
    const tablesAll = document.querySelectorAll('table');

    tablesAll.forEach(table => {
        const tableWrapper = document.createElement('div');
        tableWrapper.classList.add('table-wrapper');

        table.parentNode.insertBefore(tableWrapper, table);

        tableWrapper.appendChild(table);
    });
}

//datapicker
const dataFormatInput = document.querySelectorAll('.data-format-input');
dataFormatInput.forEach(input => {
    const fp = flatpickr(input, {
        locale: document.querySelector('html').getAttribute('lang'),
        dateFormat: 'd.m.Y'
        // defaultDate: moment().format('DD.MM.YYYY')
    });
});

//submit on delete
const pageSearchForm = document.querySelector('form.page-search');
if (pageSearchForm) {
    const inputSearch = pageSearchForm.querySelector('input[type="search"]');

    inputSearch.addEventListener('input', () => {
        if (inputSearch.value.trim() === '') {
            pageSearchForm.submit();
        }
    });
}
