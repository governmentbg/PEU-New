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
        console.log('else');
        els = [...document.querySelector('.main-nav').querySelectorAll('button')].filter(e => e.getAttribute('aria-expanded') === 'true');
    }
    els.map(e => {
        ariaToggle(e);
    });
};

if (hamburgerBtn) {
    hamburgerBtn.addEventListener('click', e => {
        setTimeout(() => {
            if (e.target.getAttribute('aria-expanded') === 'false') {
                togglerBtns.filter(btn => btn.getAttribute('aria-expanded') === 'true').forEach(btn => ariaToggle(btn));
            }
        }, 500);
    });
}

if (togglerBtns) {
    togglerBtns.map(btn => {
        btn.addEventListener('click', e => {
            if (e.target.classList.contains('sub-nav__toggler')) {
                resetMenu(e.target);
                ariaToggle(e.target);

                if (maxMenuBreakPoint === false) {
                    const subNavLists = [...document.querySelectorAll('.sub-nav__list')];
                    if (subNavLists) {
                        subNavLists.map(list => {
                            let listHeight = list.offsetHeight + 8;

                            if (listHeight >= window.innerHeight - 200) {
                                mainNav.style.setProperty('--subNavHeight', `${listHeight}px`);
                            }
                        });
                    }
                }
            }
            if (e.target.classList.contains('main-nav__toggler')) {
                if (e.target.getAttribute('aria-expanded') === 'true') {
                    resetMenu(e.target);
                } else {
                    resetMenu(e.target);
                    ariaToggle(e.target);
                }
            }
        });
    });
}

// Only for desktop
if (!maxMenuBreakPoint) {
    const resizeMenu = elm => {
        const subSubnav = elm.nextElementSibling;
        const subnavBg = elm.parentElement.parentElement;

        subnavEl = elm.nextElementSibling;

        // elm !== window ? (subnavEl = elm.nextElementSibling) : (subnavEl = elm);
        subnavBg.style.minHeight = `${subSubnav.getBoundingClientRect().height}px`;
    };

    togglerBtns.map(btn => {
        if (btn.classList.contains('main-nav__toggler')) {
            btn.addEventListener('click', e => {
                document.addEventListener('click', closeOutside);
            });
        }
    });

    const closeOutside = e => {
        const insideClick = mainNav.contains(e.target);
        if (!insideClick) {
            resetMenu(e.target);
            document.removeEventListener('click', closeOutside);
        }
    };
}

if (mainNav && maxMenuBreakPoint) {
    const brandingContainer = document.querySelector('.branding');

    const mainNavOnScroll = () => {
        brandingContainer.getBoundingClientRect().bottom <= 0 ? mainNav.classList.add('main-nav--scroll') : mainNav.classList.remove('main-nav--scroll');
    };

    window.addEventListener('scroll', mainNavOnScroll);
}

// Only for mobile
if (maxMenuBreakPoint) {
    const closeMobileNavBtn = document.querySelector('#mainNav > .u-btn-close');

    hamburgerBtn.addEventListener('click', () => {
        document.querySelector('body').classList.add('no-scroll');
    });

    closeMobileNavBtn.addEventListener('click', e => {
        console.log('blah');
        resetMenu(e.target);
        closeMobileNavBtn.parentElement.classList.remove('show');
        document.querySelector('body').classList.remove('no-scroll');
    });

    backBtns.map(btn => {
        btn.addEventListener('click', e => {
            const subnavToggler = e.target.parentElement.previousElementSibling.querySelector('.toggler-btn');
            ariaToggle(e.target);
            ariaToggle(subnavToggler);
        });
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

const sidebarTogglers = [...document.querySelectorAll('.sidebar__toggle')];
if (sidebarTogglers.length > 0) {
    sidebarTogglers.map(btn => {
        btn.addEventListener('click', e => {
            ariaToggle(e.target);
            //reset sidenav missing
        });
    });
}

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

const searchToggle = document.querySelector('.top-search-toggle');
if (searchToggle) {
    searchToggle.addEventListener('click', ariaToggle.bind(this, searchToggle));
}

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

const scrollBtn = document.getElementById('scrollToTop');
const mainNavScrollThreshold = 100;
const scrollTopTresshold = 500;

window.addEventListener('scroll', () => {
    if (window.scrollY > mainNavScrollThreshold) {
        mainNav.classList.add('main-nav--sticky');
    } else {
        mainNav.classList.remove('main-nav--sticky');
    }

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
