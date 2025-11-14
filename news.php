<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ข่าวสาร — สมาคมวิศวกรรมชีวการแพทย์ไทย</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#10B981;
      --primary-dark:#059669;
      --secondary:#34D399;
      --accent:#EF4444;
      --white:#FFFFFF;
      --gray-50:#F9FAFB;
      --gray-100:#F3F4F6;
      --gray-200:#E5E7EB;
      --gray-300:#D1D5DB;
      --gray-400:#9CA3AF;
      --gray-500:#6B7280;
      --gray-600:#4B5563;
      --gray-700:#374151;
      --gray-800:#1F2937;
      --gray-900:#111827;
      --text:#111827;
      --text-light:#6B7280;
      --shadow-sm:0 1px 2px 0 rgba(0,0,0,0.05);
      --shadow:0 4px 6px -1px rgba(0,0,0,0.1);
      --shadow-md:0 10px 15px -3px rgba(0,0,0,0.1);
      --shadow-lg:0 20px 25px -5px rgba(0,0,0,0.1);
      --radius-sm:10px;
      --radius-md:14px;
      --radius-lg:18px;
      --container:1800px;
      --header-h:100px;
    }
    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family:'Kanit',sans-serif;
    }
    html{scroll-behavior:smooth}
    body{
      font-family:'Kanit',sans-serif;
      background:var(--gray-50);
      color:var(--text);
      line-height:1.6;
      overflow-x:hidden;
      padding-top:var(--header-h);
    }
    
    header{position:fixed;top:0;left:0;right:0;z-index:1000}
    a{color:inherit;text-decoration:none;transition:all .25s}
    img{max-width:100%;display:block}
    .container{
      max-width:var(--container);
      margin:0 auto;
      padding:0 24px;
    }

    /* Hero */
    .page-hero{
      padding:80px 0 60px;
      background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
      position:relative;
      overflow:hidden;
    }
    .page-hero::before{
      content:'';
      position:absolute;
      top:-50%;
      right:-20%;
      width:600px;
      height:600px;
      background:radial-gradient(circle,rgba(16,185,129,0.1),transparent);
      border-radius:50%;
    }
    .hero-content{
      position:relative;
      text-align:center;
      max-width:900px;
      margin:0 auto;
    }
    .page-hero .title{
      font-family:'Kanit',sans-serif;
      font-size:clamp(2.5rem,5vw,4rem);
      font-weight:900;
      letter-spacing:-.03em;
      background:linear-gradient(135deg,var(--gray-900),var(--gray-700));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:16px;
    }
    .page-hero .subtitle{
      font-family:'Kanit',sans-serif;
      color:var(--text-light);
      font-size:1.2rem;
      font-weight:400;
      max-width:700px;
      margin:0 auto;
    }
    .chips{
      margin-top:32px;
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      justify-content:center;
    }
    .chip{
      font-family:'Kanit',sans-serif;
      padding:12px 24px;
      border:2px solid var(--gray-200);
      border-radius:999px;
      background:var(--white);
      color:var(--gray-700);
      font-weight:700;
      font-size:1rem;
      cursor:pointer;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .chip:hover{
      border-color:var(--primary);
      transform:translateY(-3px);
      box-shadow:var(--shadow-md);
    }
    .chip.active{
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      color:var(--white);
      border-color:transparent;
      box-shadow:var(--shadow-md);
      transform:translateY(-3px);
    }

    .filter-bar{
      padding:24px 0;
      background:var(--white);
      border-bottom:1px solid var(--gray-200);
    }
    .filter-inner{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:20px;
    }
    .result-count{
      font-family:'Kanit',sans-serif;
      color:var(--text-light);
      font-weight:600;
      font-size:1rem;
    }
    .sort-select{
      font-family:'Kanit',sans-serif;
      border:2px solid var(--gray-200);
      background:var(--white);
      border-radius:12px;
      padding:12px 20px;
      font-weight:700;
      color:var(--gray-700);
      cursor:pointer;
      transition:.25s;
    }
    .sort-select:hover{border-color:var(--primary)}
    .sort-select option{font-family:'Kanit',sans-serif;}

    /* Content Layout */
    .content-wrap{
      display:grid;
      grid-template-columns:1fr 380px;
      gap:40px;
      padding:60px 0;
      align-items:start;
    }
    
    /* ป้องกันเนื้อหาทับกับ footer */
    .content-section{
      margin-bottom:100px;
    }

    /* News Grid */
    .news-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
      gap:28px;
    }
    .card{
      border:2px solid var(--gray-200);
      border-radius:20px;
      overflow:hidden;
      background:var(--white);
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
      display:flex;
      flex-direction:column;
      height:100%;
    }
    .card:hover{
      transform:translateY(-10px);
      box-shadow:0 25px 50px -12px rgba(0,0,0,0.15);
      border-color:var(--primary);
    }
    .thumb{
      aspect-ratio:16/9;
      background:linear-gradient(135deg,#f1f5f9,#e2e8f0);
      position:relative;
      display:flex;
      align-items:center;
      justify-content:center;
      color:var(--gray-400);
      font-size:56px;
    }
    .badge{
      font-family:'Kanit',sans-serif;
      position:absolute;
      top:14px;
      left:14px;
      padding:8px 16px;
      border-radius:999px;
      background:linear-gradient(135deg,var(--accent),#dc2626);
      color:#fff;
      font-weight:800;
      font-size:.85rem;
      box-shadow:var(--shadow-md);
    }
    .card-body{
      padding:24px;
      flex:1;
      display:flex;
      flex-direction:column;
    }
    .meta{
      font-family:'Kanit',sans-serif;
      color:var(--gray-500);
      font-size:.9rem;
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      align-items:center;
      margin-bottom:12px;
    }
    .category-tag{
      font-family:'Kanit',sans-serif;
      background:linear-gradient(135deg,var(--gray-100),var(--gray-50));
      padding:6px 14px;
      border-radius:8px;
      font-weight:700;
      color:var(--gray-700);
      font-size:.85rem;
    }
    .card .title{
      font-family:'Kanit',sans-serif;
      font-weight:800;
      font-size:1.25rem;
      margin-bottom:12px;
      line-height:1.4;
      flex:1;
      color:var(--gray-900);
    }
    .excerpt{
      font-family:'Kanit',sans-serif;
      color:var(--gray-600);
      font-size:1rem;
      line-height:1.6;
      margin-bottom:16px;
    }
    .card-footer{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:18px 24px;
      border-top:2px solid var(--gray-100);
      margin-top:auto;
    }
    .readmore{
      font-family:'Kanit',sans-serif;
      color:var(--primary);
      font-weight:800;
      display:flex;
      align-items:center;
      gap:8px;
      font-size:1rem;
    }
    .readmore:hover{color:var(--primary-dark)}

    /* Sidebar */
    .sidebar{
      position:sticky;
      top:calc(var(--header-h) + 90px);
    }
    .sidebar .widget{
      border:2px solid var(--gray-200);
      border-radius:18px;
      padding:24px;
      margin-bottom:24px;
      background:var(--white);
      transition:.3s;
    }
    .sidebar .widget:hover{
      box-shadow:var(--shadow-md);
      border-color:var(--gray-300);
    }
    .widget h3{
      font-family:'Kanit',sans-serif;
      font-size:1.2rem;
      font-weight:800;
      margin-bottom:18px;
      display:flex;
      align-items:center;
      gap:10px;
    }
    .mini-item{
      display:flex;
      gap:14px;
      align-items:flex-start;
      padding:14px 0;
      border-top:1px dashed var(--gray-200);
      transition:.25s;
      cursor:pointer;
    }
    .mini-item:first-child{border-top:none;padding-top:0}
    .mini-item:hover{
      background:var(--gray-50);
      margin:0 -12px;
      padding-left:12px;
      padding-right:12px;
      border-radius:10px;
    }
    .mini-dot{
      width:56px;
      height:56px;
      border-radius:12px;
      background:linear-gradient(135deg,var(--primary-dark),var(--primary));
      flex-shrink:0;
      display:flex;
      align-items:center;
      justify-content:center;
      color:#fff;
      font-size:24px;
      box-shadow:var(--shadow-sm);
    }
    .mini-title{
      font-family:'Kanit',sans-serif;
      font-weight:700;
      font-size:1rem;
      line-height:1.4;
      color:var(--gray-900);
    }
    .mini-meta{
      font-family:'Kanit',sans-serif;
      color:var(--gray-500);
      font-size:.88rem;
      margin-top:6px;
    }
    .newsletter{
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      color:#fff;
      position:relative;
      overflow:hidden;
    }
    .newsletter::before{
      content:'';
      position:absolute;
      top:-50%;
      right:-50%;
      width:200%;
      height:200%;
      background:radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    }
    .newsletter h3{
      font-family:'Kanit',sans-serif;
      color:#fff;
    }
    .newsletter p{
      font-family:'Kanit',sans-serif;
      position:relative;
      z-index:1;
      margin-bottom:16px;
      line-height:1.5;
    }
    .newsletter input{
      font-family:'Kanit',sans-serif;
      width:100%;
      border:2px solid rgba(255,255,255,.3);
      background:rgba(255,255,255,.2);
      color:#fff;
      padding:14px 16px;
      border-radius:12px;
      font-size:1rem;
    }
    .newsletter input::placeholder{
      font-family:'Kanit',sans-serif;
      color:rgba(255,255,255,.8);
    }
    .newsletter button{
      font-family:'Kanit',sans-serif;
      width:100%;
      margin-top:14px;
      background:#fff;
      color:var(--primary);
      border:none;
      font-weight:800;
      padding:14px 16px;
      border-radius:12px;
      cursor:pointer;
      font-size:1rem;
      transition:.25s;
      position:relative;
      z-index:1;
    }
    .newsletter button:hover{
      transform:translateY(-3px);
      box-shadow:0 8px 20px rgba(0,0,0,.25);
    }

    /* Pagination */
    .pagination{
      display:flex;
      gap:10px;
      justify-content:center;
      margin-top:48px;
      padding-top:48px;
      border-top:2px solid var(--gray-200);
    }
    .page-btn{
      font-family:'Kanit',sans-serif;
      padding:12px 20px;
      border:2px solid var(--gray-200);
      background:#fff;
      border-radius:12px;
      font-weight:700;
      color:var(--gray-700);
      cursor:pointer;
      transition:.25s;
    }
    .page-btn:hover:not(:disabled){
      border-color:var(--primary);
      background:var(--gray-50);
      transform:translateY(-2px);
    }
    .page-btn.active{
      background:var(--primary);
      border-color:var(--primary);
      color:#fff;
      box-shadow:var(--shadow);
    }
    .page-btn:disabled{
      opacity:.4;
      cursor:not-allowed;
    }

    /* Empty State */
    .empty{
      font-family:'Kanit',sans-serif;
      text-align:center;
      color:var(--text-light);
      padding:80px 20px;
      font-size:1.2rem;
      background:var(--white);
      border-radius:20px;
      border:2px dashed var(--gray-300);
    }

    /* Responsive */
    @media (max-width: 1024px){
      .content-wrap{
        grid-template-columns:1fr;
      }
      .sidebar{
        position:relative;
        top:0;
      }
      .news-grid{
        grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
      }
    }
    @media (max-width: 768px){
      .filter-inner{
        flex-direction:column;
        align-items:stretch;
      }
      .page-hero{
        padding:60px 0 40px;
      }
      .page-hero .title{
        font-size:2rem;
      }
      .chips{
        justify-content:flex-start;
      }
      .content-wrap{
        padding:40px 0;
      }
      .content-section{
        margin-bottom:60px;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

  <main id="main-content">
    <!-- Hero -->
    <section class="page-hero">
      <div class="container">
        <div class="hero-content">
          <h1 class="title">ข่าวสาร</h1>
          <p class="subtitle">อัปเดตกิจกรรม งานประชุม วิจัย และประกาศจากสมาคมวิศวกรรมชีวการแพทย์ไทย</p>
          <div class="chips" id="catChips" role="tablist" aria-label="ตัวกรองหมวดข่าว"></div>
        </div>
      </div>
    </section>

    <!-- Filter Bar -->
    <section class="filter-bar">
      <div class="container">
        <div class="filter-inner">
          <div class="result-count" id="resultCount"></div>
          <select id="sortSelect" class="sort-select" aria-label="เรียงลำดับ">
            <option value="newest">ใหม่ที่สุด</option>
            <option value="oldest">เก่าที่สุด</option>
            <option value="popular">ยอดนิยม</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Content -->
    <section class="content-section">
      <div class="container content-wrap">
        <!-- Left: news list -->
        <div>
          <div class="news-grid" id="newsGrid"></div>
          <div class="empty" id="emptyState" hidden>😕 ไม่พบข่าวในหมวดนี้</div>
          <div class="pagination" id="pagination"></div>
        </div>

        <!-- Right: sidebar -->
        <aside class="sidebar" aria-label="แถบด้านข้าง">
          <div class="widget">
            <h3><span>🔥</span>กำลังเป็นที่นิยม</h3>
            <div id="popularList"></div>
          </div>
          <div class="widget newsletter">
            <h3>📬 สมัครรับข่าวอัปเดต</h3>
            <p>รับอีเมลสรุปข่าวสารจากสมาคม (เดือนละครั้ง)</p>
            <form onsubmit="event.preventDefault(); alert('ขอบคุณที่สมัครรับข่าว!');">
              <input type="email" placeholder="อีเมลของคุณ" required>
              <button type="submit">สมัครรับข่าว</button>
            </form>
          </div>
        </aside>
      </div>
    </section>
  </main>

<?php include 'footer.php'; ?>

  <script>
    const categories = ["ทั้งหมด","ประกาศ","กิจกรรม/อบรม","งานวิจัย","รางวัล/ทุน","ข่าวจากเครือข่าย"];
    const news = [
      { id:1, title:"เปิดรับสมัครอบรม Biomedical AI สำหรับบุคลากรทางแพทย์ รุ่นที่ 2", excerpt:"เวิร์กช็อป 2 วัน ปูพื้นฐาน AI ด้านภาพถ่ายรังสี การประมวลผลสัญญาณชีวภาพ และการดูแลข้อมูลผู้ป่วยอย่างปลอดภัย", date:"2025-01-20", category:"กิจกรรม/อบรม", read:4, views:1280, badge:"ใหม่" },
      { id:2, title:"เผยแพร่แนวปฏิบัติ Clinical Engineering 2025 (ฉบับปรับปรุง)", excerpt:"คู่มือการจัดการเครื่องมือแพทย์ในโรงพยาบาล ครอบคลุมการซ่อมบำรุง การสอบเทียบ และการบริหารความเสี่ยง", date:"2025-01-08", category:"ประกาศ", read:3, views:980 },
      { id:3, title:"ขอแสดงความยินดี: ทีมวิจัย BME มข. คว้ารางวัลสิ่งประดิษฐ์การแพทย์", excerpt:"โครงการ ExoRehab หุ่นยนต์ฟื้นฟูสมรรถภาพ ใช้งานจริงในคลินิกกายภาพ", date:"2024-12-18", category:"รางวัล/ทุน", read:2, views:2230 },
      { id:4, title:"ประกาศผลทุนสนับสนุนงานวิจัยด้าน Biomaterials ปีงบประมาณ 2568", excerpt:"รายชื่อนักวิจัยที่ได้รับทุน และกำหนดส่งรายงานความก้าวหน้า", date:"2024-12-10", category:"รางวัล/ทุน", read:2, views:640 },
      { id:5, title:"เผยแพร่ฐานข้อมูลสิทธิบัตรเครื่องมือแพทย์ไทย เวอร์ชันทดลอง", excerpt:"คลังสิทธิบัตรที่สืบค้นได้ฟรี สำหรับนักวิจัยและสตาร์ทอัพสายการแพทย์", date:"2024-11-25", category:"ข่าวจากเครือข่าย", read:5, views:3110 },
      { id:6, title:"ตีพิมพ์: ระบบเซ็นเซอร์สวมใส่ตรวจจับภาวะหัวใจเต้นผิดจังหวะแบบเรียลไทม์", excerpt:"บทความงานวิจัยตีพิมพ์ใน Journal of Biomedical Engineering (Q1) พร้อมโอเพ่นซอร์สโค้ด", date:"2024-11-10", category:"งานวิจัย", read:6, views:1780 },
      { id:7, title:"ชวนส่งผลงาน Thailand Biomedical Engineering Conference 2025", excerpt:"เปิดรับบทความฉบับเต็มและบทคัดย่อ ถึง 31 มีนาคม 2025", date:"2024-10-29", category:"กิจกรรม/อบรม", read:3, views:1540 },
      { id:8, title:"แนวทางความปลอดภัยด้านข้อมูลสุขภาพสำหรับนักพัฒนาแอป", excerpt:"Checklist สำหรับการเก็บ ใช้งาน และแบ่งปันข้อมูลสุขภาพตามมาตรฐาน", date:"2024-10-05", category:"ประกาศ", read:4, views:820 }
    ];

    let state = { cat: "ทั้งหมด", sort: "newest", page: 1, perPage: 6 };

    document.addEventListener('DOMContentLoaded', () => {
      initChips();
      bindToolbar();
      renderAll();
      renderPopular();
    });

    function initChips(){
      const wrap = document.getElementById("catChips");
      wrap.innerHTML = categories.map(c =>
        `<button class="chip${c===state.cat?' active':''}" data-cat="${c}" role="tab" aria-selected="${c===state.cat}">${c}</button>`
      ).join('');
      wrap.querySelectorAll('.chip').forEach(btn=>{
        btn.addEventListener('click', ()=>{
          wrap.querySelectorAll('.chip').forEach(b=>{ b.classList.remove('active'); b.setAttribute('aria-selected','false');});
          btn.classList.add('active'); btn.setAttribute('aria-selected','true');
          state.cat = btn.dataset.cat; state.page = 1; renderAll();
        });
      });
    }

    function bindToolbar(){
      document.getElementById("sortSelect").addEventListener('change', (e)=>{
        state.sort = e.target.value; state.page = 1; renderAll();
      });
    }

    function renderAll(){
      const grid = document.getElementById("newsGrid");
      const empty = document.getElementById("emptyState");
      const pag = document.getElementById("pagination");
      const resultCount = document.getElementById("resultCount");

      let list = news.slice();
      if(state.cat !== "ทั้งหมด") list = list.filter(n => n.category === state.cat);

      if(state.sort === 'newest') list.sort((a,b)=> b.date.localeCompare(a.date));
      if(state.sort === 'oldest') list.sort((a,b)=> a.date.localeCompare(b.date));
      if(state.sort === 'popular') list.sort((a,b)=> b.views - a.views);

      const total = list.length;
      resultCount.textContent = `แสดง ${total} ข่าว`;

      const start = (state.page-1) * state.perPage;
      const pageItems = list.slice(start, start + state.perPage);

      if(pageItems.length === 0){
        grid.innerHTML = '';
        empty.hidden = false;
        pag.innerHTML = '';
        return;
      }

      empty.hidden = true;
      grid.innerHTML = pageItems.map(n => `
        <article class="card">
          <a href="news_detail.php?id=${n.id}" aria-label="อ่าน: ${n.title}">
            <div class="thumb">
              ${n.badge?`<span class="badge">${n.badge}</span>`:''}
              <span aria-hidden="true">📰</span>
            </div>
            <div class="card-body">
              <div class="meta">
                <span>${formatDateTH(n.date)}</span>
                <span>•</span>
                <span class="category-tag">${n.category}</span>
                <span>•</span>
                <span>${n.read} นาที</span>
              </div>
              <h2 class="title">${n.title}</h2>
              <p class="excerpt">${n.excerpt}</p>
            </div>
            <div class="card-footer">
              <span class="readmore">อ่านต่อ →</span>
              <span class="meta">👁 ${n.views.toLocaleString()}</span>
            </div>
          </a>
        </article>
      `).join('');

      renderPagination(pag, total);
    }

    function renderPagination(container, total){
      const pages = Math.ceil(total / state.perPage);
      if(pages <= 1){ container.innerHTML=''; return; }

      let html = `<button class="page-btn" ${state.page===1?'disabled':''} data-goto="${state.page-1}">← ก่อนหน้า</button>`;
      for(let i=1;i<=pages;i++){
        html += `<button class="page-btn ${i===state.page?'active':''}" data-goto="${i}">${i}</button>`;
      }
      html += `<button class="page-btn" ${state.page===pages?'disabled':''} data-goto="${state.page+1}">ถัดไป →</button>`;

      container.innerHTML = html;
      container.querySelectorAll('.page-btn').forEach(b=>{
        b.addEventListener('click', ()=>{
          const to = parseInt(b.dataset.goto);
          if(!isNaN(to)){ state.page = to; renderAll(); window.scrollTo({top:0, behavior:'smooth'}); }
        });
      });
    }

    function renderPopular(){
      const wrap = document.getElementById("popularList");
      const top = news.slice().sort((a,b)=>b.views-a.views).slice(0,5);
      const icons = ['📌','⭐','💡','🎯','✨'];
      wrap.innerHTML = top.map((n,i)=>`
        <a href="news_detail.php?id=${n.id}" class="mini-item">
          <div class="mini-dot">${icons[i]}</div>
          <div>
            <div class="mini-title">${n.title}</div>
            <div class="mini-meta">${formatDateTH(n.date)} • 👁 ${n.views.toLocaleString()}</div>
          </div>
        </a>
      `).join('');
    }

    function formatDateTH(iso){
      const d = new Date(iso+"T00:00:00");
      const opts = { year:'numeric', month:'short', day:'numeric' };
      return d.toLocaleDateString('th-TH', opts);
    }
  </script>
</body>
</html>