<?php get_header(); ?>

<!-- HERO -->
<div class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-inner">
    <div class="page-hero-content">
      <div class="cisrs-pill">CISRS OSTS</div>
      <h1>SCAFFOLDING<br/><span class="dim">TRAINING</span></h1>
      <p>The CISRS Overseas Scaffolder Training Scheme — a comprehensive range of internationally-recognised scaffolding courses for operatives, supervisors, managers, and inspectors.</p>
      <div class="page-hero-stats">
        <div class="ph-stat">
          <div class="ph-stat-num" data-count="9">9</div>
          <div class="ph-stat-label">Courses Available</div>
        </div>
        <div class="ph-stat">
          <div class="ph-stat-num" data-count="4">4</div>
          <div class="ph-stat-label">Skill Levels</div>
        </div>
        <div class="ph-stat">
          <div class="ph-stat-num" data-count="25">25</div>
          <div class="ph-stat-label">Years Experience</div>
        </div>
        <div class="ph-stat">
          <div class="ph-stat-num" data-count="1500" data-suffix="+" data-sep>1,500+</div>
          <div class="ph-stat-label">Trained</div>
        </div>
      </div>
    </div>
    <div class="hero-3d-wrap">
      <div class="hero-3d" id="hero3d-mount"></div>
      <div class="hero-3d-hint">Drag to rotate · Tap a part to inspect</div>
    </div>
  </div>
</div>

<div id="root"></div>

<script type="text/babel">
const { useState, useEffect } = React;
const U = window.RADIAN_URLS || {};
const courseUrl = (id) => U.course + '?id=' + id;

const COURSES = [
  {
    id: 'cisrs-l1',
    code: 'CISRS-L1',
    name: 'CISRS OSTS Scaffolder Level 1',
    level: 'Level 1',
    days: '5 – 6',
    price: '8,437.50',
    icon: '🏗️',
    blurb: 'Entry-level course covering the fundamentals of safe scaffolding erection, alteration and dismantling for new operatives.',
    learn: [
      'Safe handling of scaffold components',
      'Basic erection of independent and putlog scaffolds',
      'Use of personal protective equipment (PPE)',
      'Understanding scaffold loading and stability',
      'Site safety procedures and risk awareness',
    ],
    prereq: 'No prior scaffolding experience required. Suitable for entry-level operatives.',
    assessment: 'Practical demonstration + written assessment + viva',
  },
  {
    id: 'cisrs-l2',
    code: 'CISRS-L2',
    name: 'CISRS OSTS Scaffolder Level 2',
    level: 'Level 2',
    days: 5,
    price: '8,437.50',
    icon: '🔧',
    blurb: 'Intermediate course building on Level 1, covering scaffolding structures of an intermediate complexity.',
    learn: [
      'Simple cantilever with spurs',
      'Gantry and crash deck',
      'Crane loading bay',
      'Edge protection and handrails',
      'Complex tie arrangements and bracing',
    ],
    prereq: 'CISRS Level 1 certification required.',
    assessment: 'Practical demonstration + written assessment + viva',
  },
  {
    id: 'cisrs-l3',
    code: 'CISRS-L3',
    name: 'CISRS OSTS Scaffolder Level 3',
    level: 'Level 3',
    days: 5,
    price: '9,000.00',
    icon: '⚙️',
    blurb: 'Builds on Level 2 for experienced scaffolders, covering structures of a more complex nature than those undertaken at Level 2.',
    learn: [
      'Bridging with tube and fitting and beams',
      'Lifting frames',
      'Splay and radial scaffolds',
      'Working with designed scaffolds',
      'Foundations, integrity and stability',
    ],
    prereq: 'CISRS Level 2 certification + minimum 12 months experience.',
    assessment: 'Practical demonstration + written assessment + viva',
  },
  {
    id: 'cisrs-sspts-cuplok',
    code: 'CISRS-SSPTS-C',
    name: 'CISRS OSTS SSPTS System Scaffold — Cuplok',
    level: 'System Scaffold',
    days: 2,
    price: null,
    icon: '🔗',
    blurb: 'Product training for CISRS scaffolders who need structured training in the use of Cuplok modular system scaffolding.',
    learn: [
      'Basic product information and manufacturer’s instructions',
      'Bracing requirements, ties, stability and tie patterns',
      'Access tower and loading tower',
      'Independent tied scaffolds including returns and hop-ups',
      'Birdcage access scaffolds and stairway access',
    ],
    prereq: 'Minimum CISRS Level 1 training required.',
    assessment: 'Practical exercises + knowledge test and assessment',
  },
  {
    id: 'cisrs-sspts-ringlock',
    code: 'CISRS-SSPTS-R',
    name: 'CISRS OSTS SSPTS System Scaffold — Ringlock',
    level: 'System Scaffold',
    days: 2,
    price: null,
    icon: '⛓️',
    blurb: 'Product training for CISRS scaffolders who need structured training in the use of Ringlock modular system scaffolding.',
    learn: [
      'Basic product information and manufacturer’s instructions',
      'Bracing requirements, ties, stability and tie patterns',
      'Access tower and loading tower',
      'Independent tied scaffolds including returns and hop-ups',
      'Birdcage access scaffolds and stairway access',
    ],
    prereq: 'Minimum CISRS Level 1 training required.',
    assessment: 'Practical exercises + knowledge test and assessment',
  },
  {
    id: 'cisrs-basic-inspection',
    code: 'CISRS-BI',
    name: 'CISRS OSTS Basic Scaffolder Inspection',
    level: 'Inspection',
    days: 3,
    price: '6,750.00',
    icon: '🔍',
    blurb: 'Comprehensive training for conducting basic scaffold inspections in compliance with British standards and statutory requirements.',
    learn: [
      'Scaffold inspection procedures',
      'Identifying common defects and risks',
      'Statutory inspection requirements',
      'Completing inspection records and reports',
      'Communicating findings effectively',
    ],
    prereq: 'Basic scaffolding knowledge or qualification recommended.',
    assessment: 'Practical inspection + written assessment',
  },
  {
    id: 'cisrs-advanced-inspection',
    code: 'CISRS-AI',
    name: 'CISRS OSTS Advanced Scaffolder Inspection',
    level: 'Inspection',
    days: 2,
    price: '6,500.00',
    icon: '🛠️',
    blurb: 'Advanced inspection training for senior personnel responsible for complex scaffold structures and specialist inspections.',
    learn: [
      'Inspection of complex scaffold structures',
      'Loading and structural calculations review',
      'Specialist scaffold configurations',
      'Advanced reporting and compliance',
      'Risk-based inspection methodology',
    ],
    prereq: 'CISRS Basic Inspection certification required.',
    assessment: 'Practical inspection + written assessment',
  },
  {
    id: 'cisrs-supervisor',
    code: 'CISRS-SUP',
    name: 'CISRS OSTS Scaffolder Supervisor',
    level: 'Supervision',
    days: 3,
    price: '7,875.00',
    icon: '👷',
    blurb: 'Training for scaffolding supervisors covering site leadership, team management, safety oversight, and quality control.',
    learn: [
      'Site supervision and team management',
      'Safety oversight and toolbox talks',
      'Quality control and compliance',
      'Coordinating multi-team operations',
      'Statutory duties of a supervisor',
    ],
    prereq: 'CISRS Level 2 minimum + supervisory experience recommended.',
    assessment: 'Practical leadership scenarios + written assessment',
  },
  {
    id: 'cisrs-awareness',
    code: 'CISRS-AWR',
    name: 'CISRS OSTS Scaffolding Awareness',
    level: 'Awareness',
    days: 1,
    price: null,
    icon: '📘',
    blurb: 'One-day course for those who use, arrange, organise or control scaffolding operations but do not erect scaffolds themselves.',
    learn: [
      'Pre-contract planning and scaffold design',
      'TG20 overview and selecting a scaffolding contractor',
      'Scaffolder safe working practices and SG4',
      'Statutory scaffold inspection, handover and tagging',
      'Monitoring scaffolding operations on site',
    ],
    prereq: 'No specific prerequisites — a basic understanding of the construction environment is recommended.',
    assessment: 'Practical scaffold inspection + theory test paper',
  },
];

const CARD_IMGS = [
  'gallery.webp',
  'cisrs%20training.webp',
  'training.webp',
  'center.webp',
  'gallery.webp',
  'height%20training%20%282%29.webp',
  'height%20training%20%283%29.webp',
  'center.webp',
  'cisrs%20training.webp',
];

const FOCUS_AREAS = [
  { num: '01', title: 'Scaffolding Operative Training', desc: 'Covers different skill levels from beginner to advanced scaffolder.' },
  { num: '02', title: 'Scaffold Inspection Training', desc: 'Enables individuals to conduct safe and compliant scaffold inspections.' },
  { num: '03', title: 'Management & Supervision', desc: 'Designed for supervisors, managers, and site leads.' },
  { num: '04', title: 'Scaffolding Awareness', desc: 'Provides a general understanding for those overseeing scaffolding operations.' },
];

/* ── Progression chart ── */
const PROGRESSION = [
  {
    level: 1, days: 5,
    color: '#2d8e4e', bannerBg: '#1c6030', tint: 'rgba(45,142,78,0.13)',
    bannerText: 'OVERSEAS SCAFFOLDER (LEVEL 1)',
    step: 'Complete 5-Day OSTS Level 1 course',
    note: null,
    exp: '6 months practical experience',
    price: 'TT$8,437.50',
  },
  {
    level: 2, days: 5,
    color: '#cc2828', bannerBg: '#9a1c1c', tint: 'rgba(204,40,40,0.10)',
    bannerText: 'OVERSEAS SCAFFOLDER (LEVEL 2)',
    step: 'Complete 5-Day OSTS Level 2 course',
    note: null,
    exp: '6 months practical experience',
    price: 'TT$8,437.50',
  },
  {
    level: 3, days: 5,
    color: '#3a9fd6', bannerBg: '#2474a8', tint: 'rgba(58,159,214,0.10)',
    bannerText: 'OVERSEAS SCAFFOLDER (LEVEL 3)',
    step: 'Complete 5-Day OSTS Level 3 course',
    note: '(comparable to UK CISRS Scaffolder Card)*',
    exp: '12 months practical experience',
    price: 'TT$9,000.00',
  },
  {
    level: 4, days: 10,
    color: '#c8920a', bannerBg: '#9a6e08', tint: 'rgba(200,146,10,0.10)',
    bannerText: 'OVERSEAS SCAFFOLDER (LEVEL 4)',
    step: 'Complete 10-Day OSTS Level 4 course',
    note: '(comparable to UK CISRS Advanced card)*',
    exp: null,
    price: null,
  },
];

function CISRSCard({ tier }) {
  return (
    <div className="prog-sleeve">
      <div className="prog-card">
        <div className="prog-card-head">
          <svg width="28" height="28" viewBox="0 0 28 28" style={{flexShrink:0}}>
            <polygon points="14,0 28,14 14,28 0,14" fill="#1a6632"/>
            <polygon points="14,4 24,14 14,24 4,14" fill="#fff"/>
            <polygon points="14,8 20,14 14,20 8,14" fill="#1a6632"/>
          </svg>
          <div>
            <div className="prog-card-scheme">Construction Industry<br/>Scaffolders Record Scheme</div>
            <div className="prog-card-cisrs">CISRS</div>
          </div>
        </div>
        <div className="prog-card-body">
          <div className="prog-card-info" style={{background:tier.tint}}>
            <div className="prog-card-overseas" style={{color:tier.color}}>OVERSEAS</div>
            <div className="prog-card-name">A Sample</div>
            <div className="prog-card-num">00000000</div>
            <div className="prog-card-expiry"><strong>Expires End:</strong> Sept 2027</div>
          </div>
          <div className="prog-card-photo">
            <div className="prog-card-photo-badge" style={{background:tier.color}}>CISRS</div>
            <div style={{display:'flex',flexDirection:'column',alignItems:'center'}}>
              <svg width="40" height="40" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4.5" fill="#909090"/>
                <ellipse cx="12" cy="20" rx="7.5" ry="5" fill="#909090"/>
              </svg>
              <div className="prog-card-photo-label">PHOTO</div>
            </div>
          </div>
        </div>
        <div className="prog-card-banner" style={{background:tier.bannerBg}}>{tier.bannerText}</div>
      </div>
    </div>
  );
}

function ProgressionChart() {
  return (
    <section className="prog-section" id="progression">
      <div className="prog-inner">
        <div className="section-label reveal" style={{justifyContent:'center'}}>Career Pathway</div>
        <h2 className="section-title reveal" data-crane="1" style={{textAlign:'center',marginBottom:12}}>
          CISRS OSTS<br/><span className="dim">SCAFFOLDING OPERATIVE</span><br/><span className="dim">PROGRESSION CHART</span>
        </h2>
        <p className="reveal" style={{textAlign:'center',color:'rgba(248,250,255,0.5)',fontSize:'0.9rem',lineHeight:1.7,maxWidth:560,margin:'0 auto 56px'}}>
          Follow the qualification route from Level 1 through to the internationally-recognised Level 4 Advanced card. Each step builds directly on the last.
        </p>

        <div className="prog-manifest reveal">
          <div className="prog-clamp prog-clamp-tl"/>
          <div className="prog-clamp prog-clamp-tr"/>
          <div className="prog-clamp prog-clamp-bl"/>
          <div className="prog-clamp prog-clamp-br"/>
          <div className="prog-tape"/>
          <div className="prog-doc-head">
            <div>
              <div className="prog-doc-title">RADIAN H.A. LIMITED — CISRS OSTS PROGRESSION CHART</div>
              <div className="prog-doc-sub">Scaffolding Operative Training Pathway &middot; For Participants and Site Managers</div>
            </div>
            <div className="prog-doc-ref">
              <div className="prog-doc-ref-no">RHA-ROUTE-01</div>
              <div className="prog-doc-ref-date">Rev. A &middot; 2026</div>
            </div>
          </div>

          <div className="prog-doc-body">
            {PROGRESSION.map((tier, i) => (
              <React.Fragment key={tier.level}>
                <div className="prog-level">
                  <CISRSCard tier={tier}/>
                  <div className="prog-step">
                    <div className="prog-step-head" style={{background:tier.color}}>
                      <span>Level {tier.level} &middot; Requirement</span>
                      <span style={{opacity:0.75,fontSize:'0.72rem',fontFamily:"'DM Sans',sans-serif",fontWeight:700,letterSpacing:'0.04em'}}>{tier.days}-Day Course</span>
                    </div>
                    <div className="prog-step-body">
                      <div className="prog-step-course">&#10003; {tier.step}</div>
                      {tier.note && <div className="prog-step-note">{tier.note}</div>}
                      <div className="prog-step-price">
                        <span className="prog-step-price-label">Course Fee (VAT incl.)</span>
                        {tier.price
                          ? <span className="prog-step-price-val" style={{color:tier.color}}>{tier.price}</span>
                          : <span style={{fontFamily:"'Caveat',cursive",fontSize:'1rem',color:'#8a7060'}}>Contact us</span>
                        }
                      </div>
                    </div>
                  </div>
                </div>

                {tier.exp && (
                  <div className="prog-connector">
                    <div className="prog-pole"/>
                    <div className="prog-exp">
                      <div className="prog-exp-dash"/>
                      <div className="prog-exp-label">
                        <span className="prog-exp-arrow">&#8595;</span>
                        {tier.exp}
                        <span className="prog-exp-arrow">&#8595;</span>
                      </div>
                      <div className="prog-exp-dash"/>
                    </div>
                  </div>
                )}
              </React.Fragment>
            ))}
          </div>

          <div className="prog-doc-foot">
            <div className="prog-doc-foot-note">* With relevant NVQ/SCQF and Skills Test &nbsp;&middot;&nbsp; All prices TT$ VAT inclusive &nbsp;&middot;&nbsp; Contact Radian H.A. for group rates</div>
            <div className="prog-doc-foot-stamp">CISRS Accredited</div>
          </div>
        </div>
      </div>
    </section>
  );
}

/* ── STI (OSHA) Scaffolding section ── */
const STI_MODULES = [
  {
    num: '01',
    title: 'Competent Person Fundamentals & Inspection',
    desc: 'OSHA requirements for frame, tube & coupler, and system scaffolds, component identification, safe assembly, hazard recognition, inspection checklists and Competent Person duties.',
  },
  {
    num: '02',
    title: 'Practical Scaffold Erection & Dismantling',
    desc: 'Hands-on erection and dismantling of one- and two-level frame, tube & coupler, and system scaffolds — sequencing, bracing, safe access, deficiency correction and live inspection.',
  },
  {
    num: '03',
    title: 'Scaffold Design, Loading & Material Requirements',
    desc: 'Determining scaffold configurations, basic drawings, material quantities, load classifications, plank/bearer/coupler/leg load calculations and applying manufacturer load data.',
  },
];

function STISection() {
  return (
    <section className="sti-section" id="sti">
      <div className="sti-inner">
        <div className="sti-head">
          <div>
            <div className="section-label sti-label reveal">Scaffold Training Institute · OSHA Standards</div>
            <h2 className="section-title reveal" data-crane="1">STI SCAFFOLD<br/><span className="dim">COMPETENT PERSON</span></h2>
          </div>
          <p className="sti-lead reveal">
            Alongside our British Standard CISRS OSTS scheme, we deliver US OSHA-compliant training through Certified <strong style={{color:'#6ee097'}}>Scaffold Training Institute (STI)</strong> Instructors — built for Scaffold Technicians, Inspectors, Safety Professionals, Construction Engineers, Foremen and Supervisors.
          </p>
        </div>

        <div className="sti-sheet reveal">
          <div className="sti-tape"/>
          <div className="sti-sheet-head">
            <div>
              <div className="sti-sheet-brand">RADIAN H.A. LIMITED — STI COURSE SPECIFICATION</div>
              <h3 className="sti-sheet-title">STI Scaffold Competent Person | Scaffold Erector</h3>
              <div className="sti-sheet-meta">
                <span>Code: STI-CP</span>
                <span>3 Days · 8:00 a.m. – 4:00 p.m.</span>
                <span>OSHA Standards</span>
                <span>Frame · Tube &amp; Coupler · System</span>
              </div>
            </div>
            <div className="sti-sheet-right">
              <div className="sti-stamp">STI · OSHA<small>Certified Instructors</small></div>
              <div className="sti-price-box">
                <div className="sti-price-label">Course Fee</div>
                <div className="sti-price-val">TT$3,375.00</div>
                <div className="sti-price-vat">VAT inclusive</div>
              </div>
            </div>
          </div>

          <div className="sti-mod-grid">
            {STI_MODULES.map(m => (
              <div className="sti-mod" key={m.num}>
                <div className="sti-mod-num">Module {m.num}</div>
                <div className="sti-mod-title">{m.title}</div>
                <div className="sti-mod-desc">{m.desc}</div>
              </div>
            ))}
          </div>

          <div className="sti-creds">
            <div><strong>Certification:</strong> STI Certificate, wallet card &amp; hard-hat decals · Refresher recommended every 5 years</div>
            <div><strong>Assessment:</strong> Individual / Group practical exercises + Multiple choice exam</div>
            <div><strong>PPE:</strong> Steel-toe boots &amp; work clothing required — helmets, harnesses, gloves &amp; tools provided</div>
          </div>

          <div className="sti-actions">
            <a className="sti-btn primary" href={courseUrl('sti-competent-person')}>Full Course Outline →</a>
            <a className="sti-btn ghost" href={U.enrol + '?id=sti-competent-person'}>Enroll Now →</a>
            <span className="sti-sign">— prior exposure to scaffold use &amp; basic site experience recommended.</span>
          </div>
        </div>
      </div>
    </section>
  );
}

function CourseModal({ course, onClose }) {
  useEffect(() => {
    const h = e => { if (e.key === 'Escape') onClose(); };
    window.addEventListener('keydown', h);
    document.body.style.overflow = 'hidden';
    return () => { window.removeEventListener('keydown', h); document.body.style.overflow = ''; };
  }, [onClose]);

  return (
    <div className="modal-overlay" onClick={e => { if (e.target === e.currentTarget) onClose(); }}>
      <div className="modal">
        <div className="modal-top">
          <button className="modal-close" onClick={onClose}>✕</button>
          <div className="mt-tag">{course.code} · CISRS OSTS</div>
          <h3>{course.name}</h3>
        </div>
        <div className="modal-body">
          <div className="modal-meta-grid">
            <div className="modal-meta">
              <div className="modal-meta-label">Duration</div>
              <div className="modal-meta-value">{course.days} Days</div>
            </div>
            <div className="modal-meta">
              <div className="modal-meta-label">Level</div>
              <div className="modal-meta-value">{course.level}</div>
            </div>
            <div className="modal-meta">
              <div className="modal-meta-label">Price</div>
              <div className="modal-meta-value">{course.price ? 'TT$'+course.price : 'On request'}</div>
            </div>
          </div>

          <div className="modal-section-title">What You'll Learn</div>
          <div className="modal-list">
            {course.learn.map((l,i)=>(<div key={i} className="modal-list-item">{l}</div>))}
          </div>

          <div className="modal-section-title">Prerequisites</div>
          <div style={{fontSize:'0.9rem', color:'rgba(248,250,255,0.65)', lineHeight:1.7}}>{course.prereq}</div>

          <div className="modal-section-title">Assessment</div>
          <div style={{fontSize:'0.9rem', color:'rgba(248,250,255,0.65)', lineHeight:1.7}}>{course.assessment}</div>

          <button className="modal-btn" onClick={() => { onClose(); document.getElementById('cta').scrollIntoView({behavior:'smooth'}); }}>
            Enroll on This Course →
          </button>
          <div style={{marginTop:12, fontSize:'0.72rem', color:'rgba(248,250,255,0.3)', textAlign:'center'}}>
            VAT inclusive · Contact us for group rates and bulk Enrollments
          </div>
        </div>
      </div>
    </div>
  );
}

const CISRS_VIDEO_ID = 'L6hNXpDhsCg';

function VideoModal({ onClose }) {
  useEffect(() => {
    const h = e => { if (e.key === 'Escape') onClose(); };
    window.addEventListener('keydown', h);
    return () => window.removeEventListener('keydown', h);
  }, [onClose]);
  return (
    <div className="modal-overlay" onClick={e => { if (e.target === e.currentTarget) onClose(); }}>
      <div style={{width:'min(900px, 92vw)', background:'var(--navy-mid)', border:'1px solid rgba(255,255,255,0.08)', position:'relative'}}>
        <button onClick={onClose} style={{position:'absolute',top:-48,right:0,background:'none',border:'none',color:'rgba(255,255,255,0.6)',fontSize:'1.5rem',cursor:'pointer'}}>✕</button>
        <div style={{aspectRatio:'16/9', background:'#000'}}>
          <iframe width="100%" height="100%" src={`https://www.youtube.com/embed/${CISRS_VIDEO_ID}?autoplay=1&start=4`}
            title="CISRS OSTS Training Programme" frameBorder="0"
            allow="autoplay; encrypted-media; picture-in-picture" allowFullScreen style={{display:'block'}}/>
        </div>
        <div style={{padding:'20px 28px', fontFamily:"'Bebas Neue', sans-serif", fontSize:'1.6rem', letterSpacing:'0.08em', borderTop:'1px solid rgba(255,255,255,0.06)'}}>
          Radian CISRS Scaffolding Training
        </div>
      </div>
    </div>
  );
}

function App() {
  const [selectedCourse, setSelectedCourse] = useState(null);
  const [showVideo, setShowVideo] = useState(false);

  useEffect(() => {
    // 3D scaffold (inspection motif) in the hero
    const mount = document.getElementById('hero3d-mount');
    let rig = null;
    if (mount && window.createCISRSScaffold3D) {
      rig = window.createCISRSScaffold3D({ container: mount });
    }
    // GSAP owns reveals / counters / horizontal strip; else fall back to IntersectionObserver
    let cleanupObs = null;
    if (!(window.RadianMotion && window.RadianMotion.init())) {
      const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }});
      }, { threshold: 0.1 });
      document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
      cleanupObs = () => obs.disconnect();
    }
    return () => { if (rig && rig.destroy) rig.destroy(); if (cleanupObs) cleanupObs(); };
  }, []);

  return (
    <>
      {/* OVERVIEW */}
      <section className="overview-section">
        <div className="overview-grid">
          <div className="reveal">
            <div className="section-label">About CISRS OSTS</div>
            <h2 className="section-title" data-crane="1">A COMPLETE<br/><span className="dim">PROGRAMME</span></h2>
            <div className="overview-text" style={{marginTop:32}}>
              <p>The CISRS Overseas Scaffolder Training Scheme provides a comprehensive range of courses for scaffolding operatives, supervisors, managers, and scaffold inspectors.</p>
              <p>These courses incorporate both <strong style={{color:'var(--orange-light)'}}>practical and theoretical elements</strong> with full assessment, ensuring industry-recognised competence at every level.</p>
            </div>
          </div>

          <div className="reveal">
            <div className="section-label">Four Focus Areas</div>
            <div className="sow" style={{marginTop:32}}>
              <div className="sow-head">
                <span className="sow-title">SCOPE OF WORKS — CISRS OSTS</span>
                <span className="sow-no">Sheet RHA-SOW-01</span>
              </div>
              {FOCUS_AREAS.map(a => (
                <div className="sow-row" key={a.num}>
                  <span className="sow-num">{a.num}</span>
                  <span>
                    <span className="sow-item-title">{a.title}</span>
                    <span className="sow-item-desc">{a.desc}</span>
                  </span>
                </div>
              ))}
              <div className="sow-foot">— every level assessed to the same CISRS standard.</div>
            </div>
          </div>
        </div>
        <div className="img-frame reveal" style={{marginTop:64, aspectRatio:'21/8'}}>
          <img src={U.theme+'/assets/media/center.webp'} alt="Our training facility" loading="lazy" decoding="async" style={{width:'100%',height:'100%',objectFit:'cover',display:'block'}}/>
          <div className="img-caption">
            <div className="img-caption-tag">Our Facility</div>
            <div className="img-caption-text">Purpose-Built Scaffolding Training Ground</div>
          </div>
        </div>
      </section>

      <div className="pole-divider"/>

      {/* COURSES — horizontal pinned strip */}
      <section className="hstrip" id="courses" data-hsection>
        <div className="hstrip-track" data-htrack>
          <div className="hstrip-intro">
            <div className="section-label">CISRS OSTS Catalogue</div>
            <h2 className="section-title">NINE<br/><span className="dim">SPECIALIST</span><br/>COURSES</h2>
            <p style={{marginTop:18, fontSize:'0.95rem', color:'rgba(248,250,255,0.55)', lineHeight:1.7, maxWidth:300}}>
              Both practical and theoretical, with full CISRS assessment. Scroll across to explore the catalogue.
            </p>
            <div className="scroll-arrow"><span className="bar"></span> Scroll</div>
          </div>
          {COURSES.map((c, idx) => (
            <div className="course-card" key={c.id} onClick={() => window.location.href=courseUrl(c.id)}>
              <div style={{position:'absolute',inset:0,backgroundImage:`url('${U.theme}/assets/media/${CARD_IMGS[idx]}')`,backgroundSize:'cover',backgroundPosition:'center',opacity:0.07,pointerEvents:'none'}}/>
              <div className="course-card-bg-num">{String(idx+1).padStart(2,'0')}</div>
              <div className="course-card-icon">{c.icon}</div>
              <div className="course-tag-row">
                <span className="course-tag cisrs">{c.code}</span>
                <span className="course-tag days">{c.days} Days</span>
                <span className="course-tag level">{c.level}</span>
              </div>
              <div className="course-name">{c.name}</div>
              <div className="course-blurb">{c.blurb}</div>
              <div className="course-bottom">
                <div className="course-price-block">
                  <div className="course-price-label">Course Fee</div>
                  <div className="course-price">{c.price ? 'TT$'+c.price : 'On request'}</div>
                  <div className="course-price-vat">{c.price ? 'VAT inclusive' : 'Contact the office'}</div>
                </div>
                <button className="course-enrol" onClick={(e) => { e.stopPropagation(); window.location.href=courseUrl(c.id); }}>
                  Details →
                </button>
              </div>
            </div>
          ))}
        </div>
      </section>

      {/* PROGRESSION CHART */}
      <ProgressionChart/>

      <div className="pole-divider"/>

      {/* STI (OSHA) SCAFFOLDING */}
      <STISection/>

      <div className="pole-divider"/>

      {/* VIDEO */}
      <section className="video-section">
        <div className="video-inner">
          <div className="section-label reveal" style={{justifyContent:'center'}}>See It In Action</div>
          <h2 className="section-title reveal">WATCH THE<br/><span className="dim">CISRS OSTS OVERVIEW</span></h2>
          <p className="reveal" style={{marginTop:20, fontSize:'1rem', color:'rgba(248,250,255,0.55)', maxWidth:560, marginLeft:'auto', marginRight:'auto', lineHeight:1.7}}>
            Get an inside look at our CISRS Overseas Scaffolder Training Scheme — facilities, instructors, and the practical assessments that prepare you for a successful career.
          </p>

          <div className="video-frame reveal" onClick={() => setShowVideo(true)}>
            <img src={`https://img.youtube.com/vi/${CISRS_VIDEO_ID}/hqdefault.jpg`} alt="CISRS OSTS Training video thumbnail"
              style={{position:'absolute',inset:0,width:'100%',height:'100%',objectFit:'cover',display:'block'}}/>
            <div className="vf-play">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="white"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div className="vf-label">
              <div className="vf-tag">CISRS OSTS Training</div>
              <div className="vf-title">Programme Overview & Facilities</div>
            </div>
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="cta-section" id="cta">
        <div className="section-label reveal" style={{justifyContent:'center'}}>Build Your Future</div>
        <h2 className="cta-title reveal" data-crane="1">START YOUR<br/><span style={{color:'var(--orange)'}}>CISRS</span> JOURNEY</h2>
        <p className="cta-sub reveal">Enroll in CISRS OSTS training today. Get industry-recognised qualifications and advance your scaffolding career with confidence.</p>
        <div className="cta-actions reveal">
          <button className="btn-primary" style={{padding:'18px 52px', fontSize:'1rem'}} onClick={() => window.location.href=courseUrl('cisrs-l1')}>Enroll Now</button>
          <button className="btn-outline" style={{padding:'16px 52px', fontSize:'1rem'}} onClick={() => window.location.href=U.home+'#calendar'}>View Schedule</button>
        </div>
      </section>

      {/* FOOTER */}
      <div className="footer-bottom">
        <p>© 2026 Radian H.A. Limited Training. All rights reserved.</p>
        <p style={{color:'rgba(248,250,255,0.2)', fontSize:'0.72rem'}}>CISRS Accredited Scaffold Training Provider</p>
      </div>

      {selectedCourse && <CourseModal course={selectedCourse} onClose={() => setSelectedCourse(null)}/>}
      {showVideo && <VideoModal onClose={() => setShowVideo(false)}/>}
    </>
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(<App/>);
</script>

<?php get_footer(); ?>

