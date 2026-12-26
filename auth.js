// Efek tilt 3D dengan "spring" sederhana (pengganti framer-motion useSpring)
(function () {
    const card = document.getElementById('card3d');
    if (!card || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const MAX = 8;             // derajat kemiringan maksimum
    const STIFFNESS = 150, DAMPING = 15;
    let target = { x: 0, y: 0 }, pos = { x: 0, y: 0 }, vel = { x: 0, y: 0 };
    let last = performance.now(), running = false;

    function step(now) {
        const dt = Math.min((now - last) / 1000, 0.032);
        last = now;
        for (const k of ['x', 'y']) {
            const force = -STIFFNESS * (pos[k] - target[k]) - DAMPING * vel[k];
            vel[k] += force * dt;
            pos[k] += vel[k] * dt;
        }
        card.style.transform =
            `rotateX(${-pos.y * 2 * MAX}deg) rotateY(${pos.x * 2 * MAX}deg)`;

        const idle = Math.abs(pos.x - target.x) < 1e-4 && Math.abs(pos.y - target.y) < 1e-4 &&
                     Math.abs(vel.x) < 1e-4 && Math.abs(vel.y) < 1e-4;
        if (idle) { running = false; return; }
        requestAnimationFrame(step);
    }

    function kick() {
        if (!running) { running = true; last = performance.now(); requestAnimationFrame(step); }
    }

    card.addEventListener('mousemove', (e) => {
        const r = card.getBoundingClientRect();
        target.x = (e.clientX - r.left) / r.width - 0.5;
        target.y = (e.clientY - r.top) / r.height - 0.5;
        card.style.setProperty('--sx', ((target.x + 0.5) * 100) + '%');
        card.style.setProperty('--sy', ((target.y + 0.5) * 100) + '%');
        kick();
    });
    card.addEventListener('mouseleave', () => { target.x = 0; target.y = 0; kick(); });
})();
