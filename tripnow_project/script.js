// script.js - TripNow interactions
document.addEventListener('DOMContentLoaded', ()=>{
  const grid = document.getElementById('grid');
  const search = document.getElementById('search');
  const region = document.getElementById('region');
  const randomBtn = document.getElementById('random');

  const regions = Array.from(new Set(DESTINATIONS.map(d=>d.region))).sort();
  for(const r of regions){
    const opt = document.createElement('option'); opt.value = r; opt.textContent = r;
    region.appendChild(opt);
  }

  function filter(){
    const q = (search.value||'').toLowerCase().trim();
    const reg = region.value;
    const cards = grid.querySelectorAll('.card');
    cards.forEach(card=>{
      const name = card.dataset.name.toLowerCase();
      const c = card.dataset.region;
      const matchQ = q === '' || name.includes(q);
      const matchReg = reg === '' || c === reg;
      card.style.display = (matchQ && matchReg) ? '' : 'none';
    });
  }

  search.addEventListener('input', filter);
  region.addEventListener('change', filter);

  randomBtn.addEventListener('click', ()=>{
    const visible = Array.from(grid.querySelectorAll('.card')).filter(c=>c.style.display!=='none');
    if(visible.length === 0) return;
    const pick = visible[Math.floor(Math.random()*visible.length)];
    const link = pick.querySelector('a.btn').href;
    window.location.href = link;
  });

  // shortcut "t" focuses search
  document.addEventListener('keydown', (e)=>{
    if(e.key === 't' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA'){
      e.preventDefault(); search.focus();
    }
  });

});
