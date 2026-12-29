// All slider start
$('.home_banner').owlCarousel({
  loop: true,
  dots: true,
  nav: false,
  autoplay: false,
  autoplayTimeout: 4000,
  slideTransition: 'ease',
  autoplaySpeed: 3000,
  responsive: {
    0: {
      items: 1,
    },
    600: {
      items: 1,
    },
    991: {
      items: 1,
    },
    1200: {
      items: 1
    }
  },
});
$('.home_testi').owlCarousel({
    loop: true,
    margin: 24,
    dots: true,
    nav: false,
    dotsEach: 1,
    autoplay: false,
    autoplayTimeout: 3000,
    slideTransition: 'linear',
    autoplaySpeed: 2000,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 1,
        },
        991: {
            items: 1,
        },
        1200: {
          items: 1
        }
    },
  });
$('.home_event').owlCarousel({
    loop: true,
    dots: true,
    center: true,
    nav: true,
    dotsEach: 1,
     autoplay: true,
    autoplayTimeout: 6000,
    smartSpeed: 1500,
    responsive: {
        0: {
            items: 1,
        },
        576: {
            items: 3,
        },
        991: {
            items: 3,
        },
        1200: {
          items: 3
        }
    },
    navText: ["<img src='assets/images/home/prev-icon-white.svg'>",
        "<img src='assets/images/home/next-icon-white.svg'>"
    ]
  }); 
$('.home_team').owlCarousel({
    loop: true,
    dots: false,
    margin: 30,
    center: true,
    nav: true,
    dotsEach: 1,
    autoplay: false,
    autoplayTimeout: 3000,
    slideTransition: 'linear',
    autoplaySpeed: 2000,
    responsive: {
        0: {
            items: 1,
        },
        576: {
            items: 2,
        },
        991: {
            items: 3,
        },
        1200: {
            items: 2
        }
    },
    navText: ["<img src='assets/images/home/prev-icon-white.svg'>",
        "<img src='assets/images/home/next-icon-white.svg'>"
    ]
});

$('.home_blog').owlCarousel({
    loop: true,
    dots: false,
    margin: 10,
    items: 1,
    nav: false,
    autoplay: false,
    autoplayTimeout: 2000,
    slideTransition: 'linear'
});

$('.home_blog_two').owlCarousel({
    loop: true,
    dots: false,
    margin: 10,
    items: 1,
    nav: false,
    autoplay: false,
    autoplayTimeout: 2000,
    slideTransition: 'linear',
    autoplaySpeed: 500
});

$('.life_after_ssla').owlCarousel({
    loop: true,
    dots: false,
    margin: 40,
    nav: true,
    dotsEach: 1,
    autoplay: false,
    autoplayTimeout: 3000,
    slideTransition: 'linear',
    autoplaySpeed: 2000,
    responsive: {
        0: {
            items: 1,
        },
        576: {
            items: 2,
        },
        991: {
            items: 3,
        },
        1200: {
            items: 4
        }
    },
    navText: ["<img src='assets/images/home/prev-icon-white.svg'>",
        "<img src='assets/images/home/next-icon-white.svg'>"
    ]
});

$('.red_carpet').owlCarousel({
    loop: true,
    nav: true,
    items: 1,
    dots: false,
    autoplay: false,
    margin: 0,
    autoplayTimeout: 5000,
    smartSpeed: 1600,
    navText: [
            "<img src='assets/images/home/prev-icon-white.svg'>",
            "<img src='assets/images/home/next-icon-white.svg'>"
        ],
    responsive: {
        0: {
            items: 1,
        },
        768: {
            items: 2
        },
        992: {
            items: 3
        },
        1200: {
            items: 3
        }
    }
});
$('.cijid_gallery').owlCarousel({
  loop: true,
  dots: false,
  nav: true,
  autoplay: false,
  autoplayTimeout: 4000,
  slideTransition: 'ease',
  autoplaySpeed: 3000,
  margin: 15,
  navText: 
        [
            "<img src='assets/images/home/prev-icon-white.svg'>",
            "<img src='assets/images/home/next-icon-white.svg'>"
        ],
  responsive: {
    0: {
      items: 1,
    },
    600: {
      items: 2,
    },
    991: {
      items: 3,
    },
    1200: {
      items: 4
    }
  },
});
// All slider ends
// Sticky header start
// const header = document.getElementById('myHeader');
// window.addEventListener('scroll', function () {
//   if (window.innerWidth > 991.98) {
//     if (window.scrollY > 250) {
//       header.classList.add('sticky');
//     } else {
//       header.classList.remove('sticky');
//     }
//   } else {  
//     header.classList.remove('sticky');
//   }
// });

// window.addEventListener('resize', function () {
//   if (window.innerWidth <= 992) {
//     header.classList.remove('sticky');
//   }
// });

// const header = document.getElementById('myHeader');

// setHeaderHeight();

// window.addEventListener('scroll', function () {

//     if (window.innerWidth > 991.98) {

//         if (window.scrollY > 0) {
//             header.classList.add('sticky');
//         } else {
//             header.classList.remove('sticky');
//         }

//     } else {
//         header.classList.remove('sticky');
//     }
// });

// window.addEventListener('resize', function () {

//     if (window.innerWidth > 991.98) {
//         setHeaderHeight();
//     } else {
//         headerWrapper.style.height = '';
//         header.classList.remove('sticky');
//     }
// });

// Sticky header ends

// Responsive header start
function menu() {
    const menuMainBox = document.getElementById("menu_mainbox");
    menuMainBox.classList.toggle("menu_open");
}

function sub_menu(event) {
    event.preventDefault();
    event.stopPropagation();

    const parent = event.currentTarget.closest(".dropdown_menu");
    if (!parent) return;

    const alreadyOpen = parent.classList.contains("sub_menu_open");

    // ✅ Close ALL open menus first
    document.querySelectorAll(".dropdown_menu.sub_menu_open")
        .forEach(el => el.classList.remove("sub_menu_open"));

    // ✅ Re-open only if it was not already open
    if (!alreadyOpen) {
        parent.classList.add("sub_menu_open");
    }
}



// Responsive header ends

// Smooth scrolling start
// Initialize Lenis

// window.lenis = new Lenis({ smooth: true });

// function lenisRAF(time) {
//   window.lenis.raf(time);
//   requestAnimationFrame(lenisRAF);
// }
// requestAnimationFrame(lenisRAF);

let lenis = null;
let rafId = null;

function initLenis() {
    if (window.innerWidth < 992) return;   // ✅ Disable on mobile

    lenis = new Lenis({ smooth: true });

    function lenisRAF(time) {
        lenis.raf(time);
        rafId = requestAnimationFrame(lenisRAF);
    }

    rafId = requestAnimationFrame(lenisRAF);
}

function destroyLenis() {
    if (!lenis) return;

    cancelAnimationFrame(rafId);   // ✅ Stop RAF loop
    lenis.destroy();               // ✅ Completely remove Lenis
    lenis = null;
}

function handleLenis() {
    if (window.innerWidth < 992) {
        destroyLenis();            // ✅ Mobile → Remove Lenis
    } else {
        if (!lenis) initLenis();   // ✅ Desktop → Recreate Lenis
    }
}

/* Run on load */
handleLenis();

/* Run on resize */
window.addEventListener("resize", handleLenis);


document.addEventListener('shown.bs.offcanvas', () => {
  window.lenis.stop();
  document.documentElement.style.overflow = 'hidden';
  document.body.style.overflow = 'hidden';
});

document.addEventListener('hidden.bs.offcanvas', () => {
  document.documentElement.style.overflow = '';
  document.body.style.overflow = '';
  window.lenis.start();
});

// header height calculation for mobile header responsive start
function setHeaderHeight() {
  const header = document.getElementById('myHeader');
  document.documentElement.style.setProperty('--header-height', header.offsetHeight + 'px');
}

window.addEventListener('load', setHeaderHeight);
window.addEventListener('resize', setHeaderHeight);
// header height calculation for mobile header responsive ends

// Pop on clicking anchore tag code start

document.addEventListener("DOMContentLoaded", function () {

    const modalElement = document.getElementById("externalLinkModal");
    const proceedButton = document.getElementById("externalLinkProceed");
    const message = document.getElementById("externalLinkMessage");

    const externalModal = new bootstrap.Modal(modalElement);

    let selectedUrl = "";
    let selectedTarget = "";

    // Detect clicks on all anchor tags
    document.addEventListener("click", function (e) {

        const link = e.target.closest("a");

        if (!link) return;

        // IMPORTANT:
        // Don't intercept the "Know More" button
        if (link.id === "externalLinkProceed") {
            return;
        }

        const href = link.getAttribute("href");

        if (!href) return;

        const isMailLink = href.toLowerCase().startsWith("mailto:");
        const isPhoneLink = href.toLowerCase().startsWith("tel:");
        const isBlankLink = link.getAttribute("target") === "_blank";

        // Show popup only for these links
        if (isMailLink || isPhoneLink || isBlankLink) {

            e.preventDefault();

            selectedUrl = href;
            selectedTarget = isBlankLink ? "_blank" : "_self";

            // Popup message
            if (isMailLink) {

                message.innerHTML =
                    "You are being redirected to your email application.<br> Click Continue to proceed.";

            } else if (isPhoneLink) {

                message.innerHTML =
                    "You are being redirected to your phone application.<br> Click Continue to proceed.";

            } else {

                message.innerHTML =
                    "You are being redirected to an external web page.<br> Click Continue to proceed.";
            }

            externalModal.show();
        }
    });


    // Know More button
    proceedButton.addEventListener("click", function (e) {

        e.preventDefault();

        const url = selectedUrl;
        const target = selectedTarget;

        // Close modal
        externalModal.hide();

        // Wait for modal to close, then perform original action
        setTimeout(function () {

            if (target === "_blank") {

                window.open(url, "_blank", "noopener,noreferrer");

            } else {

                window.location.href = url;

            }

        }, 200);

    });

});

// Pop on clicking anchore tag code ends

// Reusable image-text media flow component (all pages, including sections added later)
(function () {
    if (window.sslaMediaFlowInitialized) return;
    window.sslaMediaFlowInitialized = true;

    var initializedLayouts = new WeakSet();
    var DEFAULT_WRAP_MIN_LINES = 3;

    function countOverflowLines(root, cutoff) {
        var lineTops = [];
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var range = document.createRange();
        var textNode;

        while ((textNode = walker.nextNode())) {
            if (!textNode.nodeValue || !textNode.nodeValue.trim()) continue;

            range.selectNodeContents(textNode);
            var rects = range.getClientRects();

            for (var i = 0; i < rects.length; i++) {
                var rect = rects[i];
                if (rect.width <= 0 || rect.height <= 0) continue;
                if (rect.bottom > cutoff + 1) {
                    lineTops.push(rect.top);
                }
            }
        }

        lineTops.sort(function (a, b) {
            return a - b;
        });

        var lines = 0;
        var lastTop = -Infinity;

        for (var j = 0; j < lineTops.length; j++) {
            if (lineTops[j] - lastTop > 2) {
                lines++;
                lastTop = lineTops[j];
            }
        }

        return lines;
    }

    function estimateOverflowLines(content, overflowHeight) {
        var paragraphs = content.querySelectorAll(':scope > p');
        var probeSource = paragraphs.length ? paragraphs[paragraphs.length - 1] : content;
        var style = window.getComputedStyle(probeSource);
        var lineHeight = parseFloat(style.lineHeight);

        if (!lineHeight || isNaN(lineHeight)) {
            var probe = probeSource.cloneNode(false);
            probe.textContent = 'Ag';
            probe.style.cssText = 'position:absolute;visibility:hidden;pointer-events:none;left:-9999px;top:0;margin:0;padding:0;white-space:nowrap;';
            content.appendChild(probe);
            lineHeight = probe.getBoundingClientRect().height;
            probe.remove();
        }

        if (!lineHeight || isNaN(lineHeight)) {
            lineHeight = (parseFloat(style.fontSize) || 16) * 1.2;
        }

        return overflowHeight / lineHeight;
    }

    function initMediaFlowLayout(layout) {
        if (!layout || initializedLayouts.has(layout)) return;

        var image = layout.querySelector('.ssla_media_flow_image img');
        var content = layout.querySelector('.ssla_media_flow_content');
        var below = layout.querySelector('.ssla_media_flow_below');
        if (!image || !content || !below) return;

        initializedLayouts.add(layout);

        var paragraphs = Array.prototype.map.call(
            content.querySelectorAll(':scope > p'),
            function (p) {
                return {
                    className: p.className,
                    words: p.textContent.trim().split(/\s+/).filter(Boolean)
                };
            }
        );

        var totalWords = paragraphs.reduce(function (sum, p) {
            return sum + p.words.length;
        }, 0);

        if (!totalWords) return;

        function renderRange(target, start, end) {
            target.replaceChildren();
            var offset = 0;

            paragraphs.forEach(function (para) {
                var paraStart = offset;
                var paraEnd = offset + para.words.length;
                var takeStart = Math.max(start, paraStart);
                var takeEnd = Math.min(end, paraEnd);

                if (takeEnd > takeStart) {
                    var p = document.createElement('p');
                    if (para.className) p.className = para.className;
                    p.textContent = para.words.slice(takeStart - paraStart, takeEnd - paraStart).join(' ');
                    target.appendChild(p);
                }

                offset = paraEnd;
            });
        }

        function applyMediaFlowLayout() {
            below.replaceChildren();

            if (window.matchMedia('(max-width: 575.98px)').matches || image.getBoundingClientRect().height <= 0) {
                layout.classList.remove('ssla_media_flow_split', 'ssla_media_flow_hold');
                renderRange(content, 0, totalWords);
                return;
            }

            layout.classList.remove('ssla_media_flow_hold');
            layout.classList.add('ssla_media_flow_split');
            renderRange(content, 0, totalWords);

            var contentRect = content.getBoundingClientRect();
            var availableHeight = Math.max(0, image.getBoundingClientRect().bottom - contentRect.top);
            var fullHeight = content.getBoundingClientRect().height;

            if (fullHeight <= availableHeight + 0.5) {
                return;
            }

            var minWrapLines = parseInt(layout.getAttribute('data-wrap-min-lines'), 10);
            if (!minWrapLines || minWrapLines < 1) {
                minWrapLines = DEFAULT_WRAP_MIN_LINES;
            }

            var overflowHeight = fullHeight - availableHeight;
            var overflowLines = countOverflowLines(content, contentRect.top + availableHeight);
            if (!overflowLines) {
                overflowLines = estimateOverflowLines(content, overflowHeight);
            }

            // Keep 1-2 overflow lines in the side column instead of stranding them below the image.
            if (overflowLines < minWrapLines) {
                layout.classList.remove('ssla_media_flow_split');
                layout.classList.add('ssla_media_flow_hold');
                renderRange(content, 0, totalWords);
                return;
            }

            var low = 0;
            var high = totalWords;

            while (low < high) {
                var mid = Math.ceil((low + high) / 2);
                renderRange(content, 0, mid);

                if (content.getBoundingClientRect().height <= availableHeight + 0.5) {
                    low = mid;
                } else {
                    high = mid - 1;
                }
            }

            renderRange(content, 0, low);
            renderRange(below, low, totalWords);
        }

        var resizeTimer;
        function scheduleMediaFlowLayout() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(applyMediaFlowLayout, 100);
        }

        applyMediaFlowLayout();
        window.addEventListener('resize', scheduleMediaFlowLayout);

        if (!image.complete) {
            image.addEventListener('load', applyMediaFlowLayout, { once: true });
        }

        window.addEventListener('load', applyMediaFlowLayout);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(applyMediaFlowLayout);
        }
    }

    function initAllMediaFlowLayouts(root) {
        if (root && root.nodeType === 1) {
            if (root.matches('.ssla_media_flow_layout')) {
                initMediaFlowLayout(root);
            }
            if (root.querySelectorAll) {
                root.querySelectorAll('.ssla_media_flow_layout').forEach(initMediaFlowLayout);
            }
            return;
        }
        document.querySelectorAll('.ssla_media_flow_layout').forEach(initMediaFlowLayout);
    }

    function startMediaFlowObserver() {
        if (!window.MutationObserver || !document.body) return;

        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    var isLayout = node.matches && node.matches('.ssla_media_flow_layout');
                    if (!isLayout && node.closest && node.closest('.ssla_media_flow_layout')) return;
                    initAllMediaFlowLayouts(node);
                });
            });
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initAllMediaFlowLayouts();
            startMediaFlowObserver();
        });
    } else {
        initAllMediaFlowLayouts();
        startMediaFlowObserver();
    }
})();