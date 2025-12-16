import './bootstrap';

// ============================================
// HOVER-ЭФФЕКТЫ ДЛЯ ПЕРВОЙ СЕКЦИИ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const leftTrigger = document.querySelector('.hover-trigger-left');
    const rightTrigger = document.querySelector('.hover-trigger-right');
    const img2Container = document.querySelector('.platform-img-2');
    const img2 = document.querySelector('.platform-img-2 img');
    const img3Container = document.querySelector('.platform-img-3');
    const img3 = document.querySelector('.platform-img-3 img');
    const img4Container = document.querySelector('.platform-img-4');
    const img4 = document.querySelector('.platform-img-4 img');

    if (!leftTrigger || !rightTrigger || !img2 || !img4) {
        console.error('Hover elements not found');
        return;
    }

    leftTrigger.addEventListener('mouseenter', function() {
        if (!img2Container.matches(':hover')) {
            img2.style.transform = 'translateY(32px)';
        }
    });

    leftTrigger.addEventListener('mouseleave', function() {
        if (!img2Container.matches(':hover')) {
            img2.style.transform = 'translateY(0)';
        }
    });

    img2Container.addEventListener('mouseenter', function() {
        img2.style.transform = 'translateY(-32px)';
    });

    img2Container.addEventListener('mouseleave', function() {
        if (leftTrigger.matches(':hover')) {
            img2.style.transform = 'translateY(32px)';
        } else {
            img2.style.transform = 'translateY(0)';
        }
    });

    if (img3Container) {
        img3Container.addEventListener('mouseenter', function() {
            img3.style.transform = 'scale(1.05)';
        });

        img3Container.addEventListener('mouseleave', function() {
            img3.style.transform = 'scale(1)';
        });
    }

    img4Container.addEventListener('mouseenter', function() {
        img4.style.transform = 'translateY(-32px)';
    });

    img4Container.addEventListener('mouseleave', function() {
        if (rightTrigger.matches(':hover')) {
            img4.style.transform = 'translateY(32px)';
        } else {
            img4.style.transform = 'translateY(0)';
        }
    });

    rightTrigger.addEventListener('mouseenter', function() {
        if (!img4Container.matches(':hover')) {
            img4.style.transform = 'translateY(32px)';
        }
    });

    rightTrigger.addEventListener('mouseleave', function() {
        if (!img4Container.matches(':hover')) {
            img4.style.transform = 'translateY(0)';
        }
    });
});

// ============================================
// ПАРАЛЛАКС-ЭФФЕКТ МЕЖДУ СЕКЦИЯМИ
// ============================================
let parallaxElements = null;

document.addEventListener('DOMContentLoaded', function() {
    const firstSection = document.getElementById('first-section');
    
    parallaxElements = {
        leftImg: document.querySelector('.hover-trigger-left'),
        rightImg: document.querySelector('.hover-trigger-right'),
        platformContainer: document.querySelector('.platform-container'),
        textContainer: firstSection.querySelector('.text-\\[252px\\]')?.parentElement,
        overlay: firstSection.querySelector('.z-30'),
        platformImg2: document.querySelector('.platform-img-2'),
        platformImg3: document.querySelector('.platform-img-3'),
        platformImg4: document.querySelector('.platform-img-4')
    };
});

// ============================================
// 3D SCROLL
// ============================================
let zSpacing = -1000,
    lastPos = zSpacing / 5,
    $frames = document.getElementsByClassName('frame'),
    frames = Array.from($frames),
    zVals = [],
    isGalleryActive = false,
    scrollOffset = 0,
    galleryFirstActivation = false;

frames.forEach(function(n, i) {
    zVals[i] = (i * zSpacing) + zSpacing;
});

const depthValue = getComputedStyle(document.documentElement).getPropertyValue('--depth').trim();

window.onscroll = function() {
    const firstSection = document.getElementById('first-section');
    const secondSection = document.getElementById('second-section');
    const thirdSection = document.getElementById('third-section');
    const container = document.querySelector('.container');
    
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const firstSectionHeight = firstSection.offsetHeight;
    
    // ============================================
    // ПАРАЛЛАКС-ЭФФЕКТ
    // ============================================
    if (scrollTop < firstSectionHeight && parallaxElements) {
        const progress = Math.min(scrollTop / (firstSectionHeight * 0.8), 1);
        
        const sideOffset = progress * 30;
        const sideScale = 1 + (progress * 0.2);
        const sideBlur = progress * 8;
        
        if (parallaxElements.leftImg) {
            parallaxElements.leftImg.style.transform = `translateX(-${sideOffset}vw) scale(${sideScale})`;
            parallaxElements.leftImg.style.filter = `blur(${sideBlur}px)`;
        }
        
        if (parallaxElements.rightImg) {
            parallaxElements.rightImg.style.transform = `translateX(${sideOffset}vw) scale(${sideScale})`;
            parallaxElements.rightImg.style.filter = `blur(${sideBlur}px)`;
        }
        
        const rotation = 15 + (progress * 30);
        const platformScale = 1 - (progress * 0.3);
        const platformOpacity = 1 - (progress * 0.5);
        
        if (parallaxElements.platformContainer) {
            parallaxElements.platformContainer.style.transform = 
                `translate(-50%, -50%) rotate(${rotation}deg) scale(${platformScale})`;
            parallaxElements.platformContainer.style.opacity = platformOpacity;
        }
        
        if (parallaxElements.platformImg2) {
            parallaxElements.platformImg2.style.transform = `rotate(${-progress * 15}deg)`;
        }
        if (parallaxElements.platformImg3) {
            parallaxElements.platformImg3.style.transform = `rotate(${progress * 10}deg) scale(${1 + progress * 0.1})`;
        }
        if (parallaxElements.platformImg4) {
            parallaxElements.platformImg4.style.transform = `rotate(${progress * 15}deg)`;
        }
        
        const textScale = 1 + (progress * 0.5);
        const textOpacity = 1 - (progress * 1.2);
        const textBlur = progress * 10;
        
        if (parallaxElements.textContainer) {
            parallaxElements.textContainer.style.transform = `scale(${textScale})`;
            parallaxElements.textContainer.style.opacity = Math.max(0, textOpacity);
            parallaxElements.textContainer.style.filter = `blur(${textBlur}px)`;
        }
        
        if (parallaxElements.overlay) {
            const shadowProgress = Math.min(progress * 2, 1);
            
            const shadowSize = 200 + (shadowProgress * 100);
            const shadowBlur = 150 + (shadowProgress * 50);
            const shadowOpacity = 0.6 + (shadowProgress * 0.4);
            const centerShadowSize = 100 + (shadowProgress * 50);
            const centerShadowOpacity = 0.4 + (shadowProgress * 0.3);
            
            parallaxElements.overlay.style.boxShadow = `
                inset 0 ${shadowSize}px ${shadowBlur}px rgba(0, 0, 0, ${shadowOpacity}),
                inset 0 -${shadowSize}px ${shadowBlur}px rgba(0, 0, 0, ${shadowOpacity}),
                inset 0 0 ${centerShadowSize}px rgba(0, 0, 0, ${centerShadowOpacity})
            `;
        }
    }
    
    if (scrollTop < 50 && parallaxElements) {
        if (parallaxElements.leftImg) {
            parallaxElements.leftImg.style.transform = '';
            parallaxElements.leftImg.style.filter = '';
        }
        if (parallaxElements.rightImg) {
            parallaxElements.rightImg.style.transform = '';
            parallaxElements.rightImg.style.filter = '';
        }
        if (parallaxElements.platformContainer) {
            parallaxElements.platformContainer.style.transform = 'translate(-50%, -50%) rotate(15deg)';
            parallaxElements.platformContainer.style.opacity = '1';
        }
        if (parallaxElements.platformImg2) {
            parallaxElements.platformImg2.style.transform = '';
        }
        if (parallaxElements.platformImg3) {
            parallaxElements.platformImg3.style.transform = '';
        }
        if (parallaxElements.platformImg4) {
            parallaxElements.platformImg4.style.transform = '';
        }
        if (parallaxElements.textContainer) {
            parallaxElements.textContainer.style.transform = '';
            parallaxElements.textContainer.style.opacity = '';
            parallaxElements.textContainer.style.filter = '';
        }
        if (parallaxElements.overlay) {
            parallaxElements.overlay.style.boxShadow = 'inset 0 200px 150px rgba(0, 0, 0, 0.6), inset 0 -200px 150px rgba(0, 0, 0, 0.6), inset 0 0 100px rgba(0, 0, 0, 0.4)';
        }
    }
    
    if (scrollTop >= firstSectionHeight - 300) {
        firstSection.classList.add('fading');
    } else {
        firstSection.classList.remove('fading');
    }
    
    if (scrollTop < firstSectionHeight - 300 && isGalleryActive) {
        isGalleryActive = false;
        
        secondSection.style.height = '0';
        secondSection.classList.remove('active');
        container.classList.remove('active');
        
        frames.forEach(function(frame) {
            frame.style.opacity = '0';
            frame.style.visibility = 'hidden';
        });
        
        galleryFirstActivation = false;
        return;
    }
    
    if (scrollTop >= firstSectionHeight - 300 && scrollTop < firstSectionHeight + 200) {
        const fadeProgress = (scrollTop - (firstSectionHeight - 300)) / 500;
        const containerOpacity = Math.max(0, Math.min(1, fadeProgress));
        container.style.opacity = containerOpacity;
    }
    
    if (scrollTop >= firstSectionHeight - 10 && !isGalleryActive) {
        isGalleryActive = true;
        scrollOffset = firstSectionHeight;
        
        if (!galleryFirstActivation) {
            secondSection.style.height = depthValue;
            secondSection.classList.add('active');
            galleryFirstActivation = true;
        }
        
        container.classList.add('active');
        container.style.opacity = '1';
        
        lastPos = 0;
        frames.forEach(function(n, i) {
            zVals[i] = (i * zSpacing) + zSpacing;
        });
    }
    
    if (isGalleryActive) {
        let relativeScroll = scrollTop - scrollOffset;
        let top = relativeScroll;
        let delta = lastPos - top;
        
        lastPos = top;
        
        frames.forEach(function(n, i) {
            zVals[i] += delta * -5.5;
            let frame = frames[i],
                transform = `translate(-50%, -50%) translateZ(${zVals[i]}px)`,
                opacity = zVals[i] < Math.abs(zSpacing) / 1.8 ? 1 : 0;
            frame.setAttribute('style', `transform: ${transform}; opacity: ${opacity}; visibility: visible;`);
        });
    }
}

// ============================================
// ИНИЦИАЛИЗАЦИЯ
// ============================================
window.addEventListener('DOMContentLoaded', function() {
    const secondSection = document.getElementById('second-section');
    const container = document.querySelector('.container');
    
    secondSection.style.height = '0';
    container.style.opacity = '0';
    
    frames.forEach(function(frame) {
        frame.style.opacity = '0';
        frame.style.visibility = 'hidden';
    });
});
