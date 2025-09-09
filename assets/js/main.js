
// Keep existing code and add dynamic navbar padding fix
document.addEventListener('DOMContentLoaded', ()=>{
  // Fade-in
  document.querySelectorAll('.fade-in').forEach((el,i)=>{ el.style.animationDelay = (i*0.08)+'s'; });

  // Lightbox
  const modal = document.getElementById('lightboxModal');
  if(modal){
    const modalImg = document.getElementById('lightboxImage');
    document.querySelectorAll('[data-lightbox]').forEach(img=>{
      img.addEventListener('click', ()=>{
        modalImg.src = img.src;
        const m = new bootstrap.Modal(modal); m.show();
      });
    });
  }

  // Raspored filter
  const filterInput = document.getElementById('filterInput');
  if(filterInput){
    filterInput.addEventListener('input', (e)=>{
      const q = e.target.value.toLowerCase();
      document.querySelectorAll('#scheduleTable tbody tr').forEach(row=>{
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    });
  }
});

// Dynamically set body padding to real navbar height (works on mobile & desktop)
function fixBodyPaddingForNavbar(){
  const nav = document.querySelector('.navbar');
  if(!nav) return;
  document.body.style.paddingTop = (nav.offsetHeight + (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-safe')||0))) + 'px';
}
window.addEventListener('load', fixBodyPaddingForNavbar);
window.addEventListener('resize', fixBodyPaddingForNavbar);
