<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>กิจกรรม — สมาคมวิศวกรรมชีวการแพทย์ไทย</title>

  <!-- Fonts -->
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
      --shadow-xl:0 25px 50px -12px rgba(0,0,0,0.25);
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
    a{
      color:inherit;
      text-decoration:none;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }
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
      animation:float 20s ease-in-out infinite;
    }
    @keyframes float{
      0%,100%{transform:translate(0,0) scale(1)}
      50%{transform:translate(-30px,30px) scale(1.1)}
    }
    .hero-content{
      position:relative;
      text-align:center;
      max-width:900px;
      margin:0 auto;
    }
    .page-hero h1{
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
    .page-hero p{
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
      justify-content:center;
      gap:12px;
      flex-wrap:wrap;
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

    /* Toolbar */
    .toolbar{
      padding:24px 0;
      background:var(--white);
      border-bottom:1px solid var(--gray-200);
      position:sticky;
      top:var(--header-h);
      z-index:100;
    }
    .toolbar-inner{
      display:flex;
      gap:16px;
      align-items:center;
      flex-wrap:wrap;
      justify-content:space-between;
    }
    .search{
      flex:1 1 420px;
      display:flex;
      align-items:center;
      gap:10px;
      background:var(--gray-50);
      border:2px solid var(--gray-200);
      border-radius:12px;
      padding:12px 16px;
      transition:.25s;
      }
      .search:focus-within{
      border-color:var(--primary);
      box-shadow:0 0 0 3px rgba(16,185,129,0.1);
      }
      .search input{
      font-family:'Kanit',sans-serif;
      width:100%;
      border:0;
      background:transparent;
      outline:none;
      font-size:1rem;
      color:var(--text);
      }
      .search input::placeholder{
      font-family:'Kanit',sans-serif;
      color:var(--gray-400);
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
    .sort-select:hover{
      border-color:var(--primary);
    }
    .sort-select option{
      font-family:'Kanit',sans-serif;
    }

    /* Layout */
    .content-wrap{
      display:grid;
      grid-template-columns:1fr 380px;
      gap:40px;
      padding:60px 0 100px;
      align-items:start;
    }

    /* Cards */
    .activity-grid{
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
      background:linear-gradient(135deg,#d1fae5,#a7f3d0);
      position:relative;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:56px;
      overflow:hidden;
    }
    .thumb::before{
      content:'';
      position:absolute;
      inset:0;
      background:linear-gradient(135deg,transparent,rgba(16,185,129,0.1));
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
      z-index:1;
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
    .title{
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
    .readmore:hover{ 
      color:var(--primary-dark);
    }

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
    .mini-item:first-child{ 
      border-top:none;
      padding-top:0;
    }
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
      position:relative;
      z-index:1;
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
      position:relative;
      z-index:1;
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
      .activity-grid{
        grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
      }
    }
    @media (max-width: 768px){
      .toolbar-inner{ 
        flex-direction:column; 
        align-items:stretch; 
      }
      .page-hero{
        padding:60px 0 40px;
      }
      .page-hero h1{
        font-size:2rem;
      }
      .chips{
        justify-content:flex-start;
      }
      .content-wrap{
        padding:40px 0 60px;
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
          <h1>กิจกรรม</h1>
          <p>รวมกิจกรรม อบรม สัมมนา งานประชุม และโครงการจากสมาคมวิศวกรรมชีวการแพทย์ไทย</p>
          <div class="chips" id="catChips"></div>
        </div>
      </div>
    </section>

    <!-- Toolbar -->
    <section class="toolbar">
      <div class="container">
        <div class="toolbar-inner">
          <label class="search">
            <span aria-hidden="true">🔎</span>
            <input id="searchInput" type="search" placeholder="ค้นหากิจกรรม..." autocomplete="off">
          </label>
          <select id="sortSelect" class="sort-select">
            <option value="newest">ล่าสุด</option>
            <option value="oldest">เก่าสุด</option>
            <option value="popular">ยอดนิยม</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Content -->
    <section>
      <div class="container content-wrap">
        <!-- Left -->
        <div>
          <div class="activity-grid" id="actGrid"></div>
          <div class="empty" id="emptyState" hidden>😕 ไม่พบกิจกรรมที่ค้นหา</div>
        </div>

        <!-- Right -->
        <aside class="sidebar">
          <div class="widget">
            <h3><span>🔥</span>กิจกรรมเด่น</h3>
            <div id="hotList"></div>
          </div>

          <div class="widget newsletter">
            <h3>📬 ติดตามข่าวกิจกรรม</h3>
            <p>รับอีเมลแจ้งเตือนกิจกรรมใหม่ ๆ จากสมาคม</p>
            <form onsubmit="event.preventDefault(); alert('ขอบคุณที่ติดตาม!');">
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
    const categories = ["ทั้งหมด","อบรม","สัมมนา","ประชุมวิชาการ","ประกวด/แข่งขัน","โครงการพิเศษ"];
    const activities = [
      {id:1,title:"อบรมการใช้เครื่องมือวิเคราะห์ทางชีวภาพขั้นสูง",excerpt:"สำหรับนักวิจัยรุ่นใหม่ที่สนใจเทคนิค SEM, FTIR, และ Mechanical testing.",date:"2025-01-20",category:"อบรม",views:980},
      {id:2,title:"สัมมนา AI ทางการแพทย์และจริยธรรม",excerpt:"เวทีแลกเปลี่ยนความรู้ด้านปัญญาประดิษฐ์ในวงการสุขภาพ",date:"2024-12-28",category:"สัมมนา",views:1320},
      {id:3,title:"ประชุมวิชาการ Biomedical Engineering Thailand 2025",excerpt:"งานใหญ่ประจำปีของสมาคม จัดที่กรุงเทพฯ",date:"2025-03-12",category:"ประชุมวิชาการ",views:2100},
      {id:4,title:"การแข่งขันนวัตกรรมทางการแพทย์ระดับอุดมศึกษา",excerpt:"เปิดรับทีมสมัครเข้าร่วมทั่วประเทศ ชิงทุนพัฒนาต้นแบบ",date:"2024-11-30",category:"ประกวด/แข่งขัน",views:1740},
      {id:5,title:"โครงการบริการวิชาการ: การออกแบบอุปกรณ์ช่วยเหลือผู้ป่วย",excerpt:"ร่วมกับโรงพยาบาลรัฐและมหาวิทยาลัยพันธมิตร",date:"2024-10-15",category:"โครงการพิเศษ",views:990},
      {id:6,title:"Workshop: 3D Printing สำหรับเครื่องมือแพทย์",excerpt:"เรียนรู้การออกแบบและพิมพ์อุปกรณ์การแพทย์แบบเฉพาะบุคคล",date:"2025-02-08",category:"อบรม",views:1150}
    ];

    let state = {cat:"ทั้งหมด", q:"", sort:"newest"};

    const $ = s => document.querySelector(s);
    const $$ = s => document.querySelectorAll(s);

    document.addEventListener('DOMContentLoaded',()=>{
      renderChips();
      bindToolbar();
      renderAll();
      renderHot();
    });

    function renderChips(){
      const wrap = $("#catChips");
      wrap.innerHTML = categories.map(c=>`<button class="chip${c===state.cat?' active':''}" data-cat="${c}">${c}</button>`).join('');
      wrap.querySelectorAll('.chip').forEach(b=>{
        b.addEventListener('click',()=>{
          wrap.querySelectorAll('.chip').forEach(x=>x.classList.remove('active'));
          b.classList.add('active');
          state.cat=b.dataset.cat;
          renderAll();
        });
      });
    }

    function bindToolbar(){
    $("#searchInput").addEventListener('input',e=>{
    state.q=e.target.value.trim();
    renderAll();
    });
    $("#sortSelect").addEventListener('change',e=>{
    state.sort=e.target.value;
    renderAll();
    });
}

    function renderAll(){
      const grid = $("#actGrid");
      const empty = $("#emptyState");
      
      let list = activities.slice();
      if(state.cat!=="ทั้งหมด") list = list.filter(x=>x.category===state.cat);
      if(state.q) list = list.filter(x=>x.title.toLowerCase().includes(state.q.toLowerCase()));
      if(state.sort==="newest") list.sort((a,b)=>b.date.localeCompare(a.date));
      if(state.sort==="oldest") list.sort((a,b)=>a.date.localeCompare(b.date));
      if(state.sort==="popular") list.sort((a,b)=>b.views-a.views);

      if(list.length === 0){
        grid.innerHTML = '';
        empty.hidden = false;
        return;
      }

      empty.hidden = true;
      grid.innerHTML = list.map(x=>`
        <article class="card">
          <a href="activity_detail.php?id=${x.id}">
            <div class="thumb">
              <span aria-hidden="true">🎓</span>
            </div>
            <div class="card-body">
              <div class="meta">
                <span>${formatDate(x.date)}</span>
                <span>•</span>
                <span class="category-tag">${x.category}</span>
              </div>
              <h2 class="title">${x.title}</h2>
              <p class="excerpt">${x.excerpt}</p>
            </div>
            <div class="card-footer">
              <span class="readmore">ดูรายละเอียด →</span>
              <span class="meta">👁 ${x.views.toLocaleString()}</span>
            </div>
          </a>
        </article>
      `).join('');
    }

    function renderHot(){
      const top = activities.slice().sort((a,b)=>b.views-a.views).slice(0,4);
      const icons = ['📌','⭐','💡','🎯'];
      $("#hotList").innerHTML = top.map((x,i)=>`
        <a href="activity_detail.php?id=${x.id}" class="mini-item">
          <div class="mini-dot">${icons[i]}</div>
          <div>
            <div class="mini-title">${x.title}</div>
            <div class="mini-meta">${formatDate(x.date)} • 👁 ${x.views.toLocaleString()}</div>
          </div>
        </a>
      `).join('');
    }

    function formatDate(iso){
      const d = new Date(iso+"T00:00:00");
      return d.toLocaleDateString('th-TH',{year:'numeric',month:'short',day:'numeric'});
    }
  </script>
</body>
</html>