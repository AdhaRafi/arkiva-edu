const createStackedCarousel = (total = 5, initialIndex = 1) => ({
    total,
    progress: initialIndex,
    target: initialIndex,
    velocity: 0,
    dragging: false,
    dragStartX: 0,
    dragStartProgress: initialIndex,
    lastPointerX: 0,
    lastPointerTime: 0,
    pointerVelocityX: 0,
    movedDistance: 0,
    windowWidth: typeof window !== 'undefined' ? window.innerWidth : 1280,
    rafId: null,
    lastFrameTime: 0,

    init() {
        this._onResize = () => {
            this.windowWidth = window.innerWidth;
        };
        window.addEventListener('resize', this._onResize, { passive: true });
    },

    destroy() {
        if (this._onResize) {
            window.removeEventListener('resize', this._onResize);
        }
        if (this.rafId) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
    },

    getConfig() {
        if (this.windowWidth < 640) {
            return {
                distanceDivisor: 115,
                velocityDivisor: 500,
                sensitivity: 185,
                xMultiplier: 96,
                yMultiplier: 18,
                rotationMultiplier: 8,
                scaleReduction: 0.07,
            };
        }
        if (this.windowWidth < 1024) {
            return {
                distanceDivisor: 155,
                velocityDivisor: 650,
                sensitivity: 225,
                xMultiplier: 155,
                yMultiplier: 26,
                rotationMultiplier: 10,
                scaleReduction: 0.09,
            };
        }
        return {
            distanceDivisor: 195,
            velocityDivisor: 800,
            sensitivity: 255,
            xMultiplier: 215,
            yMultiplier: 34,
            rotationMultiplier: 11,
            scaleReduction: 0.11,
        };
    },

    activeIndex() {
        return ((Math.round(this.progress) % this.total) + this.total) % this.total;
    },

    offset(index) {
        let diff = (index - this.progress) % this.total;
        if (diff > this.total / 2) diff -= this.total;
        if (diff < -this.total / 2) diff += this.total;
        return diff;
    },

    cardStyle(index) {
        const o = this.offset(index);
        const absO = Math.abs(o);
        const cfg = this.getConfig();

        const x = o * cfg.xMultiplier;
        const rot = absO < 0.05 ? 0 : o * cfg.rotationMultiplier;
        const y = absO < 0.05 ? 0 : absO * cfg.yMultiplier;
        const scale = Math.max(0.65, 1 - absO * cfg.scaleReduction);

        const half = this.total / 2;
        let opacity = 1;
        if (absO > half - 0.5) {
            opacity = Math.max(0, (half - absO) / 0.5);
        }

        const z = Math.round(30 - absO * 5);

        return `transform: translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0) scale(${scale.toFixed(4)}) rotate(${rot.toFixed(2)}deg); opacity: ${opacity.toFixed(3)}; z-index: ${z};`;
    },

    dimStyle(index) {
        const absO = Math.abs(this.offset(index));
        let op = 0;
        if (absO <= 0.5) {
            op = (absO / 0.5) * 0.07;
        } else {
            op = 0.07 + Math.min(1, (absO - 0.5) / 1.5) * 0.18;
        }
        return `opacity: ${op.toFixed(3)};`;
    },

    onPointerDown(e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        if (this.rafId) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
        this.dragging = true;
        this.velocity = 0;
        this.dragStartX = e.clientX;
        this.dragStartProgress = this.progress;
        this.lastPointerX = e.clientX;
        this.lastPointerTime = performance.now();
        this.pointerVelocityX = 0;
        this.movedDistance = 0;

        if (e.currentTarget && e.currentTarget.setPointerCapture) {
            try {
                e.currentTarget.setPointerCapture(e.pointerId);
            } catch (_) {}
        }
    },

    onPointerMove(e) {
        if (!this.dragging) return;
        const now = performance.now();
        const dx = e.clientX - this.lastPointerX;
        const dt = Math.max((now - this.lastPointerTime) / 1000, 0.004);

        this.movedDistance += Math.abs(dx);
        const instantVel = dx / dt;
        this.pointerVelocityX = this.pointerVelocityX * 0.6 + instantVel * 0.4;

        const cfg = this.getConfig();
        this.progress -= dx / cfg.sensitivity;

        this.lastPointerX = e.clientX;
        this.lastPointerTime = now;
    },

    onPointerUp(e) {
        if (!this.dragging) return;
        this.dragging = false;

        if (e.currentTarget && e.currentTarget.releasePointerCapture) {
            try {
                e.currentTarget.releasePointerCapture(e.pointerId);
            } catch (_) {}
        }

        const cfg = this.getConfig();

        if (this.movedDistance < 6) {
            const rect = e.currentTarget.getBoundingClientRect();
            const clickOffsetFromCenter = e.clientX - (rect.left + rect.width / 2);
            if (Math.abs(clickOffsetFromCenter) > 110) {
                const dir = clickOffsetFromCenter > 0 ? 1 : -1;
                this.animateTo(Math.round(this.progress) + dir);
                return;
            }
            this.animateTo(Math.round(this.progress));
            return;
        }

        const dragDistance = e.clientX - this.dragStartX;
        const distanceShift = -dragDistance / cfg.distanceDivisor;
        const velocityShift = -this.pointerVelocityX / cfg.velocityDivisor;

        let totalShift = Math.round(distanceShift + velocityShift);
        totalShift = Math.max(-3, Math.min(3, totalShift));

        const nextTarget = Math.round(this.dragStartProgress) + totalShift;
        this.velocity = -this.pointerVelocityX / cfg.sensitivity;
        this.animateTo(nextTarget);
    },

    prev() {
        this.animateTo(Math.round(this.target) - 1);
    },

    next() {
        this.animateTo(Math.round(this.target) + 1);
    },

    goTo(index) {
        const o = this.offset(index);
        this.animateTo(Math.round(this.progress + o));
    },

    animateTo(newTarget) {
        this.target = newTarget;

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.progress = newTarget;
            this.velocity = 0;
            return;
        }

        if (this.rafId) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }

        this.lastFrameTime = performance.now();

        const step = (now) => {
            if (this.dragging) {
                this.rafId = null;
                return;
            }

            const dt = Math.min((now - this.lastFrameTime) / 1000, 0.032);
            this.lastFrameTime = now;

            const stiffness = 200;
            const damping = 30;
            const displacement = this.progress - this.target;
            const force = -stiffness * displacement - damping * this.velocity;

            this.velocity += force * dt;
            this.progress += this.velocity * dt;

            if (Math.abs(this.progress - this.target) < 0.0015 && Math.abs(this.velocity) < 0.01) {
                this.progress = this.target;
                this.velocity = 0;
                this.rafId = null;
                return;
            }

            this.rafId = requestAnimationFrame(step);
        };

        this.rafId = requestAnimationFrame(step);
    },
});

const drawRoundRect = (ctx, x, y, w, h, r) => {
    const radius = Math.min(r, w / 2, h / 2);
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.arcTo(x + w, y, x + w, y + h, radius);
    ctx.arcTo(x + w, y + h, x, y + h, radius);
    ctx.arcTo(x, y + h, x, y, radius);
    ctx.arcTo(x, y, x + w, y, radius);
    ctx.closePath();
};

const drawWrappedLines = (ctx, text, x, y, maxWidth, lineHeight) => {
    const words = String(text || '').split(/\s+/).filter(Boolean);
    let line = '';
    let curY = y;

    for (let i = 0; i < words.length; i++) {
        const test = line ? `${line} ${words[i]}` : words[i];
        if (ctx.measureText(test).width > maxWidth && line) {
            ctx.fillText(line, x, curY);
            line = words[i];
            curY += lineHeight;
        } else {
            line = test;
        }
    }
    if (line) {
        ctx.fillText(line, x, curY);
        curY += lineHeight;
    }
    return curY;
};

const createStageAwardCard = (config = {}) => ({
    recipientName: config.initialName || '',
    downloaded: false,
    logoImg: null,
    charImg: null,
    cfg: config,

    init() {
        const loadImg = (src, assign) => {
            if (!src) return;
            const img = new Image();
            img.onload = () => {
                assign(img);
                this.drawCertificate();
            };
            img.src = src;
        };

        loadImg(this.cfg.logoUrl, (im) => {
            this.logoImg = im;
        });
        loadImg(this.cfg.characterUrl, (im) => {
            this.charImg = im;
        });

        this.$nextTick(() => {
            this.drawCertificate();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => this.drawCertificate());
            }
        });
    },

    drawCertificate() {
        const canvas = this.$refs.certCanvas;
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const W = 1600;
        const H = 1120;
        ctx.clearRect(0, 0, W, H);

        // 1. Royal violet outer certificate frame
        const outerGrad = ctx.createLinearGradient(0, 0, W, H);
        outerGrad.addColorStop(0, '#4422C5');
        outerGrad.addColorStop(1, '#5B32F0');
        ctx.fillStyle = outerGrad;
        ctx.fillRect(0, 0, W, H);

        // Subtle outer corner rings
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.14)';
        ctx.lineWidth = 2;
        [110, 165, 220].forEach((rad) => {
            ctx.beginPath();
            ctx.arc(W - 40, 40, rad, 0, Math.PI * 2);
            ctx.stroke();
            ctx.beginPath();
            ctx.arc(40, H - 40, rad, 0, Math.PI * 2);
            ctx.stroke();
        });

        // 2. Warm cream inner parchment + double rule
        drawRoundRect(ctx, 34, 34, W - 68, H - 68, 30);
        ctx.fillStyle = '#FAF5EC';
        ctx.fill();

        drawRoundRect(ctx, 54, 54, W - 108, H - 108, 22);
        ctx.strokeStyle = '#5B32F0';
        ctx.lineWidth = 3;
        ctx.stroke();

        drawRoundRect(ctx, 66, 66, W - 132, H - 132, 16);
        ctx.strokeStyle = '#D97706';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        // 3. Right showcase arch for seal + stage student illustration
        const archX = 1045;
        const archY = 205;
        const archW = 455;
        const archH = 1054 - archY;

        ctx.save();
        drawRoundRect(ctx, archX, archY, archW, archH, 220);
        // Flatten bottom corners so arch sits flush on inner gold pinline (y = 1054)
        ctx.rect(archX, archY + 220, archW, archH - 220);
        ctx.clip();

        const archGrad = ctx.createLinearGradient(archX, archY, archX, 1054);
        archGrad.addColorStop(0, '#EAE4FF');
        archGrad.addColorStop(1, '#DDD4FF');
        ctx.fillStyle = archGrad;
        ctx.fillRect(archX, archY, archW, archH);

        // Subtle dot matrix at bottom of arch
        ctx.fillStyle = 'rgba(91, 50, 240, 0.16)';
        for (let dx = archX + 20; dx < archX + archW - 10; dx += 22) {
            for (let dy = 860; dy < 1048; dy += 22) {
                ctx.beginPath();
                ctx.arc(dx, dy, 2.2, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        if (this.charImg && this.charImg.naturalWidth > 0) {
            const maxCharW = 425;
            const maxCharH = 470;
            const sc = Math.min(maxCharW / this.charImg.naturalWidth, maxCharH / this.charImg.naturalHeight);
            const cw = this.charImg.naturalWidth * sc;
            const ch = this.charImg.naturalHeight * sc;
            const cx = archX + (archW - cw) / 2;
            const cy = 1054 - ch;
            ctx.drawImage(this.charImg, cx, cy, cw, ch);
        }
        ctx.restore();

        // Golden Star Rosette Award Seal at top of arch
        const sealCx = archX + archW / 2;
        const sealCy = 335;

        // Twin crimson ribbons beneath seal
        ctx.fillStyle = '#C82E29';
        ctx.beginPath();
        ctx.moveTo(sealCx - 38, sealCy + 52);
        ctx.lineTo(sealCx - 66, sealCy + 148);
        ctx.lineTo(sealCx - 34, sealCy + 130);
        ctx.lineTo(sealCx - 10, sealCy + 152);
        ctx.lineTo(sealCx - 6, sealCy + 58);
        ctx.closePath();
        ctx.fill();

        ctx.beginPath();
        ctx.moveTo(sealCx + 38, sealCy + 52);
        ctx.lineTo(sealCx + 66, sealCy + 148);
        ctx.lineTo(sealCx + 34, sealCy + 130);
        ctx.lineTo(sealCx + 10, sealCy + 152);
        ctx.lineTo(sealCx + 6, sealCy + 58);
        ctx.closePath();
        ctx.fill();

        // 16-point scalloped gold seal
        ctx.fillStyle = '#F59E0B';
        ctx.beginPath();
        const points = 16;
        for (let i = 0; i < points * 2; i++) {
            const r = i % 2 === 0 ? 84 : 71;
            const angle = (i * Math.PI) / points;
            const px = sealCx + Math.cos(angle) * r;
            const py = sealCy + Math.sin(angle) * r;
            if (i === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
        ctx.fill();

        ctx.beginPath();
        ctx.arc(sealCx, sealCy, 58, 0, Math.PI * 2);
        ctx.fillStyle = '#FFFBEB';
        ctx.fill();
        ctx.strokeStyle = '#B45309';
        ctx.lineWidth = 3;
        ctx.stroke();

        ctx.textAlign = 'center';
        ctx.fillStyle = '#92400E';
        ctx.font = '800 30px "Outfit", sans-serif';
        ctx.fillText('100%', sealCx, sealCy + 4);
        ctx.font = '700 14px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('AWARD', sealCx, sealCy + 26);

        // 4. Top Header: Arkiva Edu Logo + Top Badge
        let brandX = 112;
        if (this.logoImg && this.logoImg.naturalWidth > 0) {
            const lh = 66;
            const lw = (this.logoImg.naturalWidth / this.logoImg.naturalHeight) * lh;
            ctx.drawImage(this.logoImg, brandX, 102, lw, lh);
            brandX += lw + 18;
        }

        ctx.textAlign = 'left';
        ctx.font = '800 40px "Outfit", sans-serif';
        ctx.fillStyle = '#3E1959';
        ctx.fillText('Arkiva', brandX, 148);
        const arkivaWidth = ctx.measureText('Arkiva ').width;
        ctx.fillStyle = '#C82E29';
        ctx.fillText('Edu', brandX + arkivaWidth, 148);

        // Top-right golden award pill
        const badgeText = this.cfg.badgeLabel || 'STAGE COMPLETION AWARD';
        ctx.font = '800 17px "Outfit", sans-serif';
        const bw = ctx.measureText(badgeText).width + 48;
        const bx = W - 105 - bw;
        drawRoundRect(ctx, bx, 108, bw, 46, 23);
        ctx.fillStyle = '#FEF3C7';
        ctx.fill();
        ctx.strokeStyle = '#D97706';
        ctx.lineWidth = 2;
        ctx.stroke();
        ctx.fillStyle = '#92400E';
        ctx.textAlign = 'center';
        ctx.fillText(badgeText, bx + bw / 2, 137);

        // 5. Left/Main Certificate Typography
        const leftX = 112;
        ctx.textAlign = 'left';

        ctx.fillStyle = '#5B32F0';
        ctx.font = '800 22px "Outfit", sans-serif';
        ctx.fillText(this.cfg.eyebrow || 'CERTIFICATE OF ACHIEVEMENT', leftX, 265);

        ctx.fillStyle = '#52525B';
        ctx.font = '500 24px "Plus Jakarta Sans", sans-serif';
        ctx.fillText(this.cfg.presentedTo || 'This award is proudly presented to', leftX, 316);

        // Dynamic student name (scales smoothly to fit max 880px)
        const displayName = (this.recipientName || '').trim() || this.cfg.fallbackName || 'Arkiva Edu Learner';
        let nameSize = 62;
        ctx.font = `800 ${nameSize}px "Outfit", sans-serif`;
        while (ctx.measureText(displayName).width > 880 && nameSize > 36) {
            nameSize -= 2;
            ctx.font = `800 ${nameSize}px "Outfit", sans-serif`;
        }
        ctx.fillStyle = '#141418';
        ctx.fillText(displayName, leftX, 408);

        // Warm gold accent bar beneath recipient name
        const barW = Math.min(880, Math.max(280, ctx.measureText(displayName).width));
        drawRoundRect(ctx, leftX, 430, barW, 7, 3.5);
        ctx.fillStyle = '#F59E0B';
        ctx.fill();

        // Achievement statement
        ctx.fillStyle = '#27272A';
        ctx.font = '500 25px "Plus Jakarta Sans", sans-serif';
        const afterTextY = drawWrappedLines(
            ctx,
            this.cfg.bodyText || '',
            leftX,
            504,
            880,
            38
        );

        // Stage highlight pill
        const stagePillText = `${this.cfg.stageCode} · ${this.cfg.stageLabel}`;
        ctx.font = '800 28px "Outfit", sans-serif';
        const spW = ctx.measureText(stagePillText).width + 64;
        const spY = afterTextY + 18;
        drawRoundRect(ctx, leftX, spY, spW, 66, 33);
        ctx.fillStyle = '#5B32F0';
        ctx.fill();
        ctx.fillStyle = '#FFFFFF';
        ctx.fillText(stagePillText, leftX + 32, spY + 43);

        // Stage focus subtitle
        if (this.cfg.tagline) {
            ctx.fillStyle = '#52525B';
            ctx.font = '600 21px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(this.cfg.tagline, leftX, spY + 114);
        }

        // 6. Footer Verification Row
        ctx.strokeStyle = '#E5DAC8';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(leftX, 868);
        ctx.lineTo(995, 868);
        ctx.stroke();

        const cols = [
            { x: leftX, maxW: 225, label: this.cfg.dateLabel || 'Issued Date', value: this.cfg.issuedDate || '' },
            { x: leftX + 245, maxW: 395, label: this.cfg.statusLabel || 'Achievement', value: this.cfg.statusValue || '100% Stage Completed' },
            { x: leftX + 665, maxW: 220, label: this.cfg.verifiedLabel || 'Verified by', value: 'Arkiva Edu' },
        ];

        cols.forEach((col) => {
            ctx.fillStyle = '#71717A';
            ctx.font = '600 17px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(col.label, col.x, 912);

            let valSize = 22;
            ctx.font = `700 ${valSize}px "Outfit", sans-serif`;
            while (ctx.measureText(col.value).width > col.maxW && valSize > 16) {
                valSize -= 1;
                ctx.font = `700 ${valSize}px "Outfit", sans-serif`;
            }
            ctx.fillStyle = '#141418';
            ctx.fillText(col.value, col.x, 948);
        });
    },

    downloadPng() {
        this.drawCertificate();
        const canvas = this.$refs.certCanvas;
        if (!canvas) return;

        const slug = String(this.cfg.stageSlug || 'stage').toLowerCase();
        const safeName = String((this.recipientName || '').trim() || 'student')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || 'student';
        const filename = `arkiva-edu-award-${slug}-${safeName}.png`;

        const triggerDownload = (href, revokeAfter = false) => {
            const link = document.createElement('a');
            link.href = href;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            if (revokeAfter) {
                setTimeout(() => URL.revokeObjectURL(href), 2500);
            }
            this.downloaded = true;
        };

        if (canvas.toBlob) {
            canvas.toBlob((blob) => {
                if (blob) {
                    triggerDownload(URL.createObjectURL(blob), true);
                } else {
                    triggerDownload(canvas.toDataURL('image/png'), false);
                }
            }, 'image/png');
        } else {
            triggerDownload(canvas.toDataURL('image/png'), false);
        }
    },
});

/* ---------- Flat Gooey Metaball Navbar (flush with header, zero 3D embossing) ---------- */
const NIMBUS_PAD = 12;
const NIMBUS_VERT = 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';
const NIMBUS_FRAG = `precision highp float;
uniform vec2 uRes;uniform float uDpr;
uniform vec4 uBlob[6];uniform float uSy[6];uniform float uDark;
float sdCap(vec2 p,vec4 B,float sy){p-=B.xy;p.y/=sy;p.x=max(abs(p.x)-B.z,0.);return(length(p)-B.w)*min(1.,sy);}
float smin(float a,float b,float k){float h=clamp(.5+.5*(b-a)/k,0.,1.);return mix(b,a,h)-k*h*(1.-h);}
float dropD(vec2 p){float d=1e4;for(int i=0;i<6;i++){if(uBlob[i].w>.5){d=smin(d,sdCap(p,uBlob[i],uSy[i]),13.);}}return d;}
void main(){
 vec2 p=vec2(gl_FragCoord.x,uRes.y*uDpr-gl_FragCoord.y)/uDpr;
 float dd=dropD(p);
 float a=smoothstep(.8,-.8,dd);
 vec3 col=mix(vec3(.3569,.1961,.9412),vec3(.6549,.5451,.9804),uDark);
 gl_FragColor=vec4(col*a,a);
}`;

const initNimbusGL = (canvas) => {
    const gl = canvas.getContext('webgl', { premultipliedAlpha: true, alpha: true, antialias: true });
    if (!gl) return null;
    const sh = (type, src) => {
        const s = gl.createShader(type);
        if (!s) return null;
        gl.shaderSource(s, src);
        gl.compileShader(s);
        return gl.getShaderParameter(s, gl.COMPILE_STATUS) ? s : null;
    };
    const vs = sh(gl.VERTEX_SHADER, NIMBUS_VERT);
    const fs = sh(gl.FRAGMENT_SHADER, NIMBUS_FRAG);
    if (!vs || !fs) return null;
    const p = gl.createProgram();
    if (!p) return null;
    gl.attachShader(p, vs);
    gl.attachShader(p, fs);
    gl.linkProgram(p);
    if (!gl.getProgramParameter(p, gl.LINK_STATUS)) return null;
    gl.useProgram(p);
    const buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const loc = gl.getAttribLocation(p, 'a');
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
    const u = {};
    for (const n of ['uRes', 'uDpr', 'uBlob', 'uSy', 'uDark']) {
        u[n] = gl.getUniformLocation(p, n);
    }
    return { gl, u };
};

const createLiquidNavbar = (cfg = {}) => ({
    items: cfg.items || [],
    current: typeof cfg.initialActive === 'number' ? cfg.initialActive : 0,
    glMode: 'on',
    tone: 'light',
    _navEl: null,
    _canvasEl: null,
    _dropEl: null,
    _st: null,
    _navAbort: null,
    _cleanups: [],

    init() {
        const navRoot = this.$el;
        this._navEl = navRoot;
        this._canvasEl = this.$refs.waterCanvas || null;
        this._dropEl = this.$refs.fallbackDrop || null;

        const isDark = document.documentElement.classList.contains('dark');
        this.tone = isDark ? 'dark' : 'light';

        const s = {
            a: { x: 0, v: 0 },
            b: { x: 0, v: 0 },
            sy: { s: 1, v: 0 },
            lead: 0,
            lagFrom: 0,
            sats: [],
            t: { x: 0, cy: 0, q: 0, r: 22 },
            q: 0,
            centers: [],
            moving: false,
            split: false,
            ready: false,
            w: 0,
            h: 0,
            visible: true,
            reduce: !!window.matchMedia?.('(prefers-reduced-motion: reduce)').matches,
            raf: 0,
            last: 0,
            dark: isDark ? 1 : 0,
            glc: null,
        };
        this._st = s;

        const cv = this._canvasEl;
        s.glc = cv ? initNimbusGL(cv) : null;
        if (!s.glc) {
            this.glMode = 'off';
        }

        const onLost = (e) => {
            e.preventDefault();
            s.glc = null;
            this.glMode = 'off';
        };
        if (cv) {
            cv.addEventListener('webglcontextlost', onLost);
            this._cleanups.push(() => cv.removeEventListener('webglcontextlost', onLost));
        }

        const io = new IntersectionObserver(([entry]) => {
            s.visible = entry.isIntersecting;
            if (s.visible) this.loop();
        });
        io.observe(navRoot);
        this._cleanups.push(() => io.disconnect());

        const onVis = () => {
            s.visible = document.visibilityState === 'visible';
            if (s.visible) this.loop();
        };
        document.addEventListener('visibilitychange', onVis);
        this._cleanups.push(() => document.removeEventListener('visibilitychange', onVis));

        let lastW = -1;
        const ro = new ResizeObserver(() => {
            const w = navRoot?.offsetWidth ?? 0;
            if (w !== lastW) {
                lastW = w;
                requestAnimationFrame(() => {
                    s.ready = false;
                    this.measure();
                });
            }
        });
        ro.observe(navRoot);
        this._cleanups.push(() => ro.disconnect());

        const mo = new MutationObserver(() => {
            const darkNow = document.documentElement.classList.contains('dark');
            this.tone = darkNow ? 'dark' : 'light';
            s.dark = darkNow ? 1 : 0;
            this.drawFrame();
        });
        mo.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        this._cleanups.push(() => mo.disconnect());

        const onExternalGo = (e) => {
            const detail = e.detail || {};
            if (typeof detail.index === 'number') {
                this.select(detail.index, detail.href || this.items[detail.index]?.href, true, !!detail.scrollReader);
            }
        };
        window.addEventListener('liquid-nav-go', onExternalGo);
        this._cleanups.push(() => window.removeEventListener('liquid-nav-go', onExternalGo));

        const normPath = (p) => p.replace(/\/index\.html$/, '').replace(/\/+$/, '') || '/';

        const onPopState = () => {
            const path = normPath(window.location.pathname);
            const idx = this.items.findIndex((it) => {
                try {
                    const p = normPath(new URL(it.href, window.location.origin).pathname);
                    return p === path;
                } catch (_) {
                    return false;
                }
            });
            if (idx >= 0) {
                this.select(idx, window.location.href, false, false);
            }
        };
        window.addEventListener('popstate', onPopState);
        this._cleanups.push(() => window.removeEventListener('popstate', onPopState));

        this.$nextTick(() => {
            this.measure();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => {
                    s.ready = false;
                    this.measure();
                });
            }
        });
    },

    destroy() {
        if (this._st?.raf) {
            cancelAnimationFrame(this._st.raf);
            this._st.raf = 0;
        }
        this._cleanups.forEach((fn) => fn());
        this._cleanups = [];
    },

    getItemEls() {
        return this._navEl ? Array.from(this._navEl.querySelectorAll('.nimbus-item')) : [];
    },

    getItemEl(i) {
        return this.getItemEls()[i] || null;
    },

    getIconEl(i) {
        const item = this.getItemEl(i);
        return item ? item.querySelector('.nv-ico') : null;
    },

    updateCoveredItems() {
        const s = this._st;
        if (!s || !this._navEl) return;
        const halfSpan = s.q + s.t.r * 0.55;
        const minX = Math.min(s.a.x, s.b.x) - halfSpan;
        const maxX = Math.max(s.a.x, s.b.x) + halfSpan;
        const els = this.getItemEls();
        els.forEach((el, idx) => {
            const cx = s.centers[idx] ?? (NIMBUS_PAD + el.offsetLeft + el.offsetWidth / 2);
            const covered = !s.moving ? idx === this.current : (cx >= minX && cx <= maxX);
            el.dataset.covered = covered ? 'true' : 'false';
        });
    },

    onKeyDown(e) {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.preventDefault();
        const len = this.items.length;
        if (!len) return;
        const n = (this.current + (e.key === 'ArrowRight' ? 1 : -1) + len) % len;
        this.select(n, this.items[n]?.href, true, false);
        this.getItemEl(n)?.focus();
    },

    onItemClick(e, i) {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || (typeof e.button === 'number' && e.button !== 0)) {
            return;
        }
        e.preventDefault();
        this.select(i, this.items[i]?.href, true, false);
    },

    select(i, targetHref, pushHistory = true, scrollReader = false) {
        const s = this._st;
        if (!s) return;

        const kind = this.items[i]?.fx || 'pop';
        const ico = this.getIconEl(i);
        if (ico && kind !== 'none') {
            ico.removeAttribute('data-fx');
            void ico.offsetWidth;
            ico.setAttribute('data-fx', kind);
        }

        const changed = i !== this.current;
        this.current = i;
        this.$nextTick(() => this.measure());

        if (targetHref) {
            this.swapIssueContent(targetHref, pushHistory, scrollReader, changed);
        }
    },

    async swapIssueContent(rawHref, pushHistory, scrollReader, changed) {
        let urlObj;
        try {
            urlObj = new URL(rawHref, window.location.origin);
        } catch (_) {
            window.location.href = rawHref;
            return;
        }

        const norm = (p) => p.replace(/\/index\.html$/, '').replace(/\/+$/, '') || '/';
        const currentPath = norm(window.location.pathname);
        const nextPath = norm(urlObj.pathname);

        if (!changed && currentPath === nextPath) {
            if (scrollReader || urlObj.hash === '#magazine-reader') {
                document.getElementById('magazine-reader')?.scrollIntoView({ behavior: 'smooth' });
            }
            return;
        }

        if (this._navAbort) {
            this._navAbort.abort();
        }
        const ctrl = new AbortController();
        this._navAbort = ctrl;

        try {
            const resp = await fetch(urlObj.pathname + urlObj.search, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
                signal: ctrl.signal,
            });
            if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
            const html = await resp.text();
            if (ctrl.signal.aborted) return;

            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newMain = doc.getElementById('main-content');
            const mainEl = document.getElementById('main-content');
            if (!newMain || !mainEl) {
                window.location.href = rawHref;
                return;
            }

            if (typeof window !== 'undefined' && window.speechSynthesis) {
                window.speechSynthesis.cancel();
            }
            if (window.Alpine?.destroyTree) {
                Array.from(mainEl.children).forEach((ch) => window.Alpine.destroyTree(ch));
            }
            mainEl.innerHTML = newMain.innerHTML;
            if (window.Alpine?.initTree) {
                Array.from(mainEl.children).forEach((ch) => window.Alpine.initTree(ch));
            }

            if (doc.title) {
                document.title = doc.title;
            }
            const newLoc = doc.getElementById('arkiva-static-locale-link');
            const curLoc = document.getElementById('arkiva-static-locale-link');
            if (newLoc && curLoc && newLoc.getAttribute('href')) {
                curLoc.setAttribute('href', newLoc.getAttribute('href'));
            }
            if (pushHistory && (currentPath !== nextPath || window.location.hash !== urlObj.hash)) {
                window.history.pushState({ issueIndex: this.current }, '', urlObj.pathname + urlObj.search + urlObj.hash);
            }

            if (scrollReader || urlObj.hash === '#magazine-reader') {
                setTimeout(() => {
                    document.getElementById('magazine-reader')?.scrollIntoView({ behavior: 'smooth' });
                }, 60);
            }
        } catch (err) {
            if (err && err.name === 'AbortError') return;
            window.location.href = rawHref;
        }
    },

    measure() {
        const s = this._st;
        const nav = this._navEl;
        const els = this.getItemEls();
        const el = els[this.current];
        if (!s || !nav || !el) return;

        s.w = nav.offsetWidth;
        s.h = nav.offsetHeight;
        if (!s.w || !s.h) return;

        s.centers = els.map((itemEl) => NIMBUS_PAD + itemEl.offsetLeft + itemEl.offsetWidth / 2);

        const T = s.t;
        T.r = el.offsetHeight / 2;
        T.q = Math.max(0, el.offsetWidth / 2 - T.r);
        T.cy = NIMBUS_PAD + el.offsetTop + el.offsetHeight / 2;
        const nx = NIMBUS_PAD + el.offsetLeft + el.offsetWidth / 2;

        if (!s.ready) {
            s.a.x = s.b.x = nx;
            s.q = T.q;
            s.ready = true;
        } else if (Math.abs(nx - T.x) > 0.5) {
            s.lead = Math.abs(nx - s.a.x) <= Math.abs(nx - s.b.x) ? 0 : 1;
            s.lagFrom = performance.now() + 70;
            s.moving = true;
            s.split = false;
        }
        T.x = nx;

        const cv = this._canvasEl;
        if (cv) {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const W = s.w + NIMBUS_PAD * 2;
            const Hh = s.h + NIMBUS_PAD * 2;
            if (cv.width !== Math.round(W * dpr) || cv.height !== Math.round(Hh * dpr)) {
                cv.width = Math.round(W * dpr);
                cv.height = Math.round(Hh * dpr);
                cv.style.width = `${W}px`;
                cv.style.height = `${Hh}px`;
            }
        }
        this.updateCoveredItems();
        this.drawFrame();
        if (this._navEl) {
            this._navEl.dataset.ready = 'true';
        }
        if (s.moving) this.loop();
    },

    stepPhysics(dt, now) {
        const s = this._st;
        const T = s.t;
        s.q += (T.q - s.q) * Math.min(1, dt * 12);
        const bodies = [s.a, s.b];
        let still = true;

        if (s.reduce) {
            s.a.x = s.b.x = T.x;
            s.a.v = s.b.v = 0;
            s.sy.s = 1;
            s.sats = [];
        } else {
            bodies.forEach((B, idx) => {
                const lead = idx === s.lead;
                const k = lead ? 210 : 72;
                const c = lead ? 25 : 13;
                const f = !lead && now < s.lagFrom ? 0.08 : 1;
                B.v += (k * (T.x - B.x) - c * B.v) * dt * f;
                B.x += B.v * dt;
                const lo = NIMBUS_PAD + s.q + T.r - 2;
                const hi = NIMBUS_PAD + s.w - s.q - T.r + 2;
                if (B.x < lo || B.x > hi) {
                    s.sy.v -= Math.min(Math.abs(B.v), 900) * 0.0016;
                    B.x = Math.max(lo, Math.min(hi, B.x));
                    B.v *= -0.25;
                }
                if (Math.abs(T.x - B.x) > 0.3 || Math.abs(B.v) > 3) still = false;
            });

            const L = bodies[s.lead];
            const syT = 1 - 0.18 * Math.min(Math.abs(L.v) / 1500, 1);
            s.sy.v += (280 * (syT - s.sy.s) - 9 * s.sy.v) * dt;
            s.sy.s += s.sy.v * dt;
            if (Math.abs(s.sy.s - 1) > 0.002 || Math.abs(s.sy.v) > 0.02) still = false;

            const sep = Math.abs(s.a.x - s.b.x);
            const r = T.r * (1 - 0.3 * Math.min(sep / (2 * (T.q + T.r) || 1), 1));
            if (!s.split && s.moving && sep - 2 * T.q - 2 * r > -6) {
                s.split = true;
                const lo = bodies[1 - s.lead];
                const hi = bodies[s.lead];
                [0.3, 0.5, 0.72].forEach((t, j) => {
                    s.sats.push({
                        x: lo.x + (hi.x - lo.x) * t + (Math.random() - 0.5) * 6,
                        y: T.cy + (Math.random() - 0.5) * 8,
                        vx: (lo.v + hi.v) * 0.45,
                        vy: (Math.random() - 0.5) * 50,
                        r: 4.5 + Math.random() * 2.5 - j * 0.5,
                        k: 75 + Math.random() * 90,
                    });
                });
            }

            s.sats = s.sats.filter((d) => {
                d.vx += (d.k * (T.x - d.x) - 9 * d.vx) * dt;
                d.vy += (90 * (T.cy - d.y) - 7 * d.vy) * dt;
                d.x += d.vx * dt;
                d.y += d.vy * dt;
                d.x = Math.max(NIMBUS_PAD + 4 + d.r, Math.min(NIMBUS_PAD + s.w - 4 - d.r, d.x));
                d.y = Math.max(T.cy - T.r + d.r, Math.min(T.cy + T.r - d.r, d.y));
                if (Math.abs(T.x - d.x) < T.q + T.r * 0.5) d.r -= dt * 26;
                return d.r > 0.6;
            });
            if (s.sats.length) still = false;
        }

        if (s.moving && still) {
            s.moving = false;
            s.a.x = s.b.x = T.x;
            s.q = T.q;
            s.sy.s = 1;
        }
        this.updateCoveredItems();
    },

    drawFrame() {
        const s = this._st;
        if (!s || !s.w || !s.h) return;
        const T = s.t;
        const sep = Math.abs(s.a.x - s.b.x);
        const thin = Math.min(sep / (2 * (s.q + T.r) || 1), 1);
        const r = T.r * (1 - 0.3 * thin);

        if (s.glc) {
            const { gl: g, u } = s.glc;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            g.viewport(0, 0, g.drawingBufferWidth, g.drawingBufferHeight);
            g.uniform2f(u.uRes, s.w + NIMBUS_PAD * 2, s.h + NIMBUS_PAD * 2);
            g.uniform1f(u.uDpr, dpr);
            const blobs = new Float32Array(24);
            const sy = new Float32Array(6).fill(1);
            const head = s.lead === 0 ? s.a : s.b;
            const tail = s.lead === 0 ? s.b : s.a;
            blobs.set([
                head.x, T.cy, s.q * (1 - 0.25 * thin), T.r * (1 - 0.12 * thin),
                tail.x, T.cy, s.q * (1 - 0.8 * thin), T.r * (1 - 0.5 * thin),
            ], 0);
            sy[0] = sy[1] = s.sy.s;
            s.sats.slice(0, 4).forEach((d, idx) => blobs.set([d.x, d.y, 0, d.r], 8 + idx * 4));
            g.uniform4fv(u.uBlob, blobs);
            g.uniform1fv(u.uSy, sy);
            g.uniform1f(u.uDark, s.dark);
            g.clearColor(0, 0, 0, 0);
            g.clear(g.COLOR_BUFFER_BIT);
            g.drawArrays(g.TRIANGLES, 0, 3);
        } else if (this._dropEl) {
            const left = Math.min(s.a.x, s.b.x) - s.q - r - NIMBUS_PAD;
            const width = sep + 2 * (s.q + r);
            this._dropEl.style.width = `${width}px`;
            this._dropEl.style.transform = `translateX(${left}px) scaleY(${s.sy.s})`;
        }
    },

    loop() {
        const s = this._st;
        if (!s || s.raf) return;
        s.last = performance.now();
        const tick = (now) => {
            const dt = Math.min((now - s.last) / 1000, 1 / 30);
            s.last = now;
            this.stepPhysics(dt, now);
            this.drawFrame();
            if (s.visible && (s.moving || s.sats.length)) {
                s.raf = requestAnimationFrame(tick);
            } else {
                s.raf = 0;
            }
        };
        s.raf = requestAnimationFrame(tick);
    },
});

const createMagazineReader = (config = {}) => ({
    page: 1,
    totalPages: 5,
    showAllPages: false,
    correctKey: config.correctKey || {},
    quizAnswers: { q1: '', q2: '', q3: '', q4: '' },
    quizError: '',
    quizSubmitted: false,
    quizIncompleteMsg: config.quizIncompleteMsg || 'Please answer all 4 questions first to unlock this issue PNG Award.',
    ttsUnsupportedMsg: config.ttsUnsupportedMsg || 'Read aloud is not supported in this browser.',
    ttsUnavailableMsg: config.ttsUnavailableMsg || 'Voice playback is unavailable in this browser or device.',
    ttsEmptyMsg: config.ttsEmptyMsg || 'No readable text found on this page.',
    ttsSupported: typeof window !== 'undefined' && 'speechSynthesis' in window && typeof SpeechSynthesisUtterance !== 'undefined',
    ttsState: 'idle',
    ttsRate: 1,
    ttsIndex: 0,
    ttsTotal: 0,
    ttsError: '',
    _ttsQueue: [],
    _ttsToken: 0,
    _ttsActiveEl: null,
    _ttsDelayTimer: null,
    _onPageExit: null,
    _ttsForceLocalVoice: false,

    init() {
        this._onPageExit = () => this.stopReadAloud();
        window.addEventListener('beforeunload', this._onPageExit);
        window.addEventListener('pagehide', this._onPageExit);
        if (this.ttsSupported) {
            // Trigger async voice list loading in Chromium browsers
            try {
                window.speechSynthesis.getVoices();
            } catch (_) {}
        }
    },

    destroy() {
        this.stopReadAloud();
        if (this._onPageExit) {
            window.removeEventListener('beforeunload', this._onPageExit);
            window.removeEventListener('pagehide', this._onPageExit);
            this._onPageExit = null;
        }
    },

    setPage(n, scrollReader = true) {
        this.stopReadAloud();
        this.showAllPages = false;
        this.page = Math.max(1, Math.min(this.totalPages, n));
        if (scrollReader) {
            this.$nextTick(() => {
                document.getElementById('magazine-reader')?.scrollIntoView({ behavior: 'smooth' });
            });
        }
    },

    stepPage(delta) {
        if (this.showAllPages) return;
        this.setPage(this.page + delta, true);
    },

    printMagazine() {
        this.stopReadAloud();
        this.showAllPages = true;
        this.$nextTick(() => window.print());
    },

    submitQuiz() {
        if (!this.quizAnswers.q1 || !this.quizAnswers.q2 || !this.quizAnswers.q3 || !this.quizAnswers.q4) {
            this.quizError = this.quizIncompleteMsg;
            return;
        }
        this.quizError = '';
        this.quizSubmitted = true;
    },

    resetQuiz() {
        this.quizAnswers = { q1: '', q2: '', q3: '', q4: '' };
        this.quizError = '';
        this.quizSubmitted = false;
    },

    quizScore() {
        let s = 0;
        if (this.quizAnswers.q1 === this.correctKey.q1) s++;
        if (this.quizAnswers.q2 === this.correctKey.q2) s++;
        if (this.quizAnswers.q3 === this.correctKey.q3) s++;
        if (this.quizAnswers.q4 === this.correctKey.q4) s++;
        return s;
    },

    _clearTtsHighlight() {
        if (this._ttsActiveEl) {
            this._ttsActiveEl.removeAttribute('data-tts-active');
            this._ttsActiveEl = null;
        }
    },

    _pickTtsVoice(langPrefix, localOnly = false) {
        const voices = window.speechSynthesis?.getVoices?.() || [];
        if (!voices.length) return null;
        const matching = voices.filter((v) => {
            if (!(v.lang || '').toLowerCase().startsWith(langPrefix)) return false;
            return localOnly ? v.localService === true : true;
        });
        if (!matching.length) return null;
        const preferred = matching.find((v) => /natural|google|microsoft|neural|samantha|gadis|ardi|aria|jenny/i.test(v.name));
        return preferred || matching[0];
    },

    _collectReadableChunks() {
        const reader = document.getElementById('magazine-reader');
        if (!reader) return [];
        const visiblePages = Array.from(reader.querySelectorAll('article.mag-page')).filter((el) => el.offsetParent !== null);
        const selector = 'h2, h3, h4, p, li, dt, dd, blockquote, td';
        const chunks = [];

        visiblePages.forEach((article) => {
            const nodes = Array.from(article.querySelectorAll(selector));
            nodes.forEach((el) => {
                if (el.offsetParent === null) return;
                if (el.closest('.no-print, button, input, select, textarea, label, [aria-hidden="true"], [data-tts-skip]')) return;
                // Avoid double-reading container elements that hold nested readable blocks
                if (el.querySelector('h2, h3, h4, p, li, dt, dd, blockquote')) return;

                const raw = (el.innerText || el.textContent || '')
                    .replace(/\s+/g, ' ')
                    .replace(/\s*·\s*/g, ', ')
                    .trim();
                if (raw.length < 3 || /^[\d\s/%.,+-]+$/.test(raw)) return;

                // Split long paragraphs at sentence boundaries to prevent Chrome's 15s speech cutoff bug
                if (raw.length > 210) {
                    const sentences = raw.split(/(?<=[.!?])\s+/).map((s) => s.trim()).filter(Boolean);
                    sentences.forEach((sentence) => chunks.push({ el, text: sentence }));
                } else {
                    chunks.push({ el, text: raw });
                }
            });
        });

        return chunks;
    },

    _speakCurrentChunk(delayMs = 0, retriedFallback = false) {
        if (!this.ttsSupported) return;
        const synth = window.speechSynthesis;
        const token = ++this._ttsToken;

        if (this._ttsDelayTimer) {
            clearTimeout(this._ttsDelayTimer);
            this._ttsDelayTimer = null;
        }

        if (this.ttsIndex < 0 || this.ttsIndex >= this._ttsQueue.length) {
            this.stopReadAloud();
            return;
        }

        const item = this._ttsQueue[this.ttsIndex];
        this._clearTtsHighlight();
        if (item.el && item.el.isConnected) {
            item.el.setAttribute('data-tts-active', 'true');
            this._ttsActiveEl = item.el;
            const rect = item.el.getBoundingClientRect();
            const outOfView = rect.top < 100 || rect.bottom > window.innerHeight - 110;
            if (outOfView) {
                item.el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        const docLang = (document.documentElement.lang || 'en').toLowerCase();
        const langPrefix = docLang.startsWith('id') ? 'id' : 'en';
        const utterance = new SpeechSynthesisUtterance(item.text);
        utterance.lang = langPrefix === 'id' ? 'id-ID' : 'en-US';
        utterance.rate = this.ttsRate;
        const voice = retriedFallback
            ? this._pickTtsVoice(langPrefix, true)
            : this._pickTtsVoice(langPrefix, this._ttsForceLocalVoice);
        if (voice) {
            utterance.voice = voice;
        }

        let started = false;
        let launchTs = 0;

        utterance.onstart = () => {
            if (token === this._ttsToken) {
                started = true;
            }
        };

        utterance.onend = () => {
            if (token !== this._ttsToken || this.ttsState !== 'playing') return;
            // Guard against browsers with no active TTS engine that fire instant silent onend
            const elapsed = launchTs ? performance.now() - launchTs : 999;
            if (!started && elapsed < 80 && item.text.length > 15) {
                this.stopReadAloud(this.ttsUnavailableMsg);
                return;
            }
            this.ttsIndex += 1;
            if (this.ttsIndex < this._ttsQueue.length) {
                this._speakCurrentChunk(0, false);
            } else {
                this.stopReadAloud();
            }
        };

        utterance.onerror = (event) => {
            if (token !== this._ttsToken) return;
            if (event && (event.error === 'canceled' || event.error === 'interrupted')) return;
            // Retry once with local offline OS voice if an online voice failed (e.g., offline classroom Wi-Fi)
            if (!retriedFallback && voice && voice.localService === false) {
                this._ttsForceLocalVoice = true;
                this._speakCurrentChunk(40, true);
                return;
            }
            this.stopReadAloud(this.ttsUnavailableMsg);
        };

        const launch = () => {
            if (token !== this._ttsToken || this.ttsState !== 'playing') return;
            launchTs = performance.now();
            try {
                synth.speak(utterance);
            } catch (_) {
                this.stopReadAloud(this.ttsUnavailableMsg);
            }
        };

        if (delayMs > 0) {
            this._ttsDelayTimer = setTimeout(launch, delayMs);
        } else {
            launch();
        }
    },

    toggleReadAloud() {
        this.ttsError = '';
        if (!this.ttsSupported) {
            this.ttsError = this.ttsUnsupportedMsg;
            return;
        }

        const synth = window.speechSynthesis;

        if (this.ttsState === 'playing') {
            this._ttsToken++;
            if (this._ttsDelayTimer) {
                clearTimeout(this._ttsDelayTimer);
                this._ttsDelayTimer = null;
            }
            synth.cancel();
            this.ttsState = 'paused';
            return;
        }

        if (this.ttsState === 'paused' && this._ttsQueue.length > 0) {
            this.ttsState = 'playing';
            this._speakCurrentChunk(40);
            return;
        }

        const chunks = this._collectReadableChunks();
        if (!chunks.length) {
            this.ttsError = this.ttsEmptyMsg;
            return;
        }

        const wasSpeaking = synth.speaking || synth.pending;
        if (wasSpeaking) {
            synth.cancel();
        }
        this._ttsQueue = chunks;
        this.ttsTotal = chunks.length;
        this.ttsIndex = 0;
        this.ttsState = 'playing';
        this._speakCurrentChunk(wasSpeaking ? 50 : 0);
    },

    cycleTtsRate() {
        const rates = [1, 1.2, 0.85];
        const nextIdx = (rates.indexOf(this.ttsRate) + 1) % rates.length;
        this.ttsRate = rates[nextIdx];
        if (this.ttsState === 'playing') {
            window.speechSynthesis?.cancel();
            this._speakCurrentChunk(45);
        }
    },

    stopReadAloud(errorMessage = '') {
        this._ttsToken++;
        if (this._ttsDelayTimer) {
            clearTimeout(this._ttsDelayTimer);
            this._ttsDelayTimer = null;
        }
        if (this.ttsSupported) {
            try {
                window.speechSynthesis.cancel();
            } catch (_) {}
        }
        this._clearTtsHighlight();
        this._ttsQueue = [];
        this.ttsState = 'idle';
        this.ttsIndex = 0;
        this.ttsTotal = 0;
        this.ttsError = errorMessage;
    },
});

if (typeof window !== 'undefined') {
    window.createStackedCarousel = createStackedCarousel;
    window.createLiquidNavbar = createLiquidNavbar;
    window.createMagazineReader = createMagazineReader;
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('stackedCarousel', createStackedCarousel);
        window.Alpine.data('stageAwardCard', createStageAwardCard);
        window.Alpine.data('liquidNavbar', createLiquidNavbar);
        window.Alpine.data('magazineReader', createMagazineReader);
    });
    if (window.Alpine) {
        window.Alpine.data('stageAwardCard', createStageAwardCard);
        window.Alpine.data('stackedCarousel', createStackedCarousel);
        window.Alpine.data('liquidNavbar', createLiquidNavbar);
        window.Alpine.data('magazineReader', createMagazineReader);
    }
}
