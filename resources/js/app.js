import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Subtle mouse parallax on the Dark Fantasy RPG hero background
    const heroSection = document.getElementById('hero-section');
    const heroBg = document.getElementById('hero-bg-layer');

    if (heroSection && heroBg && !prefersReducedMotion) {
        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;

        heroSection.addEventListener('mousemove', (event) => {
            const rect = heroSection.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / rect.width - 0.5;
            const relY = (event.clientY - rect.top) / rect.height - 0.5;
            targetX = relX * -18;
            targetY = relY * -12;
        });

        heroSection.addEventListener('mouseleave', () => {
            targetX = 0;
            targetY = 0;
        });

        const animateParallax = () => {
            currentX += (targetX - currentX) * 0.06;
            currentY += (targetY - currentY) * 0.06;
            heroBg.style.transform = `scale(1.06) translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;
            requestAnimationFrame(animateParallax);
        };
        requestAnimationFrame(animateParallax);
    }

    // Floating golden fireflies & embers canvas
    const canvas = document.getElementById('hero-embers');
    if (canvas && !prefersReducedMotion) {
        const ctx = canvas.getContext('2d');
        let width = 0;
        let height = 0;
        const particles = [];
        const particleCount = 36;

        const resize = () => {
            width = canvas.width = canvas.offsetWidth;
            height = canvas.height = canvas.offsetHeight;
        };
        resize();
        window.addEventListener('resize', resize);

        for (let i = 0; i < particleCount; i++) {
            particles.push({
                x: Math.random() * (width || 1280),
                y: Math.random() * (height || 720),
                radius: Math.random() * 2 + 0.8,
                speedY: -(Math.random() * 0.35 + 0.12),
                speedX: (Math.random() - 0.5) * 0.25,
                alpha: Math.random() * 0.55 + 0.2,
                pulse: Math.random() * Math.PI * 2,
                isCrimson: Math.random() < 0.2,
            });
        }

        const renderParticles = () => {
            ctx.clearRect(0, 0, width, height);

            for (const p of particles) {
                p.x += p.speedX + Math.sin(p.pulse) * 0.15;
                p.y += p.speedY;
                p.pulse += 0.025;

                if (p.y < -10) {
                    p.y = height + 10;
                    p.x = Math.random() * width;
                }
                if (p.x < -10) p.x = width + 10;
                if (p.x > width + 10) p.x = -10;

                const glowAlpha = p.alpha * (0.65 + 0.35 * Math.sin(p.pulse));
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = p.isCrimson
                    ? `rgba(220, 38, 38, ${glowAlpha.toFixed(2)})`
                    : `rgba(229, 193, 88, ${glowAlpha.toFixed(2)})`;
                ctx.shadowBlur = 10;
                ctx.shadowColor = p.isCrimson ? 'rgba(220, 38, 38, 0.7)' : 'rgba(212, 175, 55, 0.8)';
                ctx.fill();
            }

            requestAnimationFrame(renderParticles);
        };
        requestAnimationFrame(renderParticles);
    }
});
