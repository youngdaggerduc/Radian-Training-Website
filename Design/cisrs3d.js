/* ============================================================================
   cisrs3d.js — Radian H.A. Limited
   A complete, code-compliant INDEPENDENT TIED SCAFFOLD erected against a
   building façade — the hero diagram for the CISRS OTS page.

   Deliberately different from the free-standing tower on the home page: this
   one is a full working scaffold tied to a structure, boarded out at every
   lift, with the complete bracing and edge-protection system you would be
   assessed on.

   Compliance basis — BS EN 12811-1, TG20:21, NASC SG4, Work at Height Regs 2005:
     • Two rows of standards on base plates + timber sole boards
     • 3 working bays (2.1 m) + 1 ladder access bay; 4 lifts at 2.0 m
     • 5-board working platform (≈1.2 m) boarded at EVERY lift
     • Double guard rail (950 / 470 mm) + 150 mm toe board to every open edge,
       with end returns; inner edge omitted (≤300 mm gap to the structure)
     • Continuous façade (sway) bracing base-to-top across the whole elevation
     • Ledger (transverse) bracing on the end and intermediate frames
     • Plan bracing at base and top lift
     • Ties to the structure on a regular 4 m (V) × ~4 m (H) pattern
     • Ladder access bay: rails + rungs, extended 1 m above the top landing

   Usage:  window.createCISRSScaffold3D({ container });
   Requires globals: THREE (r128), gsap — same CDN set as scaffold3d.js
============================================================================ */
(function () {
  'use strict';

  const ORANGE  = 0xe8890a;
  const STEEL   = 0x9fb4d0;
  const STEEL_D = 0x6a7f9e;
  const WOOD    = 0xc8a058;
  const COUPLER = 0x3d4a5c;
  const HI_VIS  = 0xe8c40a;   // hi-vis yellow guard rail
  const TIE_COL = 0x60b4ff;   // blue tie tubes

  const INFO = {
    standard:   { label: 'Standard',            tag: 'Vertical · 48.3 mm O/D',        desc: 'The primary vertical load-bearing tube. Two rows — inner and outer — carry the whole structure down to the foundations. Plumb to within 1:200, joints sleeve-coupled and staggered between adjacent standards.',                      tip: 'A bent or dented standard is condemned — never heat or hammer it straight.' },
    ledger:     { label: 'Ledger',              tag: 'Longitudinal · load-bearing',   desc: 'Horizontal tube connecting standards along each row at every lift. Sets the lift height and ties the elevation together. Fixed with right-angle (load-bearing) couplers torqued to 50 Nm.',                                          tip: 'Ledger couplers are structural — proof-test to 65 Nm at every inspection.' },
    transom:    { label: 'Transom',             tag: 'Transverse · board support',    desc: 'Spans inner to outer row to carry the boards. Main transoms sit at the standards; intermediate transoms keep board support centres within 1.2 m for 38 mm boards.',                                                          tip: 'Every board end must land on a transom — no unsupported overhangs.' },
    board:      { label: 'Working platform',    tag: '5 boards · 225 × 38 mm',        desc: 'Graded softwood boards, minimum 600 mm (3 boards) for a working platform — boarded here to a full 5-board width. Boards overhang their end transom by 50–150 mm and butt with gaps under 25 mm.',                              tip: 'Condemn any board that is split, painted, or has lost an end band.' },
    guardrail:  { label: 'Guard rail',          tag: 'Edge protection · WAHR 2005',   desc: 'Principal rail at 950 mm with an intermediate rail so no unprotected gap exceeds 470 mm. Fitted to every open edge and returned around the ends. Must resist a 0.9 kN outward point load.',                                       tip: 'Re-fit guard rails immediately after passing materials through — never leave the edge open.' },
    toeboard:   { label: 'Toe board',           tag: '150 mm min · dropped objects',  desc: 'Upstand at every open platform edge, minimum 150 mm high, stopping tools and debris from being kicked off onto people below. Returned around the ends with the guard rails.',                                              tip: 'An unfaced edge plus a dropped scaffold spanner from 8 m is a fatality.' },
    facebrace:  { label: 'Façade brace',        tag: 'Sway brace · TG20',             desc: 'Continuous diagonal on the outer face running base-to-top across the elevation. Resists longitudinal sway and racking and stiffens the whole scaffold along its length. Repeated at set intervals on long runs.',           tip: 'Never strike a façade brace without first bracing the alternative load path.' },
    ledgerbrace:{ label: 'Ledger brace',        tag: 'Transverse brace · TG20',       desc: 'Diagonal in the transverse plane, zig-zagging up the end and intermediate frames between the inner and outer standards. Stops the scaffold folding sideways and squares the bays.',                                       tip: 'Transverse bracing is not optional on an independent scaffold — fit it to the end frames as a minimum.' },
    planbrace:  { label: 'Plan brace',          tag: 'Horizontal brace',              desc: 'Diagonal worked into the horizontal plane at the base and top lift. Distributes horizontal and wind loads and stops the rectangular plan deforming into a parallelogram.',                                                tip: 'Routinely forgotten — always fit plan bracing on scaffolds above two lifts.' },
    tie:        { label: 'Scaffold tie',        tag: 'Anchor · NASC SG4 / TG20',      desc: 'Anchors the scaffold to the permanent structure on a regular grid — here 4 m vertically by ~4 m horizontally. Resists the scaffold being pushed off the building and pulled into it. Tested for capacity on site.',         tip: 'Ties come out last — never remove a tie below a lift that is still standing.' },
    baseplate:  { label: 'Base plate & sole',   tag: 'Foundation · 150 × 150 mm',     desc: 'Each standard sits on a 150 mm steel base plate spreading the point load onto a graded timber sole board, which in turn spreads it onto firm, level ground.',                                                              tip: 'No founding on soft, frozen or made-up ground without an engineer’s design.' },
    coupler:    { label: 'Coupler',             tag: 'Fitting · 50 Nm',               desc: 'The right-angle (load-bearing) coupler joins ledger to standard at 90°, carrying the full design joint load. Inspected for distortion before use and torqued correctly.',                                                  tip: 'A slack coupler is as good as a missing one — a spanner check is part of every inspection.' },
    ladder:     { label: 'Ladder access bay',   tag: 'Safe access · BS EN 12811',     desc: 'A dedicated bay for getting on and off every lift. Rails secured top and bottom, rungs evenly spaced, and the stiles run at least 1 m above the top landing for a safe hand-hold at the step-off.',                       tip: 'Class 1 / EN 131 ladders only, tied at the top, pitched about 75° (1:4).' },
  };

  window.createCISRSScaffold3D = function (opts) {
    opts = opts || {};
    const container = opts.container;
    if (!container) return null;
    if (typeof THREE === 'undefined') {
      container.classList.add('s3d-nolib');
      return { destroy() {} };
    }

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const small   = window.innerWidth < 760;
    const tiny    = window.innerWidth < 480;

    // ── compliant dimensions (metres) ──────────────────────────────────────
    const BAY_W  = 2.1;          // bay length  (general-purpose duty)
    const BAY_D  = 1.2;          // platform width — 5 boards
    const LIFT_H = 2.0;          // lift height
    const TUBE_R = 0.055;        // 48.3 mm O/D, eased up for legibility
    const WORK_BAYS = small ? 2 : 3;
    const LIFTS     = small ? 3 : 4;
    const HAS_LADDER = !tiny;

    // ── scene / renderer ────────────────────────────────────────────────────
    const scene    = new THREE.Scene();
    const camera   = new THREE.PerspectiveCamera(40, 1, 0.1, 160);
    const renderer = new THREE.WebGLRenderer({ antialias: !tiny, alpha: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, small ? 1.6 : 2));
    renderer.setClearColor(0x000000, 0);
    renderer.outputEncoding  = THREE.sRGBEncoding;
    renderer.toneMapping     = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;
    container.appendChild(renderer.domElement);
    const cvs = renderer.domElement;
    cvs.style.display = 'block'; cvs.style.width = '100%'; cvs.style.height = '100%';
    cvs.style.cursor = 'grab';  cvs.style.touchAction = 'pan-y';
    cvs.style.opacity = '0';    cvs.style.transition = 'opacity 0.9s ease';
    requestAnimationFrame(() => { cvs.style.opacity = '1'; });

    // ── lights ────────────────────────────────────────────────────────────
    scene.add(new THREE.AmbientLight(0x6c84ad, 0.5));
    scene.add(new THREE.HemisphereLight(0x446090, 0x0a1220, 0.5));
    const key = new THREE.DirectionalLight(0xfff0d8, 1.4);
    key.position.set(9, 11, 6); scene.add(key);
    const rim = new THREE.DirectionalLight(0x5080d0, 0.8);
    rim.position.set(-8, 4, -5); scene.add(rim);
    const acc = new THREE.PointLight(ORANGE, 0.65, 36);
    acc.position.set(-3, 2, 7); scene.add(acc);

    // ── procedural environment cubemap (for steel reflections) ──────────────
    (function () {
      const faces = [];
      for (let i = 0; i < 6; i++) {
        const c = document.createElement('canvas'); c.width = c.height = 64;
        const g = c.getContext('2d');
        const gr = g.createLinearGradient(0, 0, 0, 64);
        if (i === 2)      { gr.addColorStop(0, '#42587a'); gr.addColorStop(1, '#243a5c'); }
        else if (i === 3) { gr.addColorStop(0, '#0a1422'); gr.addColorStop(1, '#050a0f'); }
        else              { gr.addColorStop(0, '#31466a'); gr.addColorStop(0.5, '#17273f'); gr.addColorStop(1, '#0a1628'); }
        g.fillStyle = gr; g.fillRect(0, 0, 64, 64);
        if (i === 0) {
          const r = g.createRadialGradient(32, 16, 2, 32, 16, 32);
          r.addColorStop(0, 'rgba(255,215,160,0.9)'); r.addColorStop(1, 'rgba(255,215,160,0)');
          g.fillStyle = r; g.fillRect(0, 0, 64, 64);
        }
        faces.push(c);
      }
      const tex = new THREE.CubeTexture(faces); tex.needsUpdate = true;
      scene.environment = tex;
    })();

    // ── materials ───────────────────────────────────────────────────────────
    const matSteel  = new THREE.MeshStandardMaterial({ color: STEEL,   metalness: 0.85, roughness: 0.28, envMapIntensity: 0.9 });
    const matSteelD = new THREE.MeshStandardMaterial({ color: STEEL_D, metalness: 0.8,  roughness: 0.45, envMapIntensity: 0.7 });
    const matWood   = new THREE.MeshStandardMaterial({ color: WOOD,    metalness: 0.04, roughness: 0.85 });
    const matOrange = new THREE.MeshStandardMaterial({ color: ORANGE,  metalness: 0.5,  roughness: 0.38, emissive: ORANGE, emissiveIntensity: 0.15 });
    const matYellow = new THREE.MeshStandardMaterial({ color: HI_VIS,  metalness: 0.4,  roughness: 0.5,  emissive: HI_VIS, emissiveIntensity: 0.1  });
    const matTie    = new THREE.MeshStandardMaterial({ color: TIE_COL, metalness: 0.6,  roughness: 0.4,  emissive: TIE_COL, emissiveIntensity: 0.12 });
    const matCoupl  = new THREE.MeshStandardMaterial({ color: COUPLER, metalness: 0.7,  roughness: 0.5 });

    // ── scene graph + build list ────────────────────────────────────────────
    const root = new THREE.Group(); scene.add(root);
    const pieces = [];        // pickable meshes
    const buildOrder = [];    // {mesh, order} — drives the assembly animation
    let order = 0;

    const radSeg = small ? 8 : 12;
    const tubeCache = {};
    function tubeGeo(len) {
      const k = len.toFixed(3);
      if (!tubeCache[k]) tubeCache[k] = new THREE.CylinderGeometry(TUBE_R, TUBE_R, len, radSeg, 1, false);
      return tubeCache[k];
    }
    const UP = new THREE.Vector3(0, 1, 0);
    const _a = new THREE.Vector3(), _b = new THREE.Vector3(), _d = new THREE.Vector3();

    function tube(ax, ay, az, bx, by, bz, mat, kind) {
      _a.set(ax, ay, az); _b.set(bx, by, bz);
      const len = _a.distanceTo(_b);
      if (len < 0.01) return null;
      const mesh = new THREE.Mesh(tubeGeo(len), mat.clone());
      mesh.position.copy(_a).add(_b).multiplyScalar(0.5);
      _d.copy(_b).sub(_a).normalize();
      mesh.quaternion.setFromUnitVectors(UP, _d);
      return reg(mesh, kind);
    }
    function box(w, h, d, mat, x, y, z, kind) {
      const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat.clone());
      mesh.position.set(x, y, z);
      return reg(mesh, kind);
    }
    function ring(x, y, z, kind) {
      const m = new THREE.Mesh(new THREE.TorusGeometry(0.115, 0.038, 6, 10), matCoupl.clone());
      m.position.set(x, y, z);
      return reg(m, kind);
    }
    function reg(mesh, kind) {
      if (!mesh) return null;
      mesh.userData.kind     = kind;
      mesh.userData.info     = INFO[kind] || null;
      mesh.userData.pickable = !!(INFO[kind] && kind !== 'coupler');
      buildOrder.push({ mesh, order });
      if (mesh.userData.pickable) pieces.push(mesh);
      root.add(mesh);
      return mesh;
    }

    // ── layout ──────────────────────────────────────────────────────────────
    const totalSpans = WORK_BAYS + (HAS_LADDER ? 1 : 0);
    const totalW = totalSpans * BAY_W;
    const totalH = LIFTS * LIFT_H;
    const x0   = -totalW / 2;
    const zOut = 0;             // outer (open) face
    const zIn  = -BAY_D;        // inner face — towards the building
    const zMid = (zOut + zIn) / 2;
    const y0   = -totalH / 2;   // base
    const wallZ = zIn - 0.30;   // building face, 300 mm clear of the inner row

    const colX = [];
    for (let i = 0; i <= totalSpans; i++) colX.push(x0 + i * BAY_W);

    // ── FOUNDATIONS ─────────────────────────────────────────────────────────
    order = 0;
    for (let i = 0; i <= totalSpans; i++) {
      const cx = colX[i];
      box(0.34, 0.10, 0.34, matOrange, cx, y0 - 0.05, zOut, 'baseplate');
      box(0.34, 0.10, 0.34, matOrange, cx, y0 - 0.05, zIn,  'baseplate');
      box(0.50, 0.045, 0.20, matWood,  cx, y0 - 0.12, zOut, 'baseplate');
      box(0.50, 0.045, 0.20, matWood,  cx, y0 - 0.12, zIn,  'baseplate');
    }

    // ── PER-LIFT FRAME + PLATFORM + EDGE PROTECTION ─────────────────────────
    const nBoard = small ? 3 : 5;
    const depth  = Math.abs(zIn - zOut);
    for (let l = 0; l < LIFTS; l++) {
      const yb = y0 + l * LIFT_H;
      const yt = yb + LIFT_H;
      const base = 10 + l * 30;

      // Standards — both rows, every column
      order = base;
      for (let i = 0; i <= totalSpans; i++) {
        tube(colX[i], yb, zOut, colX[i], yt, zOut, matSteel, 'standard');
        tube(colX[i], yb, zIn,  colX[i], yt, zIn,  matSteel, 'standard');
      }

      // Ledgers — both rows, at the top of the lift
      order = base + 2;
      for (let i = 0; i < totalSpans; i++) {
        tube(colX[i], yt, zOut, colX[i + 1], yt, zOut, matSteel, 'ledger');
        tube(colX[i], yt, zIn,  colX[i + 1], yt, zIn,  matSteel, 'ledger');
      }

      // Transoms — main at every standard + an intermediate mid-bay (board support)
      order = base + 4;
      for (let i = 0; i <= totalSpans; i++) tube(colX[i], yt, zOut, colX[i], yt, zIn, matSteelD, 'transom');
      for (let i = 0; i < totalSpans; i++) {
        const mx = (colX[i] + colX[i + 1]) / 2;
        tube(mx, yt, zOut, mx, yt, zIn, matSteelD, 'transom');
      }

      // Right-angle couplers at every node
      order = base + 5;
      for (let i = 0; i <= totalSpans; i++) { ring(colX[i], yt, zOut, 'coupler'); ring(colX[i], yt, zIn, 'coupler'); }

      // Working platform — boards across working bays only; ladder bay stays open
      order = base + 6;
      const workW = WORK_BAYS * BAY_W;
      const workX = x0 + workW / 2;
      const bd = depth / nBoard * 0.9;
      for (let b = 0; b < nBoard; b++) {
        const bz = zOut - (b + 0.5) * (depth / nBoard);
        box(workW * 0.99, 0.044, bd, matWood, workX, yt + 0.028, bz, 'board');
      }

      // Edge protection — guard-rail posts, double rail (outer + end returns), toe boards
      order = base + 8;
      const yMain = yt + 0.95, yMid = yt + 0.47, yToe = yt + 0.10, yPost = yt + 1.07;
      // posts: every outer column + the two inner end columns (to carry the returns)
      for (let i = 0; i <= totalSpans; i++) tube(colX[i], yt, zOut, colX[i], yPost, zOut, matSteel, 'standard');
      tube(colX[0], yt, zIn, colX[0], yPost, zIn, matSteel, 'standard');
      tube(colX[totalSpans], yt, zIn, colX[totalSpans], yPost, zIn, matSteel, 'standard');
      // outer face — main + intermediate, full length
      tube(colX[0], yMain, zOut, colX[totalSpans], yMain, zOut, matYellow, 'guardrail');
      tube(colX[0], yMid,  zOut, colX[totalSpans], yMid,  zOut, matSteelD, 'guardrail');
      // end returns — both ends, main + intermediate
      [0, totalSpans].forEach(i => {
        tube(colX[i], yMain, zOut, colX[i], yMain, zIn, matYellow, 'guardrail');
        tube(colX[i], yMid,  zOut, colX[i], yMid,  zIn, matSteelD, 'guardrail');
      });
      // toe boards — outer length + end returns
      box(workW * 0.99, 0.18, 0.04, matWood, workX, yToe, zOut + 0.05, 'toeboard');
      box(0.04, 0.18, depth * 0.95, matWood, colX[0] + 0.05, yToe, zMid, 'toeboard');
      box(0.04, 0.18, depth * 0.95, matWood, colX[totalSpans] - 0.05, yToe, zMid, 'toeboard');
    }

    // ── LEDGER (TRANSVERSE) BRACING — end & intermediate frames, full height ─
    order = 300;
    function transverseBrace(fx) {
      for (let l = 0; l < LIFTS; l++) {
        const yb = y0 + l * LIFT_H, yt = yb + LIFT_H;
        if (l % 2 === 0) tube(fx, yb, zOut, fx, yt, zIn,  matSteelD, 'ledgerbrace');
        else             tube(fx, yb, zIn,  fx, yt, zOut, matSteelD, 'ledgerbrace');
      }
    }
    transverseBrace(colX[0]);
    transverseBrace(colX[totalSpans]);
    if (WORK_BAYS < totalSpans) transverseBrace(colX[WORK_BAYS]); // frame at the ladder bay

    // ── FAÇADE (SWAY) BRACING — continuous diagonal, base to top, outer face ─
    order = 310;
    {
      const zB = zOut + 0.02;
      let idx = 0, dir = 1;
      for (let l = 0; l < LIFTS; l++) {
        const yb = y0 + l * LIFT_H, yt = yb + LIFT_H;
        tube(colX[idx], yb, zB, colX[idx + dir], yt, zB, matOrange, 'facebrace');
        idx += dir;
        if (idx <= 0 || idx >= totalSpans) dir = -dir;
      }
    }

    // ── PLAN BRACING — base + top lift, horizontal zig-zag ──────────────────
    order = 320;
    function planBrace(yy) {
      for (let i = 0; i < totalSpans; i++) {
        if (i % 2 === 0) tube(colX[i], yy, zOut, colX[i + 1], yy, zIn,  matSteelD, 'planbrace');
        else             tube(colX[i], yy, zIn,  colX[i + 1], yy, zOut, matSteelD, 'planbrace');
      }
    }
    planBrace(y0 + 0.12);
    planBrace(y0 + totalH - 0.12);

    // ── TIES TO THE STRUCTURE — 4 m vertical × ~4 m horizontal grid ─────────
    order = 330;
    for (let l = 1; l <= LIFTS; l += 2) {
      const yy = y0 + l * LIFT_H;
      for (let i = 0; i <= totalSpans; i += 2) {
        tube(colX[i], yy, zIn, colX[i], yy, wallZ, matTie, 'tie');
        box(0.16, 0.16, 0.06, matCoupl, colX[i], yy, wallZ, 'tie');
      }
    }

    // ── LADDER ACCESS BAY ───────────────────────────────────────────────────
    if (HAS_LADDER) {
      order = 340;
      const bx = (colX[WORK_BAYS] + colX[totalSpans]) / 2; // centre of the ladder bay
      const lW = 0.44;
      const lxL = bx - lW / 2, lxR = bx + lW / 2;
      tube(lxL, y0, zMid, lxL, y0 + totalH + 1.0, zMid, matSteel,  'ladder');
      tube(lxR, y0, zMid, lxR, y0 + totalH + 1.0, zMid, matSteel,  'ladder');
      const RUNG = 0.28;
      const n = Math.floor((totalH + 1.0) / RUNG);
      for (let r = 1; r <= n; r++) tube(lxL, y0 + r * RUNG, zMid, lxR, y0 + r * RUNG, zMid, matSteelD, 'ladder');
    }

    // capture base emissive for hover/select restore
    buildOrder.forEach(o => {
      const m = o.mesh.material;
      if (m && m.emissive) {
        o.mesh.userData.baseEmissiveHex = m.emissive.getHex();
        o.mesh.userData.baseEmissiveI   = m.emissiveIntensity || 0;
      }
    });

    // ── CAMERA FIT (scaffold only — wall added afterwards) ──────────────────
    const bbox = new THREE.Box3().setFromObject(root);
    const bsph = bbox.getBoundingSphere(new THREE.Sphere());
    const fd   = bsph.radius / Math.sin((camera.fov * Math.PI / 180) / 2);
    const cd   = fd * (small ? 1.18 : 1.0);
    camera.position.set(cd * 0.52, bsph.radius * 0.20, cd * 0.95);
    camera.lookAt(0, -0.2, 0);
    root.rotation.y = -0.5;  // open 3/4 onto the braced outer face

    // ── GROUND SHADOW DISC ──────────────────────────────────────────────────
    let groundMesh = null;
    (function () {
      const c = document.createElement('canvas'); c.width = c.height = 256;
      const g = c.getContext('2d');
      const r = g.createRadialGradient(128, 128, 10, 128, 128, 124);
      r.addColorStop(0, 'rgba(2,6,12,0.5)'); r.addColorStop(0.52, 'rgba(2,6,12,0.2)'); r.addColorStop(1, 'rgba(2,6,12,0)');
      g.fillStyle = r; g.fillRect(0, 0, 256, 256);
      g.strokeStyle = 'rgba(232,137,10,0.28)'; g.lineWidth = 1.5;
      g.beginPath(); g.arc(128, 128, 96, 0, Math.PI * 2); g.stroke();
      g.strokeStyle = 'rgba(138,164,200,0.12)';
      g.beginPath(); g.arc(128, 128, 115, 0, Math.PI * 2); g.stroke();
      for (let i = 0; i < 24; i++) {
        const a = (i / 24) * Math.PI * 2;
        g.strokeStyle = 'rgba(232,137,10,0.28)'; g.lineWidth = 1;
        g.beginPath();
        g.moveTo(128 + Math.cos(a) * 90, 128 + Math.sin(a) * 90);
        g.lineTo(128 + Math.cos(a) * 98, 128 + Math.sin(a) * 98);
        g.stroke();
      }
      groundMesh = new THREE.Mesh(
        new THREE.CircleGeometry(bsph.radius * 1.28, 48),
        new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c), transparent: true, opacity: 0, depthWrite: false })
      );
      groundMesh.rotation.x = -Math.PI / 2;
      groundMesh.position.y = y0 - 0.14;
      root.add(groundMesh);
    })();


    // ── DUST MOTES ──────────────────────────────────────────────────────────
    const dustN = small ? 45 : 95;
    const dustPos = new Float32Array(dustN * 3);
    for (let i = 0; i < dustN; i++) {
      const rad = bsph.radius * (0.5 + Math.random() * 1.1);
      const th  = Math.random() * Math.PI * 2;
      dustPos[i*3]   = Math.cos(th) * rad;
      dustPos[i*3+1] = (Math.random() - 0.35) * totalH * 1.2;
      dustPos[i*3+2] = Math.sin(th) * rad;
    }
    const dustGeo = new THREE.BufferGeometry();
    dustGeo.setAttribute('position', new THREE.BufferAttribute(dustPos, 3));
    const dustPts = new THREE.Points(dustGeo, new THREE.PointsMaterial({
      color: 0xffc070, size: 0.05, transparent: true, opacity: 0,
      blending: THREE.AdditiveBlending, depthWrite: false, sizeAttenuation: true,
    }));
    scene.add(dustPts);

    // ── WELD SPARKS ─────────────────────────────────────────────────────────
    const sparks = [];
    function sparkBurst(p) {
      if (reduced) return;
      const n = 9;
      const pos = new Float32Array(n * 3);
      const vel = [];
      for (let i = 0; i < n; i++) {
        pos[i*3] = p.x; pos[i*3+1] = p.y; pos[i*3+2] = p.z;
        vel.push(new THREE.Vector3((Math.random()-0.5)*2.5, Math.random()*2.1+0.5, (Math.random()-0.5)*2.5));
      }
      const geo = new THREE.BufferGeometry();
      geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
      const pts = new THREE.Points(geo, new THREE.PointsMaterial({
        color: 0xffd9a0, size: 0.07, transparent: true, opacity: 1,
        blending: THREE.AdditiveBlending, depthWrite: false,
      }));
      pts.userData = { vel, life: 0 };
      root.add(pts); sparks.push(pts);
    }
    function tickSparks(dt) {
      for (let i = sparks.length - 1; i >= 0; i--) {
        const s = sparks[i]; s.userData.life += dt;
        const k = s.userData.life / 0.55;
        const a = s.geometry.attributes.position;
        s.userData.vel.forEach((v, j) => {
          a.array[j*3] += v.x*dt; a.array[j*3+1] += v.y*dt; a.array[j*3+2] += v.z*dt;
          v.y -= 5.2 * dt;
        });
        a.needsUpdate = true;
        s.material.opacity = Math.max(0, 1 - k);
        if (k >= 1) { root.remove(s); s.geometry.dispose(); s.material.dispose(); sparks.splice(i, 1); }
      }
    }

    // ── ASSEMBLY ANIMATION ──────────────────────────────────────────────────
    let built = false;
    function playBuild() {
      if (built) return; built = true;
      const groups = {};
      buildOrder.forEach(o => { (groups[o.order] = groups[o.order] || []).push(o.mesh); });
      const keys = Object.keys(groups).map(Number).sort((a, b) => a - b);

      if (reduced || typeof gsap === 'undefined') {
        buildOrder.forEach(o => { o.mesh.scale.setScalar(1); o.mesh.material.opacity = 1; });
        if (groundMesh) groundMesh.material.opacity = 1;
        dustPts.material.opacity = 0.28;
        return;
      }
      if (groundMesh) gsap.to(groundMesh.material, { opacity: 1, duration: 1.4, ease: 'power2.out', delay: 0.2 });
      gsap.to(dustPts.material, { opacity: 0.28, duration: 2.2, ease: 'power1.out', delay: 0.6 });

      buildOrder.forEach(o => {
        o.mesh.material.transparent = true; o.mesh.material.opacity = 0;
        o.mesh.userData.ty = o.mesh.position.y;
        o.mesh.position.y += 1.2; o.mesh.scale.setScalar(0.01);
      });
      const tl = gsap.timeline({ delay: 0.25 });
      keys.forEach((k, gi) => {
        const meshes = groups[k];
        tl.to(meshes.map(m => m.scale), { x:1, y:1, z:1, duration:0.42, ease:'back.out(1.6)' }, gi * 0.085);
        meshes.forEach(m => {
          tl.to(m.position, { y: m.userData.ty, duration: 0.48, ease: 'power3.out' }, gi * 0.085);
          tl.to(m.material, { opacity: 1, duration: 0.34, ease: 'power1.out',
            onComplete: () => { if (m.userData.kind === 'board' || m.userData.kind === 'toeboard') m.material.transparent = false; }
          }, gi * 0.085);
        });
        if (gi % 2 === 1) {
          const m = meshes[Math.floor(Math.random() * meshes.length)];
          tl.add(() => sparkBurst(m.position), gi * 0.085 + 0.34);
        }
      });
    }

    // ── CONTROLS ────────────────────────────────────────────────────────────
    let dragging = false, lastX = 0, lastY = 0, velY = 0, velX = 0, moved = 0;
    let targetRotX = 0.1, curRotX = 0.1;
    let autoRotate = !reduced;
    let selected = null, hovered = null;

    function onDown(e) {
      dragging = true; velY = 0; velX = 0; moved = 0;
      lastX = (e.touches ? e.touches[0].clientX : e.clientX);
      lastY = (e.touches ? e.touches[0].clientY : e.clientY);
      cvs.style.cursor = 'grabbing';
    }
    function onMove(e) {
      const cx = (e.touches ? e.touches[0].clientX : e.clientX);
      const cy = (e.touches ? e.touches[0].clientY : e.clientY);
      if (!dragging) { updateHover(cx, cy); return; }
      const dx = cx - lastX, dy = cy - lastY;
      lastX = cx; lastY = cy; moved += Math.abs(dx) + Math.abs(dy);
      root.rotation.y += dx * 0.006;
      targetRotX = Math.max(-0.45, Math.min(0.55, targetRotX + dy * 0.004));
      velY = dx * 0.006; velX = dy * 0.004;
    }
    function onUp(e) {
      cvs.style.cursor = 'grab';
      if (moved < 6) {
        const cx = (e.changedTouches ? e.changedTouches[0].clientX : e.clientX);
        const cy = (e.changedTouches ? e.changedTouches[0].clientY : e.clientY);
        trySelect(cx, cy);
      }
      dragging = false;
    }

    const rayc = new THREE.Raycaster(), ndc = new THREE.Vector2();
    function getHit(cx, cy) {
      const r = cvs.getBoundingClientRect();
      ndc.x =  ((cx - r.left) / r.width)  * 2 - 1;
      ndc.y = -((cy - r.top)  / r.height) * 2 + 1;
      rayc.setFromCamera(ndc, camera);
      const hits = rayc.intersectObjects(pieces, false);
      return hits.length ? hits[0].object : null;
    }
    function setEmissive(mesh, hex, intensity) {
      if (!mesh || !mesh.material || !mesh.material.emissive) return;
      mesh.material.emissive.setHex(hex);
      mesh.material.emissiveIntensity = intensity;
    }
    function updateHover(cx, cy) {
      const h = getHit(cx, cy);
      cvs.style.cursor = h ? 'pointer' : 'grab';
      if (hovered && hovered !== selected) setEmissive(hovered, hovered.userData.baseEmissiveHex || 0, hovered.userData.baseEmissiveI || 0);
      hovered = h;
      if (h && h !== selected) setEmissive(h, 0xe8890a, 0.55);
    }
    function trySelect(cx, cy) {
      const hit = getHit(cx, cy);
      if (!hit) { deselect(); return; }
      if (selected === hit) { deselect(); return; }
      deselect();
      selected = hit;
      setEmissive(hit, 0xff9e20, 0.9);
      showCard(hit);
      autoRotate = false;
    }
    function deselect() {
      if (selected) {
        setEmissive(selected, selected.userData.baseEmissiveHex || 0, selected.userData.baseEmissiveI || 0);
        selected = null;
      }
      hideCard();
      autoRotate = !reduced;
    }

    // ── INFO CARD (reuses the .s3d-card styling from cisrs.css) ──────────────
    let cardEl = null;
    function ensureCard() {
      if (cardEl) return;
      cardEl = document.createElement('div');
      cardEl.className = 's3d-card';
      container.style.position = 'relative';
      container.appendChild(cardEl);
      cardEl.addEventListener('click', e => { if (e.target.closest('.s3d-card-x')) deselect(); });
    }
    function showCard(mesh) {
      const info = mesh.userData.info; if (!info) return;
      ensureCard();
      cardEl.innerHTML =
        '<button class="s3d-card-x" aria-label="Close">×</button>' +
        '<div class="s3d-card-tag">' + info.tag + '</div>' +
        '<div class="s3d-card-title">' + info.label + '</div>' +
        '<div class="s3d-card-desc">' + info.desc + '</div>' +
        (info.tip ? '<div class="s3d-card-tip">' + info.tip + '</div>' : '');
      cardEl.classList.add('show');
    }
    function hideCard() { if (cardEl) cardEl.classList.remove('show'); }

    cvs.addEventListener('mousedown',  onDown);
    cvs.addEventListener('mousemove',  onMove);
    cvs.addEventListener('mouseup',    onUp);
    cvs.addEventListener('touchstart', onDown, { passive: true });
    cvs.addEventListener('touchmove',  onMove, { passive: true });
    cvs.addEventListener('touchend',   onUp);
    function onKey(e) { if (e.key === 'Escape') deselect(); }
    window.addEventListener('keydown', onKey);

    // ── RESIZE ──────────────────────────────────────────────────────────────
    function resize() {
      const W = container.clientWidth, H = container.clientHeight;
      if (!W || !H) return;
      renderer.setSize(W, H, false);
      camera.aspect = W / H; camera.updateProjectionMatrix();
    }
    const ro = new ResizeObserver(resize); ro.observe(container); resize();

    // ── RENDER LOOP (pauses offscreen) ──────────────────────────────────────
    let lastT = 0, animId = null;
    const obs = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) { if (!animId) loop(); if (!built) playBuild(); }
        else { if (animId) { cancelAnimationFrame(animId); animId = null; } }
      });
    }, { threshold: 0.05 });
    obs.observe(container);

    function loop() { animId = requestAnimationFrame(t => { loop(); render(t); }); }
    function render(t) {
      const dt = Math.min((t - lastT) / 1000, 0.05); lastT = t;
      if (!dragging) {
        velY *= 0.88; velX *= 0.88;
        if (autoRotate) root.rotation.y += 0.0019;
        else root.rotation.y += velY;
        curRotX += (targetRotX - curRotX) * 0.06;
        root.rotation.x = curRotX;
      }
      tickSparks(dt);
      renderer.render(scene, camera);
    }

    return {
      destroy() {
        if (animId) cancelAnimationFrame(animId);
        obs.disconnect(); ro.disconnect();
        window.removeEventListener('keydown', onKey);
        cvs.removeEventListener('mousedown',  onDown);
        cvs.removeEventListener('mousemove',  onMove);
        cvs.removeEventListener('mouseup',    onUp);
        cvs.removeEventListener('touchstart', onDown);
        cvs.removeEventListener('touchmove',  onMove);
        cvs.removeEventListener('touchend',   onUp);
        renderer.dispose();
        if (container.contains(cvs)) container.removeChild(cvs);
        if (cardEl && container.contains(cardEl)) container.removeChild(cardEl);
      }
    };
  };
})();
